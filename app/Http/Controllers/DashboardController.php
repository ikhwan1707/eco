<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isBank()) {
            return redirect()->route('mitra.dashboard');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $deposits = Deposit::where('user_id', $user->id)
            ->where('status', 'verified')
            ->with('wasteType')
            ->get();

        $totalWeight = $deposits->sum('weight_kg');
        
        $totalCo2 = $deposits->sum(function ($d) {
            return $d->weight_kg * $d->wasteType->co2_factor;
        });
        $totalPoints = $deposits->sum(function ($d) {
            return $d->weight_kg * $d->wasteType->reward_per_kg;
        });

        $recentDeposits = Deposit::where('user_id', $user->id)
            ->orderBy('deposit_date', 'desc')
            ->limit(10)
            ->with('wasteType')
            ->get();

        return view('dashboard', compact('totalWeight', 'totalCo2', 'totalPoints', 'recentDeposits'));
    }
}