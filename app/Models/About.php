<?php
namespace App\Models;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Support\Facades\App;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
class About extends Model implements HasMedia
{
    use InteractsWithMedia;
    use HasFactory;


protected $table    = 'abouts';
protected $guarded = [];
   public function admin() {
	   return $this->belongsTo(\App\Models\Admin::class);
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
