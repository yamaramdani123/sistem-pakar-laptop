<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Services\CertaintyFactorService;
use Illuminate\Http\Request;

class DiagnosaController extends Controller
{
    protected CertaintyFactorService $cfService;

    public function __construct(CertaintyFactorService $cfService)
    {
        $this->cfService = $cfService;
    }

    public function index()
    {
        $gejala = Gejala::all();
        return view('diagnosa.index', compact('gejala'));
    }

    public function proses(Request $request)
    {
        $request->validate([
            'gejala' => 'required|array|min:1',
            'gejala.*' => 'required|numeric|in:0,0.2,0.4,0.6,0.8,1',
        ]);

        $gejalaTerpilih = $request->input('gejala', []);

        $hasil = $this->cfService->hitung($gejalaTerpilih);

        if (empty($hasil)) {
            return redirect()->route('diagnosa.index')
                ->with('error', 'Tidak ada gejala yang cocok dengan basis pengetahuan.');
        }

        $diagnosa = $this->cfService->simpanHasil($hasil);

        return redirect()->route('diagnosa.hasil', $diagnosa->id);
    }

    public function hasil($id)
    {
        $diagnosa = \App\Models\Diagnosa::with(['kerusakan', 'detail.gejala'])->findOrFail($id);
        return view('diagnosa.hasil', compact('diagnosa'));
    }

    public function riwayat()
    {
        $diagnosa = \App\Models\Diagnosa::with('kerusakan')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('diagnosa.riwayat', compact('diagnosa'));
    }
}
