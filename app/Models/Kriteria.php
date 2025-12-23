<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria';
    protected $fillable = ['nama', 'bobot', 'jenis'];

    public function nilaiVendor()
    {
        return $this->hasMany(Nilai::class);
    }
}
