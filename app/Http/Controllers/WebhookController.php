<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\GoKwikService;
use App\Services\RazorpayService;
use App\Services\ShiprocketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function shiprocket(Request $request, ShiprocketService $shiprocketService): JsonResponse
    {
        $expectedToken = (string) (Setting::getValue('shiprocket_webhook_token') ?: config('services.shiprocket.webhook_token', ''));
        if ($expectedToken !== '') {
            $providedToken = (string) $request->header('X-Api-Key', '');
            if (! hash_equals($expectedToken, $providedToken)) {
                return response()->json(['status' => 'unauthorized'], 401);
            }
        }

        $shiprocketService->handleWebhook($request->all());

        return response()->json(['status' => 'ok']);
    }

    public function gokwik(Request $request, GoKwikService $goKwikService): JsonResponse
    {
        $signature = (string) $request->header('X-GoKwik-Signature', '');
        $rawBody = $request->getContent();
        $payload = $request->all();

        if (! $goKwikService->verifyWebhook($rawBody, $signature, $payload)) {
            return response()->json(['status' => 'unauthorized'], 401);
        }

        $order = $goKwikService->handleOrderWebhook($payload);

        return response()->json([
            'status' => 'ok',
            'order_number' => $order->order_number,
        ]);
    }
}
