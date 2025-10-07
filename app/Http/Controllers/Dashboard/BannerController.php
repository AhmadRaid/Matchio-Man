<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Category\BannerRequest;
use App\Http\Traits\UploadImageTrait;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\LandingSettings;

class BannerController extends Controller
{
    use UploadImageTrait;

    function __construct()
    {
        $this->middleware('permission:banners-list|banners-create|banners-edit|banners-delete', ['only' => ['index','store']]);
        $this->middleware('permission:banners-list', ['only' => ['show']]);
        $this->middleware('permission:banners-create', ['only' => ['create','store']]);
        $this->middleware('permission:banners-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:banners-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request, LandingSettings $settings)
    {
        $searchQuery = trim($request->query('search'));
        $per_page = $request->input('per_page', 10);
        $sortBy = $request->input('sortBy', 'asc');
        $query = Banner::where(function($query) use($searchQuery) {
            $query->where('title_'.\App::getLocale(), 'like',  '%' . $searchQuery .'%');
        })->orderBy('id', $sortBy);
        if ($per_page === 'all') {
            $result = $query->get(); 
        } else {
            $result = $query->paginate((int) $per_page);
            $result->withQueryString();
        }
        $fields = ['id','title_'.\App::getLocale(),'status'];
        $model = 'banners';
        $queryParameters = $request->query(); // Get query parameters
        if ($request->ajax()) {
            
            return response()->json([
                'html' => view('components.crud-table', compact('result', 'fields','queryParameters', 'model'))->render(),
            ]);
        }

        return view('admin.banners.index', compact('result', 'fields', 'queryParameters','model','settings'));
    }
    public function create()
    {
        $item = new Banner() ;
        $model= 'banners';
        return view('admin.banners.create' , compact('item','model'));
    }


    public function store(BannerRequest $request)
    {
        $data = $request->except('_token','banners_image');
    
        $banner = Banner::create($data+['status' => 'show']);
        if(request()->hasFile('banners_image') && request()->file('banners_image')->isValid())
        {
            $this->convertImageToWebp(request('banners_image'),$banner,'banners_image','banners');
        }
            
        if($request->ajax()){

            return response()->json([
                'id' => $banner->id,
                'title' => $banner->title,
            ]);
        }
        return redirect()->route('banners.index')->with('success',trans('messages.AddSuccessfully'));
    }

    public function show(Banner $banner)
    {
        abort(404);
        // $model= 'banners';
        // return view('admin.banners.show', compact('banner','model') );
    }

    public function edit(Banner $banner)
    {
        $item = $banner;
        $model= 'banners';
        return view('admin.banners.edit' , compact('item','model'));
    }

    public function update(BannerRequest $request,banner $banner)
    {
        $data = $request->except('_token','banners_image');
        if(request()->hasFile('banners_image') && request()->file('banners_image')->isValid())
        {
            $banner->clearMediaCollection('banners_image');
            $this->convertImageToWebp(request('banners_image'),$banner,'banners_image','banners');
        }
        $banner->update($data);
        return redirect()->route('banners.index')->with('success',trans('messages.UpdateSuccessfully'));
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();      
        return redirect()->route('banners.index')->with('success',trans('messages.DeleteSuccessfully'));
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
    
        Banner::whereIn('id', $ids)->delete();
    
        return response()->json(['success' => trans('messages.RecordsDeleteSuccessfully')]);
    }
    public function changeStatus(Banner $banner){
        $status = request('status');
        $banner->update(['status' =>$status]); 
        if( $status == 'show'){
            return response()->json(['success' => true, 'message' => trans('messages.ShowSuccessfully')]);

        }else{
            return response()->json(['success' => false, 'message' => trans('messages.HideSuccessfully')]);
        }  
    }

}