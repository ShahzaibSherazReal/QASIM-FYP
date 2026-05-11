<?php

namespace App\Services\Ai;

use App\Models\FraudLog;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;

class FraudDetectionService
{
    public function logFailedLogin(string $email, ?string $ipAddress, int $recentFailures): void
    {
        $severity = $recentFailures >= 7 ? 'high' : ($recentFailures >= 4 ? 'medium' : 'info');
        FraudLog::query()->create([
            'user_id' => User::query()->where('email', $email)->value('id'),
            'order_id' => null,
            'event_type' => 'failed_login_attempt',
            'severity' => $severity,
            'payload' => [
                'email' => $email,
                'recent_failures' => $recentFailures,
            ],
            'ip_address' => $ipAddress,
        ]);
    }

    public function evaluateOrder(User $user, Order $order, Payment $payment, string $ipAddress): void
    {
        $alerts = [];
        $now = Carbon::now();

        // Abnormal order activity: too many orders in short window
        $ordersLastHour = Order::query()
            ->where('user_id', $user->id)
            ->where('created_at', '>=', $now->copy()->subHour())
            ->count();
        if ($ordersLastHour >= 3) {
            $alerts[] = ['type' => 'abnormal_order_velocity', 'severity' => 'high', 'value' => $ordersLastHour];
        }

        // Suspicious payment size
        if ((float) $payment->amount >= 1200) {
            $alerts[] = ['type' => 'suspicious_payment_amount', 'severity' => 'medium', 'value' => (float) $payment->amount];
        }

        // Multiple IP attempts from account
        $distinctIpsDay = FraudLog::query()
            ->where('user_id', $user->id)
            ->where('created_at', '>=', $now->copy()->subDay())
            ->whereNotNull('ip_address')
            ->distinct('ip_address')
            ->count('ip_address');
        if ($distinctIpsDay >= 3) {
            $alerts[] = ['type' => 'multiple_ip_activity', 'severity' => 'high', 'value' => $distinctIpsDay];
        }

        foreach ($alerts as $alert) {
            FraudLog::query()->create([
                'user_id' => $user->id,
                'order_id' => $order->id,
                'event_type' => $alert['type'],
                'severity' => $alert['severity'],
                'payload' => [
                    'value' => $alert['value'],
                    'order_reference' => $order->reference,
                ],
                'ip_address' => $ipAddress,
            ]);
        }
    }
}

