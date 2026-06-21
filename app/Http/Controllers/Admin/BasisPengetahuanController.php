<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BasisPengetahuan;
use App\Models\Gejala;
use App\Models\Kerusakan;
use Illuminate\Http\Request;

class BasisPengetahuanController extends Controller
{
    public function index()
    {
        $basisPengetahuan = BasisPengetahuan::with(['kerusakan', 'gejala'])->get();
        return view('admin.basis-pengetahuan.index', compact('basisPengetahuan'));
    }

    public function create()
    {
        $kerusakan = Kerusakan::all();
        $gejala = Gejala::all();
        return view('admin.basis-pengetahuan.create', compact('kerusakan', 'gejala'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kerusakan_id' => 'required|exists:kerusakan,id',
            'gejala_id' => 'required|exists:gejala,id',
        ]);

        $exists = BasisPengetahuan::where('kerusakan_id', $request->kerusakan_id)
            ->where('gejala_id', $request->gejala_id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'Basis pengetahuan sudah ada.')
                ->withInput();
        }

        BasisPengetahuan::create($request->all());

        return redirect()->route('admin.basis-pengetahuan.index')
            ->with('success', 'Basis pengetahuan berhasil ditambahkan.');
    }

    public function destroy(BasisPengetahuan $basisPengetahuan)
    {
        $basisPengetahuan->delete();
        return redirect()->route('admin.basis-pengetahuan.index')
            ->with('success', 'Basis pengetahuan berhasil dihapus.');
    }
}
