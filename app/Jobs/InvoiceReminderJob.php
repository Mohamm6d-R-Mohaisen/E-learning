<?php

namespace App\Jobs;

use App\Http\Mail\InvoiceReminder as MailInvoiceReminder;
use App\Http\Mail\InvoiceReminderMail;
use App\Models\Order;
use App\Models\OrderInvoiceReport;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Twilio\Rest\Client;

class InvoiceReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $order_id;
    public $amount_wanted;
    
    public function __construct($order_id, $amount_wanted)
    {
        $this->order_id = $order_id;
        $this->amount_wanted = $amount_wanted;
    }
    
    public function handle(): void
    {
        $order = Order::with('student')->findOrFail($this->order_id); // eager load the student relation
        $this->sendNotifications($order);
    }
    
    private function sendNotifications(Order $order)
    {
        $student_phone = $order->student->phone_code . $order->student->phone;
    
        Mail::to($order->student->email)
            ->send(new InvoiceReminderMail($order, $this->amount_wanted));
    
        try {
            $this->sendSMS(
                $student_phone,
                "تم إضافة تذكير فاتورة بقيمة {$this->amount_wanted} للطلب {$order->id}"
            );
        } catch (\Exception $e) {
            Log::error("Failed to send SMS: {$e->getMessage()}");
        }
    
        try {
            $this->sendWhatsApp(
                $student_phone,
                "تم إضافة تذكير فاتورة بقيمة {$this->amount_wanted} للطلب {$order->id}"
            );
        } catch (\Exception $e) {
            Log::error("Failed to send WhatsApp message: {$e->getMessage()}");
        }
    }

    public function sendSMS($to, $message)
    {
        $sid   = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from  = config('services.twilio.from');

        $client = new Client($sid, $token);
        $client->messages->create($to, [
            'from' => $from,
            'body' => $message
        ]);
    }

    private function sendWhatsApp($to, $message)
    {
        $sid   = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from  = config('services.twilio.whatsapp_from');

        // تأكد من إضافة البادئة "whatsapp:" للمرسل والمستقبل
        if (strpos($from, 'whatsapp:') !== 0) {
            $from = 'whatsapp:' . $from;
        }
        $to = "whatsapp:" . ltrim($to, '+');

        $client = new Client($sid, $token);
        $client->messages->create($to, [
            'from' => $from,
            'body' => $message
        ]);
    }

    
}
