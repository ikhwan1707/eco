<?php

namespace App\Http\Controllers;

use App\Events\DepositRecorded;
use App\Models\Bank;
use App\Models\Deposit;
use App\Models\WasteType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepositController extends Controller
{
    public function index()
    {
        $deposits = Deposit::where('user_id', Auth::id())
            ->orderBy('deposit_date', 'desc')
            ->with('wasteType')
            ->paginate(15);
        return view('warga.deposits.index', compact('deposits'));
    }

    public function create(Request $request)
    {
        $wasteTypes = WasteType::where('is_active', true)->get();
        $selectedBankId = $request->query('bank_id'); // ambil dari URL

        $banks = Bank::whereHas('user', function ($q) {
            $q->where('is_approved', true);
        })->orWhereDoesntHave('user')->get(); // bank yang sudah disetujui atau tanpa user

        $selectedBank = null;
        if ($selectedBankId) {
            $selectedBank = Bank::find($selectedBankId);
        }

        return view('warga.deposits.create', compact('wasteTypes', 'banks', 'selectedBank'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'waste_type_id' => 'required|exists:waste_types,id',
            'bank_id' => 'required|exists:banks,id',
            'weight_kg' => 'required|numeric|min:0.1',
            'deposit_date' => 'required|date',
            'photo_url' => 'nullable|url',
            'notes' => 'nullable|string',
            'ai_scanned' => 'sometimes|boolean',
        ]);

        $wasteType = WasteType::find($request->waste_type_id);
        $co2Saved = $request->weight_kg * $wasteType->co2_factor;
        $points = $request->weight_kg * $wasteType->reward_per_kg;
        
        $deposit = Deposit::create([
            'user_id' => Auth::id(),
            'waste_type_id' => $request->waste_type_id,
            'bank_id' => $request->bank_id,
            'weight_kg' => $request->weight_kg,
            'deposit_date' => $request->deposit_date,
            'photo_url' => $request->photo_url,
            'notes' => $request->notes,
            'status' => 'pending',
            'ai_scanned' => $request->ai_scanned ?? false,
            'co2_saved' => $co2Saved,
            'points' => $points,
        ]);

        event(new DepositRecorded($deposit));

        return redirect()->route('warga.deposits.index')->with('success', 'Setoran berhasil dicatat, menunggu verifikasi.');
    }

    public function show(Deposit $deposit)
    {
        if ($deposit->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        return view('warga.deposits.show', compact('deposit'));
    }

    public function edit(Deposit $deposit)
    {
        if ($deposit->user_id !== Auth::id()) {
            abort(403);
        }
        $wasteTypes = WasteType::where('is_active', true)->get();
        return view('warga.deposits.edit', compact('deposit', 'wasteTypes'));
    }

    public function update(Request $request, Deposit $deposit)
    {
        if ($deposit->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'waste_type_id' => 'required|exists:waste_types,id',
            'weight_kg' => 'required|numeric|min:0.1',
            'deposit_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $deposit->update($request->only(['waste_type_id', 'weight_kg', 'deposit_date', 'notes']));

        return redirect()->route('deposits.index')->with('success', 'Setoran diperbarui.');
    }

    public function destroy(Deposit $deposit)
    {
        if ($deposit->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        $deposit->delete();
        return redirect()->route('deposits.index')->with('success', 'Setoran dihapus.');
    }
}