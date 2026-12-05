<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\HesabPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PaymentAttempt;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class HesabPayWebhookController extends Controller
{
    public function handle(
        Request $request,
        HesabPayService $hesabPay
    ) {
        $data = $request->all();

        // بررسی امضای درخواست
        $signature = $data['signature'] ?? null;
        $timestamp = $data['timestamp'] ?? null;

        if (!$signature || !$timestamp) {
            return response()->json([
                'error' => 'Missing signature or timestamp'
            ], 400);
        }

        try {
            $signatureIsValid = $hesabPay->verifyWebhookSignature(
                (string) $signature,
                (string) $timestamp
            );
        } catch (ConnectionException | RequestException $e) {
            Log::error('HesabPay signature verification unavailable', [
                'message'   => $e->getMessage(),
            ]);
            return response()->json([
                'error'     => 'Signature verification temporarily unavailable'
            ], 503);
        }
        if(!$signatureIsValid) {
            return response()->json([
                'error'     =>  'Invalid signature'
            ], 401);
        }

        // درخواست آزمایشی HesabPay
        if (
            ($data['type'] ?? null) === 'webhook.validation'
            && ($data['test'] ?? false) === true
        ) {
            return response()->json(['success' => true]);
        }

        // شماره سفارش ارسالی از HesabPay
        $orderNumber = $data['user_id'] ?? null;

        if (!$orderNumber) {
            return response()->json([
                'error' => 'Order reference missing'
            ], 400);
        }

        // پرداخت موفق
        if (($data['success'] ?? false) === true) {

            $transactionId = $data['transaction_id'] ?? null;
            $amount = $data['amount'] ?? null;
            $sessionId = $data['session_id'] ?? null;

            if (
                ($data['status_code'] ?? null) != 10
                || !$transactionId
                || !is_numeric($amount)
            ) {
                return response()->json([
                    'error' => 'Invalid payment data'
                ], 400);
            }

            return DB::transaction(function () use (
                $orderNumber,
                $transactionId,
                $amount,
                $sessionId
            ) {
                $order = Order::where('order_number', $orderNumber)
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    return response()->json([
                        'error' => 'Order not found'
                    ], 404);
                }

                // فقط سفارش‌های HesabPay و پرداخت آنلاین
                if (
                    $order->payment_gateway !== 'hesabpay'
                    || $order->payment_method !== 'online'
                ) {
                    return response()->json([
                        'error' => 'Invalid order'
                    ], 400);
                }

                $attempt = PaymentAttempt::where('order_id', $order->id)
                    ->where('gateway', 'hesabpay')
                    ->where('session_id', (string) $sessionId)
                    ->lockForUpdate()
                    ->first();

                if (
                    empty($sessionId) || 
                    !$attempt ||
                    (string) $order->payment_session_id !==
                    (string) $sessionId
                ) {
                    Log::warning('HesabPay payment attempt mismatch', [
                        'order'             => $orderNumber,
                        'session_id'        => $sessionId,
                        'order_session_id'  => $order->payment_session_id,
                    ]);
                    return response()->json([
                        'error' => 'Payment attempt not found'
                    ], 400);
                }
                // جلوگیری از پردازش دوباره همان پرداخت
                if (
                    $attempt->status === 'succeeded'
                    && $attempt->transaction_id === $transactionId
                ) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Already processed'
                    ]);
                }

                if (
                    $attempt->status === 'succeeded'
                    && $attempt->transaction_id !== $transactionId
                ) {
                    Log::critical('Different transaction ID received for an already successful payment attempt', [
                        'order'                         => $orderNumber,
                        'attempt_id'                    => $attempt->id,
                        'existing_transaction_id'       => $attempt->transaction_id,
                        'received_transaction_id'       => $transactionId,
                    ]);
                    return response()->json([
                        'error'     => 'Transaction ID mismatch'
                    ], 400);
                }
                
                // بررسی مبلغ پرداخت
                if (
                    abs((float) $order->total - (float) $amount) > 0.01
                    || abs((float) $attempt->amount - (float) $amount) > 0.01
                ) {
                    Log::critical('HesabPay amount mismatch - manual review required', [
                        'order' => $orderNumber,
                        'attempt_id' => $attempt->id,
                        'expected_order_amount' => $order->total,
                        'expected_attempt_amount' => $attempt->amount,
                        'received_amount' => $amount,
                        'transaction_id' => $transactionId,
                    ]);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Amount mismatch recorded for manual review'
                    ]);
                                    }
                
                // جلوگیری از استفاده یک تراکنش در چند تلاش پرداخت
                $duplicateAttempt = PaymentAttempt::where('gateway', 'hesabpay')
                    ->where('transaction_id', $transactionId)
                    ->where('id', '!=', $attempt->id)
                    ->exists();

                $duplicateOrder = Order::where('payment_transaction_id', $transactionId)
                    ->where('id', '!=', $order->id)
                    ->exists();
                
                $duplicate = $duplicateAttempt || $duplicateOrder;
                
                if ($duplicate) {
                    Log::warning('Duplicate HesabPay transaction', [
                        'transaction_id' => $transactionId,
                        'order' => $orderNumber,
                    ]);
                
                    return response()->json([
                        'success' => true,
                        'message' => 'Duplicate transaction recorded for review'
                    ]);
                }
                
                // ثبت پرداخت موفق در همان تلاش
                $attempt->update([
                    'status' => 'succeeded',
                    'transaction_id' => $transactionId,
                ]);
                
                // اگر سفارش قبلاً پرداخت شده، پرداخت جدید نیازمند بررسی مدیر است.
                if ($order->status === 'paid') {
                    Log::critical('Additional successful payment for paid order', [
                        'order' => $orderNumber,
                        'attempt_id' => $attempt->id,
                        'transaction_id' => $transactionId,
                    ]);
                
                    return response()->json([
                        'success' => true,
                        'message' => 'Additional payment recorded for review'
                    ]);
                }
                
                if ($order->status !== 'pending') {
                    Log::critical('Payment succeeded for non-pending order', [
                        'order' => $orderNumber,
                        'attempt_id' => $attempt->id,
                        'order_status' => $order->status,
                    ]);
                
                    return response()->json([
                        'success' => true,
                        'message' => 'Payment recorded for manual review'
                    ]);
                }
                
                // تأیید سفارش
                $order->update([
                    'status' => 'paid',
                    'payment_transaction_id' => $transactionId,
                    'payment_ref' => $transactionId,
                    'paid_at' => now(),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Payment confirmed'
                ]);
            });
        }

        // پرداخت ناموفق
        if (($data['success'] ?? null) === false) {

            // این نوع خطا لزوماً به معنای پرداخت‌نشدن مشتری نیست.
            if (
                ($data['payment_method'] ?? null) === 'international_card'
                && ($data['failure_stage'] ?? null) === 'merchant_transfer'
            ) {
                Log::warning('HesabPay merchant transfer failure', [
                    'order' => $orderNumber,
                ]);

                return response()->json(['success' => true]);
            }

            $sessionId = $data['session_id'] ?? null;

            if (empty($sessionId)) {
                return response()->json([
                    'error' => 'Session ID missing'
                ], 400);
            }

            return DB::transaction(function () use (
                $orderNumber,
                $sessionId
            ) {

                $order = Order::where('order_number', $orderNumber)
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    return response()->json([
                        'error' => 'Order not found'
                    ], 404);
                }

                if ($order->payment_gateway !== 'hesabpay' || $order->payment_method !== 'online') {
                    return response()->json([
                        'error' => 'Invalid payment gateway or method'
                    ], 400);
                }

                $attempt = PaymentAttempt::where('order_id', $order->id)
                    ->where('gateway', 'hesabpay')
                    ->where('session_id', (string) $sessionId)
                    ->lockForUpdate()
                    ->first();

                if (!$attempt || 
                    (string) $order->payment_session_id !==
                    (string) $sessionId
                ) {
                    Log::warning('HesabPay failed attempt mismatch', [
                        'order' => $orderNumber,
                        'session_id' => $sessionId,
                        'order_session_id'  => $order->payment_session_id,
                    ]);

                    return response()->json([
                        'error' => 'Payment attempt not found'
                    ], 400);
                }

                // رویداد شکست نباید پرداخت موفق قبلی را خراب کند.
                if ($attempt->status === 'succeeded') {
                    Log::warning('Failure event received for successful attempt', [
                        'order' => $orderNumber,
                        'attempt_id' => $attempt->id,
                    ]);

                    return response()->json([
                        'success' => true,
                        'message' => 'Attempt already succeeded'
                    ]);
                }

                // ثبت شکست فقط برای تلاش در انتظار.
                if ($attempt->status === 'pending') {
                    $attempt->update([
                        'status' => 'failed',
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Payment attempt failure recorded'
                ]);
            });
        }

        return response()->json([
            'error' => 'Unknown webhook event'
        ], 400);
    }
}
