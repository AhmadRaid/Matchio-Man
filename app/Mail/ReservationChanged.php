<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Reservation;

class ReservationChanged extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $slots;
    public $request;

    public function __construct($order, $slots, $request)
    {
        $this->order = $order;
        $this->slots = $slots;
        $this->request = $request;
    }

    public function build()
    {
        return $this->subject('طلب تعديل حجز')
            ->view('emails.reservation_updated')
            ->with([
                'order' => $this->order,
                'slots' => $this->slots,
                'hall_id' => $this->request->hall_id,
                'pending_vendor_id' => $this->request->pending_vendor_id,
                'date_selected' => $this->request->date_selected,
                'start_time' => $this->request->start_time,
                'price' => $this->request->price,
                'duration_hours' => count($this->slots),
            ]);
    }
}

