<?php

namespace App\Notifications;

use App\Traits\SendSmsMessageTrait;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReminderNotification extends Notification
{
    use Queueable, SendSmsMessageTrait;

    public $student;
    /**
     * Create a new notification instance.
     */
    public function __construct($student)
    {
        $this->student = $student;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('تذكير بالدفع في منصة علوم بلس')
            ->from('info@oloomplus.com', 'علوم بلس')
            ->view('mail.payment_reminder', [
                    'notifiable' => $notifiable,
                    'student' => $this->student,
                    'message' =>  'شكراً لك على تسجيلك في الكورس ونود تذكيرك بالدفع'
                ]
            );
    }

    public function toSms(object $notifiable)
    {
        $phone = $this->student->phone_code . $this->student->phone;
        $this->sendMobileMessage('شكراً لك على تسجيلك في الكورس ونود تذكيرك بالدفع', $phone);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
