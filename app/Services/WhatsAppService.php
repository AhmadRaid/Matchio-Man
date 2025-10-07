<?php

namespace App\Services;

use Twilio\Rest\Client;

class WhatsappService
{
    protected $twilio;

    public function __construct()
    {
        $this->twilio = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );
    }

    public function sendTextMessage($to, $code, $template)
    {
        try {
            $message = $this->twilio->messages->create(
                "whatsapp:+{$to}", // رقم المستلم لازم يكون عامل join في Sandbox
                [
                    "from" => config('services.twilio.phone'),
                    "body" => "🔑 كود التحقق الخاص بك هو: {$code}"
                ]
            );

            return $message->sid;
        } catch (\Exception $e) {
            \Log::error("فشل إرسال واتساب: " . $e->getMessage());
            return false;
        }
    }
}
