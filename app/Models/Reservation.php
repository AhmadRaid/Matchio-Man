<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use App\Scopes\ReservationScope;
use App\Models\GeneralSettings;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Activity;
class Reservation extends BaseModel implements HasMedia
{
    use HasFactory;
    use SoftDeletes;
    use InteractsWithMedia;
    protected $casts = [
        'products' => 'array', 
    ];

    // use LogsActivity;
     // Specify attributes to log (optional)
    // protected static $logAttributes = ['id','order_no','assign_to','user_id','status','delivery_price','grand_total','order_date','notes'];
     protected static $logName = 'order';
        public function getStatusTextAttribute()
        {
            return match($this->status) {
                'pending' => 'قيد المعالجة',
                'shipped' => 'تم الشحن',
                'completed' => 'تم التوصيل',
                'cancelled' => 'ملغي',
                default => 'غير معروف',
            };
        }
    public function trackers()
    {
        return $this->hasMany(OrderTracker::class)->latest();
    }

    // Customize log name
    // Automatically log only for subadmins
    protected static function boot()
    {
        parent::boot();
    
        static::created(function ($order) {
            $order->logActivity('created');
        });
    
        static::updated(function ($order) {
            $order->logActivity('updated');
        });
    
        static::deleted(function ($order) {
            $order->logActivity('deleted');
        });
    
        static::creating(function ($model) {
            $model->order_no = self::generateUniqueOrderNumber();
        });
    
        static::deleting(function ($order) {
            // DB::table('notifications')
            //     ->where('notifiable_type', self::class)
            //     ->where('notifiable_id', $order->id)
            //     ->delete();
            DB::table('notifications')
                ->whereJsonContains('data->order_id', $order->id)
                ->delete();
        });
    }
    
    public function logActivity($action)
    {
        // $subadmin = (auth('web')->check())?auth('web')->user():auth('admin')->user();
        // $changedAttributes = $this->getChanges();
        // $originalAttributes = $this->getOriginal();
        // $properties = [
        //     'attributes' => $changedAttributes,
        //     'old' => array_intersect_key($originalAttributes, $changedAttributes),
        // ];
        
        // activity()
        //     ->performedOn($this)
        //     ->causedBy($subadmin)
        //     ->withProperties($properties)
        //     ->event($action)
        //     ->log("An order was {$action} by {$subadmin->name}");
    }
    public function determineShippingCost()
    {
        // Check the return reason and order payment status
        if ($this->reason == 'المنتج تالف' || $this->return_reason == 'استلمت منتجًا خاطئًا') {
            return false; // Vendor pays shipping
        }
        
        return true; // Customer pays shipping
    }
    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject');
    }
    public function subadmin()
    {
        return $this->belongsTo(User::class, 'assign_to');
    }
    public function pending_vendor()
    {
        return $this->belongsTo(PendingVendor::class, 'pending_vendor_id');
    }
    public function hall()
    {
        return $this->belongsTo(hall::class, 'hall_id');
    }

    protected $guarded = []; 
    
    protected static function booted()
    {
        static::deleted(function ($order) {
            DB::table('notifications')
                ->where('notifiable_type', self::class)
                ->where('notifiable_id', $order->id)
                ->delete();
        });
    }
    
    public static function generateUniqueOrderNumber()
    {
        $lastOrder = Reservation::whereNotNull('order_no')->orderBy('order_no', 'desc')->first();
        $startingNumber = 168000; 
        $orderNumber = $lastOrder ? $lastOrder->order_no + 1 : $startingNumber + 1;
        while (self::whereNotNull('status')->where('status', '!=', 'pending')->where('order_no', $orderNumber)->exists()) {
            $orderNumber++;
        }
    
        return $orderNumber;
    }

    public function user() {
       return $this->belongsTo(User::class, 'user_id');
    }
   public function getTotalAttribute()
    {
        $total = $this->price * $this->duration_hours;
        if (is_array($this->products)) {
            foreach ($this->products as $product) {
                $lineTotal = $product['price'] * $product['qty'];
                $total += $lineTotal;
            }
        }
    
        return round($total, 2);
    }

    public function getGrandTotalAttribute(){
        if($this->order_discount!=null){
            $total=$this->total -($this->order_discount *$this->total /100);
        }else{
            $total=$this->total;
        }
        $grand_total=$total;
        return round($grand_total,2);
    }

    public static function getSalesData($startDate = null, $endDate = null)
    {
        $query = self::whereNotNull('date_selected');
    
        if ($startDate && $endDate) {
            $query->whereBetween('date_selected', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('date_selected', $startDate);
        }
        $sales = $query->get();
    
        $grandTotal = $sales->sum(function ($order) {
            return $order->price * $order->duration_hours;
        });
    
        return [
            'sales' => $sales,
            'grand_total' => $grandTotal,
        ];
    }

    public static function getDailySales()
    {
        return self::getSalesData(now()->toDateString());
    }

    public static function getYesterdaySales()
    {
        return self::getSalesData(now()->subDay()->toDateString());
    }

    public static function getWeeklySales()
    {
        return self::getSalesData(now()->startOfWeek(), now()->endOfWeek());
    }

    public static function getLastWeekSales()
    {
        return self::getSalesData(now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek());
    }

    public static function getMonthlySales()
    {
        return self::getSalesData(now()->startOfMonth(), now()->endOfMonth());
    }

    public static function getLastMonthSales()
    {
        return self::getSalesData(now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth());
    }

    public static function getYearlySales()
    {
        return self::getSalesData(now()->startOfYear(), now()->endOfYear());
    }

    public static function getLastYearSales()
    {
        return self::getSalesData(now()->subYear()->startOfYear(), now()->subYear()->endOfYear());
    }

    public static function getSalesBetweenDates($startDate, $endDate)
    {
        return self::getSalesData($startDate, $endDate);
    }

}
