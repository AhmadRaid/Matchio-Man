<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\Banner;
use App\Models\Page;
use App\Models\Contact;
use App\Models\About;
use App\Models\Blog;
use App\Models\PendingVendor;
use App\Models\UserRate;

use Illuminate\Http\Request;
use Response;
use Validator;
use DB;
use App\Http\Traits\UploadImageTrait;
use Notification;
use Illuminate\Support\Facades\Cache;
use App\Models\Product;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Storage;

class HomeController extends Controller {
    use UploadImageTrait;
    

    public function upload(Request $request)
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads/summernote', 'public');
            return response()->json(['url' => asset('storage/' . $path)]);
        }

        return response()->json(['error' => 'No image uploaded'], 400);
    }

    public function autocomplete(Request $request)
    {
        $term = $request->get('term');
        $categoryId = $request->get('category_id');

        $query = Product::query();

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $query->where(function ($q) use ($term) {
            $q->where('name_ar', 'like', '%' . $term . '%')
              ->orWhere('name_en', 'like', '%' . $term . '%');
        });

        $products = $query->limit(10)->where('status','show')->get();

        $results = [];

        foreach ($products as $product) {
            $results[] = [
                'id' => $product->id,
                'label' => $product->name_ar,
                'value' => $product->name_ar,
                'image' => $product->getFirstMediaUrl('products_image', 'thumb') ?: asset('default.png'),
                'link' => route('product-single', Str::slug($product->name)),
            ];
        }

        return response()->json($results);
    }
    
    public function home(){
        $urlPrevious = url()->current();
        session()->put('url.intended', $urlPrevious);
        $products = PendingVendor::where('in_home', 'yes')->where('status', 'accepted')->where('visible','show')->get();
        $home_blogs = Blog::where('status','show')->where('in_home','yes')->take(3)->get();
        $user_rates = UserRate::where('status','show')->take(30)->get();
        $resershed_products = PendingVendor::where('most_searched', 'yes')->where('status', 'accepted')->where('visible','show')->get();
        return view('site.home',compact('resershed_products','products','home_blogs','user_rates'));
    }

	public function pages($link){
        $urlPrevious = url()->current();
        session()->put('url.intended', $urlPrevious);
        $page = Page::where('link', $link)->where('status','show')->first();
        if(!$page){
            return abort(404);
        }
		return view('site.helper-pages',compact('page'));
	}
    public function aboutus(){
        $urlPrevious = url()->current();
        session()->put('url.intended', $urlPrevious);
        return view('site.about-us');
    }
    public function contactus(){
        $urlPrevious = url()->current();
        session()->put('url.intended', $urlPrevious);
        return view('site.contact-us');
    }
    public function storeContact(Request $request)
    {
        $rules = [
            'email' => 'required|email:rfc,dns',
            'name' => 'required|string|min:2|max:200',
            'type' => 'required|string',
            'message' => 'required|string|min:3|max:1000',
            // 'recaptcha_token' => 'required',
        ];

        // reCAPTCHA token from the form
        $recaptchaToken = $request->recaptcha_token;

        // Verify reCAPTCHA token with Google API
        // $response = verifyRecaptcha($recaptchaToken);
        // // Check if reCAPTCHA verification passed
        // if (!$response['success']) {
        //     $errorCodes = isset($response['error-codes']) ? implode(', ', $response['error-codes']) : 'No error codes';
        //     return back()->withErrors(['recaptcha' => 'reCAPTCHA verification failed. Error: ' . $errorCodes]);
        // }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()->all(),
            ]);
        } else {
            $data = $request->except("_token", "_method");
            $userStore = Contact::create($data);
            if ($userStore) {
                $admins = User::where('account_type','admins')->get();
                foreach ($admins as $key => $value) {
                    Notification::send($value, new \App\Notifications\NotifyContactUsNotification($userStore));
                }
                return 1;
            }
            return 2;
        }
    }
    public function storeSubscriber(Request $request){
        $rules = [
            'email' => 'required|email|unique:subscribers,email',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array(
                'errors' => $validator->errors()->all(),
            ));
        } else {
            $data = $request->except("_token", "_method");
            $user_store = Subscriber::create($data);
            if($user_store){
                $admins = User::where('account_type','admins')->get();

                foreach ($admins as $key => $value) {   
                    if($value->hasPermissionTo('subscribers-list')){
                        Notification::send($value,new \App\Notifications\NotifySubscriberNotification($user_store));
                    }
                }
                return 1;
            }
            return 2;
        }
    }

    public function blogs(Request $request) {
        $urlPrevious = url()->current();
        session()->put('url.intended', $urlPrevious);
        $query = $request->input('search');
        $blogs = Blog::where('status', 'show')
                ->where(function($q) use ($query) {
                    $q->where('name_'.app()->getLocale(), 'LIKE', "%{$query}%")
                      ->orWhere('description_'.app()->getLocale(), 'LIKE', "%{$query}%")
                      ->orWhere('content_'.app()->getLocale(), 'LIKE', "%{$query}%");
                })
                ->latest()
                ->paginate(10)
                ->appends(['search' => $query]);
        return view('site.blogs', compact('blogs'));
    }
    public function blogsingle($slug)
    {
        $blog = Blog::all()->first(function ($blog) use ($slug) {
            return slug($blog->name_en) === $slug;
        });
        if (!$blog || $blog->status !== 'show') {
            abort(404);
        }
        $blog->increment('views');
        $similars = Blog::where('id', '!=', $blog->id)
                           ->where('status', 'show')
                           ->take(10)
                           ->get();

        return view('site.blog-single', compact('blog', 'similars'));
    }
}