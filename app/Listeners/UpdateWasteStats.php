<?php

namespace App\Listeners;

use App\Events\DepositRecorded;

class UpdateWasteStats
{
    public function handle(DepositRecorded $event): void
    {
        $user = $event->deposit->user;
        $stats = $user->deposits()
            ->where('status', 'verified')
            ->selectRaw('SUM(weight_kg) as total_weight, SUM(co2_saved) as total_co2, SUM(points) as total_points')
            ->first();

        
        cache()->put("user_stats_{$user->id}", $stats, 3600);
    }
}