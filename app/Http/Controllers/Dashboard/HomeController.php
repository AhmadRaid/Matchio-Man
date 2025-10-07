<?php

namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\User;
use App\Charts\UserChart;
use App\Models\Reservation;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Contact;
use App\Models\GeneralSettings;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App;
use App\Models\ProductReview;
use App\Models\Product;
use Validator;
use App\Models\PendingVendor;
use App\Charts\CategoryChart;
use App\Charts\SalesChart;
use App\Charts\OrdersStatusChart;
use Spatie\Activitylog\Models\Activity;
use Hash;
use App\Models\VendorPackageSubscription;
    use Barryvdh\DomPDF\Facade\Pdf;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class HomeController extends Controller
{
    

    public function exportVendorSubscriptionReport($vendorId)
    {
        $vendor = User::with(['pendingVendorRequest.subscriptions' => function($q){
            $q->orderBy('start_at', 'desc');
        }])->findOrFail($vendorId);
    
        $subscriptions = $vendor->pendingVendorRequest->subscriptions;
    
        $pdf = Pdf::loadView('admin.reports.vendor-subscription', [
            'vendor' => $vendor,
            'subscriptions' => $subscriptions,
        ]);
    
        return $pdf->download('تقرير-اشتراكات-' . $vendor->name . '.pdf');
    }

    public function chooseType()
    {
        if(session()->has('type')){
            return redirect()->back();
        }
        return view('admin.choose_type');
    }

    public function chooseTypeChange()
    {
        if(request('type') == 'application')
        {
            session()->put('type','application');
        }
        else if(request('type') == 'website')
        {
            session()->put('type','website');
        }
        return redirect('admin/dashboard');
    }
    public function index(GeneralSettings $settings, Request $request)
    {       
        if (auth()->user()->account_type == 'admins') {
            $usersCount = User::where('account_type', 'users')->whereDoesntHave('pendingVendorRequest')->count();

            $adminsCount = User::where('account_type', 'admins')->count();
            $contactsCount = Contact::where('is_viewed', 'no')->count();
            $vendorsCount = PendingVendor::where('status', 'accepted')->count();
            $now = Carbon::now();
            $month = $request->input('month', $now->format('Y-m'));
            $selectedMonth = Carbon::createFromFormat('Y-m', $month);
            $startOfMonth = $selectedMonth->copy()->startOfMonth();
            $endOfMonth   = $selectedMonth->copy()->endOfMonth();
            if(auth('admin')->user()->id == 1){
                $latestReservations = Reservation::whereBetween('created_at', [$startOfMonth, $endOfMonth])
                    ->latest()
                    ->get();
            }else{
                $latestReservations = Reservation::where('assign_to',auth('admin')->user()->id)->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                    ->latest()
                    ->get();
            }
            $months = [];
            for ($i = 0; $i < 12; $i++) {
                $months[] = $now->copy()->subMonths($i)->format('Y-m');
            }

            $reservations = \DB::table('reservations')->join('pending_vendors', 'reservations.pending_vendor_id', '=', 'pending_vendors.id')->select( 'pending_vendors.club_name as club_name', 'pending_vendors.id as pending_vendor_id', \DB::raw('COUNT(reservations.id) as total'))->groupBy('pending_vendors.id', 'pending_vendors.club_name')->get();
            $topCustomers = \DB::table('reservations')
                ->join('users', 'reservations.user_id', '=', 'users.id')
                ->select('users.id', 'users.name', 'users.mobile',
                    \DB::raw('COUNT(reservations.id) as total_bookings'),
                    \DB::raw('SUM(reservations.price) as total_paid'),
                    \DB::raw('SUM(reservations.duration_hours) as duration_hours')
                )
                ->groupBy('users.id', 'users.name', 'users.mobile')
                ->orderByDesc('total_bookings')
                ->limit(10)
                ->get();


            $data = Reservation::selectRaw('pending_vendor_id, COUNT(*) as totall')
                ->groupBy('pending_vendor_id')
                ->with('pending_vendor')
                ->get();
            $labels = $data->map(fn($row) => $row->pending_vendor->club_name)->toArray();
            $values = $data->pluck('totall')->toArray();

            $chart = (new LarapexChart)->setFontFamily('inherit')->pieChart()
                ->setTitle('توزيع الحجوزات على الملاعب')
                ->setLabels($labels)
                ->setDataset($values);
            return view('admin.home', compact('adminsCount','reservations','topCustomers','chart',
                'vendorsCount', 'usersCount','latestReservations','contactsCount','months','month'
        
            ));
        }
    }

    public function loginPage(GeneralSettings $settings){
        return view('admin.login', compact('settings'));
    }
    public function signin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return redirect("admin/login")->with('error', trans('main.invalid data'));
        }
        if ($user->account_type === 'users') {
            return redirect("admin/login")->with('error', trans('main.unauthorized access'));
        }
        if ($user->status !== 'accepted') {
            return redirect("admin/login")->with('error', trans('main.unauthorized access'));
        }
        if (Auth::guard('admin')->attempt($credentials)) {
            $user->last_login= now();
            $user->save();
            Auth::guard('admin')->login($user);
            return redirect(RouteServiceProvider::ADMIN)->with('success', trans('main.signed in'));
        }

        return redirect("admin/login")->with('error', trans('main.invalid data'));
    }


    public function adminLogout()
    {
        Auth::guard('admin')->logout();
        return redirect("admin/login")->with('error',trans('main.logout success'));
    }

    function changeLang($langcode){
        App::setLocale($langcode);
        session()->put("lang_code",$langcode);
        return redirect()->back();
    }  
    public function notifications(){
        $data = Auth::guard('admin')->user()->notifications()->select('type','id','data','created_at','read_at')->orderBy('id','DESC')->paginate(30);
        auth('admin')->user()->unreadNotifications->markAsRead();
        return view('admin.notifications', compact('data'));
    }

    public function read($id){
        $data = DB::table('notifications')->where('id',$id)->update([
            'read_at' => now(),
        ]);

        return redirect()->back();
    }


    public function updateColumns(Request $request)
    {
        $singular = \Str::singular($request->model);
        $modelName = "App\\Models\\" . ucfirst($singular);
        $model = $modelName::cursor();
        foreach ($model as $value) {
            foreach ($request->order as $order) {
              if ($order['id'] == $value->id) {
                $value->update(['order' => $order['position']]);
              }
            }
        }
        return response('Update Successfully.', 200);
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string|min:6|max:20',
            'password' => 'required|string|min:6|max:20|confirmed',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }
        $user = auth('admin')->user();
        if (!$user || !Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', __('api.current password incorrect'));
        }
        $user->password = $request->password;
        $user->save();
        return redirect()->back()->with('success', __('api.change password is done'));
    }


}
