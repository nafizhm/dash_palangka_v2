<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nomor_urut',
    'nama',
    'nomor_kavling_unit',
    'rab',
    'realisasi_biaya',
    'efisiensi',
    'mulai_pembangunan',
    'patok',
    'plang',
    'bonus',
    'selesai_pembangunan',
    'excel_row',
])]
class DataLapangan extends Model
{
    protected $table = 'data_lapangan';

    protected function casts(): array
    {
        return [
            'rab' => 'decimal:2',
            'realisasi_biaya' => 'decimal:2',
            'efisiensi' => 'decimal:2',
        ];
    }

    public function getMulaiPembangunanInputAttribute(): ?string
    {
        return $this->normalizeDateForInput($this->mulai_pembangunan);
    }

    public function getSelesaiPembangunanInputAttribute(): ?string
    {
        return $this->normalizeDateForInput($this->selesai_pembangunan);
    }

    private function normalizeDateForInput(?string $value): ?string
    {
        if (! filled($value)) {
            return null;
        }

        $value = trim($value);
        $value = preg_replace('/^[A-Za-z]+,\s*/', '', $value) ?? $value;
        $value = str_replace(',', '', $value);

        $months = [
            'Januari' => 'January',
            'Februari' => 'February',
            'Maret' => 'March',
            'April' => 'April',
            'Mei' => 'May',
            'Juni' => 'June',
            'Juli' => 'July',
            'Agustus' => 'August',
            'September' => 'September',
            'Oktober' => 'October',
            'November' => 'November',
            'Desember' => 'December',
        ];

        $date = date_create_immutable(strtr($value, $months));

        if ($date === false) {
            return null;
        }

        return $date->format('Y-m-d');
    }
}
