<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diagnosa;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('admin.laporan.index');
    }

    public function diagnosaPdf()
    {
        $diagnosa = Diagnosa::with(['kerusakan', 'detail.gejala'])
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = Pdf::loadView('admin.laporan.pdf-diagnosa', compact('diagnosa'));
        return $pdf->download('laporan-diagnosa-' . date('Y-m-d') . '.pdf');
    }

    public function kerusakanPdf()
    {
        $kerusakan = \App\Models\Kerusakan::with('gejala')->get();
        $pdf = Pdf::loadView('admin.laporan.pdf-kerusakan', compact('kerusakan'));
        return $pdf->download('laporan-kerusakan-' . date('Y-m-d') . '.pdf');
    }
}
