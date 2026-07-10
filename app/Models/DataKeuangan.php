<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nomor_urut',
    'nama',
    'nomor_kavling_unit',
    'harga_jual',
    'dp',
    'angsuran_unit',
    'tenor_unit',
    'angsuran_masuk_unit',
    'sisa_angsuran_unit',
    'bulan_lunas',
    'biaya_bn',
    'cicilan_bn',
    'tenor_bn',
    'uang_masuk_bn',
    'sisa_angsuran_bn',
    'excel_row',
])]
class DataKeuangan extends Model
{
    protected $table = 'data_keuangan';

    protected function casts(): array
    {
        return [
            'harga_jual' => 'decimal:2',
            'dp' => 'decimal:2',
            'angsuran_unit' => 'decimal:2',
            'angsuran_masuk_unit' => 'decimal:2',
            'sisa_angsuran_unit' => 'decimal:2',
            'biaya_bn' => 'decimal:2',
            'cicilan_bn' => 'decimal:2',
            'uang_masuk_bn' => 'decimal:2',
            'sisa_angsuran_bn' => 'decimal:2',
        ];
    }
}
