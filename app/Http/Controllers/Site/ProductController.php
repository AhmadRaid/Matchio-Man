<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\ProductReview;
use App\Models\PendingVendor;
use Illuminate\Http\Request;
use Response;
use Session;
use Validator;
use DB;
use Illuminate\Contracts\Encryption\DecryptException;
use Crypt;
use Illuminate\Support\Facades\Cache;
	use Illuminate\Support\Str;

class ProductController extends Controller {

	public function compare(){
		return view('site.compare');
	}
	public function deleteCompare(Request $request)
    {
    	$compare = Session::get('product_compare');  
    	$key =array_search($request->product_id, $compare);
    	if($key !== false){
            unset($compare[$key]);  //remove item from array
            Session::put('product_compare', $compare); // Set the array again
            return 1;
        }else{
            return 2;
        }
    }

	public function offers(){
		$products = PendingVendor::whereHas('product_coupons',function($w){
                $w->whereHas('coupon',function($q){
                    $q->where('type','percentage');
                });
            })->get();
		return view('site.offers', compact('products'));
	}
	public function products(Request $request) {
		$urlPrevious = url()->current();
      	session()->put('url.intended', $urlPrevious);
      	$products = PendingVendor::query();
		if(!empty($_GET['type'])){
			$checkedId=explode(',',$_GET['type']);
			if($_GET['type'] == 'new_arrival'){
				$products= $products->where('new_arrival', 'yes');
			}elseif($_GET['type'] == 'most_bought'){
				$products= $products->where('most_bought', 'yes');
			}elseif($_GET['type'] == 'today_offer'){
				$products= $products->where('today_offer', 'yes');
			} elseif($_GET['type'] == 'we_choose_for_u'){
				$products= $products->where('we_choose_for_u', 'yes');
			}elseif($_GET['type'] == 'most_reviewed'){
				$products= $products->where('most_reviewed', 'yes');
			}  
		}
		if(!empty($_GET['sport_type'])){
			$checkedId=explode(',',$_GET['sport_type']);
			$products= $products->whereIn('sport_type', $checkedId);
		}
		if(!empty($_GET['location_id'])){
			$checkedId=explode(',',$_GET['location_id']);
			$products= $products->whereIn('location_id', $checkedId);
		}
		
		if(!empty($_GET['search'])){
			$search = $_GET['search'];
			$products = $products->where('club_name','LIKE',"%{$search}%");
		}
		
        $products = $products->has('halls')->has('working_hours')->where('status','accepted')->where('visible','show')->latest()->with(['halls.maxDiscount'])->paginate(12);
		return view('site.products', compact('products'));
	}

	public function product_filter(Request $request)
	{
		$data= $request->all();

		//end cat
		//type_filter
		$type_url='';
		if(!empty($data['sport_type'])){
			foreach ($data['sport_type'] as $type) {
				if(empty($type_url)){
					$type_url.= '&sport_type='.$type;
				}
				else{
					$type_url.= ','.$type;
				}
			}
		}
		//end type
	$location_url='';
		if(!empty($data['location_id'])){
			foreach ($data['location_id'] as $location) {
				if(empty($location_url)){
					$location_url.= '&location_id='.$location;
				}
				else{
					$location_url.= ','.$location;
				}
			}
		}
		//end car_model_year

		$search_url='';
		if(!empty($data['search'])){
			$search_url .='&search='.$data['search'];
		}
		//end
		
		return redirect()->route('clubs',$type_url.$location_url.$search_url);
	}
	public function productsingle($slug,$type)
	{
	    $product = \App\Models\PendingVendor::all()->first(function ($product) use ($slug) {
	        return Str::slug($product->club_name) === $slug;
	    });
        $type = $type;         
	    $court= $product->halls()?->where('sport_type', $type)->first()->id;
	    if (!$product || $product->status !== 'accepted') {
	        abort(404);
	    }
	    // $product->increment('views');
	    $cart = null;

	    $similars = PendingVendor::where('id', '!=', $product->id)
	                       ->where('status', 'accepted')
	                       ->take(10)
	                       ->get();

	    return view('site.product-single', compact('product', 'similars', 'cart','type','court'));
	}

}