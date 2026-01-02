<?php

namespace App\Imports;

use App\Models\Penerima;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;

class PenerimaImport implements ToModel
{
    public function model(array $row)
    {
        // Lewati baris header
        if ($row[0] === 'Nama' || $row[0] === null) return null;

        return new Penerima([
            'nama' => $row[0],
            'alamat' => $row[1] ?? '',
            'no_hp' => $row[2] ?? '',
            'kode_unik' => strtoupper(Str::random(10)),
            'status' => 'belum_ambil',
        ]);
    }
}