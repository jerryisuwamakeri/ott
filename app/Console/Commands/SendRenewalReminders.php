<?php

namespace App\Console\Commands;

use App\Models\StoreSubscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendRenewalReminders extends Command
{
    protected $signature   = 'subscriptions:renewal-reminders';
    protected $description = 'Send renewal reminders for subscriptions expiring in 7 days';

    public function handle(): void
    {
        $expiring = StoreSubscription::with(['store.user'])
            ->where('status', 'active')
            ->whereBetween('expires_at', [now(), now()->addDays(7)])
            ->get();

        $sent = 0;
        foreach ($expiring as $sub) {
            $user = $sub->store?->user;
            if (!$user) continue;

            try {
                $daysLeft = now()->diffInDays($sub->expires_at);
                $type     = ucfirst($sub->type);
                Mail::html(
                    "<h2>Subscription Expiring Soon</h2>
                     <p>Hi {$user->name},</p>
                     <p>Your <strong>{$type} Subscription</strong> for store <strong>{$sub->store->name}</strong> expires in <strong>{$daysLeft} day(s)</strong> on {$sub->expires_at->format('M j, Y')}.</p>
                     <p>Please renew to keep your store active.</p>",
                    fn($m) => $m->to($user->email, $user->name)->subject("⏰ Your {$type} subscription expires in {$daysLeft} day(s)")
                );
                $sent++;
            } catch (\Throwable) {}
        }

        $this->info("Sent {$sent} renewal reminders.");
    }
}
