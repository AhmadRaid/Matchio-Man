<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Reservation;

class OrderStatusMail extends Mailable
{
     use Queueable, SerializesModels;
    public $order;

    public function __construct(Reservation $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->subject('تحديث حالة الطلب')
                    ->view('emails.order-status');
    }
}
