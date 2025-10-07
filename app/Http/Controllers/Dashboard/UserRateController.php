<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\About\UserRateRequest;
use App\Http\Traits\UploadImageTrait;
use App\Models\UserRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserRateController extends Controller
{
    use UploadImageTrait;

    function __construct()
    {
        $this->middleware('permission:user_rates-list|user_rates-create|user_rates-edit|user_rates-delete', ['only' => ['index','store']]);
        $this->middleware('permission:user_rates-list', ['only' => ['show']]);
        $this->middleware('permission:user_rates-create', ['only' => ['create','store']]);
        $this->middleware('permission:user_rates-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:user_rates-delete', ['only' => ['destroy']]);
        $this->currentPage = request()->input('page', request('page'));
    }
    public function index(Request $request)
    {
        $searchQuery = trim($request->query('search'));
        $per_page = $request->input('per_page', 10);
        $sortBy = $request->input('sortBy', 'ASC');

        $query = UserRate::where(function ($query) use ($searchQuery) {
            $query->where('name', 'like', '%' . $searchQuery . '%');
        })->when($request->query('status'), function ($query, $status) {
            $query->where('status', $status);
        })->orderBy('id', $sortBy);
        if ($per_page === 'all') {
            $result = $query->get(); 
        } else {
            $result = $query->paginate((int) $per_page);
            $result->withQueryString();
        }

        $fields = ['id','name', 'star'];
        $model = 'user_rates';
        $queryParameters = $request->query();
        if ($request->ajax()) {
            return response()->json([
                'html' => view('components.crud-table', compact('result', 'fields', 'queryParameters', 'model'))->render(),
            ]);
        }
        return view('admin.user_rates.index', compact('result', 'fields', 'queryParameters', 'model'));
    }


    public function create()
    {
        $item = new UserRate() ;
        $model= 'user_rates';
        return view('admin.user_rates.create' , compact('item','model'));
    }


    public function store(UserRateRequest $request)
    {
        $data = $request->except('_token');
        $user_rate = UserRate::create($data);
        if($request->ajax()){

            return response()->json([
                'id' => $user_rate->id,
                'name' => $user_rate->name,
            ]);
        }
        return redirect()->route('user_rates.index')->with('success',trans('messages.AddSuccessfully'));
    }

    public function show(UserRate $user_rate)
    {
        abort(404);
        // $model= 'user_rates';
        // return view('admin.user_rates.show', compact('UserRate','model') );
    }

    public function edit(UserRate $user_rate)
    {
        $item = $user_rate;
        $model= 'user_rates';
        return view('admin.user_rates.edit' , compact('item','model'));
    }

    public function update(UserRateRequest $request,UserRate $user_rate)
    {
        $data = $request->except('_token');
        $user_rate->update($data);
        return redirect()->route('user_rates.index')->with('success',trans('messages.UpdateSuccessfully'));
    }

    public function destroy(UserRate $user_rate)
    {
        $user_rate->delete();      
        return redirect()->route('user_rates.index')->with('success',trans('messages.DeleteSuccessfully'));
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
    
        UserRate::whereIn('id', $ids)->delete();
        return response()->json(['success'=> trans('messages.RecordsDeleteSuccessfully')]);
    }
    public function changeStatus(UserRate $user_rate){
        $status = request('status');
        $user_rate->update(['status' =>$status]); 
        if( $status == 'show'){
            return response()->json(['success' => true, 'message' => trans('messages.ShowSuccessfully')]);

        }else{
            return response()->json(['success' => false, 'message' => trans('messages.HideSuccessfully')]);
        }  
    }
}