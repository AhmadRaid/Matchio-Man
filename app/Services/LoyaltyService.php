<?php
namespace App\Services;

use App\Models\Reservation;
use App\Models\LoyaltyRule;
use Carbon\Carbon;

class LoyaltyService
{
    public function checkDiscount($userId, $stadiumId)
    {
        $rule = LoyaltyRule::where('pending_vendor_id', $stadiumId)->first();
        if (!$rule) {
            return null; 
        }

        $count = Reservation::where('user_id', $userId)
            ->where('pending_vendor_id', $stadiumId)
            ->count();

        if ($count > 0 && $count % $rule->required_bookings == 0) {
            return [
                'discount_percent' => $rule->discount_percent,
                'expires_at' => Carbon::now()->addDays($rule->validity_days),
            ];
        }

        return null;
    }
}
