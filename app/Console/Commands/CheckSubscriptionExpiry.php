<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckSubscriptionExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscription:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired premium subscriptions and deactivate them';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired subscriptions...');

        // Find users who are premium BUT their expiry date has passed
        $expiredUsers = User::where('is_premium', true)
            ->whereNotNull('premium_expires_at')
            ->where('premium_expires_at', '<=', now())
            ->get();

        if ($expiredUsers->isEmpty()) {
            $this->info('No expired subscriptions found.');
            return;
        }

        $count = 0;
        foreach ($expiredUsers as $user) {
            $user->update([
                'is_premium' => false,
                'premium_expires_at' => null, // Optional: Clear the date or keep it for history
            ]);
            
            Log::info("Subscription expired for user: {$user->id} - {$user->email}");
            $count++;
        }

        $this->info("Successfully expired {$count} subscriptions.");
    }
}
