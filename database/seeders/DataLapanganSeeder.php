<?php

namespace Database\Seeders;

use App\Support\GtWorkbookReader;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DataLapanganSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = storage_path('app/dashboard_lengkap_4.xlsx');

        if (! is_file($filePath)) {
            throw new RuntimeException("File Excel tidak ditemukan di {$filePath}.");
        }

        $reader = new GtWorkbookReader($filePath);
        $rows = $reader->getRows(['A', 'B', 'C', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP'], ['AL', 'AP']);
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
                'rab' => $this->toDecimalOrNull($values['AI']),
                'realisasi_biaya' => $this->toDecimalOrNull($values['AJ']),
                'efisiensi' => $this->toDecimalOrNull($values['AK']),
                'mulai_pembangunan' => $values['AL'],
                'patok' => $values['AM'],
                'plang' => $values['AN'],
                'bonus' => $values['AO'],
                'selesai_pembangunan' => $values['AP'],
                'excel_row' => $row['row_number'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('data_lapangan')->truncate();
        foreach (array_chunk($payload, 200) as $chunk) {
            DB::table('data_lapangan')->insert($chunk);
        }
    }

    private function toIntegerOrNull(?string $value): ?int
    {
        return filled($value) ? (int) $value : null;
    }

    private function toDecimalOrNull(?string $value): ?float
    {
        return filled($value) ? (float) $value : null;
    }
}
