<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Category\HallDiscountRequest;
use App\Http\Traits\UploadImageTrait;
use App\Models\HallDiscount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\PendingVendor;
use App\Models\Hall;

class HallDiscountController extends Controller
{
    use UploadImageTrait;

    function __construct()
    {
        $this->middleware('permission:hall_discounts-list|hall_discounts-create|hall_discounts-edit|hall_discounts-delete', ['only' => ['index','store']]);
        $this->middleware('permission:hall_discounts-list', ['only' => ['show']]);
        $this->middleware('permission:hall_discounts-create', ['only' => ['create','store']]);
        $this->middleware('permission:hall_discounts-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:hall_discounts-delete', ['only' => ['destroy']]);
        $this->currentPage = request()->input('page', request('page'));
    }
  public function index(Request $request)
{
    $searchQuery = trim($request->query('search'));
    $per_page = $request->input('per_page', 10);
    $sortBy = $request->input('sortBy', 'ASC');

    $query = HallDiscount::with('hall:id,name_ar')
        ->with(['hall.pending_vendor'])
        ->when($searchQuery, function ($q) use ($searchQuery) {
            $q->whereHas('hall', function ($q2) use ($searchQuery) {
                $q2->where('name_ar', 'like', '%' . $searchQuery . '%')
                   ->orWhere('name_en', 'like', '%' . $searchQuery . '%');
            });
        })
        ->when($request->query('pending_vendor_id'), function ($q) use ($request) {
            $q->whereHas('hall', function ($q2) use ($request) {
                $q2->where('pending_vendor_id', $request->query('pending_vendor_id'));
            });
        })
        ->when($request->query('in_home'), function ($q, $in_home) {
            $q->where('in_home', $in_home);
        })
        ->when($request->query('start_date'), function ($q, $startDate) {
            $q->whereDate('start_date', '>=', $startDate);
        })
        ->when($request->query('end_date'), function ($q, $endDate) {
            $q->whereDate('end_date', '<=', $endDate);
        })
        ->orderBy('id', $sortBy);

    if ($per_page === 'all') {
        $result = $query->get();
    } else {
        $result = $query->paginate((int) $per_page);
        $result->withQueryString();
    }

    $fields = ['id','pending_vendor_id' ,'hall_id', 'discount_type', 'discount_value', 'start_date', 'end_date'];
    $model = 'hall_discounts';
    $queryParameters = $request->query();

    if ($request->ajax()) {
        return response()->json([
            'html' => view('components.crud-table', compact('result', 'fields', 'queryParameters', 'model'))->render(),
        ]);
    }

    return view('admin.hall_discounts.index', compact('result', 'fields', 'queryParameters', 'model'));
}


    public function create()
    {
        $item = new HallDiscount() ;
        $model= 'hall_discounts';
        $stadiums = PendingVendor::where('status','accepted')->has('halls')->with(['halls','halls_without_discount'])->get();
        return view('admin.hall_discounts.create' , compact('item','model','stadiums'));
    }


    public function store(HallDiscountRequest $request)
    {
        $data = $request->except('_token', 'stadium_id');
        if ($request->hall_id === 'all') {
            $stadiumId = $request->stadium_id;
            $halls = Hall::where('pending_vendor_id', $stadiumId)->get();
            foreach ($halls as $hall) {
                HallDiscount::create(array_merge($data, ['hall_id' => $hall->id]));
            }
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'تمت إضافة الخصم لجميع الصالات بنجاح',
                ]);
            }
            return redirect()->back()->with('success', trans('messages.AddSuccessfullyForAll'));
        }
        $hall_discount = HallDiscount::create($data);
    
        if ($request->ajax()) {
            return response()->json([
                'id'    => $hall_discount->id,
                'title' => $hall_discount->title ?? '',
            ]);
        }
    
        return redirect()->back()->with('success', trans('messages.AddSuccessfully'));
    }


    public function show(HallDiscount $hall_discount)
    {
        abort(404);
        // $model= 'hall_discounts';
        // return view('admin.hall_discounts.show', compact('HallDiscount','model') );
    }

    public function edit(HallDiscount $hall_discount)
    {
        $item = $hall_discount;
        $model= 'hall_discounts';
        $stadiums = PendingVendor::where('status','accepted')->has('halls')->with(['halls','halls_without_discount'])->get();
        return view('admin.hall_discounts.edit' , compact('item','model','stadiums'));
    }

    public function update(HallDiscountRequest $request,HallDiscount $hall_discount)
    {
        $data = $request->except('_token','stadium_id');
        $hall_discount->update($data);
        return redirect()->route('hall_discounts.index',['parent_id' => request('parent_id')])->with('success',trans('messages.UpdateSuccessfully'));
    }

    public function destroy(HallDiscount $hall_discount)
    {
        $hall_discount->delete();      
        return redirect()->route('hall_discounts.index',['parent_id' => request('parent_id')])->with('success',trans('messages.DeleteSuccessfully'));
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
    
        HallDiscount::whereIn('id', $ids)->delete();
        
        return response()->json(['success'=> trans('messages.RecordsDeleteSuccessfully')]);
    }
    public function changeStatus(HallDiscount $hall_discount){
        $status = request('status');
        $hall_discount->update(['status' =>$status]); 
        if( $status == 'show'){
            return response()->json(['success' => true, 'message' => trans('messages.ShowSuccessfully')]);

        }else{
            return response()->json(['success' => false, 'message' => trans('messages.HideSuccessfully')]);
        }  
    }
}