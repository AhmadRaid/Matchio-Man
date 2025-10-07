<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Support\Facades\App;
use DB;
use Carbon\Carbon;
class Hall extends Model implements HasMedia
{
    use InteractsWithMedia;
    use HasFactory; 
protected $casts = [
        'price_per_hour' => 'array', 
    ];
    protected $guarded = [];
	public function scopeActive($query)
    {
       return $query->where('status','show');
    }
   public function getPricePerHourAttribute($value)
{
    $prices = $this->attributes['price_per_hour']
        ? json_decode($this->attributes['price_per_hour'], true)
        : [];

    // التاريخ المختار (لو موجود في request)
    $selectedDate = request()->input('date'); // بييجي من الكالندر
    $day  = $selectedDate 
    ? lcfirst(Carbon::parse($selectedDate)->format('l') )
    : lcfirst(Carbon::now()->format('l'));
    $workingHours = $this->pending_vendor?->working_hours
        ->where('type','!=','off')
        ->where('day', $day) // ⬅️ كدا يجيب الوركينج أورز لليوم المطلوب
        ->first();
    if (!$workingHours) {
        return [
            'morning' => 0,
            'evening' => 0,
        ];
    }

    if (request()->is('admin/*')) {
        return [
            'morning' => (float)($prices[0]['morning'] ?? 0),
            'evening' => (float)($prices[0]['evening'] ?? 0),
        ];
    }

    $now = Carbon::now()->format('H:i');
    $current = Carbon::createFromFormat('H:i', $now);

    $morningFrom = Carbon::createFromFormat('H:i', substr($workingHours->morning_from, 0, 5));
    $morningTo   = Carbon::createFromFormat('H:i', substr($workingHours->morning_to, 0, 5));
    $eveningFrom = Carbon::createFromFormat('H:i', substr($workingHours->evening_from, 0, 5));
    $eveningTo   = Carbon::createFromFormat('H:i', substr($workingHours->evening_to, 0, 5));

    if ($current->between(
            Carbon::parse($selectedDate . ' ' . $morningFrom->format('H:i')),
            Carbon::parse($selectedDate . ' ' . $morningTo->format('H:i'))
        )){
        return (float)($prices[0]['morning'] ?? 0);
    }

    if ($current->between(
            Carbon::parse($selectedDate . ' ' . $eveningFrom->format('H:i')),
            Carbon::parse($selectedDate . ' ' . $eveningTo->format('H:i'))
        )) {
        return (float)($prices[0]['evening'] ?? 0);
    }

 return [
            'morning' => (float)($prices[0]['morning'] ?? 0),
            'evening' => (float)($prices[0]['evening'] ?? 0),
        ];
    
}



    public function admin() {
        return $this->belongsTo(\App\Models\User::class,'added_by');
    }

    public function pending_vendor() {
        return $this->belongsTo(\App\Models\PendingVendor::class,'pending_vendor_id');
    }
   protected static function boot() {
      parent::boot();
         static::deleting(function($club) {
         });
   }

   public function getNameAttribute()
   {
       $lang = App::getLocale();
       $column = "name_" . $lang;
       return $this->{$column};
   }
    public function getDescriptionAttribute()
       {
           $lang = App::getLocale();
           $column = "description_" . $lang;
           return $this->{$column};
       }

    public function activeDiscount()
    {
        return $this->hasOne(HallDiscount::class)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now());
    }
    public function getDiscountAttribute()
    {
        $now = now();
        return $this->activeDiscount?->discount_value && 
               $this->activeDiscount?->start_date <= $now && 
               $this->activeDiscount?->end_date >= $now;
    }

    public function getDiscountedPriceAttribute()
    {
        if (!$this->discount) {
            return $this->price_per_hour;
        }

        if ($this->activeDiscount?->discount_type === 'percent') {
            return $this->price_per_hour - ($this->price_per_hour * ($this->activeDiscount?->discount_value / 100));
        }

        if ($this->activeDiscount?->discount_type === 'amount') {
            return max(0, $this->price_per_hour - $this->activeDiscount?->discount_value);
        }

        return $this->price_per_hour;
    }

    public function maxDiscount()
    {
        return $this->hasOne(HallDiscount::class)
            ->select('hall_id','discount_type', DB::raw('MAX(discount_value) as discount_value'))
            ->groupBy('hall_id')->whereDate('start_date', '<=', now())->whereDate('end_date', '>=', now());
    }

public function hall_discounts(){
    return $this->hasMany(\App\Models\HallDiscount::class, 'hall_id');
}
public function getFinalPriceAttribute()
{
    $prices = $this->price_per_hour;

    // التاريخ والوقت المختار من الريكويست
    $selectedDate = request()->input('date');
    $slots = request()->input('slots', []);
    $selectedTime = $slots[0] ?? null;

    // اليوم
    $day  = $selectedDate 
        ? lcfirst(Carbon::parse($selectedDate)->format('l'))
        : lcfirst(Carbon::now()->format('l'));

    // الوقت الحالي أو المختار
    $current = ($selectedDate && $selectedTime)
        ? Carbon::parse($selectedDate . ' ' . $selectedTime)
        : Carbon::now();
// dd($current);
    // ساعات العمل لليوم
    $workingHours = $this->pending_vendor?->working_hours
        ->where('day', $day)
        ->where('type', '!=', 'off')
        ->first();
// dd($prices);
    if (!$workingHours) {
        return 0;
    }

    $morningFrom = Carbon::createFromFormat('H:i', substr($workingHours->morning_from, 0, 5));
    $morningTo   = Carbon::createFromFormat('H:i', substr($workingHours->morning_to, 0, 5));
    $eveningFrom = Carbon::createFromFormat('H:i', substr($workingHours->evening_from, 0, 5));
    $eveningTo   = Carbon::createFromFormat('H:i', substr($workingHours->evening_to, 0, 5));

    // حالة الشيفتين
    if (is_array($prices)) {
        // dd($prices);
        $morningPrice = (float)($prices['morning'] ?? 0);
        $eveningPrice = (float)($prices['evening'] ?? 0);

    if (request()->is('admin/*')) {
        return [
            'morning' => $this->applyDiscount($morningPrice),
            'evening' => $this->applyDiscount($eveningPrice),
        ];
    }
    
    
        // check إذا الـ slot/التاريخ داخل الفترة الصباحية
        if ($current->between(
            Carbon::parse($selectedDate . ' ' . $morningFrom->format('H:i')),
            Carbon::parse($selectedDate . ' ' . $morningTo->format('H:i'))
        )) {
            // dd($morningPrice);
            return $this->applyDiscount($morningPrice);
        }

        // check إذا داخل الفترة المسائية
        if ($current->between(
            Carbon::parse($selectedDate . ' ' . $eveningFrom->format('H:i')),
            Carbon::parse($selectedDate . ' ' . $eveningTo->format('H:i'))
        )) {
            // dd('fghjdddddddddddddd');
            return $this->applyDiscount($eveningPrice);
        }

        return 0; // برا الفترات
    }

    // حالة السعر الثابت (شيفت واحد)
    return $this->applyDiscount((float)$prices);
}

/**
 * تطبيق الخصم
 */
protected function applyDiscount($price)
{
    if ($this->activeDiscount) {
        $discount = $this->activeDiscount;
        if ($discount->discount_type === 'percent') {
            $price -= ($price * $discount->discount_value / 100);
        } elseif ($discount->discount_type === 'amount') {
            $price -= $discount->discount_value;
        }
    }
    return max($price, 0);
}




}
