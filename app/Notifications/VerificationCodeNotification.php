<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Log;

class VerificationCodeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected string $message;

    /**
     * Create a new notification instance.
     *
     * @param string $message
     */
    public function __construct(string $message)
    {
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via(mixed $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return MailMessage|null
     */
    public function toMail(mixed $notifiable): ?MailMessage
    {
        if (config('app.env') !== 'production') {
            Log::info('Code for ' . $notifiable->email . ' is: ' . $this->message);
        } else {
            return (new MailMessage)
            ->subject('Your Verification Code')
            ->line($this->message)
            ->line('This code is valid for a limited time.')
            ->line('If you did not request, please ignore this email.');
        }

        return null;
    }
}
