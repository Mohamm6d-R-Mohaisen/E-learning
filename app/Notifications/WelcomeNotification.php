<?php

namespace App\Notifications;

use App\Traits\SendSmsMessageTrait;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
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
            ->subject('أهلاً وسهلاً بك في منصة علوم بلس')
            ->from('info@oloomplus.com', 'علوم بلس')
            ->view('mail.welcome_greeting', [
                    'data' => $this->student,
                    'message' =>  'شكراً لك على تسجيلك في منصة علوم بلس'
                ]
            );
    }

    public function toSms(object $notifiable)
    {
        $phone = $this->student->phone_code . $this->student->phone;
        $this->sendMobileMessage('شكراً لك على تسجيلك في منصة علوم بلس', $phone);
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
