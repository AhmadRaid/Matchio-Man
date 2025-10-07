<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Reservation;

class SlotAvailable implements Rule
{
    protected $hallId;
    protected $date;
    protected $orderId;
    protected $message;

    public function __construct($hallId, $date, $orderId = null)
    {
        $this->hallId = $hallId;
        $this->date = $date;
        $this->orderId = $orderId;
        $this->message = 'هذه الفترات غير متاحة.';
    }

    public function passes($attribute, $value)
    {
        // $value can be JSON or array
        $slots = is_string($value) ? (json_decode($value, true) ?: []) : $value;
        if (!is_array($slots) || count($slots) === 0) {
            $this->message = 'اختر فترات صحيحة.';
            return false;
        }

        sort($slots);
        // consecutive
        $hours = array_map(function($s){ return intval(substr($s,0,2)); }, $slots);
        for ($i = 1; $i < count($hours); $i++) {
            if ($hours[$i] !== $hours[$i-1] + 1) {
                $this->message = 'الساعات يجب أن تكون متتالية.';
                return false;
            }
        }

        // check conflicts
        $query = Reservation::where('hall_id', $this->hallId)
            ->whereDate('date_selected', $this->date)
            ->where('status', '!=', 'cancelled');

        if ($this->orderId) {
            $query->where('id', '!=', $this->orderId);
        }

        $reservations = $query->get();

        $booked = [];
        foreach ($reservations as $r) {
            $rSlots = is_string($r->slots) ? json_decode($r->slots, true) : ($r->slots ?: []);
            foreach ($rSlots as $s) $booked[] = $s;
        }

        foreach ($slots as $s) {
            if (in_array($s, $booked)) {
                $this->message = "الوقت $s غير متاح.";
                return false;
            }
        }

        return true;
    }

    public function message()
    {
        return $this->message;
    }
}
