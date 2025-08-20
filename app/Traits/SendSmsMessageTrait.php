<?php

namespace App\Traits;

use Illuminate\Support\Facades\File;
use Twilio\Rest\Client;

trait SendSmsMessageTrait
{
    private function sendMobileMessage($message, $recipient)
    {
        $account_sid = getenv("TWILIO_SID");
        $auth_token = getenv("TWILIO_AUTH_TOKEN");
        $twilio_number = getenv("TWILIO_NUMBER");
        $client = new Client($account_sid, $auth_token);
        $client->messages->create($recipient, 
                ['from' => $twilio_number, 'body' => $message] );
    }

    private function sendWhatsappMessage($message, $recipient)
    {
        $account_sid = getenv("TWILIO_SID");
        $auth_token = getenv("TWILIO_AUTH_TOKEN");
        $twilio_number = getenv("TWILIO_NUMBER");
        $client = new Client($account_sid, $auth_token);
        return $client->messages->create('whatsapp:' . $recipient, [
            "from" => 'whatsapp:' . $twilio_number,
            "body" => $message
        ]);
    }
}
