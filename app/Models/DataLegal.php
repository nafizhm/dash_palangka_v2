<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nomor_urut',
    'nama',
    'nomor_kavling_unit',
    'pbg',
    'slf',
    'nama_shm_induk',
    'pecah_shm',
    'bphtb',
    'pph',
    'ajb',
    'serah_terima_shm',
    'excel_row',
])]
class DataLegal extends Model
{
    protected $table = 'data_legal';
}
