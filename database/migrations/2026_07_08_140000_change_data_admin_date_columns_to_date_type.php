<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('data_admin')
            ->select(['id', 'tanggal_akad', 'serah_terima_lahan', 'serah_terima_shm'])
            ->orderBy('id')
            ->chunkById(200, function ($rows): void {
                foreach ($rows as $row) {
                    DB::table('data_admin')
                        ->where('id', $row->id)
                        ->update([
                            'tanggal_akad' => $this->normalizeDate($row->tanggal_akad),
                            'serah_terima_lahan' => $this->normalizeDate($row->serah_terima_lahan),
                            'serah_terima_shm' => $this->normalizeDate($row->serah_terima_shm),
                        ]);
                }
            });

        DB::statement('ALTER TABLE data_admin MODIFY tanggal_akad DATE NULL');
        DB::statement('ALTER TABLE data_admin MODIFY serah_terima_lahan DATE NULL');
        DB::statement('ALTER TABLE data_admin MODIFY serah_terima_shm DATE NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE data_admin MODIFY tanggal_akad VARCHAR(255) NULL');
        DB::statement('ALTER TABLE data_admin MODIFY serah_terima_lahan VARCHAR(255) NULL');
        DB::statement('ALTER TABLE data_admin MODIFY serah_terima_shm VARCHAR(255) NULL');
    }

    private function normalizeDate(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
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
};
