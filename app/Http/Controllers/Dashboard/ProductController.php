<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Category\ProductRequest; 
use App\Http\Traits\UploadImageTrait;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Models\CarModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use DB;
use Notification;        
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Http\Traits\StoresProduct;

class ProductController extends Controller
{
    use UploadImageTrait;
    use StoresProduct;
    public $currentPage;
    function __construct()
    {
        $this->middleware('permission:products-list|products-create|products-edit|products-delete', ['only' => ['index','store']]);
        $this->middleware('permission:products-list', ['only' => ['show']]);
        $this->middleware('permission:products-create', ['only' => ['create','store']]);
        $this->middleware('permission:products-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:products-delete', ['only' => ['destroy']]);
        $this->currentPage = request()->input('page', request('page'));
    }
    public function get_car_models_by_car_brand_id(Request $request){
        $brand_id = $request->post('brand_id');
        $car_models = CarModel::where('brand_id',$brand_id)->orderBy('id','desc')->get();
        $html="";
        // $html="<option hidden=''>".__('main.choose car_model')."</option>";
        foreach($car_models as $car_model){
            $html.='<option value="'.$car_model->id.'">'.$car_model->model_name.'</option>';
        }
        echo $html;
    }

    public function get_car_categorys_by_car_model_id(Request $request){
        $model_id = $request->post('model_id');
        $car_categorys = CarModel::where('parent_id',$model_id)->orderBy('id','desc')->get();
        $html="";
        // $html="<option hidden=''>".__('main.choose car_category')."</option>";
        foreach($car_categorys as $car_category){
            $html.='<option value="'.$car_category->id.'">'.$car_category->model_name.'</option>';
        }
        echo $html;
    }
    public function index(Request $request)
    {
        $searchQuery = trim($request->query('search'));
        $per_page = $request->input('per_page', 10);
        $sortBy = $request->input('sortBy', 'ASC');
        $query = Product::with('admin')->where(function ($query) use ($searchQuery) {
            $query->where('name_'.app()->getLocale(), 'like', '%' . $searchQuery . '%')->orWhere('description_'.app()->getLocale(), 'like', '%' . $searchQuery . '%');
        })->when($request->query('added_by'), function($query, $added_by) {
            $query->where('added_by', $added_by );
        })->when($request->query('status'), function($query, $status) {
                $query->where('status', $status);
        })->when($request->query('type'), function($query, $type) {
                $query->where('type', $type);
            })->when($request->query('is_in_home'), function($query, $is_in_home) {
                $query->where('is_in_home', $is_in_home);
            })->orderBy('id', $sortBy);
        if ($per_page === 'all') {
            $result = $query->get(); 
        } else {
            $result = $query->paginate((int) $per_page);
            $result->withQueryString();
        }
        $fields = ['id','admin','name','type','price', 'property_status','created_at'];
        $model = 'products';
        $queryParameters = $request->query(); // Get query parameters
        if ($request->ajax()) {
            
            return response()->json([
                'html' => view('components.crud-table', compact('result', 'fields','queryParameters', 'model'))->render(),
            ]);
        }

        return view('admin.products.index', compact('result', 'fields', 'queryParameters','model'));
    }


    public function create()
    {
        $product = new Product() ;
        return view('admin.products.create' , compact('product'));
    }


    // public function store(ProductRequest $request)
    // {
    //     $data = $request->except('_token','products_image','document','page');
    //     $product = Product::create($data+['status' => 'shared_onsite']);
    //     if(request()->hasFile('products_image') && request()->file('products_image')->isValid())
    //     {
    //         $this->convertImageToWebp(request('products_image'),$product,'products_image','products');
    //     }
    //     if($request->document){
    //         foreach ($request->document as $file) {
    //             $product->addMedia( $file)->toMediaCollection('document','products_images');
    //         }
    //     }
    //     return redirect()->back()->with('success',trans('messages.AddSuccessfully'));
    // }
    public function store(ProductRequest $request)
    {
        $this->storeProductLogic($request);
        return redirect()->back()->with('success', trans('messages.AddSuccessfully'));
    }


    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }


    public function edit(Product $product)
    {
        $document = DB::table('media')->where('model_type','App\Models\Product')->where('collection_name','document')->where('model_id', $product->id)->get();
        return view('admin.products.edit' , compact('product','document'));
    }

    public function update(ProductRequest $request,Product $product)
    {
        $this->updateProductLogic($product,$request);
        return redirect()->back()->with('success',trans('messages.UpdateSuccessfully'));
    }

    public function destroy(Product $product)
    {
        $product->clearMediaCollection('products_image');
        $product->clearMediaCollection('document');
        $product->delete();      
        return redirect()->route('products.index',['page'=> $this->currentPage])->with('success',trans('messages.DeleteSuccessfully'));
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
    
        product::whereIn('id', $ids)->delete();
    
        return response()->json(['success' => trans('messages.RecordsDeleteSuccessfully')]);
    }
    public function toggleStatus(Product $product){
        $status = (request('status') == 'on')? 'show' :'hide';
        $product->update(['status' =>$status]);      
        return redirect()->route('products.index',['page'=> $this->currentPage])->with('success',trans('messages.UpdateSuccessfully'));

    }

    public function productReviews()
    {
        $product_reviews = ProductReview::paginate(30);
        return view('admin.products.reviews', compact('product_reviews') );
    }

    public function productReviewDelete(ProductReview $product)
    {
        $product->delete();      
        return redirect()->route('products.index',['page'=> $this->currentPage])->with('success',trans('messages.DeleteSuccessfully'));
    }
    public function productReviewsdeleteAll(Request $request)
    {
        $ids = $request->ids;
        $products = ProductReview::whereIn('id',explode(",",$ids))->delete();
        return response()->json(['success'=> trans('messages.RecordsDeleteSuccessfully')]);
    }

    public function productReviewstoggleStatus(ProductReview $product){
        $status = (request('status') == 'on')? 'show' :'hide';
        $product->update(['status' =>$status]);      
        return redirect()->route('products.index',['page'=> $this->currentPage])->with('success',trans('messages.UpdateSuccessfully'));

    }
public function storeMedia(Request $request)
{
    $path = storage_path('tmp/uploads');

    if (!file_exists($path)) {
        mkdir($path, 0777, true);
    }

    $file = $request->file('file');

    $name = uniqid() . '_' . trim($file->getClientOriginalName());

    $file->move($path, $name);

    return response()->json([
        'name'          => $name,
        'original_name' => $file->getClientOriginalName(),
    ]);
}


    public function fetchSubcategory(Request $request)
    {
        if($request->ajax()){
            $product = Product::where('id',$request->product_id)->first();
            $category = Category::where('parent_id',$request->category_id)->get();
            $data = view('admin.products.ajax-subcategory-select',compact('category','product'))->render();
            return response()->json(['options'=>$data,'product' => $product,'category' => $category]);
        }
    }

    public function changeStatus(Product $product){
        $status = request('status');
        $product->update(['status' =>$status]); 
        return response()->json(['success' => true, 'message' => trans('messages.UpdateSuccessfully')]);
    }

     public function productWishlists()
    {
        $product_wishlists = Wishlist::paginate(30);
        return view('admin.products.wishlists', compact('product_wishlists') );
    }

    public function productWishlistDelete(Wishlist $product)
    {
        $product->delete();      
        return redirect()->route('products.index',['page'=> $this->currentPage])->with('success',trans('messages.DeleteSuccessfully'));
    }
    public function productWishlistsdeleteAll(Request $request)
    {
        $ids = $request->ids;
        $products = Wishlist::whereIn('id',explode(",",$ids))->delete();
        return response()->json(['success'=> trans('messages.RecordsDeleteSuccessfully')]);
    }

    public function restore($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return redirect()->route('products.index')->with('success',trans('messages.UpdateSuccessfully'));
    }
    public function cloneProduct($productId,Request $request)
    {
        $product = Product::find($productId);
        if (!$product) {
            return redirect()->route('products.index')->with('error',trans('messages.Product not found'));
        }
        $newProduct = $product->replicate();
        $newProduct->name_ar = $product->name_ar . ' (Copy)';
        $newProduct->save(); 
        if ($product->hasMedia('products_image')) {
            $media = $product->getFirstMedia('products_image'); // Get the single image
            $newProduct->addMedia($media->getPath())
                ->preservingOriginal()
                ->toMediaCollection('products_image','products');
        }
    
        return redirect()->route('products.index')->with('success',trans('messages.CloneAddedSuccessfully'));
    }

    public function deleteImage(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'file_name' => 'required|string'
        ]);

        $product = Product::find($request->product_id);
        $media = $product->getMedia('document')->where('file_name', $request->file_name)->first();

        if ($media) {
            $media->delete();
            return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
        }

        return response()->json(['success' => false, 'message' => 'Image not found.']);
    }

}