<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentLog;
use App\Models\SmsLog;
use Illuminate\View\View;

class LogController extends Controller
{
    public function smsLogs(): View
    {
        $logs = SmsLog::latest()->paginate(30);

        return view('admin.logs.index', [
            'pageTitle' => 'SMS Logs',
            'logs' => $logs,
        ]);
    }

    public function paymentLogs(): View
    {
        $logs = PaymentLog::with('order')->latest()->paginate(30);

        return view('admin.logs.index', [
            'pageTitle' => 'Payment Logs',
            'logs' => $logs,
        ]);
    }
}
