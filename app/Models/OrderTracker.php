<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use App\Scopes\OrderScope;
use App\Models\GeneralSettings;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;
class OrderTracker extends BaseModel implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;
   protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); 
    }


}
