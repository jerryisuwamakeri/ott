<?php

namespace App\Console\Commands;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Console\Command;

class UpdateSpamScores extends Command
{
    protected $signature   = 'users:update-spam-scores';
    protected $description = 'Recalculate spam scores for all users';

    public function handle(): void
    {
        $threshold = (int) AppSetting::get('spam_score_threshold', 50);

        User::where('role', '!=', 'admin')->chunk(100, function ($users) use ($threshold) {
            foreach ($users as $user) {
                $score = 0;

                // No email verification
                if (!$user->email_verified_at) $score += 20;

                // Account less than 1 day old
                if ($user->created_at->diffInHours(now()) < 24) $score += 10;

                // High number of reports filed against them
                $reportCount = \App\Models\Report::where('subject_type', 'App\Models\User')
                    ->where('subject_id', $user->id)
                    ->where('status', '!=', 'dismissed')
                    ->count();
                $score += min($reportCount * 15, 40);

                // Suspended user
                if (!$user->is_active) $score += 15;

                $user->update(['spam_score' => min($score, 100)]);
            }
        });

        $flagged = User::where('spam_score', '>=', $threshold)->count();
        $this->info("Spam scores updated. {$flagged} users flagged above threshold {$threshold}.");
    }
}
