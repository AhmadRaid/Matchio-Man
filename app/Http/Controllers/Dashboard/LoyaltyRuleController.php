<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Category\LoyaltyRuleRequest;
use App\Http\Traits\UploadImageTrait;
use App\Models\LoyaltyRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\PendingVendor;

class LoyaltyRuleController extends Controller
{
    use UploadImageTrait;

    function __construct()
    {
        $this->middleware('permission:categorys-list|categorys-create|categorys-edit|categorys-delete', ['only' => ['index','store']]);
        $this->middleware('permission:categorys-list', ['only' => ['show']]);
        $this->middleware('permission:categorys-create', ['only' => ['create','store']]);
        $this->middleware('permission:categorys-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:categorys-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $searchQuery = trim($request->query('search'));
        $per_page = $request->input('per_page', 10);
        $sortBy = $request->input('sortBy', 'ASC');

        $query = LoyaltyRule::with('pending_vendor')->where(function ($query) use ($searchQuery) {
            $query->where('required_bookings', 'like', '%' . $searchQuery . '%')->orWhere('discount_percent', 'like', '%' . $searchQuery . '%');
        })->orderBy('id', $sortBy);
        if ($per_page === 'all') {
            $result = $query->get(); 
        } else {
            $result = $query->paginate((int) $per_page);
            $result->withQueryString();
        }

        $fields = ['id', 'pending_vendor','required_bookings','discount_percent'];
        $model = 'loyalty_rules';
        $queryParameters = $request->query();
        if ($request->ajax()) {
            return response()->json([
                'html' => view('components.crud-table', compact('result', 'fields', 'queryParameters', 'model'))->render(),
            ]);
        }
        return view('admin.loyalty_rules.index', compact('result', 'fields', 'queryParameters', 'model'));
    }


    public function create()
    {
        $item = new LoyaltyRule() ;
        $model= 'loyalty_rules';
        $stadiums = PendingVendor::where('status','accepted')->has('halls')->with(['halls','halls_without_discount'])->get();
        return view('admin.loyalty_rules.create' , compact('item','model','stadiums'));
    }


    public function store(LoyaltyRuleRequest $request)
    {
        $data = $request->except('_token');
        $loyalty_rule = LoyaltyRule::create($data);
        if($request->ajax()){

            return response()->json([
                'id' => $loyalty_rule->id,
                'title' => $loyalty_rule->title,
            ]);
        }
        return redirect()->route('loyalty_rules.index',['parent_id' => request('parent_id')])->with('success',trans('messages.AddSuccessfully'));
    }

    public function show(LoyaltyRule $loyalty_rule)
    {
        abort(404);
        // $model= 'loyalty_rules';
        // return view('admin.loyalty_rules.show', compact('category','model') );
    }

    public function edit(LoyaltyRule $loyalty_rule)
    {
        $item = $loyalty_rule;
        $model= 'loyalty_rules';
        $stadiums = PendingVendor::where('status','accepted')->has('halls')->with(['halls','halls_without_discount'])->get();
        return view('admin.loyalty_rules.edit' , compact('item','model','stadiums'));
    }

    public function update(LoyaltyRuleRequest $request,LoyaltyRule $loyalty_rule)
    {
        $data = $request->except('_token');
        $loyalty_rule->update($data);
        return redirect()->route('loyalty_rules.index',['parent_id' => request('parent_id')])->with('success',trans('messages.UpdateSuccessfully'));
    }

    public function destroy(LoyaltyRule $loyalty_rule)
    {
        $loyalty_rule->delete();      
        return redirect()->route('loyalty_rules.index',['parent_id' => request('parent_id')])->with('success',trans('messages.DeleteSuccessfully'));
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
    
        LoyaltyRule::whereIn('id', $ids)->delete();
        
        return response()->json(['success'=> trans('messages.RecordsDeleteSuccessfully')]);
    }
    public function changeStatus(LoyaltyRule $loyalty_rule){
        $status = request('status');
        $loyalty_rule->update(['status' =>$status]); 
        if( $status == 'show'){
            return response()->json(['success' => true, 'message' => trans('messages.ShowSuccessfully')]);

        }else{
            return response()->json(['success' => false, 'message' => trans('messages.HideSuccessfully')]);
        }  
    }
    
    
    
    public function rewards(LoyaltyRule $loyalty_rule)
    {
        $item = $loyalty_rule;
        $model= 'loyalty_rules';
        $result = $loyalty_rule->load('loyalty_rewards');
        $rewards = $loyalty_rule->loyalty_rewards()->with('user')->get();
        return view('admin.loyalty_rules.rewards' , compact('item','model','result','rewards'));
    }
}