<?php

namespace App\Services;

use App\Models\FeedbackMessage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class TelegramFeedbackNotifier
{
    public function send(FeedbackMessage $feedback): void
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (blank($token) || blank($chatId)) {
            return;
        }

        $message = implode("\n", [
            'Нова заявка з сайту',
            'Ім’я: '.$feedback->name,
            'Телефон: '.$feedback->phone,
            'Email: '.$feedback->email,
            '',
            'Повідомлення:',
            Str::limit(trim($feedback->message), 2800, '…'),
        ]);

        try {
            $response = Http::asJson()
                ->timeout(5)
                ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $message,
                    'disable_web_page_preview' => true,
                ]);

            if (! $response->successful() || $response->json('ok') !== true) {
                Log::warning('Telegram notification for a contact request was rejected.', [
                    'http_status' => $response->status(),
                ]);
            }
        } catch (Throwable $exception) {
            Log::warning('Telegram notification for a contact request could not be sent.', [
                'exception' => $exception::class,
            ]);
        }
    }
}
