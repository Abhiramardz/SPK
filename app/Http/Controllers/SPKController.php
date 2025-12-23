<?php

namespace App\Http\Controllers;

use App\Services\Normalisasi;
use App\Services\SPKService;

class SPKController extends Controller
{
    protected $spk;

    public function __construct(SPKService $spk)
    {
        $this->spk = $spk;
    }

    public function hasil()
    {
        $data = $this->spk->hitungSAW();

        return view('hasil', [
            'hasil' => $data['hasil'] // <-- KUNCI UTAMA
        ]);
    }
    
    public function index(Normalisasi $normalisasi)
    {
        $data = $normalisasi->hitungSAW();

        return view('normalisasi.index', [
            'X'           => $data['matriks_keputusan'],
            'R'           => $data['normalisasi'],
            'hasil'       => $data['hasil'],
        ]); 
    }

}
