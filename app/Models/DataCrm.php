<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nomor_urut',
    'nama',
    'nomor_kavling_unit',
    'tanggal_akad_bn',
    'status_akad_bn',
    'komplain',
    'excel_row',
])]
class DataCrm extends Model
{
    protected $table = 'data_crm';

    public function getTanggalAkadBnInputAttribute(): ?string
    {
        return $this->normalizeDateForInput($this->tanggal_akad_bn);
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
