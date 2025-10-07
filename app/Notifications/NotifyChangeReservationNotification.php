<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Http\Traits\FcmFirebase;
use App\Models\Reservation;

class NotifyChangeReservationNotification extends Notification
{
    use Queueable, FcmFirebase;

    private $order;
    private $body_data;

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
        $this->body_data = [
            'title'     => 'لديك طلب بتغيير موعد الحجز',
            'text'      => $this->order->order_no . ' رقم الحجز المقدم إليكم .',
            'redirect'  => 'reservations/' . $this->order->id.'/edit',
            'data'      => [
                'notification_type' => 4,
            ],
            'created_at' => now(),
        ];

        if ($notifiable && $notifiable->fcm_id) {
            // $this->sendFcmNotification([$notifiable->fcm_id], $this->body_data);
        }

        return $this->body_data;
    }

    public function toArray($notifiable)
    {
        return $this->body_data;
    }
}
