<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ForgotPassword extends Notification implements ShouldQueue
{
    use Queueable;

    public $token;

    /**
     * Create a new notification instance.
     */
    public function __construct($token)
    {
        $this->token = $token;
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
        /*
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
                    */
        /*
        return (new MailMessage)
            ->subject('Your Custom Reset Email')
            ->view('emails.password-reset', [
                'url' => url(route('password.reset', [
                    'token' => $this->token,
                    'email' => $notifiable->email,
                ], false)),
            ]);

        */

        return (new MailMessage)
            ->subject('Reset your account password') // ⬅ Change subject
            ->greeting('Hello!')
            ->line('We received a request to reset your password.')
            ->action('Reset Password', url(route('password.reset', [
                'token' => $this->token,
                'email' => $notifiable->email,
            ], false)))
            ->line('If you did not request this, just ignore this email.')
            ->salutation('Regards, Jaipur Jewellery House Team'); // ⬅ Change footer
    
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
