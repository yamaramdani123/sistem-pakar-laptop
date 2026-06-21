<?php

namespace App\Services;

use App\Models\BasisPengetahuan;
use App\Models\Diagnosa;
use App\Models\DiagnosaDetail;
use App\Models\Gejala;
use Illuminate\Support\Collection;

class CertaintyFactorService
{
    public function hitung(array $gejalaTerpilih): array
    {
        $basisPengetahuan = BasisPengetahuan::with(['kerusakan', 'gejala'])->get()->groupBy('kerusakan_id');

        $hasil = [];

        foreach ($basisPengetahuan as $kerusakanId => $rules) {
            $kerusakan = $rules->first()->kerusakan;
            $cfGejala = [];

            foreach ($rules as $rule) {
                $gejalaId = $rule->gejala_id;
                if (isset($gejalaTerpilih[$gejalaId])) {
                    $cfUser = (float) $gejalaTerpilih[$gejalaId];
                    $cfPakar = (float) $rule->gejala->cf_pakar;
                    $cfGejala[] = [
                        'gejala_id' => $gejalaId,
                        'cf_user' => $cfUser,
                        'cf_pakar' => $cfPakar,
                        'cf_hasil' => $cfUser * $cfPakar,
                    ];
                }
            }

            if (count($cfGejala) > 0) {
                $cfCombine = $this->cfCombine($cfGejala);
                $hasil[] = [
                    'kerusakan' => $kerusakan,
                    'cf_gejala' => $cfGejala,
                    'cf_combine' => $cfCombine,
                    'persentase' => round($cfCombine * 100, 2),
                ];
            }
        }

        usort($hasil, function ($a, $b) {
            return $b['cf_combine'] <=> $a['cf_combine'];
        });

        return $hasil;
    }

    private function cfCombine(array $cfGejala): float
    {
        $cfOld = 0;

        foreach ($cfGejala as $item) {
            $cfNew = $item['cf_hasil'];
            if ($cfOld == 0) {
                $cfOld = $cfNew;
            } else {
                $cfOld = $cfOld + $cfNew * (1 - $cfOld);
            }
        }

        return round($cfOld, 4);
    }

    public function simpanHasil(array $hasilPerhitungan): Diagnosa
    {
        $hasilTertinggi = $hasilPerhitungan[0] ?? null;

        $diagnosa = Diagnosa::create([
            'hasil_kerusakan_id' => $hasilTertinggi ? $hasilTertinggi['kerusakan']->id : null,
            'nilai_cf' => $hasilTertinggi ? $hasilTertinggi['cf_combine'] : 0,
            'persentase' => $hasilTertinggi ? $hasilTertinggi['persentase'] : 0,
        ]);

        if ($hasilTertinggi) {
            foreach ($hasilTertinggi['cf_gejala'] as $item) {
                DiagnosaDetail::create([
                    'diagnosa_id' => $diagnosa->id,
                    'gejala_id' => $item['gejala_id'],
                    'cf_user' => $item['cf_user'],
                    'cf_hasil' => $item['cf_hasil'],
                ]);
            }
        }

        return $diagnosa;
    }
}
