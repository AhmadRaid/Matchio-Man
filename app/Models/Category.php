<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Support\Facades\App;

class Category extends Model implements HasMedia
{
    use InteractsWithMedia;
    use HasFactory;

    protected $guarded = [];
	public function scopeActive($query)
    {
       return $query->where('status','show');
    }
protected $dates = ['package_start_at', 'package_end_at'];

    public function admin() {
        return $this->belongsTo(\App\Models\User::class,'added_by');
    }
   protected static function boot() {
      parent::boot();
         static::deleting(function($category) {
         });
   }

   public function getTitleAttribute()
   {
       $lang = App::getLocale();
       $column = "title_" . $lang;
       return $this->{$column};
   }
public function getDescriptionAttribute()
   {
       $lang = App::getLocale();
       $column = "description_" . $lang;
       return $this->{$column};
   }
}
