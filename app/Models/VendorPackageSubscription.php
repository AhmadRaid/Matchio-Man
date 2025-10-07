<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use App\Scopes\AdminScope;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
class VendorPackageSubscription extends Model implements HasMedia
{
    use HasFactory;use InteractsWithMedia;
protected $casts = [
    'start_at' => 'datetime',
    'end_at' => 'datetime',
];

    protected $guarded = [];
    public function user() {
       return $this->belongsTo(\App\Models\User::class,'user_id');
    }
    public function pending_vendor() {
       return $this->belongsTo(\App\Models\PendingVendor::class,'pending_vendor_id');
    }
    public function previous_package() {
       return $this->belongsTo(\App\Models\Category::class,'previous_package_id');
    }
    public function package() {
       return $this->belongsTo(\App\Models\Category::class,'package_id');
    }
    public function getPackageEndAtAttribute()
    {
        if ($this->package_start_at) {
            return Carbon::parse($this->package_start_at)->addYear();
        }
        return null;
    }
}