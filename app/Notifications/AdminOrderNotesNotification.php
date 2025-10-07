<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\OrderTracker;
use App\Http\Traits\FcmFirebase;

class AdminOrderNotesNotification extends Notification
{
    public $order;

    public function __construct(OrderTracker $order)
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
            'title' => 'تم إضافة حالة للطلب جديدة',
            'text'  => 'رقم الطلب #' . $this->order->order->order_no,
            'redirect'  => 'orders/'. $this->order->order?->id,
            'data'      => [ 
                'notification_type' => 2,
            ],
            'user_id'    =>  $this->order->user_id,
            'created_at' => $this->order->created_at,
        ];
    }
}
