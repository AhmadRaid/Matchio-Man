<?php
namespace App\Models;

use Illuminate\Support\Facades\App;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoyaltyReward extends BaseModel
{
    use HasFactory;
    protected $guarded = [];
    public function getIsUsedTextAttribute()
    {
        return $this->is_used ? 'مستعمل' : 'غير مستعمل';
    }
    public function loyalty_rule()
    {
        return $this->belongsTo(LoyaltyRule::class, 'loyalty_id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }
    
    public function pending_vendor()
    {
        return $this->belongsTo(PendingVendor::class, 'pending_vendor_id');
    }
}
