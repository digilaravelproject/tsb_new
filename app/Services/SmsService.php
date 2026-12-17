<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\SmsLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Default DLT template definitions used when no custom templates are saved yet.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultTemplates(): array
    {
        return [
            [
                'key' => 'login_otp',
                'name' => 'Login OTP',
                'template_id' => '',
                'message' => 'Dear user, Your OTP for login is {#number#}. Do not share this OTP with anyone. THE SECRET BOUTIQUE',
                'active' => true,
            ],
            [
                'key' => 'sms_verification',
                'name' => 'Phone Verification OTP',
                'template_id' => '',
                'message' => 'Your phone verification code is: {#var#}, THE SECRET BOUTIQUE!',
                'active' => true,
            ],
            [
                'key' => 'password_reset',
                'name' => 'Password Reset Code',
                'template_id' => '',
                'message' => 'Your account recovery code is: {#var#}. THE SECRET BOUTIQUE!',
                'active' => true,
            ],
            [
                'key' => 'welcome',
                'name' => 'Welcome Message',
                'template_id' => '',
                'message' => 'Hello {#alp#}, welcome to THE SECRET BOUTIQUE! Your registration is complete. Thank you for choosing us.',
                'active' => true,
            ],
            [
                'key' => 'order_placed',
                'name' => 'Order Placed',
                'template_id' => '',
                'message' => "Dear {#alp#}, Your order has been successfully placed and is now being processed. You'll receive your products soon. Order Id:{#alp#}, THE SECRET BOUTIQUE.",
                'active' => true,
            ],
            [
                'key' => 'order_process',
                'name' => 'Order Process Alert',
                'template_id' => '',
                'message' => 'Greetings from THE SECRET BOUTIQUE! Order ID: {#alp#} Your order is being processed and will be dispatched soon. Thank you for choosing THE SECRET BOUTIQUE.',
                'active' => true,
            ],
            [
                'key' => 'order_dispatched',
                'name' => 'Order Dispatched Alert',
                'template_id' => '',
                'message' => 'Greetings from THE SECRET BOUTIQUE! Your Order has been dispatched please receive your products. Your Order ID: {#var#}',
                'active' => true,
            ],
            [
                'key' => 'order_shipped',
                'name' => 'Order Shipped (with Tracking)',
                'template_id' => '',
                'message' => 'Your order {#alp#} has been shipped. Tracking ID: {#alp#} - THE SECRET BOUTIQUE',
                'active' => true,
            ],
            [
                'key' => 'support_reply',
                'name' => 'Support Ticket Reply',
                'template_id' => '',
                'message' => 'Your support ticket #{#num#} ({#alp#}) has received a reply. Log in to THE SECRET BOUTIQUE to view the response.',
                'active' => true,
            ],
        ];
    }

    /**
     * Get configured DLT templates merged with defaults.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTemplates(): array
    {
        $raw = Setting::getValue('sms_templates', '');
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && $decoded !== []) {
                return array_values($decoded);
            }
        }

        return self::defaultTemplates();
    }

    /**
     * Send an SMS using a configured DLT template key, with optional fallback message/template ID.
     *
     * @param  array<int, string>  $variables
     */
    public function sendTemplate(
        string $phone,
        string $eventKey,
        array $variables = [],
        ?string $fallbackMessage = null,
        ?string $fallbackTemplateId = null
    ): bool {
        $template = collect($this->getTemplates())
            ->first(fn (array $item): bool => ($item['key'] ?? '') === $eventKey && ! empty($item['active']));

        if (is_array($template) && ! empty($template['message'])) {
            $compiledMessage = $this->compileTemplateMessage((string) $template['message'], $variables);
            $templateId = trim((string) ($template['template_id'] ?? ''));

            if ($templateId === '') {
                $templateId = (string) ($fallbackTemplateId ?: Setting::getValue('sms_dlt_template_id', ''));
            }

            return $this->send($phone, $compiledMessage, $templateId !== '' ? $templateId : null);
        }

        if ($fallbackMessage !== null && $fallbackMessage !== '') {
            return $this->send($phone, $fallbackMessage, $fallbackTemplateId);
        }

        return false;
    }

    /**
     * Replace DLT placeholders ({#var#}, {#number#}, {#num#}, {#alp#}) sequentially with values.
     *
     * @param  array<int, string>  $variables
     */
    public function compileTemplateMessage(string $templateMessage, array $variables): string
    {
        $index = 0;

        return (string) preg_replace_callback('/\{#(?:var|number|num|alp)#\}/i', function () use ($variables, &$index): string {
            $replacement = $variables[$index] ?? '';
            $index++;

            return (string) $replacement;
        }, $templateMessage);
    }

    public function send(string $phone, string $message, ?string $dltTemplateId = null): bool
    {
        $driver = Setting::getValue('sms_driver', config('services.sms.driver', 'log'));
        $resolvedTemplateId = trim((string) ($dltTemplateId ?: Setting::getValue('sms_dlt_template_id', '')));

        try {
            if ($driver === 'custom') {
                $urlTemplate = trim((string) (Setting::getValue('sms_custom_url') ?: config('services.sms.custom_url')));
                if ($urlTemplate === '') {
                    throw new \RuntimeException('SMS custom_url is not configured.');
                }

                $senderId = (string) Setting::getValue('sms_sender_id', config('services.sms.sender_id', 'SECBTQ'));
                $entityId = (string) Setting::getValue('sms_entity_id', '');
                $apiToken = (string) Setting::getValue('sms_api_token', '');

                $url = str_replace(
                    ['{{number}}', '{{message}}', '{{dlt_template_id}}', '{{sender_id}}', '{{entity_id}}', '{{api_token}}'],
                    [
                        urlencode($phone),
                        urlencode($message),
                        urlencode($resolvedTemplateId),
                        urlencode($senderId),
                        urlencode($entityId),
                        urlencode($apiToken),
                    ],
                    $urlTemplate
                );

                $method = strtoupper((string) (Setting::getValue('sms_custom_method') ?: config('services.sms.custom_method', 'GET')));
                $response = $method === 'POST' ? Http::timeout(10)->post($url) : Http::timeout(10)->get($url);

                SmsLog::create([
                    'phone' => $phone,
                    'message' => $message,
                    'template_id' => $resolvedTemplateId !== '' ? $resolvedTemplateId : null,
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
                    'template_id' => $resolvedTemplateId !== '' ? $resolvedTemplateId : null,
                    'provider' => 'twilio',
                    'status' => $response->successful() ? 'sent' : 'failed',
                    'response_payload' => $response->json() ?? ['body' => $response->body()],
                ]);

                return $response->successful();
            }

            Log::info('[SMS][log]', [
                'phone' => $phone,
                'message' => $message,
                'template_id' => $resolvedTemplateId,
            ]);

            SmsLog::create([
                'phone' => $phone,
                'message' => $message,
                'template_id' => $resolvedTemplateId !== '' ? $resolvedTemplateId : null,
                'provider' => 'log',
                'status' => 'sent',
                'response_payload' => ['logged' => true],
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::error('SmsService error: '.$e->getMessage());

            SmsLog::create([
                'phone' => $phone,
                'message' => $message,
                'template_id' => $resolvedTemplateId !== '' ? $resolvedTemplateId : null,
                'provider' => (string) $driver,
                'status' => 'failed',
                'response_payload' => ['error' => $e->getMessage()],
            ]);

            return false;
        }
    }
}
