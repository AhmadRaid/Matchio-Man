<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\About\StoreAboutRequest;
use App\Http\Traits\UploadImageTrait;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    use UploadImageTrait;

    function __construct()
    {
        $this->middleware('permission:settings-list', ['only' => ['index','store','create','show','edit','update','destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = $request->input('per_page', 10);
        $sortBy = $request->input('sortBy', 'asc');
        $query = About::when($request->query('search'), function($query, $search) {
                $query->where('title_'.\App::getLocale(), 'LIKE', '%' . $search . '%');
            })->when($request->query('status'), function($query, $status) {
                $query->where('status', $status);
            })->orderBy('id', $sortBy);
        if ($per_page === 'all') {
            $result = $query->get(); 
        } else {
            $result = $query->paginate((int) $per_page);
            $result->withQueryString();
        }
        $fields = ['id','title_'.\App::getLocale(),'status'];
        $model = 'abouts';
        $queryParameters = $request->query(); // Get query parameters
        if ($request->ajax()) {

            return response()->json([
                'html' => view('components.crud-table', compact('result', 'fields','queryParameters', 'model'))->render(),
            ]);
        }

        return view('admin.abouts.index', compact('result', 'fields','queryParameters', 'model'));
    }
    public function create()
    {
        $about = new About() ;
                $model= 'abouts';
        $item = $about;

        return view('admin.abouts.create' , compact('about','model','item'));
    }
    public function store(StoreAboutRequest $request)
    {
        $data = $request->except('_token','abouts_image');
        $about = About::create($data);

        if(request()->hasFile('abouts_image') && request()->file('abouts_image')->isValid())
        {
            $this->convertImageToWebp(request('abouts_image'),$about,'abouts_image','abouts');
        }
        return redirect()->route('abouts.index')->with('success',trans('messages.AddSuccessfully'));

    }
    public function show(About $about)
    {
        $item = $about;
        $model= 'abouts';
        return view('admin.abouts.show' , compact('item','model'));
    }
    public function edit(About $about)
    {
        $item = $about;
        $model= 'abouts';
        return view('admin.abouts.edit' , compact('item','model'));
    }
    public function update(StoreAboutRequest $request,About $about)
    {
        $data = $request->except('_token','abouts_image');
        if(request()->hasFile('abouts_image') && request()->file('abouts_image')->isValid())
        {
            $about->clearMediaCollection('abouts_image');
            $this->convertImageToWebp(request('abouts_image'),$about,'abouts_image','abouts');
        }
        $about->update($data);
        return redirect()->route('abouts.index')->with('success',trans('messages.UpdateSuccessfully'));
    }

    public function destroy(About $about)
    {
        $about -> delete();
        return redirect()->route('abouts.index')->with('success',trans('messages.DeleteSuccessfully'));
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
    
        About::whereIn('id', $ids)->delete();
    
        return response()->json(['success' => trans('messages.RecordsDeleteSuccessfully')]);
    }

    public function changeStatus(About $about){
        $status = request('status');
        $about->update(['status' =>$status]); 
        if( $status == 'show'){
            return response()->json(['success' => true, 'message' => trans('messages.ShowSuccessfully')]);

        }else{
            return response()->json(['success' => false, 'message' => trans('messages.HideSuccessfully')]);
        }  
    }
}
