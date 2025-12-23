<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Alternatif;

class SPKService
{
    public function hitungSAW()
    {
        $alternatif = Alternatif::with('nilai')->get();
        $kriteria   = Kriteria::all();

        /*
        |==================================================
        | 1. Matriks Keputusan (X)
        |==================================================
        */
        $X = [];
        foreach ($alternatif as $alt) {
            foreach ($kriteria as $k) {
                $X[$alt->id][$k->id] =
                    $alt->nilai
                        ->where('kriteria_id', $k->id)
                        ->first()
                        ->nilai ?? 0;
            }
        }

        /*
        |==================================================
        | 2. Max & Min (untuk normalisasi)
        |==================================================
        */
        $max = $min = [];
        foreach ($kriteria as $k) {
            $kolom = array_column($X, $k->id);
            $max[$k->id] = max($kolom);
            $min[$k->id] = min($kolom);
        }

        /*
        |==================================================
        | 3. Normalisasi (R) → SAMA DENGAN EXCEL
        |==================================================
        */
        $R = [];
        foreach ($alternatif as $alt) {
            foreach ($kriteria as $k) {
                $x = $X[$alt->id][$k->id];

                if ($x == 0) {
                    $R[$alt->id][$k->id] = 0;
                } else {
                    $R[$alt->id][$k->id] =
                        ($k->jenis === 'benefit')
                        ? round($x / $max[$k->id], 4)
                        : round($min[$k->id] / $x, 4);
                }
            }
        }

        /*
        |==================================================
        | 4. HITUNG Vi (SUMPRODUCT)
        | Vi = Σ (wj × Rij)
        | =SUMPRODUCT(C2:G2, C6:G6)
        |==================================================
        */
        $hasil = [];

        foreach ($alternatif as $alt) {
            $Vi = 0;

            foreach ($kriteria as $k) {
                // INI = SUMPRODUCT
                $Vi += $k->bobot * $R[$alt->id][$k->id];
            }

            $hasil[] = [
                'alternatif' => $alt->nama_vendor,
                'nilai'      => round($Vi, 4), // SAMA DENGAN EXCEL
            ];
        }

        /*
        |==================================================
        | 5. Ranking
        |==================================================
        */
        usort($hasil, fn ($a, $b) => $b['nilai'] <=> $a['nilai']);

        return [
            'normalisasi' => $R,
            'hasil'       => $hasil
        ];
    }
}
