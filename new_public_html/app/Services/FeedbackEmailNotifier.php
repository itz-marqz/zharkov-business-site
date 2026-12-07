<?php

namespace App\Services;

use App\Models\FeedbackMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class FeedbackEmailNotifier
{
    public function send(FeedbackMessage $feedback): void
    {
        $recipient = config('services.feedback.notification_email');

        if (blank($recipient)) {
            return;
        }

        $body = implode("\n", [
            'Нова заявка з сайту zharkov.com.ua',
            'Ім’я: '.$feedback->name,
            'Телефон: '.$feedback->phone,
            'Email: '.$feedback->email,
            '',
            'Повідомлення:',
            trim((string) $feedback->message),
        ]);

        try {
            Mail::raw($body, function ($mail) use ($recipient, $feedback): void {
                $mail->to($recipient)
                    ->replyTo($feedback->email, $feedback->name)
                    ->subject('Нова заявка з сайту zharkov.com.ua');
            });
        } catch (Throwable $exception) {
            Log::warning('Email notification for a contact request could not be sent.', [
                'exception' => $exception::class,
            ]);
        }
    }
}
