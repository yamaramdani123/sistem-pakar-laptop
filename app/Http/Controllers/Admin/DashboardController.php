<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diagnosa;
use App\Models\Gejala;
use App\Models\Kerusakan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDiagnosa = Diagnosa::count();
        $totalKerusakan = Kerusakan::count();
        $totalGejala = Gejala::count();

        $kerusakanTerbanyak = Diagnosa::select('hasil_kerusakan_id', DB::raw('count(*) as total'))
            ->with('kerusakan')
            ->groupBy('hasil_kerusakan_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $diagnosaBulanan = Diagnosa::select(
            DB::raw('MONTH(created_at) as bulan'),
            DB::raw('YEAR(created_at) as tahun'),
            DB::raw('count(*) as total')
        )
            ->whereYear('created_at', date('Y'))
            ->groupBy('tahun', 'bulan')
            ->orderBy('bulan')
            ->get();

        return view('admin.dashboard', compact(
            'totalDiagnosa',
            'totalKerusakan',
            'totalGejala',
            'kerusakanTerbanyak',
            'diagnosaBulanan'
        ));
    }
}
