<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Wishlist;
use App\Models\Reservation;
use App\Models\Product;
use App\Models\ProductComparison;
use Illuminate\Http\Request;
use Response;
use Session;
use Validator;
use Hash;
use Auth;
use Carbon\Carbon;
use App\Mail\AdminEmail;
use Mail;
use App\Jobs\ProcessCart;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\Site\CartController;
use App\Http\Traits\UploadImageTrait;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Notification;
use App\Mail\VerifyEmailCode;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use DB;
use App\Services\WhatsAppService;
use App\Http\Traits\EmailTrait;
use App\Services\TwilioService;
use Twilio\Rest\Client;

class UserController extends Controller {
	use UploadImageTrait;
	   use EmailTrait;
	protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }
	public function userAddress(User $user) {
        if(!$user){
            return back();
        }
        return view('site.user_address', compact('user'));
    }

    public function register(){
        $urlPrevious = url()->current();
        session()->put('url.intended', $urlPrevious);
        return view('site.auth.register');
    }
    public function login(){
        $urlPrevious = url()->current();
        session()->put('url.intended', $urlPrevious);
        return view('site.auth.login');
    }

    public function clientSignup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'mobile' => [
                'required',
                'numeric',
                'regex:/^(0?9[0-9]{7}|0?7[0-9]{7})$/',
                Rule::unique('users', 'mobile'),
            ],
            'password' => 'required|string|min:6|confirmed',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        $mobileCode = rand(1000, 9999); 
        //  $mobileCode = '1234'; 

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => $request->password,
            'account_type' => 'users',
            'mobile_code' => $mobileCode,
            'status' => 'pending',     
        ]);
        if($user){
            $email=  session()->put('register_mobile',$user->mobile);
        
        $customerPhone = '968' . ltrim($user->mobile, '0'); 
    \Log::info($customerPhone);
        // نص الرسالة
        $template = 'hello_world';
$to = '201097987069';
// $twilio = new Client(config('services.twilio.sid'), config('services.twilio.token'));

    // try {
    //     $message = $twilio->messages->create(
    //         "whatsapp:+{$to}",
    //         [
    //             "from" => config('services.twilio.phone'),
    //             "contentSid" => "HX873f2a47cef14dd4c0c4136a1aeffa75", // Template SID
    //             "contentVariables" => json_encode([
    //                 "1" => (string) $mobileCode
    //             ], JSON_FORCE_OBJECT)
    //         ]
    //     );
    //     dd($message);
    //     //  $message = $twilio->messages->create(
    //     //     "whatsapp:+{$to}",
    //     //     [
    //     //         "from" => config('services.twilio.phone'),
    //     //         "contentSid" => "HX34d11fa5771dc784cd358e1ad0f6ac05", // Template SID
    //     //         "contentVariables" => json_encode([
    //     //             "1" => 'mohamed',
    //     //             "2" => "2025-09-23",
    //     //             "3" => "17:00:00",
    //     //             "4" => 'pending'
    //     //         ], JSON_FORCE_OBJECT)
    //     //     ]
    //     // );

    //     return $message->sid;
    // } catch (\Exception $e) {
    //     \Log::error("WhatsApp template send failed: " . $e->getMessage());
    //     return false;
    // }
        // إرسال عبر WhatsApp Service
        // $this->whatsappService->sendTextMessage($customerPhone, $mobileCode , $template);

            \Log::info('Session after put: ', session()->all());

              try {
                    // Mail::to($user->email)->send(new VerifyEmailCode($user));
                } catch (\Exception $e) {
                    return response()->json([
                             'data' => 2        ]);
                }  
                
                try {
                    Mail::to($user->email)->send(new VerifyEmailCode($user, $mobileCode));
                } catch (\Exception $e) {
                    \Log::error("فشل إرسال الإيميل: " . $e->getMessage());
                   
                }
        }
        return response()->json([
            'data' => 1,
        ]);
    }
     public function clientSignin(Request $request) {
        $rules = [
            'password' => 'required|min:6|string',
            'mobile'    => 'required|numeric',
        ];
        $user = User::where('mobile', $request->mobile)->first();
        if($user->status == 'blocked'){
            return response()->json(['data' => 5]);
        }
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['data' => 2]);
        }
        if ($user->mobile_verified_at == null) {
            // $otp = '1234';
            $otp = rand(1000, 9999); 
        
            session()->put('register_mobile',$user->mobile);
            $user->update(['mobile_code' => $otp]);
            
            \Log::info($otp);
            // تقدر تستخدم خدمة SMS API
            // SMS::send($user->phone, "كود التفعيل: {$otp}");
                 try {
                    Mail::to($user->email)->send(new VerifyEmailCode($user, $otp));
                } catch (\Exception $e) {
                    \Log::error("فشل إرسال الإيميل: " . $e->getMessage());
                   
                }
            return response()->json(['data' => 4]);
        }
        auth('web')->login($user);
        return response()->json(['data' => 1]);
    }

    public function verifyMobileCode(Request $request)
    {
        $request->validate([
            'mobile' => 'required|numeric',
            'code' => 'required|digits:4',
        ]);

        $user = User::where('account_type','users')->where('mobile', $request->mobile)
                    ->where('mobile_code', $request->code)
                    ->first();
        if (!$user) {
            return response()->json(['message' => 'الكود غير صحيح'], 422);
        }

        $user->update([
            'mobile_verified_at' => now(),
            'mobile_code' => null,
            'status' => 'accepted',
        ]);
        auth('web')->login($user);

        return response()->json(['message' => 'تم التفعيل بنجاح']);
    }
    public function resendMobileCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user->email_verified_at != null){
            return response()->json(['message' => 'الحساب مفعل بالفعل.'], 400);
        }
        $code = rand(1000, 9999);
// $code = '1234';
        $user->update([
            'mobile_code' => $code,
            // 'mobile_code_expires_at' => now()->addMinutes(1),
        ]);

        try {
                // $mobile=  session()->put('register_mobile',$user->mobile);
            Mail::to($user->email)->send(new VerifyEmailCode($user,$code));
        } catch (\Exception $e) {
            return response()->json(['message' => 'فشل إرسال الكود.'], 500);
        }

        return response()->json(['message' => 'تم إرسال كود التفعيل من جديد إلى بريدك الإلكتروني.']);
    }
   
    public function sendResetOtp(Request $request) {
        $request->validate(['email' => 'required|email|exists:users,email']);
    
        $otp = rand(1000, 9999); 
        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            ['otp' => $otp, 'created_at' => now()]
        );
         try {
             $user = User::where('email',$request->email)->first();
             
                     session(['email_reset' => $user->email]);

                    Mail::to($user->email)->send(new VerifyEmailCode($user, $otp));
                } catch (\Exception $e) {
                    \Log::error("فشل إرسال الإيميل: " . $e->getMessage());
                   
                }
        // Send via SMS (fake or real)
        // send_sms($request->mobile, "Your reset code is: $otp");
    
return response()->json(['data' => 1]);
}
    public function showVerifyOtpForm() {
        return view('site.auth.verify-forgot-otp');
    }
    public function verifyOtp(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:4',
        ]);
        $record = DB::table('password_resets')->where('email', $request->email)->first();
        if (!$record || $record->otp != $request->otp) {
            return back()->withErrors(['otp' => 'الكود غير صحيح']);
        }
        session(['email_reset' => $request->email]);
        return redirect()->route('password.reset.form');
    }
    public function showResetForm() {
        // if (!session()->has('email_reset')) {
        //     return redirect()->route('login');
        // }
        // dd(session()->has('email_reset'));
        return view('site.auth.reset-password');
    }
    public function resetPassword(Request $request) {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);
    
        $email = session('email_reset');
        $user = \App\Models\User::where('email', $email)->first();
    
        if ($user) {
            $user->password = $request->password;
            $user->save();
            session()->forget('email_reset');
            DB::table('password_resets')->where('email', $email)->delete();
    
            return response()->json(['data' => 1]);
        }
    
        return back()->withErrors(['mobile' => 'رقم الهاتف غير موجود']);
    }


    public function reset(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    public function profile() {
		$user = auth('web')->user();
		return view('site.user.profile', compact('user'));
	}
	public function update_profile(Request $request)
    {
        $data = User::where('id', Auth::guard('web')->user()->id)->first();

        $rules = [
            'name'   => 'required|string|min:2|max:45',
            'email'  => 'required|email|unique:users,email,' . $data->id,
            'mobile' => [
                'required',
                'numeric',
                'regex:/^(0?(7|9)[0-9]{7})$/',
                Rule::unique('users', 'mobile')->ignore($data->id),
            ],
        ];

        // تنظيف الرقم
        $mobile = preg_replace('/\s+/', '', $request->mobile);
        $mobile = ltrim($mobile, '0');

        $validator = Validator::make(
            $request->except('_token', 'mobile') + ['mobile' => $mobile],
            $rules
        );

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(),
            ]);
        } else {
            $name = $request->name;

            $data->update(
                $request->except('_token', 'first_name', 'photo_profile', 'last_name', 'mobile') 
                + ['mobile' => $mobile, 'name' => $name]
            );

            if ($data) {
                return response()->json($data);
            } else {
                return 2;
            }
        }
    }
    public function update_photo(Request $request)
    {
        $data = User::where('id',Auth::guard('web')->user()->id)->first();
          $rules = [
            'photo_profile' => 'required|image',
        ];
       if(request()->hasFile('photo_profile') && request()->file('photo_profile')->isValid())
        {
            $data->clearMediaCollection('photo_profile');
            $this->convertImageToWebp(request('photo_profile'),$data,'photo_profile','users');
        }       
         if($data){
            return back()->with('success',trans('messages.UpdateSuccessfully'));;
        }else{
            return back()->with('error',trans('messages.error'));;
            }
        
    }
    public function changePassword(){
        $user = auth('web')->user();
        return view('site.user.change-password', compact('user'));
    }
    public function notifications(){
        $user = auth('web')->user();
        auth('web')->user()->unreadNotifications->markAsRead();
        return view('site.user.notifications', compact('user'));
    }
    public function update_password_profile(Request $request)
    {
        $data = null;

        // Check if it's a password reset via mobile or email
        if (session()->has('forget_mobile')) {
            $identifier = session()->get('forget_mobile');
            $data = User::where('account_type', 'users')
                ->whereNotNull('mobile_verified_at')
                ->where('mobile', $identifier)
                ->first();
        } elseif (session()->has('forget_email')) {
            $identifier = session()->get('forget_email');
            $data = User::where('account_type', 'users')
                ->whereNotNull('mobile_verified_at')
                ->where('email', $identifier)
                ->first();
        } else {
            // If not resetting password, fetch the authenticated user
            $data = Auth::guard('web')->user();
        }

        // If user not found, return an error
        if (!$data) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(),
            ]);
        
        }

        // Define validation rules
        $rules = [
            'password' => 'required|string|min:6|confirmed',
        ];
        if (auth('web')->check() && (!$request->has('forget_mobile') && !$request->has('forget_email'))) {
            $rules['current_password'] = 'required|string|min:6';
        }

        // Validate request
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(),
            ]);
        
        }

        // For authenticated users, verify current password
        if (auth('web')->check() && (!$request->has('forget_mobile') && !$request->has('forget_email'))) {
            if (!Hash::check($request->current_password, $data->password)) {
                // return response()->json([
                //     'success' => false,
                //     'message' => 'Current password is incorrect.'
                // ]);
                    return response()->json(['data' => 3, 'message' => 'Current password is incorrect.']);
     
            }
        }

        // Update password
        $data->update([
            'password' => $request->password,
        ]);

        // Handle session and authentication after successful password update
        if (session()->has('forget_mobile') || session()->has('forget_email')) {
            Auth::guard('web')->login($data);
            session()->forget(['forget_mobile', 'forget_email']);
        }

         return response()->json(['data' => 1, 'message' => 'Password updated successfully.']);

    }
    public function favorites()
    {
        $user = auth('web')->user();
        $favorites = auth('web')->user()->favorites()->with('pending_vendor')->get();
        return view('site.user.favorites', compact('favorites','user'));
    }
    public function remove(Request $request)
    {
        $fav = Wishlist::where('pending_vendor_id', $request->id)->where('user_id', auth('web')->id())->first();
        if ($fav) {
            $fav->delete();
            return response()->json(['status' => true]);
        }
        return response()->json(['status' => false], 404);
    }

    public function changeStatus(Request $request, Cart $order)
    {
        $cart =$order->update(['status' => $request->status]);
        $admins = User::whereIn('account_type',['admins'])->get();
        foreach ($admins as $key => $value) {   
                    if($value->hasPermissionTo('order-list')){
                        Notification::send($value,new \App\Notifications\NotifyOrderCanceledNotification($order));
                    }
                }
        return back()->with('success',trans('messages.OrderCanceledSuccessfully'));
    }
     public function ulogout() {
        if(Auth::check()){
            auth('web')->logout();
            session()->flush();
        }
        return redirect()->route('home');
    }
    public function addwish($id)
    {
        $user = Auth::guard('web')->user();
        $data[0] = 0;
        $count_click = Wishlist::with('user','pending_vendor')->where('user_id',$user->id)->where('pending_vendor_id',$id)->get()->count();
        if($count_click > 0)
        {
            Wishlist::with('user','pending_vendor')->where('user_id',$user->id)->where('pending_vendor_id',$id)->delete();
            return response()->json($data);
        }
        $wish = new Wishlist();
        $wish->user_id = $user->id;
        $wish->pending_vendor_id = $id;
        $wish->save();
        $data[0] = 1;
        return response()->json($data);
    }  
    // public function myOrders(){
    //     $user = auth('web')->user();
    //     $orders = Reservation::query();
    //     if(request('status') == 'upcoming'){
    //         $orders = $orders->where('status','pending')->whereDate('date_selected', '>=', now()->toDateString());
    //     }
    //     elseif(request('status') == 'past'){
    //         $orders = $orders->whereDate('date_selected', '<', now()->toDateString());
    //     }
    //     elseif(request('status') == 'cancelled'){
    //         $orders = $orders->where('status', 'cancelled'); 
    //     }
    //     $orders = $orders->where('user_id', $user->id)
    //             ->orderByDesc('created_at')
    //             ->get();
    //     return view('site.user.my-orders', compact('user','orders'));
    // }
    public function myOrders()
    {
        $user = auth('web')->user();
        $orders = Reservation::query();
        $now = Carbon::now();
        if (request('status') == 'upcoming') {
            $orders = $orders
                ->where('status', 'pending')
                ->where(
                    DB::raw("STR_TO_DATE(CONCAT(date_selected, ' ', start_time), '%Y-%m-%d %H:%i:%s')"),
                    '>=',
                    $now
                );
        } elseif (request('status') == 'past') {
            $orders = $orders->where(
                DB::raw("STR_TO_DATE(CONCAT(date_selected, ' ', start_time), '%Y-%m-%d %H:%i:%s')"),
                '<',
                $now
            );
        } elseif (request('status') == 'cancelled') {
            $orders = $orders->where('status', 'cancelled');
        }
    
        $orders = $orders->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();
    
        return view('site.user.my-orders', compact('user', 'orders'));
    }
    public function sendEditOrder(Reservation $order){
        $user = auth('web')->user();
        $order->change_time = 'yes';
        $order->save();
        $admins = User::whereIn('account_type',['admins'])->get();
                foreach ($admins as $key => $value) {   
                    if($value->hasPermissionTo('reservations-list')){
                        Notification::send($value,new \App\Notifications\NotifyChangeReservationNotification($order));
                        
                        $link = url('admin/reservations/'.$order->id);

                        $this->sendEmail(
                            $value->email,
                            "تنبيه: تغيير حجز",
                            "emails.reservation_changed",
                            [
                                'subject' => "تغيير في الحجز",
                                'name' => "الإدارة",
                                'messageContent' => "قام العميل {$order->user->name} بطلب تغيير ميعاد حجز في ملعب {$order->pending_vendor->club_name} <a href='{$link}'>اضغط هنا للدخول علي صفحة الحجز</a>."
                            ]
                        );
                    }
                }
        return back()->with('success',trans('messages.reservation edit sent'));
    }
    
    public function sendCancelOrder(Reservation $order){
        $user = auth('web')->user();
        $admins = User::whereIn('account_type',['admins'])->get();
                foreach ($admins as $key => $value) {   
                    if($value->hasPermissionTo('reservations-list')){
                        Notification::send($value,new \App\Notifications\NotifyCancelReservationNotification($order));
                        
                        $link = url('admin/reservations/'.$order->id);

                        $this->sendEmail(
                            $value->email,
                            "تنبيه: تغيير حجز",
                            "emails.reservation_changed",
                            [
                                'subject' => "تغيير في الحجز",
                                'name' => "الإدارة",
                                'messageContent' => "قام العميل {$order->user->name} بطلب تغيير ميعاد حجز في ملعب {$order->pending_vendor->club_name} <a href='{$link}'>اضغط هنا للدخول علي صفحة الحجز</a>."
                            ]
                        );
                    }
                }
        return back()->with('success',trans('messages.reservation cancel sent'));
    }
    public function trackOrders(Request $request, $id)
    {
        $user = auth('web')->user();
        $order = Order::with(['carts.product'])
            ->where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();
        return view('site.user.track', compact('order','user'));
    }

}