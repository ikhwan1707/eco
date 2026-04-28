<?php

namespace App\Http\Controllers;

use App\Models\AiScanLog;
use App\Models\WasteType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AIScanController extends Controller
{
    public function index()
    {
        $wasteTypes = WasteType::where('is_active', true)->get();
        return view('warga.ai-scan', compact('wasteTypes'));
    }

    // Simulasi deteksi AI (untuk keperluan demo)
    public function detect(Request $request)
    {
        $request->validate([
            'image' => 'required|string', // base64 gambar
        ]);

       
        $dummyMappings = [
            'bottle' => 'Plastik',
            'can' => 'Logam',
            'newspaper' => 'Kertas',
            'banana' => 'Organik',
            'glass' => 'Kaca',
        ];

        $randomLabel = array_rand($dummyMappings);
        $mappedWaste = $dummyMappings[$randomLabel];
        $confidence = rand(70, 98) / 100;

        // Cari waste_type_id
        $wasteType = WasteType::where('name', $mappedWaste)->first();

        // Simpan log
        AiScanLog::create([
            'user_id' => Auth::id(),
            'image_url' => null, // jika tidak disimpan
            'detected_label' => $randomLabel,
            'mapped_waste_type' => $mappedWaste,
            'confidence' => $confidence,
        ]);

        return response()->json([
            'success' => true,
            'detected_label' => $randomLabel,
            'confidence' => $confidence,
            'waste_type_id' => $wasteType ? $wasteType->id : null,
            'waste_type_name' => $mappedWaste,
        ]);
    }
}