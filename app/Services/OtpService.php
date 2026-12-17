<?php

namespace App\Services;

use App\Mail\OtpMail;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public function __construct(protected SmsService $smsService) {}

    public function generateOtp(): string
    {
        $smsDriver = Setting::getValue('sms_driver', 'log');
        if ($smsDriver === 'log' && app()->environment('local')) {
            return '123456';
        }

        return (string) random_int(100000, 999999);
    }

    /**
     * Dispatch OTP via email and/or SMS and return ['sent_via' => [...], 'errors' => [...]].
     */
    public function dispatchUserOtp(string $otp, string $email, string $mobile, string $channel): array
    {
        $sentVia = [];
        $errors = [];

        if ($email !== '' && in_array($channel, ['email', 'both'], true)) {
            try {
                Mail::to($email)->send(new OtpMail($otp));
                $sentVia[] = 'email';
            } catch (\Throwable $e) {
                Log::error('OTP email failed', ['email' => $email, 'error' => $e->getMessage()]);
                $errors[] = 'Email delivery failed. Please try again or check mail settings.';
            }
        }

        if ($mobile !== '' && in_array($channel, ['sms', 'both'], true)) {
            try {
                $dltTemplateId = (string) Setting::getValue('sms_dlt_template_id', '');
                $smsDriver = Setting::getValue('sms_driver', 'log');
                $smsSent = $this->smsService->sendTemplate(
                    '91'.$mobile,
                    'login_otp',
                    [$otp],
                    "Your verification OTP for The Secret Boutique is {$otp}. Valid for 10 minutes. Do not share it with anyone.",
                    $dltTemplateId
                );

                if ($smsSent || ($smsDriver === 'log' && app()->environment('local'))) {
                    $sentVia[] = 'sms';
                } else {
                    $errors[] = 'SMS delivery failed. Please verify SMS gateway settings.';
                }
            } catch (\Throwable $e) {
                Log::error('OTP SMS failed', ['mobile' => $mobile, 'error' => $e->getMessage()]);
                $errors[] = 'SMS delivery failed. Please try again.';
            }
        }

        return ['sent_via' => $sentVia, 'errors' => $errors];
    }

    public function storeUserOtpSession(string $otp, string $email, string $mobile): void
    {
        session([
            'otp_code_hash' => Hash::make($otp),
            'otp_email' => $email,
            'otp_mobile' => $mobile,
            'otp_expires_at' => now()->addMinutes(10)->timestamp,
            'otp_attempts' => 0,
        ]);
    }

    public function clearUserOtpSession(): void
    {
        session()->forget(['otp_code_hash', 'otp_email', 'otp_mobile', 'otp_expires_at', 'otp_attempts']);
    }

    public function dispatchAdminOtp(string $otp, string $mobile): bool
    {
        $smsDriver = Setting::getValue('sms_driver', 'log');
        if ($smsDriver === 'log' && app()->environment('local')) {
            Log::info('Admin OTP (local log driver)', ['mobile' => $mobile]);

            return true;
        }

        try {
            $dltTemplateId = (string) Setting::getValue('sms_dlt_template_id', '');

            return $this->smsService->sendTemplate(
                '91'.$mobile,
                'login_otp',
                [$otp],
                "Your Admin OTP for The Secret Boutique is {$otp}. Valid for 10 minutes.",
                $dltTemplateId
            );
        } catch (\Throwable $e) {
            Log::error('Admin OTP SMS failed', ['mobile' => $mobile, 'error' => $e->getMessage()]);

            return false;
        }
    }

    public function storeAdminOtpSession(string $otp, string $mobile): void
    {
        session([
            'admin_otp_code_hash' => Hash::make($otp),
            'admin_otp_mobile' => $mobile,
            'admin_otp_expires_at' => now()->addMinutes(10)->timestamp,
            'admin_otp_attempts' => 0,
        ]);
    }

    public function clearAdminOtpSession(): void
    {
        session()->forget(['admin_otp_code_hash', 'admin_otp_mobile', 'admin_otp_expires_at', 'admin_otp_attempts']);
    }
}
