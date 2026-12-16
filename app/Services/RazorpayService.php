<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentLog;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RazorpayService
{
    protected string $keyId;
    protected string $keySecret;
    protected string $webhookSecret;

    public function __construct()
    {
        $this->keyId = (string) Setting::getValue('razorpay_key_id', config('services.razorpay.key_id', ''));
        $this->keySecret = (string) Setting::getValue('razorpay_key_secret', config('services.razorpay.key_secret', ''));
        $this->webhookSecret = (string) Setting::getValue('razorpay_webhook_secret', config('services.razorpay.webhook_secret', ''));
    }

    public function createOrder(Order $order): array
    {
        if ($this->keyId === '' || $this->keySecret === '') {
            throw new \RuntimeException('Razorpay credentials are not configured.');
        }

        $amountPaise = (int) round((float) $order->total_amount * 100);
        $idempotencyKey = (string) ($order->idempotency_key ?: $order->order_number);

        $response = Http::withBasicAuth($this->keyId, $this->keySecret)
            ->withHeaders([
                'X-Razorpay-Idempotency-Key' => $idempotencyKey,
            ])
            ->timeout(15)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => $amountPaise,
                'currency' => 'INR',
                'receipt' => $order->order_number,
                'payment_capture' => 1,
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Razorpay order creation failed: ' . $response->body());
        }

        $data = $response->json();
        $razorpayOrderId = $data['id'] ?? null;

        PaymentLog::create([
            'order_id' => $order->id,
            'gateway' => 'razorpay',
            'gateway_order_id' => $razorpayOrderId,
            'amount' => $order->total_amount,
            'currency' => 'INR',
            'status' => 'created',
            'payload' => $data,
        ]);

        return [
            'razorpay_order_id' => $razorpayOrderId,
            'key_id' => $this->keyId,
            'amount' => $amountPaise,
            'currency' => 'INR',
        ];
    }

    public function verifySignature(string $razorpayOrderId, string $razorpayPaymentId, string $signature): bool
    {
        if ($this->keySecret === '') {
            return false;
        }

        $expected = hash_hmac('sha256', "{$razorpayOrderId}|{$razorpayPaymentId}", $this->keySecret);

        return hash_equals($expected, $signature);
    }

    public function verifyWebhookSignature(string $rawBody, string $signature): bool
    {
        if ($this->webhookSecret === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $this->webhookSecret);

        return hash_equals($expected, $signature);
    }

    public function handleWebhook(array $payload, string $signature, ?string $rawBody = null): void
    {
        $bodyToVerify = $rawBody ?? json_encode($payload, JSON_UNESCAPED_SLASHES);
        if (! $this->verifyWebhookSignature((string) $bodyToVerify, $signature)) {
            throw new \RuntimeException('Invalid Razorpay webhook signature.');
        }

        $event = $payload['event'] ?? '';
        $paymentEntity = $payload['payload']['payment']['entity'] ?? [];
        $razorpayOrderId = $paymentEntity['order_id'] ?? null;
        $razorpayPaymentId = $paymentEntity['id'] ?? null;

        if (! $razorpayOrderId) {
            return;
        }

        $log = PaymentLog::where('gateway', 'razorpay')
            ->where('gateway_order_id', $razorpayOrderId)
            ->latest()
            ->first();

        $order = $log?->order;
        if (! $order && ! empty($paymentEntity['notes']['order_number'])) {
            $order = Order::where('order_number', $paymentEntity['notes']['order_number'])->first();
        }

        if (in_array($event, ['payment.captured', 'order.paid'], true)) {
            if ($order && $order->payment_status !== 'paid') {
                $order->update([
                    'payment_status' => 'paid',
                    'order_status' => $order->order_status === 'pending' ? 'processing' : $order->order_status,
                ]);

                $this->autoPushToShiprocket($order);
            }

            PaymentLog::updateOrCreate(
                [
                    'gateway' => 'razorpay',
                    'gateway_order_id' => $razorpayOrderId,
                    'gateway_payment_id' => $razorpayPaymentId,
                ],
                [
                    'order_id' => $order?->id,
                    'amount' => isset($paymentEntity['amount']) ? ($paymentEntity['amount'] / 100) : ($order?->total_amount ?? 0),
                    'currency' => $paymentEntity['currency'] ?? 'INR',
                    'status' => 'paid',
                    'payload' => $payload,
                ]
            );
        } elseif ($event === 'payment.failed') {
            if ($order && $order->payment_status === 'pending') {
                $order->update(['payment_status' => 'failed']);
            }

            PaymentLog::create([
                'order_id' => $order?->id,
                'gateway' => 'razorpay',
                'gateway_order_id' => $razorpayOrderId,
                'gateway_payment_id' => $razorpayPaymentId,
                'amount' => $order?->total_amount ?? 0,
                'currency' => 'INR',
                'status' => 'failed',
                'payload' => $payload,
            ]);
        }
    }

    protected function autoPushToShiprocket(Order $order): void
    {
        $shiprocketEnabled = filter_var(Setting::getValue('shiprocket_enabled', false), FILTER_VALIDATE_BOOLEAN);
        $autoPushEnabled = filter_var(Setting::getValue('shiprocket_auto_push', false), FILTER_VALIDATE_BOOLEAN);

        if (! $shiprocketEnabled || ! $autoPushEnabled || $order->courier_order_id) {
            return;
        }

        try {
            app(ShiprocketService::class)->createOrder($order);
        } catch (\Throwable $e) {
            Log::warning('Shiprocket auto-push failed on Razorpay webhook', [
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
