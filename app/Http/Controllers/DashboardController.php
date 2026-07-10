<?php

namespace App\Http\Controllers;

use App\Models\DataAdmin;
use App\Models\DataCrm;
use App\Models\DataKeuangan;
use App\Models\DataLapangan;
use App\Models\DataLegal;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function home(): View
    {
        return view('admin.home');
    }

    public function dashboard(): View
    {
        $adminRows = DataAdmin::query()->orderBy('excel_row')->get();
        $crmRows = DataCrm::query()->orderBy('excel_row')->get();
        $keuanganRows = DataKeuangan::query()->orderBy('excel_row')->get();
        $legalRows = DataLegal::query()->orderBy('excel_row')->get();
        $lapanganRows = DataLapangan::query()->orderBy('excel_row')->get();

        $adminSummary = $this->buildAdminSummary($adminRows);
        $keuanganSummary = $this->buildKeuanganSummary($keuanganRows);
        $legalSummary = $this->buildLegalSummary($legalRows);
        $lapanganSummary = $this->buildLapanganSummary($lapanganRows);
        $crmSummary = $this->buildCrmSummary($crmRows);

        return view('admin.dashboard', [
            'summary' => $adminSummary,
            'akadPerBulan' => $this->buildMonthlyAkadCounts($adminRows, 2026),
            'recentCustomers' => $this->buildRecentCustomers($adminRows),
            'crmSummary' => $crmSummary,
            'crmStatusBreakdown' => $this->buildStatusBreakdown($crmRows, 'status_akad_bn', ['Kredit', 'Lunas', 'Cash', 'Take Over']),
            'crmRecent' => $crmRows->filter(fn (DataCrm $row): bool => filled($row->tanggal_akad_bn) || filled($row->status_akad_bn) || filled($row->komplain))->sortByDesc('excel_row')->take(5)->values(),
            'keuanganSummary' => $keuanganSummary,
            'keuanganFieldCoverage' => [
                ['label' => 'Harga Jual', 'value' => $this->countFilled($keuanganRows, 'harga_jual')],
                ['label' => 'DP', 'value' => $this->countFilled($keuanganRows, 'dp')],
                ['label' => 'Angsuran Unit', 'value' => $this->countFilled($keuanganRows, 'angsuran_unit')],
                ['label' => 'Uang Masuk BN', 'value' => $this->countFilled($keuanganRows, 'uang_masuk_bn')],
            ],
            'keuanganRecent' => $keuanganRows->filter(fn (DataKeuangan $row): bool => filled($row->harga_jual) || filled($row->dp) || filled($row->angsuran_masuk_unit) || filled($row->uang_masuk_bn))->sortByDesc('excel_row')->take(5)->values(),
            'legalSummary' => $legalSummary,
            'legalStatusCounts' => [
                ['label' => 'PBG Selesai', 'value' => $this->countStatusValue($legalRows, 'pbg', 'selesai')],
                ['label' => 'SLF Selesai', 'value' => $this->countStatusValue($legalRows, 'slf', 'selesai')],
                ['label' => 'Pecah SHM', 'value' => $this->countStatusValue($legalRows, 'pecah_shm', 'pecah')],
                ['label' => 'Serah SHM', 'value' => $this->countStatusValue($legalRows, 'serah_terima_shm', 'selesai')],
            ],
            'legalRecent' => $legalRows->filter(fn (DataLegal $row): bool => filled($row->pbg) || filled($row->slf) || filled($row->nama_shm_induk) || filled($row->serah_terima_shm))->sortByDesc('excel_row')->take(5)->values(),
            'lapanganSummary' => $lapanganSummary,
            'lapanganProgressCounts' => [
                ['label' => 'Patok', 'value' => $this->countFilled($lapanganRows, 'patok')],
                ['label' => 'Plang', 'value' => $this->countFilled($lapanganRows, 'plang')],
                ['label' => 'Bonus', 'value' => $this->countFilled($lapanganRows, 'bonus')],
                ['label' => 'Selesai', 'value' => $this->countFilled($lapanganRows, 'selesai_pembangunan')],
            ],
            'lapanganRecent' => $lapanganRows->filter(fn (DataLapangan $row): bool => filled($row->rab) || filled($row->realisasi_biaya) || filled($row->efisiensi) || filled($row->selesai_pembangunan))->sortByDesc('excel_row')->take(5)->values(),
        ]);
    }

    private function buildAdminSummary(Collection $rows): array
    {
        $totalCustomer = $rows->filter(fn (DataAdmin $row): bool => filled($row->nama))->count();
        $akad = $rows->filter(fn (DataAdmin $row): bool => filled($row->tanggal_akad))->count();
        $belumAkad = max($totalCustomer - $akad, 0);
        $lunas = $rows->filter(fn (DataAdmin $row): bool => mb_strtolower((string) $row->skema_pembelian) === 'lunas')->count();
        $kredit = $rows->filter(fn (DataAdmin $row): bool => mb_strtolower((string) $row->skema_pembelian) === 'kredit')->count();
        $serahTerimaLahan = $rows->filter(fn (DataAdmin $row): bool => filled($row->serah_terima_lahan))->count();
        $serahTerimaShm = $rows->filter(fn (DataAdmin $row): bool => filled($row->serah_terima_shm))->count();

        return [
            'total_customer' => $totalCustomer,
            'akad' => $akad,
            'belum_akad' => $belumAkad,
            'lunas' => $lunas,
            'kredit' => $kredit,
            'serah_terima_lahan' => $serahTerimaLahan,
            'serah_terima_shm' => $serahTerimaShm,
        ];
    }

    private function buildCrmSummary(Collection $rows): array
    {
        $filledRows = $rows->filter(fn (DataCrm $row): bool => filled($row->tanggal_akad_bn) || filled($row->status_akad_bn) || filled($row->komplain));

        return [
            'records' => $filledRows->count(),
            'tanggal_akad_bn' => $rows->filter(fn (DataCrm $row): bool => filled($row->tanggal_akad_bn))->count(),
            'status_akad_bn' => $rows->filter(fn (DataCrm $row): bool => filled($row->status_akad_bn))->count(),
            'komplain' => $rows->filter(fn (DataCrm $row): bool => filled($row->komplain))->count(),
        ];
    }

    private function buildKeuanganSummary(Collection $rows): array
    {
        return [
            'harga_jual_total' => (float) $rows->sum(fn (DataKeuangan $row): float => (float) ($row->harga_jual ?? 0)),
            'dp_total' => (float) $rows->sum(fn (DataKeuangan $row): float => (float) ($row->dp ?? 0)),
            'angsuran_masuk_unit_total' => (float) $rows->sum(fn (DataKeuangan $row): float => (float) ($row->angsuran_masuk_unit ?? 0)),
            'uang_masuk_bn_total' => (float) $rows->sum(fn (DataKeuangan $row): float => (float) ($row->uang_masuk_bn ?? 0)),
        ];
    }

    private function buildLegalSummary(Collection $rows): array
    {
        return [
            'pbg_selesai' => $this->countStatusValue($rows, 'pbg', 'selesai'),
            'slf_selesai' => $this->countStatusValue($rows, 'slf', 'selesai'),
            'pecah_shm' => $this->countStatusValue($rows, 'pecah_shm', 'pecah'),
            'serah_shm_selesai' => $this->countStatusValue($rows, 'serah_terima_shm', 'selesai'),
        ];
    }

    private function buildLapanganSummary(Collection $rows): array
    {
        $efisiensiCount = $rows->filter(fn (DataLapangan $row): bool => filled($row->efisiensi))->count();

        return [
            'rab_total' => (float) $rows->sum(fn (DataLapangan $row): float => (float) ($row->rab ?? 0)),
            'realisasi_total' => (float) $rows->sum(fn (DataLapangan $row): float => (float) ($row->realisasi_biaya ?? 0)),
            'efisiensi_rata' => $efisiensiCount > 0 ? (float) ($rows->sum(fn (DataLapangan $row): float => (float) ($row->efisiensi ?? 0)) / $efisiensiCount) : 0.0,
            'selesai_pembangunan' => $this->countFilled($rows, 'selesai_pembangunan'),
        ];
    }

    /**
     * @return array<int, array{label: string, count: int, height: int}>
     */
    private function buildMonthlyAkadCounts(Collection $rows, int $year): array
    {
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $counts = array_fill(1, 12, 0);

        foreach ($rows as $row) {
            $date = $this->parseIndonesianDate($row->tanggal_akad);

            if ($date === null || (int) $date->format('Y') !== $year) {
                continue;
            }

            $counts[(int) $date->format('n')]++;
        }

        $max = max($counts) ?: 1;
        $result = [];

        foreach ($labels as $index => $label) {
            $month = $index + 1;
            $count = $counts[$month];
            $result[] = [
                'label' => $label,
                'count' => $count,
                'height' => $count > 0 ? max((int) round(($count / $max) * 100), 8) : 0,
            ];
        }

        return $result;
    }

    private function buildRecentCustomers(Collection $rows): Collection
    {
        return $rows
            ->filter(fn (DataAdmin $row): bool => filled($row->nama))
            ->sortByDesc('excel_row')
            ->take(4)
            ->map(function (DataAdmin $row): array {
                $status = $this->normalizeStatus($row->skema_pembelian);

                return [
                    'nama' => $row->nama,
                    'nomor_kavling_unit' => $row->nomor_kavling_unit,
                    'tanggal_akad' => $row->tanggal_akad ?: '-',
                    'status' => $status,
                    'status_badge' => in_array(mb_strtolower($status), ['lunas', 'cash'], true) ? 'green' : 'gold',
                ];
            })
            ->values();
    }

    /**
     * @param  Collection<int, object>  $rows
     * @param  array<int, string>  $preferredOrder
     * @return array<int, array{label:string,value:int}>
     */
    private function buildStatusBreakdown(Collection $rows, string $field, array $preferredOrder = []): array
    {
        $counts = [];

        foreach ($rows as $row) {
            $value = $this->normalizeStatus($row->{$field} ?? null);

            if ($value === '0') {
                continue;
            }

            $counts[$value] = ($counts[$value] ?? 0) + 1;
        }

        $result = [];

        foreach ($preferredOrder as $label) {
            $normalized = $this->normalizeStatus($label);

            if (isset($counts[$normalized])) {
                $result[] = ['label' => $normalized, 'value' => $counts[$normalized]];
                unset($counts[$normalized]);
            }
        }

        foreach ($counts as $label => $value) {
            $result[] = ['label' => $label, 'value' => $value];
        }

        return $result === [] ? [['label' => '0', 'value' => 0]] : $result;
    }

    /**
     * @param  Collection<int, object>  $rows
     */
    private function countFilled(Collection $rows, string $field): int
    {
        return $rows->filter(fn ($row): bool => filled($row->{$field} ?? null))->count();
    }

    /**
     * @param  Collection<int, object>  $rows
     */
    private function countStatusValue(Collection $rows, string $field, string $expected): int
    {
        return $rows->filter(
            fn ($row): bool => mb_strtolower((string) ($row->{$field} ?? '')) === mb_strtolower($expected)
        )->count();
    }

    private function parseIndonesianDate(?string $value): ?\DateTimeImmutable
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

        $normalized = strtr($value, $months);
        $date = date_create_immutable($normalized);

        return $date ?: null;
    }

    private function normalizeStatus(?string $status): string
    {
        if (! filled($status)) {
            return '0';
        }

        return ucwords(mb_strtolower($status));
    }
}
