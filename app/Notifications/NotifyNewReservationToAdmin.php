<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;

class NotifyNewReservationToAdmin extends Notification
{
    use Queueable;

    private $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function via($notifiable)
    {
        return ['database']; // ممكن تزودي mail, fcm, الخ
    }

    public function toDatabase($notifiable)
    {
        $body_data = [
            'title'     => 'لديك إشعار جديد خاص بحجز',
            'text'      => 'تم إنشاء حجز جديد في القاعة: ' . $this->reservation->hall?->name,
            'redirect'  => 'reservations/' . $this->reservation->id,
            'data'      => [
                'notification_type' => 'reservation',
                'reservation_id'    => $this->reservation->id,
                'date_selected'     => $this->reservation->date_selected,
                'start_time'        => $this->reservation->start_time,
                'price'             => $this->reservation->price,
            ],
            'created_at' => $this->reservation->created_at,
        ];

        // لو عندك FCM ID
        if ($notifiable && $notifiable->fcm_id) {
            // هنا ممكن تبعتي FCM notification
            // $this->sendFcmNotification([$notifiable->fcm_id], $body_data);
        }

        return $body_data;
    }

    public function toArray($notifiable)
    {
        return [];
    }
}
