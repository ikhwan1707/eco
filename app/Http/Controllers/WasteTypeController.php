<?php

namespace App\Http\Controllers;

use App\Models\WasteType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WasteTypeController extends Controller
{
    public function index()
    {
        $wasteTypes = WasteType::paginate(10);
        return view('admin.waste-types.index', compact('wasteTypes'));
    }

    public function create()
    {
        return view('admin.waste-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:waste_types',
            'co2_factor' => 'required|numeric|min:0',
            'reward_per_kg' => 'required|numeric|min:0',
        ]);
        WasteType::create($request->all());
        return redirect()->route('admin.waste-types.index')->with('success', 'Jenis sampah ditambahkan.');
    }

    public function edit(WasteType $wasteType)
    {
        return view('admin.waste-types.edit', compact('wasteType'));
    }

    public function update(Request $request, WasteType $wasteType)
    {
        $request->validate([
            'name' => 'required|string|unique:waste_types,name,' . $wasteType->id,
            'co2_factor' => 'required|numeric|min:0',
            'reward_per_kg' => 'required|numeric|min:0',
        ]);
        $wasteType->update($request->all());
        return redirect()->route('admin.waste-types.index')->with('success', 'Data diperbarui.');
    }

    public function destroy(WasteType $wasteType)
    {
        $wasteType->delete();
        return back()->with('success', 'Jenis sampah dihapus.');
    }
}