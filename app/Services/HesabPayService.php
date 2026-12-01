<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class HesabPayService
{
    public function createPaymentSession(
        Order $order,
        string $successUrl,
        string $failureUrl
    ): array {
        $baseUrl = rtrim(
            config('services.hesabpay.base_url'),
            '/'
        );

        $apiKey = config('services.hesabpay.api_key');

        if (!$apiKey || !$baseUrl) {
            throw new RuntimeException(
                'تنظیمات درگاه HesabPay کامل نیست.'
            );
        }

        $amount = (float) $order->total;

        if ($amount <= 0 || $amount > 999999.99) {
            throw new RuntimeException(
                'مبلغ سفارش برای پرداخت از طریق HesabPay معتبر نیست.'
            );
        }

        $payload = [
            'user_id' => $order->order_number,

            'items' => [
                [
                    'id' => $order->order_number,
                    'name' => 'سفارش شماره ' . $order->order_number,
                    'price' => $amount,
                ],
            ],

            'redirect_success_url' => $successUrl,
            'redirect_failure_url' => $failureUrl,
        ];

        if ($order->user && $order->user->email) {
            $payload['email'] = $order->user->email;
        }

        $response = Http::acceptJson()
            ->withHeaders([
                'Authorization' => 'API-KEY ' . $apiKey,
            ])
            ->timeout(20)
            ->post(
                $baseUrl . '/api/v1/payment/create-session',
                $payload
            );

        $response->throw();

        $data = $response->json();

        if (
            !is_array($data) ||
            empty($data['success']) ||
            empty($data['session_id']) ||
            empty($data['url'])
        ) {
            throw new RuntimeException(
                'پاسخ دریافتی از درگاه پرداخت معتبر نیست.'
            );
        }

        if (
            !filter_var($data['url'], FILTER_VALIDATE_URL) ||
            parse_url($data['url'], PHP_URL_SCHEME) !== 'https'
        ) {
            throw new RuntimeException(
                'آدرس پرداخت دریافتی از درگاه معتبر نیست.'
            );
        }

        return [
            'session_id' => $data['session_id'],
            'url' => $data['url'],
            'expires_at' => $data['expires_at'] ?? null,
        ];
    }


    

    public function verifyWebhookSignature(
        string $signature,
        string $timestamp
    ): bool {
        $baseUrl = rtrim(
            (string) config('services.hesabpay.base_url'),
            '/'
        );
    
        $apiKey = config('services.hesabpay.api_key');
    
        if (!$baseUrl || !$apiKey || !$signature || !$timestamp) {
            return false;
        }
    
        try {
            $response = Http::acceptJson()
                ->withHeaders([
                    'Authorization' => 'API-KEY ' . $apiKey,
                ])
                ->timeout(15)
                ->post(
                    $baseUrl . '/api/v1/hesab/webhooks/verify-signature',
                    [
                        'signature' => $signature,
                        'timestamp' => $timestamp,
                    ]
                );
    
            return $response->successful()
                && $response->json('success') === true;
    
        } catch (\Throwable $e) {
            return false;
        }
    }
    
}
