<?php

namespace App\Listeners;

use App\Events\DepositRecorded;
use Illuminate\Support\Facades\Log;

class SendDepositNotification
{
    public function handle(DepositRecorded $event): void
    {
        $deposit = $event->deposit;
        $user = $deposit->user;

        Log::info("Notifikasi: User {$user->name} telah mencatat setoran {$deposit->weight_kg} kg sampah {$deposit->wasteType->name}.");
    
    }
}