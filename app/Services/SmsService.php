<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\SmsLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function send(string $phone, string $message, ?string $dltTemplateId = null): bool
    {
        $driver = Setting::getValue('sms_driver', config('services.sms.driver', 'log'));

        try {
            if ($driver === 'custom') {
                $urlTemplate = Setting::getValue('sms_custom_url') ?: config('services.sms.custom_url');
                if (! $urlTemplate) {
                    throw new \RuntimeException('SMS custom_url is not configured.');
                }

                $url = str_replace(
                    ['{{number}}', '{{message}}', '{{dlt_template_id}}'],
                    [urlencode($phone), urlencode($message), urlencode((string) $dltTemplateId)],
                    $urlTemplate
                );

                $method = strtoupper((string) (Setting::getValue('sms_custom_method') ?: config('services.sms.custom_method', 'GET')));
                $response = $method === 'POST' ? Http::timeout(10)->post($url) : Http::timeout(10)->get($url);

                SmsLog::create([
                    'phone' => $phone,
                    'message' => $message,
                    'template_id' => $dltTemplateId,
                    'provider' => 'custom',
                    'status' => $response->successful() ? 'sent' : 'failed',
                    'response_payload' => ['status' => $response->status(), 'body' => $response->body()],
                ]);

                return $response->successful();
            }

            if ($driver === 'twilio') {
                $sid = config('services.sms.twilio_sid');
                $token = config('services.sms.twilio_token');
                $from = config('services.sms.twilio_from');

                $response = Http::withBasicAuth((string) $sid, (string) $token)
                    ->asForm()
                    ->timeout(10)
                    ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                        'From' => $from,
                        'To' => $phone,
                        'Body' => $message,
                    ]);

                SmsLog::create([
                    'phone' => $phone,
                    'message' => $message,
                    'template_id' => $dltTemplateId,
                    'provider' => 'twilio',
                    'status' => $response->successful() ? 'sent' : 'failed',
                    'response_payload' => $response->json() ?? ['body' => $response->body()],
                ]);

                return $response->successful();
            }

            Log::info('[SMS][log]', [
                'phone' => $phone,
                'message' => $message,
                'template_id' => $dltTemplateId,
            ]);

            SmsLog::create([
                'phone' => $phone,
                'message' => $message,
                'template_id' => $dltTemplateId,
                'provider' => 'log',
                'status' => 'sent',
                'response_payload' => ['logged' => true],
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::error('SmsService error: ' . $e->getMessage());

            SmsLog::create([
                'phone' => $phone,
                'message' => $message,
                'template_id' => $dltTemplateId,
                'provider' => (string) $driver,
                'status' => 'failed',
                'response_payload' => ['error' => $e->getMessage()],
            ]);

            return false;
        }
    }
}
