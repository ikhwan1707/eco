<?php

namespace App\Http\Controllers;


use App\Models\CommunityReport;
use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteType;
use App\Models\Bank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalWarga = User::where('role', 'warga')->count();
        $totalDeposits = Deposit::count();
        $totalWeight = Deposit::where('status', 'verified')->sum('weight_kg');
        $totalCo2 = Deposit::where('status', 'verified')
            ->join('waste_types', 'deposits.waste_type_id', '=', 'waste_types.id')
            ->sum(DB::raw('weight_kg * waste_types.co2_factor'));
        $totalSaving = Deposit::where('status', 'verified')
            ->join('waste_types', 'deposits.waste_type_id', '=', 'waste_types.id')
            ->sum(DB::raw('weight_kg * waste_types.reward_per_kg'));

        return view('admin.dashboard', compact('totalUsers', 'totalWarga', 'totalDeposits', 'totalWeight', 'totalCo2', 'totalSaving'));
    }

    public function users()
    {
        $users = User::paginate(20);
        return view('admin.users', compact('users'));
    }

    public function deposits()
    {
        $deposits = Deposit::with(['user', 'wasteType'])->orderBy('created_at', 'desc')->paginate(30);
        return view('admin.deposits', compact('deposits'));
    }

    public function reports()
    {
        $reports = CommunityReport::orderBy('period_start', 'desc')->paginate(10);
        return view('admin.reports', compact('reports'));
    }

    public function generateReport(Request $request)
    {
        $request->validate([
            'rw_name' => 'required|string',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
        ]);

        // Hitung agregat dari deposits
        $query = Deposit::where('status', 'verified')
            ->join('users', 'deposits.user_id', '=', 'users.id')
            ->join('waste_types', 'deposits.waste_type_id', '=', 'waste_types.id')
            ->where('users.rw_name', $request->rw_name)
            ->whereBetween('deposit_date', [$request->period_start, $request->period_end]);

        $totalWeight = $query->sum('weight_kg');
        $totalCo2 = $query->sum(DB::raw('weight_kg * waste_types.co2_factor'));
        $totalSaving = $query->sum(DB::raw('weight_kg * waste_types.reward_per_kg'));

        $report = CommunityReport::create([
            'rw_name' => $request->rw_name,
            'period_start' => $request->period_start,
            'period_end' => $request->period_end,
            'total_weight' => $totalWeight,
            'total_co2' => $totalCo2,
            'total_saving' => $totalSaving,
        ]);

        return redirect()->route('admin.reports')->with('success', 'Laporan berhasil digenerate.');
    }

    public function mitra()
    {
        
        $pendingBanks = User::where('role', 'mitra')
            ->where('is_approved', false)
            ->orderBy('created_at', 'asc')
            ->paginate(10);

       
        $approvedBanks = User::where('role', 'mitra')
            ->where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.mitra', compact('pendingBanks', 'approvedBanks'));
    }

    public function approveBank($id)
    {
        $user = User::findOrFail($id);
        if ($user->role == 'mitra') {
            $user->is_approved = true;
            $user->save();
            return back()->with('success', 'Bank sampah "' . $user->name . '" telah disetujui.');
        }
        return back()->with('error', 'User bukan bank sampah.');
    }

    
    
    public function showDeposit(Deposit $deposit)
    {
        return view('admin.deposits-show', compact('deposit'));
    }

    public function destroyDeposit(Deposit $deposit)
    {
        $deposit->delete();
        return redirect()->route('admin.deposits')->with('success', 'Setoran dihapus.');
    }

    public function create() {
     return view('admin.mitra.create');   
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'address' => 'nullable|string',
            'contact' => 'nullable|string|max:15',
            'operation_hours' => 'nullable|string|max:100',
        ]);

        Bank::create($validated);

        return redirect()->route('admin.mitra')
            ->with('success', 'Bank sampah berhasil ditambahkan.');
    }
    public function edit(Bank $bank)
    {
       dd("halo");
    }
    public function update(Request $request, Bank $bank)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'address' => 'nullable|string',
            'contact' => 'nullable|string|max:15',
            'operation_hours' => 'nullable|string|max:100',
        ]);

        $bank->update($validated);

        return redirect()->route('admin.mitra')
            ->with('success', 'Bank sampah berhasil diperbarui.');
    }

    public function destroy(Bank $bank)
    {
        // Cek apakah bank sudah memiliki relasi deposit
        if ($bank->deposits()->count() > 0) {
            return back()->with('error', 'Bank tidak dapat dihapus karena sudah memiliki setoran.');
        }
        $bank->delete();
        return back()->with('success', 'Bank sampah dihapus.');
    }
}