<?php

namespace Database\Seeders;

use App\Support\GtWorkbookReader;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DataLegalSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = storage_path('app/dashboard_lengkap_4.xlsx');

        if (! is_file($filePath)) {
            throw new RuntimeException("File Excel tidak ditemukan di {$filePath}.");
        }

        $reader = new GtWorkbookReader($filePath);
        $rows = $reader->getRows(['A', 'B', 'C', 'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH']);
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
                'pbg' => $values['AA'],
                'slf' => $values['AB'],
                'nama_shm_induk' => $values['AC'],
                'pecah_shm' => $values['AD'],
                'bphtb' => $values['AE'],
                'pph' => $values['AF'],
                'ajb' => $values['AG'],
                'serah_terima_shm' => $values['AH'],
                'excel_row' => $row['row_number'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('data_legal')->truncate();
        foreach (array_chunk($payload, 200) as $chunk) {
            DB::table('data_legal')->insert($chunk);
        }
    }

    private function toIntegerOrNull(?string $value): ?int
    {
        return filled($value) ? (int) $value : null;
    }
}
