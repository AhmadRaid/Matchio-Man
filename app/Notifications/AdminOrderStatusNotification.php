<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;
use App\Http\Traits\FcmFirebase;

class AdminOrderStatusNotification extends Notification
{
    public $order;

    public function __construct(Reservation $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'تم تحديث حالة الحجز',
            'text'  => 'رقم الحجز #' . $this->order->order_no . ' تم تحديثه إلى ' . __('main.reservations.'.$this->order->status),
            'redirect'  => 'reservations/'. $this->order->id,
            'data'      => [ 
                'notification_type' => 2,
            ],
            'user_id'    =>  $this->order->user_id,
            'created_at' => $this->order->created_at,
        ];
    }
}
