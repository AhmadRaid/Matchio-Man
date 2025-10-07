<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\User\PendingVendorRequest;
use App\Http\Traits\UploadImageTrait;
use App\Models\PendingVendor;
use App\Models\User;
use App\Models\VendorPackageSubscription;
use Notifications;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use DB;
use \Carbon\Carbon;
use App\Mail\VendorAcceptedMail;
use App\Mail\VendorDeclinedMail;
use Illuminate\Support\Facades\Mail;

class PendingVendorController extends Controller
{
    use UploadImageTrait;

    function __construct()
    {
        $this->middleware('permission:pending_vendors-list|pending_vendors-create|pending_vendors-edit|pending_vendors-delete', ['only' => ['index','store']]);
        $this->middleware('permission:pending_vendors-list', ['only' => ['show']]);
        $this->middleware('permission:pending_vendors-create', ['only' => ['create','store']]);
        $this->middleware('permission:pending_vendors-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:pending_vendors-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $searchQuery = trim($request->query('search'));
        $per_page = $request->input('per_page', 10);
        $sortBy = $request->input('sortBy', 'asc');
        $query = PendingVendor::where(function($query) use($searchQuery) {
            $query->where('full_name', 'like',  '%' . $searchQuery .'%')->orWhere('mobile', 'like',  '%' . $searchQuery .'%')->orWhere('email', 'like',  '%' . $searchQuery .'%')->orWhere('club_name', 'like',  '%' . $searchQuery .'%');
        })->when($request->query('status'), function($query, $status) {
                $query->where('status', $status);
        })->orderBy('id', $sortBy);
        if ($per_page === 'all') {
            $result = $query->get(); 
        } else {
            $result = $query->paginate((int) $per_page);
            $result->withQueryString();
        }
        $fields = ['id','full_name','club_name' ,'p_status','visible'];
        $model = 'pending_vendors';
        $queryParameters = $request->query(); // Get query parameters
        if ($request->ajax()) {
            
            return response()->json([
                'html' => view('components.crud-table', compact('result', 'fields','queryParameters', 'model'))->render(),
            ]);
        }

        return view('admin.pending_vendors.index', compact('result', 'fields', 'queryParameters','model'));
    }
    public function create()
    {
        $item = new PendingVendor() ;
        $model= 'pending_vendors';
        return view('admin.pending_vendors.create' , compact('item','model'));
    }


    public function store(PendingVendorRequest $request)
    {
        $data = $request->except('_token');
        $data['supports_products'] = $request->has('supports_products') ? 1 : 0;
        $data['shifts'] = $request->has('shifts') ? 1 : 0;
        // $data['products'] = $request->products;
        $products = [];
        if ($request->has('products')) {
            foreach ($request->products as $id => $prod) {
                if (isset($prod['checked'])) {
                    // لو مدخلش سعر ناخد السعر الأصلي من جدول Category
                    $price = !empty($prod['price']) ? $prod['price'] : \App\Models\Category::find($id)->price;
        
                    $products[] = [
                        'title' => $prod['title'],
                        'price' => $price,
                    ];
                }
            }
        }
        $data['products'] =$products;

        $pending_vendor = PendingVendor::create($data+['status' => 'accepted']);
        return redirect()->route('pending_vendors.index')->with('success',trans('messages.AddSuccessfully'));
    }

    public function show(PendingVendor $pending_vendor)
    {
        $model= 'pending_vendors';
        return view('admin.pending_vendors.show', compact('pending_vendor','model') );
    }

    public function edit(PendingVendor $pending_vendor)
    {
        $item = $pending_vendor;
        $model= 'pending_vendors';
        return view('admin.pending_vendors.edit' , compact('item','model'));
    }
    
    public function update(PendingVendorRequest $request, PendingVendor $pending_vendor)
    {
        $data = $request->except('_token');
        $data['supports_products'] = $request->has('supports_products') ? 1 : 0;
        $data['shifts'] = $request->has('shifts') ? 1 : 0;
        // $data['products'] = $request->products;
        $products = [];
        if ($request->has('products')) {
            foreach ($request->products as $id => $prod) {
                if (isset($prod['checked'])) {
                    // لو مدخلش سعر ناخد السعر الأصلي من جدول Category
                    $price = !empty($prod['price']) ? $prod['price'] : \App\Models\Category::find($id)->price;
        
                    $products[] = [
                        'title' => $prod['title'],
                        'price' => $price,
                    ];
                }
            }
        }
        $data['products'] =$products;
        $pending_vendor->update($data);
        if($request->email || $request->mobile){
            $pending_vendor->admin?->update(['email' => $pending_vendor->email, 'mobile' => $pending_vendor->mobile]);
        }
        if ($pending_vendor->sport_type == 'football') {
            $pending_vendor->update(['paddle_halls_count' => null]);
            $pending_vendor->halls()->where('sport_type', 'paddle')->delete();
        }
        if ($pending_vendor->sport_type == 'paddle') {
            $pending_vendor->update(['football_halls_count' => null]);
            $pending_vendor->halls()->where('sport_type', 'football')->delete();
        }
        if ($pending_vendor->sport_type == 'football' || $pending_vendor->sport_type == 'both') {
            $footballCount = $pending_vendor->football_halls_count;
            $currentFootball = $pending_vendor->halls()->where('sport_type', 'football')->count();
            if ($currentFootball > $footballCount) {
                $pending_vendor->halls()
                    ->where('sport_type', 'football')
                    ->orderByDesc('id')
                    ->take($currentFootball - $footballCount)
                    ->delete();
            }
        }
        if ($pending_vendor->sport_type == 'paddle' || $pending_vendor->sport_type == 'both') {
            $paddleCount = $pending_vendor->paddle_halls_count;
            $currentPaddle = $pending_vendor->halls()->where('sport_type', 'paddle')->count();
            if ($currentPaddle > $paddleCount) {
                $pending_vendor->halls()
                    ->where('sport_type', 'paddle')
                    ->orderByDesc('id')
                    ->take($currentPaddle - $paddleCount)
                    ->delete();
            }
        }
        return redirect()->back()->with('success', 'تم تحديث بيانات الملعب والصالات بنجاح');
    }


    public function destroy(PendingVendor $pending_vendor)
    {
        $pending_vendor->delete();     
        
        User::where('id', $pending_vendor->added_by)->update(['pending_vendor_id' => null]);
        return redirect()->route('pending_vendors.index',['parent_id' => request('parent_id')])->with('success',trans('messages.DeleteSuccessfully'));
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
        $pendingVendors = PendingVendor::whereIn('id', $ids)->get();
        PendingVendor::whereIn('id', $ids)->delete();
        $userIds = $pendingVendors->pluck('added_by')->unique()->toArray();
        User::whereIn('id', $userIds)->update(['pending_vendor_id' => null]);
    
        return response()->json(['success' => trans('messages.RecordsDeleteSuccessfully')]);
    }

    public function changeStatus(PendingVendor $pending_vendor)
    {
        $status = request('status');
        $pending_vendor->update(['status' => $status]);
    
        try {
            if ($status == 'accepted') {
                $pending_vendor->update(['approved_at' => now()]);
                
                try {
                    Mail::to($pending_vendor->email)->send(new VendorAcceptedMail($pending_vendor));
                } catch (\Exception $e) {
                    \Log::error('Mail sending failed (Accepted): ' . $e->getMessage());
                }
    
                return redirect()->back()->with('success', 'تم تحديث بيانات الملعب والان جاهز لإضافة البيانات');
            } 
            else if ($status == 'declined') {
                try {
                    Mail::to($pending_vendor->email)->send(new VendorDeclinedMail($pending_vendor));
                } catch (\Exception $e) {
                    \Log::error('Mail sending failed (Declined): ' . $e->getMessage());
                }
    
                return redirect()->back()->with('error', 'تم رفض طلب المقدم');
            } 
            else {
                return redirect()->back()->with('error', 'يوجد خطأ حاول مرة أخري');
            }
        } catch (\Exception $e) {
            \Log::error('ChangeStatus error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'حدث خطأ أثناء تحديث الحالة، حاول مرة أخرى');
        }
    }


    public function changeVisible(PendingVendor $pending_vendor){
        $status = request('status');
        // dd($status);
        $pending_vendor->update(['visible' =>$status]); 
        if( $status == 'show'){
            $pending_vendor;
            return response()->json(['success' => true, 'message' => trans('messages.siteShowSuccessfully')]);
        }else{
            $pending_vendor;
            return response()->json(['error' => false, 'message' => trans('messages.siteHideSuccessfully')]);
        }  
    }
    public function acceptPackage($id)
    {
        $pendingVendor = PendingVendor::findOrFail($id);
        if ($pendingVendor->package_start_at) {
            return redirect()->back()->with('error', 'تم تفعيل الاشتراك مسبقاً.');
        }

        DB::transaction(function () use ($pendingVendor) {
            $pendingVendor->update([
                'package_start_at' => now(),
                'status' => 'accepted',
            ]);
            $currentPackage = $pendingVendor->package_id;
            $currentStart = \Carbon\Carbon::parse($pendingVendor->package_start_at);
            $newStart = now();
            $newEnd = $newStart->copy()->addYear(); 
            $subscription= VendorPackageSubscription::create([
                'user_id' => $pendingVendor->added_by,
                'pending_vendor_id' => $pendingVendor->id,
                'package_id' => $currentPackage,
                'package_price' => $pendingVendor->package_price,
                'start_at' => $currentStart,
                'end_at' => $newEnd, 
                'status' => 'active',
            ]);
            if (! $pendingVendor->added_by) {
                $user = User::create([
                    'name' => $pendingVendor->full_name,
                    'email' => $pendingVendor->email,
                    'mobile' => $pendingVendor->mobile,
                    'account_type' => 'users',
                    'password' =>$pendingVendor->password,
                    'pending_vendor_id' => $pendingVendor->id,
                    'mobile_code' => '1234',
                ]);
                $pendingVendor->update(['added_by' => $user->id]);
                $user->update(['mobile_code' => '1234']);
                $subscription->where('pending_vendor_id', $pendingVendor->id)->update(['user_id' => $user->id]);
            }else{
                $user = User::where('id',$pendingVendor->added_by)->update([
                    'pending_vendor_id' => $pendingVendor->id,
                ]);
            }
            \Mail::to($pendingVendor->email)->send(new \App\Mail\VendorPackageAccepted($pendingVendor));
        });

        return redirect()->route('pending_vendors.show', $pendingVendor->id)->with('success', 'تم تفعيل الاشتراك وتحويل الحساب إلى معرض.');
    }
    public function rejectPackage($id)
    {
        $pendingVendor = PendingVendor::findOrFail($id);

        if ($pendingVendor->status === 'declined') {
            return redirect()->back()->with('error', 'تم رفض الطلب مسبقًا.');
        }

        $pendingVendor->update(['status' => 'declined']);
        \Mail::to($pendingVendor->email)->send(new \App\Mail\PendingVendorRejected($pendingVendor));

        return redirect()->route('pending_vendors.show', $id)->with('success', 'تم رفض طلب تسجيل المعرض بنجاح.');
    }

    public function pending()
    {
        $pendingSubscriptions = PendingVendor::with(['admin'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);
    
        return view('admin.pending_vendors.pending_subscriptions', compact('pendingSubscriptions'));
    }
    
    
    public function updateClubImages(PendingVendor $pending_vendor,Request $request)
    {
        if($request->document){
            foreach ($request->document as $file) {
                $pending_vendor->addMedia( $file)->toMediaCollection('document','pending_vendors_images');
            }
        }
        return redirect()->back()->with('success', 'تم تجديد اشتراك المعرض بنجاح.');
    }
    public function deleteImage(Request $request)
    {
        $request->validate([
            'pending_vendor_id' => 'required|exists:pending_vendors,id',
            'file_name' => 'required|string'
        ]);

        $pending_vendor = PendingVendor::find($request->pending_vendor_id);
        $media = $pending_vendor->getMedia('document')->where('file_name', $request->file_name)->first();

        if ($media) {
            $media->delete();
            return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
        }

        return response()->json(['success' => false, 'message' => 'Image not found.']);
    }

    public function linkAccount(PendingVendor $pending_vendor,Request $request)
    {
        $user = User::create([
            'pending_vendor_id' => $pending_vendor->id,
            'name' => $pending_vendor->full_name,
            'email' => $pending_vendor->email,
            'mobile' => $pending_vendor->mobile,
            'password' => $pending_vendor->mobile,
            'account_type' => 'users',
        ]);
        $pending_vendor->update(['added_by' => $user->id]);
        return redirect()->back()->with('success', 'تم ربط الحساب بنجاح 🎉');
    }

    public function renewFromAdmin($userId)
    {
        $user = User::findOrFail($userId);
        $oldPackage = $user->expiredPackages()->latest()->first();
         $startDate = now();
        $endDate = now()->addDays(365);

        if (!$oldPackage) {
            return redirect()->back()->with('error', 'لا توجد باقة منتهية للمعرض.');
        }
        $latest = VendorPackageSubscription::where('user_id',$user->id)->latest()->first();
        if($latest->status == 'pending'){
            $newSubscription = $latest->update([
                'start_at' => $startDate,
                'end_at' => $endDate,
                'status' => 'active',
                'type' => 'renewal',
            ]);

        }else{
            $newSubscription = VendorPackageSubscription::create([
                'user_id' => $user->id,
                'package_id' => $oldPackage->package_id,
                'pending_vendor_id' => $oldPackage->pending_vendor_id,
                'package_price' => $oldPackage->package_price,
                'start_at' => $startDate,
                'end_at' => $endDate,
                'status' => 'active',
                'type' => 'renewal',
            ]);
        }
        // $user->notify(new \App\Notifications\PackageRenewedByAdmin($newSubscription));
        PendingVendor::where('id', $newSubscription->pending_vendor_id)->update(['package_start_at' => $startDate]);
        return redirect()->back()->with('success', 'تم تجديد اشتراك المعرض بنجاح.');
    }

    public function updateSpecial(Request $request)
    {
        PendingVendor::query()->update(['most_searched' => 'no', 'in_home' => 'no']);
        if ($request->has('most_searched')) {
            PendingVendor::whereIn('id', $request->most_searched)->update(['most_searched' => 'yes']);
        }

        if ($request->has('in_home')) {
            PendingVendor::whereIn('id', $request->in_home)->update(['in_home' => 'yes']);
        }

        return redirect()->back()->with('success', 'تم تحديث الأندية بنجاح');
    }

}