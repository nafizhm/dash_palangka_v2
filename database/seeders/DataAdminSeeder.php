<?php

namespace Database\Seeders;

use App\Support\GtWorkbookReader;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DataAdminSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $filePath = storage_path('app/dashboard_lengkap_4.xlsx');

        if (! is_file($filePath)) {
            throw new RuntimeException("File Excel tidak ditemukan di {$filePath}.");
        }

        $reader = new GtWorkbookReader($filePath);
        $rows = $reader->getRows(
            ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K'],
            ['F', 'H', 'I']
        );

        $payload = [];

        foreach ($rows as $row) {
            $values = $row['values'];

            if (! filled($values['B'])) {
                continue;
            }

            $payload[] = [
                'nomor_urut' => $this->toIntegerOrNull($values['A']),
                'nama' => $values['B'],
                'nomor_kavling_unit' => $values['C'],
                'luas_kavling_type_unit' => $values['D'],
                'no_telpon' => $values['E'],
                'tanggal_akad' => $values['F'],
                'skema_pembelian' => $values['G'],
                'serah_terima_lahan' => $values['H'],
                'serah_terima_shm' => $values['I'],
                'paket_non_paket_bn' => $values['J'],
                'link_arsip_foto_dokumen' => $values['K'],
                'excel_row' => $row['row_number'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('data_admin')->truncate();

        foreach (array_chunk($payload, 200) as $chunk) {
            DB::table('data_admin')->insert($chunk);
        }
    }

    private function toIntegerOrNull(?string $value): ?int
    {
        if (! filled($value)) {
            return null;
        }

        return (int) $value;
    }
}
