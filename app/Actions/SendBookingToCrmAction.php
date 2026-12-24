<?php

namespace App\Actions;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class SendBookingToCrmAction
{
    public function execute(array $data): array
    {
        $postRequest = [
            'booking_from'   => $data['date'] . ' ' . $data['start_time'],
            'booking_before' => $data['date'] . ' ' . $data['end_time'],
            'phone'          => $data['phone'],
            'email' => $data['email'] ?? '',
            'note'           => $data['table'],
        ];
        $url = 'https://p.bb-crm.com/booking/Lending';
        if (app()->environment('local')) {
            $payload = [
                'meta' => [
                    'created_at' => now()->toIso8601String(),
                    'env'        => app()->environment(),
                    'ip'         => request()?->ip(),
                    'user_agent' => request()?->userAgent(),
                ],
                'request' => [
                    'method'  => 'POST',
                    'url'     => $url,
                    'headers' => [
                        'Content-Type' => 'application/x-www-form-urlencoded',
                        'Accept'       => 'application/json',
                    ],
                    'form' => $postRequest,
                ],
            ];
            $fileName = now()->format('Ymd_His') . '_' . substr(md5(json_encode($postRequest)), 0, 8) . '.json';
            Storage::disk('booking_outbox')->put($fileName, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            return [
                'success' => true,
                'mode'    => 'saved',
                'file'    => 'storage/app/booking-outbox/' . $fileName,
                'data'    => $postRequest,
            ];
        }

        // ✅ PROD: реальная отправка
        try {
            $response = Http::asForm()->post($url, $postRequest);
            return [
                'success' => $response->successful(),
                'mode'    => 'sent',
                'data'    => $response->json(),
                'status'  => $response->status(),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'mode'    => 'error',
                'error'   => $e->getMessage(),
            ];
        }
    }
}
