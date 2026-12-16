<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\GoKwikService;
use App\Services\RazorpayService;
use App\Services\ShiprocketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function razorpay(Request $request, RazorpayService $razorpayService): JsonResponse
    {
        $signature = (string) $request->header('X-Razorpay-Signature', '');
        $rawBody = $request->getContent();

        try {
            $razorpayService->handleWebhook($request->all(), $signature, $rawBody);

            return response()->json(['status' => 'ok']);
        } catch (\Throwable $e) {
            Log::warning('Razorpay webhook rejected or failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(['status' => 'error', 'message' => 'Invalid webhook request.'], 400);
        }
    }

    public function shiprocket(Request $request, ShiprocketService $shiprocketService): JsonResponse
    {
        $expectedToken = (string) (Setting::getValue('shiprocket_webhook_token') ?: config('services.shiprocket.webhook_token', ''));
        $providedToken = (string) $request->header('X-Api-Key', '');
        if ($expectedToken === '' || ! hash_equals($expectedToken, $providedToken)) {
            Log::warning('Shiprocket webhook unauthorized attempt', [
                'ip' => $request->ip(),
            ]);

            return response()->json(['status' => 'unauthorized'], 401);
        }

        try {
            $shiprocketService->handleWebhook($request->all());

            return response()->json(['status' => 'ok']);
        } catch (\Throwable $e) {
            Log::error('Shiprocket webhook processing error', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(['status' => 'error', 'message' => 'Webhook processing failed.'], 500);
        }
    }

    public function gokwik(Request $request, GoKwikService $goKwikService): JsonResponse
    {
        $signature = (string) $request->header('X-GoKwik-Signature', '');
        $rawBody = $request->getContent();
        $payload = $request->all();

        if (! $goKwikService->verifyWebhook($rawBody, $signature, $payload)) {
            Log::warning('GoKwik webhook unauthorized attempt', [
                'ip' => $request->ip(),
            ]);

            return response()->json(['status' => 'unauthorized'], 401);
        }

        try {
            $order = $goKwikService->handleOrderWebhook($payload);

            return response()->json([
                'status' => 'ok',
                'order_number' => $order->order_number,
            ]);
        } catch (\Throwable $e) {
            Log::error('GoKwik webhook processing error', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(['status' => 'error', 'message' => 'Webhook processing failed.'], 500);
        }
    }
}
