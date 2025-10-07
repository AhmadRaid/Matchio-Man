<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Order\ReservationRequest;
use App\Models\Reservation;
use App\Models\ActivityLog;
use App\Models\Cart;
use App\Models\User;
use App\Models\Product;
    use Illuminate\Support\Facades\Mail;
    use App\Notifications\AdminOrderStatusNotification;
    use App\Mail\OrderStatusMail;
        use App\Mail\ReservationChanged;
use App\Rules\SlotAvailable;
use App\Http\Controllers\Site\ReservationController as SiteReservationController;
    use App\Helpers\SmsHelper;
    use Notification;
    use Illuminate\Http\Request;
   use App\Notifications\OrdersAssigned;
use App\Models\OrderTracker;
   use App\Notifications\AdminOrderNotesNotification;
use App\Http\Traits\EmailTrait;

class ReservationController extends Controller
{
    use EmailTrait;
    function __construct()
    {
        $this->middleware('permission:reservations-list|reservations-create|reservations-edit|reservations-delete', ['only' => ['index','store']]);
        $this->middleware('permission:reservations-list', ['only' => ['show']]);
        $this->middleware('permission:reservations-create', ['only' => ['create','store']]);
        $this->middleware('permission:reservations-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:reservations-delete', ['only' => ['destroy']]);
    }
    public function downloadInvoice(Request $request)
    {
        $invoice = Reservation::find($request->id);

        if (!$invoice) {
            return abort(404, 'Invoice not found');
        }

        if ($request->has('download')) {
            $pdf = PDF::loadView('pdfInvoice', compact('invoice'))
                ->setOptions([
                    'images' => true,
                    'enable-local-file-access' => true,
                    'enable-external-links' => true,
                ]);

            return $pdf->download('invoice_no_' . $invoice->id . '_' . now()->format('Ymd_His') . '.pdf');
        }
        return view('pdfInvoice', compact('invoice'));
    }


    public function assignOrders(Request $request)
    {
        $request->validate([
            'order_ids' => 'required',
            'assign_to' => 'required|exists:users,id',
        ]);
        $orderIds = explode(',', $request->order_ids);
        $assignTo = $request->assign_to;
        Reservation::whereIn('id', $orderIds)->update([
            'assign_to' => $assignTo,
        ]);
        $orders = Reservation::whereIn('id', $orderIds)->get();
        $user = User::find($assignTo);
        foreach ($orders as $order) {
            $user->notify(new OrdersAssigned($order));
        }    
        return redirect()->back()->with('success', 'تم تعيين الطلبات بنجاح.');
    }
   public function updateStatus(Request $request)
    {
        $siteController = app()->make(SiteReservationController::class);
        return $siteController->updateStatus($request , $request->reservation_id);
    }


    public function updatetracker(Request $request, Order $reservation)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,completed,cancelled',
            'note' => 'required|string|max:10000',
        ]);
        $reservation = OrderTracker::create([
            'reservation_id'      => $reservation->id,
            'user_id'       => $request->user_id,
            'status'        => $request->status,
            'note'          => $request->note,
        ]);
        $admins = User::where('account_type', 'admins')->where('id','!=', $reservation->user_id)->get();
        Notification::send($admins, new AdminOrderNotesNotification($reservation));

        return redirect()->back()->with('success', 'تم تحديث الحالة بنجاح، وتم حفظ الملاحظة.');
    }
    public function destroyTracker($id)
    {
        $tracker = OrderTracker::findOrFail($id);
        $tracker->delete();
    
        return redirect()->back()->with('success', 'تم حذف الملاحظة بنجاح.');
    }

    // public function index(Request $request)
    // {
    //     $per_page = $request->input('per_page', 10);
    //     $sortBy = $request->input('sortBy', 'desc');
    //     $result = Reservation::with(['user','store'])->orderBy('id', $sortBy)->paginate($per_page);
    //     $fields = ['id', 'reservation_no','storename' ,'username','payment_type', 'status'];
    //     $model = 'reservations';
    //     $queryParameters = $request->query(); // Get query parameters
    //     if ($request->ajax()) {

    //         return response()->json([
    //             'html' => view('components.crud-table', compact('result', 'fields','queryParameters', 'model'))->render(),
    //         ]);
    //     }
    //     return view('admin.reservations.index', compact('result', 'fields','queryParameters', 'model'));
    // }
    public function create(Request $request)
    {
        return redirect()->route('invoices.create');
    }

   public function index(Request $request)
    {
        $per_page = $request->input('per_page', 10);
        $sortBy = $request->input('sortBy', 'asc');
        $filter = $request->input('filter', null);
        $query = Reservation::query();
        if ($filter) {
            $query->where('status', $filter);
        }
        $res = $query->with(['user'])
            ->when($request->query('order_no'), function($query, $order_no) {
                $query->where('order_no', $order_no);
            })
            ->when($request->query('user_id'), function($query, $user_id) {
                $query->where('user_id', $user_id);
            })
            ->when($request->query('sport_type'), function($query, $sport_type) {
                $query->whereHas('hall',function($w) use ($sport_type){
                    $w->where('sport_type', $sport_type);
                });
            })
            ->when($request->query('payment_method'), function($query, $payment_method) {
                $query->where('payment_method', $payment_method);
            })
            ->when($request->query('pending_vendor_id'), function($query, $pending_vendor_id) {
                $query->where('pending_vendor_id', $pending_vendor_id);
            });
        $admin = auth('admin')->user();
        if ($admin->id != 1) {
            $res->where('assign_to', $admin->id);
        }
        $res->orderBy('id', $sortBy);
        if ($per_page === 'all') {
            $result = $res->get();
        } else {
            $result = $res->paginate((int) $per_page);
            $result->withQueryString();
        }
        $fields = ['id', 'order_no','pending_vendor_id' ,'username','payment_method', 'sport_type','status','created_at'];
        $model = 'reservations';
        $queryParameters = $request->query();
        $adminId = auth('admin')->check() ? auth('admin')->id() : null;
        $counts = [
            'pending'   => Reservation::when($adminId && $adminId != 1, function ($q) use ($adminId) {
                                $q->where('assign_to', $adminId);
                            })->where('status', 'pending')->count(),
            'accepted'  => Reservation::when($adminId && $adminId != 1, function ($q) use ($adminId) {
                                $q->where('assign_to', $adminId);
                            })->where('status', 'accepted')->count(),
            'shipped'   => Reservation::when($adminId && $adminId != 1, function ($q) use ($adminId) {
                                $q->where('assign_to', $adminId);
                            })->where('status', 'shipped')->count(),
            'completed' => Reservation::when($adminId && $adminId != 1, function ($q) use ($adminId) {
                                $q->where('assign_to', $adminId);
                            })->where('status', 'completed')->count(),
            'return'    => Reservation::when($adminId && $adminId != 1, function ($q) use ($adminId) {
                                $q->where('assign_to', $adminId);
                            })->where('status', 'return')->count(),
            'cancelled' => Reservation::when($adminId && $adminId != 1, function ($q) use ($adminId) {
                                $q->where('assign_to', $adminId);
                            })->where('status', 'cancelled')->count(),
        ];

    
        if ($request->ajax()) {
            return response()->json([
                'html' => view('components.crud-table', compact('result', 'fields', 'queryParameters', 'model'))->render(),
            ]);
        }
    
        return view('admin.reservations.index', compact('result', 'fields', 'queryParameters', 'model','counts'));
    }


    public function show(Reservation $reservation)
    {
        $model= 'reservations';
        $reservation_logs = ActivityLog::where('subject_type', 'App\Models\Reservation')->where('subject_id', $reservation->id)->orderBy('id','desc')->paginate(30);
        return view('admin.reservations.show', compact('reservation','model','reservation_logs') );
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();      
        return redirect()->route('reservations.index')->with('success',trans('messages.DeleteSuccessfully'));
    }

      public function deleteAll(Request $request)
    {
        $ids = $request->ids;
        if (!is_array($ids)) {
            $ids = explode(",", $ids);
        }
        $ids = array_filter($ids, fn($id) => is_numeric($id));
    
        if (empty($ids)) {
            return response()->json(['error' => 'لم يتم تحديد عناصر للحذف.'], 400);
        }
    
        Reservation::whereIn('id', $ids)->delete();
    
        return response()->json(['success' => trans('messages.RecordsDeleteSuccessfully')]);
    }
    public function changeStatus(Reservation $reservation){
        $status = (request('status') == 'on')? 'show' :'hide';
        $reservation->update(['status' =>$status]);  
        
        return redirect()->route('reservations.index',['parent_id' => request('parent_id')])->with('success',trans('messages.UpdateSuccessfully'));

    }
    public function restore($id)
    {
        $reservation = Reservation::onlyTrashed()->findOrFail($id);
        $reservation->restore();

        return redirect()->route('reservations.index')->with('success',trans('messages.UpdateSuccessfully'));
    }

    public function updateAssignTo(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'assign_to' => 'required|exists:users,id',
        ]);
        $reservation = Reservation::find($request->reservation_id);
        if ($reservation) {
            $reservation->assign_to = $request->assign_to;
            $reservation->save();
            return response()->json(['success' => true, 'message' => __('messages.order assignment updated successfully')]);
        }
        return response()->json(['success' => false, 'message' => __('messages.order not found')]);
    }
 
    public function updateNotesToOrder(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'add_notes' => 'required|string|min:3|max:900',

        ]);
        $reservation = Reservation::find($request->reservation_id);
        if ($reservation) {
            $reservation->notes = $request->add_notes;
            $reservation->save();
            $user = $reservation->user;
            if($user){
                Notification::send($user,new \App\Notifications\NotifyOrderNotesToUser($reservation));
            }
            return redirect()->back()->with('success',trans('messages.UpdateSuccessfully'));
        }
        return redirect()->back()->with('error',trans('messages.order not found'));
    }

    //update on order
    public function edit(Reservation $reservation)
    {
        $model= 'reservations';
        return view('admin.reservations.edit' , compact('reservation','model'));
    }

    public function fetchPrice(Request $request)
    { 
        if($request->ajax()){
            $product = Product::where("id",$request->product_id)->first(["discount_type","discount","price", "id"]);
            $prices = $product->real_price;
            // $prices = priceOfCapacity($request->product_id, $request->capacity_id);
            $shipping = 1;
            $data = view('admin.reservations.ajax-price-select',compact('prices','shipping'))->render();
            return response()->json(['options'=>$data,'prices'=> $prices, 'shipping' => $shipping]);
        }
    }
    public function applyDiscount(Reservation $reservation, Request $request)
    {
        if($request->discount > 0){
            $reservation->update([
                    'reservation_discount' => $request->discount,
                ]);
            $user = $reservation->user;
            if($user){
                Notification::send($user,new \App\Notifications\NotifyOrderDiscountUser($reservation));
            }
        }
        return redirect()->back()->with('success', trans('messages.UpdateSuccessfully'));
    }
    public function updateResult(Request $request)
    {
        $siteController = app()->make(SiteReservationController::class);
        $siteController->middleware([]);
        return $siteController->updateDate($request);
    }


    
}