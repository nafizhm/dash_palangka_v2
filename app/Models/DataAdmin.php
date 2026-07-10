<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable([
    'nomor_urut',
    'nama',
    'nomor_kavling_unit',
    'luas_kavling_type_unit',
    'no_telpon',
    'tanggal_akad',
    'skema_pembelian',
    'serah_terima_lahan',
    'serah_terima_shm',
    'paket_non_paket_bn',
    'link_arsip_foto_dokumen',
    'lampiran_foto_dokumen',
    'excel_row',
])]
class DataAdmin extends Model
{
    protected $table = 'data_admin';

    protected function casts(): array
    {
        return [
            'lampiran_foto_dokumen' => 'array',
        ];
    }

    public function getKeteranganAttribute(): ?string
    {
        return $this->link_arsip_foto_dokumen;
    }

    /**
     * @return array<int, array{name: string, path: string, url: string, mime_type: string|null, size: int|null}>
     */
    public function getLampiranItemsAttribute(): array
    {
        return collect($this->lampiran_foto_dokumen ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['path'] ?? null))
            ->map(function (array $item): array {
                $path = (string) $item['path'];

                return [
                    'name' => (string) ($item['name'] ?? basename($path)),
                    'path' => $path,
                    'url' => '/storage/'.ltrim($path, '/'),
                    'mime_type' => $item['mime_type'] ?? null,
                    'size' => isset($item['size']) ? (int) $item['size'] : null,
                ];
            })
            ->values()
            ->all();
    }

    public function getTanggalAkadInputAttribute(): ?string
    {
        return $this->normalizeDateForInput($this->tanggal_akad);
    }

    public function getSerahTerimaLahanInputAttribute(): ?string
    {
        return $this->normalizeDateForInput($this->serah_terima_lahan);
    }

    public function getSerahTerimaShmInputAttribute(): ?string
    {
        return $this->normalizeDateForInput($this->serah_terima_shm);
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
