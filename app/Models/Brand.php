<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Support\Facades\App;

class Brand extends BaseModel implements HasMedia
{
    use InteractsWithMedia;
    use HasFactory;

    protected $guarded = [];
	public function scopeActive($query)
    {
       return $query->where('status','show');
    }

    public function admin() {
        return $this->belongsTo(\App\Models\User::class,'added_by');
    }
   protected static function boot() {
      parent::boot();
         static::deleting(function($brand) {
         });
   }

   public function getTitleAttribute()
   {
       $lang = App::getLocale();
       $column = "title_" . $lang;
       return $this->{$column};
   }

   public function pending_vendor() {
        return $this->belongsTo(\App\Models\User::class,'pending_vendor_id');
    }
}
