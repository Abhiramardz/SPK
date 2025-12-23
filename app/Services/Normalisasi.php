<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Alternatif;

class Normalisasi
{
    public function hitungSAW()
    {
        /*
        |==========================================================
        | Ambil Data
        |==========================================================
        */
        $alternatif = Alternatif::with('nilai')->get();
        $kriteria   = Kriteria::all();

        /*
        |==========================================================
        | 1. Matriks Keputusan (X)
        | X[i][j] = nilai alternatif i pada kriteria j
        |==========================================================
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
        |==========================================================
        | 2. Max & Min tiap Kriteria
        |==========================================================
        */
        $max = [];
        $min = [];

        foreach ($kriteria as $k) {
            $values = array_column($X, $k->id);
            $max[$k->id] = max($values);
            $min[$k->id] = min($values);
        }

        /*
        |==========================================================
        | 3. Normalisasi Matriks (R)
        | Benefit : Rij = Xij / max(Xj)
        | Cost    : Rij = min(Xj) / Xij
        |==========================================================
        */
        $R = [];

        foreach ($alternatif as $alt) {
            foreach ($kriteria as $k) {

                $x = $X[$alt->id][$k->id];

                if ($x == 0) {
                    $R[$alt->id][$k->id] = 0;
                } else {
                    if ($k->jenis == 'benefit') {
                        $R[$alt->id][$k->id] = round($x / $max[$k->id], 2);
                    } else {
                        $R[$alt->id][$k->id] = round($min[$k->id] / $x, 2);
                    }
                }
            }
        }

        /*
        |==========================================================
        | 4. Nilai Preferensi (Vi) → SUMPRODUCT
        | Vi = Σ (bobot × normalisasi)
        |==========================================================
        */
        $hasil = [];

        foreach ($alternatif as $alt) {
            $score = 0;

            foreach ($kriteria as $k) {
                // =SUMPRODUCT(bobot, nilai_normalisasi)
                $score += $k->bobot * $R[$alt->id][$k->id];
            }

            $hasil[] = [
                'alternatif' => $alt->nama_vendor,
                'skor'       => round($score, 2),
            ];
        }

        /*
        |==========================================================
        | 5. Ranking (Descending)
        |==========================================================
        */
        usort($hasil, fn ($a, $b) => $b['skor'] <=> $a['skor']);

        /*
        |==========================================================
        | Return Lengkap (opsional untuk debug / view)
        |==========================================================
        */
        return [
            'matriks_keputusan' => $X,
            'normalisasi'       => $R,
            'hasil'             => $hasil
        ];
    }
}
