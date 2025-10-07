<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;

class Car extends BaseModel implements HasMedia
{
    use InteractsWithMedia;

	protected $table = 'cars';
	protected $guarded = [];
protected static function boot()
{
    parent::boot();
    
    static::created(function ($cart) {
        // Get the latest car with a non-null 'request_no'
        $latestCar = Car::whereNotNull('request_no')->latest()->first();

        // If there's no car with a 'request_no', start from 168000, otherwise increment
        if ($latestCar === null) {
            $max = 1441115;
        } else {
            $max = $latestCar->request_no + 1;
        }

        // Assign the generated unique 'request_no' to the cart
        $cart->request_no = $max;

        // Save the car instance with the updated 'request_no'
        $cart->save();
    });
}


	public function admin() {
		return $this->belongsTo(\App\Models\Admin::class);
	}

	public function car_brand() {
		return $this->belongsTo(\App\Models\CarBrand::class);
	}
	public function car_model() {
		return $this->belongsTo(\App\Models\CarModel::class);
	}

	public function car_category() {
		return $this->belongsTo(\App\Models\CarModel::class,'car_category_id');
	}
	public function car_details() {
		return $this->hasMany(\App\Models\CarDetail::class);
	}
	public function car_report() {
		return $this->hasMany(\App\Models\CarReport::class);
	}

	public function wishlists() {
		return $this->hasMany(\App\Models\Wishlist::class);
	}
	public function reservations() {
		return $this->hasMany(\App\Models\Reservation::class);
	}
	
    public function sell_car() {
        return $this->belongsTo(\App\Models\SellCar::class,'sell_car_id');
    }
    public function getTitleAttribute()
    {
        $lang = App::getLocale();
        $column = "title_" . $lang;
        return $this->{$column};
    }

    public function getColorAttribute()
    {
        $specification =  \App\Models\CarDetail::whereHas('car',function($q){ $q->where('status','show'); })->where('car_id', $this->id)->where('car_specification_id',8)->first();
        if(!$specification){
            return null;
        }else{
            $color = \App\Models\CarSpecification::where('id', $specification->title)->first();
            if(! $color){
                return null;
            }
            return $color->title;
        }
    }
    public function is_fav(){
      if(auth('web')->check()){
         $fav =  \App\Models\Wishlist::where('car_id', $this->id)->where('user_id', auth('web')->user()->id)->first();
         if(! $fav){
            return false;
         }
         else{
            return true;
         }
      }
    }

    public function is_reserved(){
      if(auth('web')->check()){
         $reserved =  \App\Models\Reservation::where('car_id', $this->id)->where('user_id', auth('web')->user()->id)->first();
         if(! $reserved){
            return false;
         }
         else{
            return true;
         }
      }
    }
    public function getRealPriceAttribute(){
    	if($this->offer_start < now() && $this->offer_end >= now() ){
    		if($this->offer_discount == 'riyal'){
    			$price_after_offer = $this->car_price - $this->offer_value;
    		}
    		elseif($this->offer_discount == 'percent'){
    		    $price_after_offer = $this->car_price - ($this->car_price * $this->offer_value ) /100;
    		}
    		return $price_after_offer;
    	}else{
    		return $this->car_price;
    	}
    }
}
