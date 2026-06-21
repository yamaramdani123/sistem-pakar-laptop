<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diagnosa;

class DiagnosaController extends Controller
{
    public function index()
    {
        $diagnosa = Diagnosa::with('kerusakan')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('admin.diagnosa.index', compact('diagnosa'));
    }

    public function show(Diagnosa $diagnosa)
    {
        $diagnosa->load(['kerusakan', 'detail.gejala']);
        return view('admin.diagnosa.show', compact('diagnosa'));
    }

    public function destroy(Diagnosa $diagnosa)
    {
        $diagnosa->delete();
        return redirect()->route('admin.diagnosa.index')
            ->with('success', 'Riwayat diagnosa berhasil dihapus.');
    }
}
