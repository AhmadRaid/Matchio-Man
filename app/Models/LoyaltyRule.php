<?php
namespace App\Models;

use Illuminate\Support\Facades\App;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoyaltyRule extends BaseModel
{
    use HasFactory;
    protected $guarded = [];
  
    public function pending_vendor()
    {
        return $this->belongsTo(PendingVendor::class, 'pending_vendor_id');
    }
    
    public function loyalty_rewards()
    {
        return $this->hasMany(LoyaltyReward::class, 'loyalty_id');
    }
}
