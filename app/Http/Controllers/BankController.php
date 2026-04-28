<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Deposit;
use Illuminate\Http\Request;

class BankController extends Controller
{
    public function dashboard()
    {
        $bank = auth()->user()->bank;

        // Jika user bukan bank atau belum memiliki bank, redirect atau tampilkan error
        if (!$bank) {
            return redirect()->route('dashboard')->with('error', 'Akun bank tidak valid. Hubungi admin.');
        }

        // Filter deposit berdasarkan bank_id
        $pendingDeposits = Deposit::where('bank_id', $bank->id)
            ->where('status', 'pending')
            ->with(['user', 'wasteType'])
            ->orderBy('deposit_date', 'desc')
            ->paginate(15);

        $verifiedCount = Deposit::where('bank_id', $bank->id)
            ->where('status', 'verified')
            ->count();

        $pendingCount = Deposit::where('bank_id', $bank->id)
            ->where('status', 'pending')
            ->count();

        $totalWeight = Deposit::where('bank_id', $bank->id)
            ->where('status', 'verified')
            ->sum('weight_kg');

        return view('mitra.dashboard', compact('pendingDeposits', 'verifiedCount', 'pendingCount', 'totalWeight', 'bank'));
    }

    public function verify($id)
    {
        $deposit = Deposit::findOrFail($id);
        if ($deposit->status !== 'pending') {
            return back()->with('error', 'Setoran sudah diverifikasi/ditolak.');
        }

        $deposit->status = 'verified';
        $deposit->save();

        // Event bisa dipanggil lagi untuk update statistik user
        event(new \App\Events\DepositRecorded($deposit));

        return back()->with('success', 'Setoran berhasil diverifikasi.');
    }

    public function reject($id)
    {
        $deposit = Deposit::findOrFail($id);
        if ($deposit->status !== 'pending') {
            return back()->with('error', 'Setoran sudah diproses.');
        }

        $deposit->status = 'rejected';
        $deposit->save();

        return back()->with('success', 'Setoran ditolak.');
    }

    public function history()
    {
        $verifiedDeposits = Deposit::where('status', 'verified')
            ->with(['user', 'wasteType'])
            ->orderBy('deposit_date', 'desc')
            ->paginate(20);

        return view('mitra.history', compact('verifiedDeposits'));
    }
}