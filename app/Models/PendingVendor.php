<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use App\Scopes\AdminScope;
use Spatie\MediaLibrary\InteractsWithMedia;
        use Carbon\Carbon;
use Spatie\MediaLibrary\HasMedia;
class PendingVendor extends Model implements HasMedia
{
    use HasFactory;use InteractsWithMedia;
 public function wishlistedUsers()
    {
        return $this->hasManyThrough(User::class, Wishlist::class, 'pending_vendor_id', 'id', 'id', 'user_id');
    }
protected $casts = [
        'products' => 'array',        'supports_products' => 'boolean',
    ];
    protected $guarded = [];
    //  protected static function booted()
    // {
    //     static::addGlobalScope(new AdminScope);
    // }
public function is_fav(){
      if(auth('web')->check()){
         $fav =  \App\Models\Wishlist::where('pending_vendor_id', $this->id)->where('user_id', auth('web')->user()->id)->first();
         if(! $fav){
            return false;
         }
         else{
            return true;
         }
      }
    }
    
   public function getDescriptionAttribute()
   {
       $lang = App::getLocale();
       $column = "description_" . $lang;
       return $this->{$column};
   }
    public function admin() {
       return $this->belongsTo(\App\Models\User::class,'added_by');
    }

    public function location() {
       return $this->belongsTo(\App\Models\Location::class,'location_id');
    }
    public function vendor() {
       return $this->hasOne(\App\Models\User::class);
    }
     public function working_hours() {
      return $this->hasMany(\App\Models\WorkingHour::class,'user_id');
    }
    public function workingDays()
    {
        return $this->working_hours()->where('type','periods')->pluck('day')->toArray();
    }
     public function reservations() {
      return $this->hasMany(\App\Models\Reservation::class,'pending_vendor_id');
    }
    public function hour($day) {
       return $this->working_hours()->where('day',$day)->first();
    }

    public function halls(){
      return $this->hasMany(\App\Models\Hall::class,'pending_vendor_id');
    }
public function getAverageHallPriceAttribute()
{
    return number_format($this->halls->avg(function($hall) {
        return $hall->final_price;
    }), 2);
}

    public function halls_without_discount(){
      return $this->hasMany(\App\Models\Hall::class,'pending_vendor_id')->whereDoesntHave('hall_discounts');
    }



    public static function getSalesData($period, $startDate = null, $endDate = null)
    {
        return self::when(request()->query('vendor_id'), function ($query, $vendor_id) {
                $query->where('id', $vendor_id);
            })
            ->with(['halls' => function ($q) use ($period, $startDate, $endDate) {
                    $q->select('id', 'name_ar');
                }])            ->get();
    }

    public static function getDailySales()
    {
        return ['sales' => self::getSalesData('today')];
    }

    public static function getYesterdaySales()
    {
        return ['sales' => self::getSalesData('yesterday')];
    }

    public static function getWeeklySales()
    {
        return ['sales' => self::getSalesData('this_week')];
    }

    public static function getLastWeekSales()
    {
        return ['sales' => self::getSalesData('last_week')];
    }

    public static function getMonthlySales()
    {
        return ['sales' => self::getSalesData('this_month')];
    }

    public static function getLastMonthSales()
    {
        return ['sales' => self::getSalesData('last_month')];
    }

    public static function getYearlySales()
    {
        return ['sales' => self::getSalesData('this_year')];
    }

    public static function getLastYearSales()
    {
        return ['sales' => self::getSalesData('last_year')];
    }

    public static function getSalesBetweenDates($startDate, $endDate)
    {
        return ['sales' => self::getSalesData('custom', $startDate, $endDate)];
    }

}