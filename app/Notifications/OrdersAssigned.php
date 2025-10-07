<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;
use App\Http\Traits\FcmFirebase;

class OrdersAssigned extends Notification
{
    use Queueable;
    use FcmFirebase;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    private $msg;
    public function __construct(Reservation $msg)
    {
        $this->msg=$msg;
    }
    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
   public function toDatabase($notifiable)
    {
        $tokens = [];
        $types  = [];
        
        $this->body_data = [
            'title'     =>  'لديك إشعار جديد خاص بطلب معين ',
            'text'      =>  'تم تعيين الطلب لكم رقم  '. $this->msg->order_no ,
            'redirect'  => 'reservations/'. $this->msg->id,
            'data'      => [ 
                'notification_type' => 2,
            ],
            'user_id'    =>  $this->msg->user_id,
            'created_at' => $this->msg->created_at,
        ];  
        
        if($notifiable){
            $tokens[] = $notifiable->fcm_id; 
            // $this->sendFcmNotification($tokens, $this->body_data);
        }
        
        return $this->body_data;
    }


    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
