<?php

namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\GeneralSettings;
use App\Models\Category;
use App\Models\Reservation;
use App;
use App\Models\User;
use App\Models\Brand;
use Carbon\Carbon;
use App\Models\Product;
use App\Models\Store;
use App\Models\PendingVendor;
use App\Charts\UserChart;
use App\Exports\ExportPackages;
use App\Exports\ExportTickets;
use App\Exports\ExportValetTrackers;
use Maatwebsite\Excel\Facades\Excel;
use DB;
class ReportController extends Controller
{
    public function __construct() 
    {
        $this->middleware('permission:reports-list', ['only' => ['index','getUsers','getBooks','getSales','getValetTrackers']]);
    }

    public function index(GeneralSettings $setting, Request $request)
    {
        if (!in_array(request('type'), ['sales', 'brands', 'vendors','products','users'])) {
            return redirect(url('admin/reports?type=sales'));
        }
        return view('admin.reports.index',compact('setting'));
    }
    
    public function exportTicketExcelFile() 
    {
        return Excel::download(new ExportTickets, 'tickets-'.now().'.xlsx');
    } 
    
    public function exportPackageExcelFile() 
    {
        return Excel::download(new ExportPackages, 'user_packages-'.now().'.xlsx');
    } 
    
    public function getSales(GeneralSettings $setting, Request $request,$period)
    {
        $sales = 0;
        switch ($period) {
            case 'daily':
                $sales = Reservation::getDailySales();
                break;
            case 'yesterday':
                $sales = Reservation::getYesterdaySales();
                break;
            case 'weekly':
                $sales = Reservation::getWeeklySales();
                break;
            case 'last_week':
                $sales = Reservation::getLastWeekSales();
                break;
            case 'monthly':
                $sales = Reservation::getMonthlySales();
                break;
            case 'last_month':
                $sales = Reservation::getLastMonthSales();
                break;
            case 'yearly':
                $sales = Reservation::getYearlySales();
                break;
            case 'last_year':
                $sales = Reservation::getLastYearSales();
                break;
            case 'between_dates':
                $request->validate([
                    'start_date' => 'required|date|before_or_equal:end_date',
                    'end_date' => 'required|date|after_or_equal:start_date',
                ]);
                $startDate = $request->input('start_date');
                $endDate = $request->input('end_date');

                $sales = Reservation::getSalesBetweenDates($startDate, $endDate);
                break;
            default:
                return response()->json([
                    'error' => 'Invalid period selected.',
                ], 400);
        }
        if ($request->ajax()) {
            // $total_sales = $sales;
            return view('admin.reports.sales_data', compact('period','sales'))->render();
        }
        
    }
    public function getVendors(GeneralSettings $setting, Request $request,$period)
    {
        $type = $request->type;
        $sales = 0;
        switch ($period) {
            case 'daily':
                $sales = PendingVendor::getDailySales();
                break;
            case 'yesterday':
                $sales = PendingVendor::getYesterdaySales();
                break;
            case 'weekly':
                $sales = PendingVendor::getWeeklySales();
                break;
            case 'last_week':
                $sales = PendingVendor::getLastWeekSales();
                break;
            case 'monthly':
                $sales = PendingVendor::getMonthlySales();
                break;
            case 'last_month':
                $sales = PendingVendor::getLastMonthSales();
                break;
            case 'yearly':
                $sales = PendingVendor::getYearlySales();
                break;
            case 'last_year':
                $sales = PendingVendor::getLastYearSales();
                break;
            case 'between_dates':
                $request->validate([
                    'start_date' => 'required|date|before_or_equal:end_date',
                    'end_date' => 'required|date|after_or_equal:start_date',
                ]);
                $startDate = $request->input('start_date');
                $endDate = $request->input('end_date');
                $sales = PendingVendor::getSalesBetweenDates($startDate, $endDate);
                break;
            default:
                return response()->json([
                    'error' => 'Invalid period selected.',
                ], 400);
        }
        if ($request->ajax()) {
            // $total_sales = $sales;
            return view('admin.reports.vendors_data', compact('period','sales','type'))->render();
        }
        
    }

    public function getBrands(GeneralSettings $setting, Request $request,$period)
    {
        $type = $request->type;
        $sales = 0;
        switch ($period) {
            case 'daily':
                $sales = Brand::getDailySales();
                break;
            case 'yesterday':
                $sales = Brand::getYesterdaySales();
                break;
            case 'weekly':
                $sales = Brand::getWeeklySales();
                break;
            case 'last_week':
                $sales = Brand::getLastWeekSales();
                break;
            case 'monthly':
                $sales = Brand::getMonthlySales();
                break;
            case 'last_month':
                $sales = Brand::getLastMonthSales();
                break;
            case 'yearly':
                $sales = Brand::getYearlySales();
                break;
            case 'last_year':
                $sales = Brand::getLastYearSales();
                break;
            case 'between_dates':
                $request->validate([
                    'start_date' => 'required|date|before_or_equal:end_date',
                    'end_date' => 'required|date|after_or_equal:start_date',
                ]);
                $startDate = $request->input('start_date');
                $endDate = $request->input('end_date');
                $sales = Brand::getSalesBetweenDates($startDate, $endDate);
                break;
            default:
                return response()->json([
                    'error' => 'Invalid period selected.',
                ], 400);
        }
        if ($request->ajax()) {
            // $total_sales = $sales;
            $sales  = (collect($sales));
            return view('admin.reports.brands_data', compact('period','sales','type'))->render();
        }
        
    }

    public function getProducts(GeneralSettings $setting, Request $request,$period)
    {
        $type = $request->type;
        $sales = 0;
        switch ($period) {
            case 'daily':
                $sales = Product::getDailySales();
                break;
            case 'yesterday':
                $sales = Product::getYesterdaySales();
                break;
            case 'weekly':
                $sales = Product::getWeeklySales();
                break;
            case 'last_week':
                $sales = Product::getLastWeekSales();
                break;
            case 'monthly':
                $sales = Product::getMonthlySales();
                break;
            case 'last_month':
                $sales = Product::getLastMonthSales();
                break;
            case 'yearly':
                $sales = Product::getYearlySales();
                break;
            case 'last_year':
                $sales = Product::getLastYearSales();
                break;
            case 'between_dates':
                $request->validate([
                    'start_date' => 'required|date|before_or_equal:end_date',
                    'end_date' => 'required|date|after_or_equal:start_date',
                ]);
                $startDate = $request->input('start_date');
                $endDate = $request->input('end_date');
                $sales = Product::getSalesBetweenDates($startDate, $endDate);
                break;
            default:
                return response()->json([
                    'error' => 'Invalid period selected.',
                ], 400);
        }
        if ($request->ajax()) {
            // $total_sales = $sales;
            $sales  = $sales;
            return view('admin.reports.products_data', compact('period','sales','type'))->render();
        }
        
    }
    public function getUsers(GeneralSettings $setting, Request $request, $period)
    {
        $startOfMonth = $request->start_date 
            ? Carbon::parse($request->start_date)->startOfDay() 
            : Carbon::now()->startOfMonth();
    
        $endOfMonth   = $request->end_date   
            ? Carbon::parse($request->end_date)->endOfDay()   
            : Carbon::now()->endOfMonth();
    
        // هات الكاتيجوريز: IDs + أسماء (من جدول PendingVendor = الأندية/الملاعب)
        $categories = PendingVendor::pluck('club_name', 'id')->toArray();
    
        // هات العملاء + الحجوزات بتاعتهم في الفترة المطلوبة
        $customers = User::where('account_type', 'users')
            ->with(['reservations' => function ($query) use ($startOfMonth, $endOfMonth) {
                $query->whereBetween('created_at', [$startOfMonth, $endOfMonth]);
            }])
            ->get();
    
        $sales = [];
        foreach ($customers as $customer) {
            $customerData = [
                'name'       => $customer->name,
                'categories' => array_fill_keys(array_keys($categories), 0),
            ];
    
            foreach ($customer->reservations as $reservation) {
                $catId = $reservation->pending_vendor_id; // الملعب/النادي
                if ($catId && isset($customerData['categories'][$catId])) {
                    $customerData['categories'][$catId]++; // زود عداد الحجوزات للنادي ده
                }
            }
    
            $sales[] = $customerData;
        }
    
        if ($request->ajax()) {
            return view('admin.reports.users_data', [
                'period'     => $period,
                'sales'      => $sales,
                'categories' => $categories,
            ]);
        }
    }

    public function getStores(GeneralSettings $setting, Request $request,$period)
    {
        if($period == 'monthly'){
            $sales = Store::getMonthlyStoreSales();
        }elseif($period == 'between_dates'){
            $startOfMonth = $request->start_date;
            $endOfMonth = $request->end_date;
            $sales = Store::getMonthlyStoreSales($startOfMonth,$endOfMonth);
        }
        if ($request->ajax()) {
            return view('admin.reports.stores_data', [
                    'period' => $period,
                    'sales' => $sales,
                ]);
        }
        
    }
    public function exportValetTrackerExcelFile() 
    {
        return Excel::download(new ExportValetTrackers, 'valet-trackers-'.now().'.xlsx');
    } 
}
