<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function pending_vendor() {
       return $this->belongsTo(\App\Models\PendingVendor::class,'pending_vendor_id');
    }
    
     public function user() {
       return $this->belongsTo(\App\Models\User::class,'user_id');
    }
}
