<?php

namespace Database\Seeders;

use App\Support\GtWorkbookReader;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DataKeuanganSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = storage_path('app/dashboard_lengkap_4.xlsx');

        if (! is_file($filePath)) {
            throw new RuntimeException("File Excel tidak ditemukan di {$filePath}.");
        }

        $reader = new GtWorkbookReader($filePath);
        $rows = $reader->getRows(['A', 'B', 'C', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'], ['U']);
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
                'harga_jual' => $this->toDecimalOrNull($values['O']),
                'dp' => $this->toDecimalOrNull($values['P']),
                'angsuran_unit' => $this->toDecimalOrNull($values['Q']),
                'tenor_unit' => $this->toIntegerOrNull($values['R']),
                'angsuran_masuk_unit' => $this->toDecimalOrNull($values['S']),
                'sisa_angsuran_unit' => $this->toDecimalOrNull($values['T']),
                'bulan_lunas' => $values['U'],
                'biaya_bn' => $this->toDecimalOrNull($values['V']),
                'cicilan_bn' => $this->toDecimalOrNull($values['W']),
                'tenor_bn' => $this->toIntegerOrNull($values['X']),
                'uang_masuk_bn' => $this->toDecimalOrNull($values['Y']),
                'sisa_angsuran_bn' => $this->toDecimalOrNull($values['Z']),
                'excel_row' => $row['row_number'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('data_keuangan')->truncate();
        foreach (array_chunk($payload, 200) as $chunk) {
            DB::table('data_keuangan')->insert($chunk);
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
