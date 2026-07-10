<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRAND TALAWANG Property - Owner Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('tampilan_dashboard/assets/css/style.css') }}">
</head>
<body>
    <div class="app-shell full-dashboard">
        <main class="main-content">
            <header class="topbar full-topbar">
                <div class="top-brand">
                    <div class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 11.5 12 4l9 7.5"/>
                            <path d="M5.5 10.5V20h13V10.5"/>
                            <path d="M10 20v-5h4v5"/>
                        </svg>
                    </div>
                    <div>
                        <strong>GRAND TALAWANG</strong>
                        <span>PROPERTY</span>
                    </div>
                </div>
                <div class="page-title">
                    <h1>GRAND TALAWANG - OWNER DASHBOARD</h1>
                    <p>Update Terakhir : {{ now('Asia/Jakarta')->format('d F Y H:i') }} WIB <span class="gold-dot"></span></p>
                </div>
                <div class="owner-info">
                    <div class="bell" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 17H5.5a1 1 0 0 1-.8-1.6l1.3-1.7V10a6 6 0 1 1 12 0v3.7l1.3 1.7a1 1 0 0 1-.8 1.6H15"/>
                            <path d="M9.5 17a2.5 2.5 0 0 0 5 0"/>
                        </svg>
                        <span>0</span>
                    </div>
                    <div class="avatar" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 20a6 6 0 0 0-12 0"/>
                            <circle cx="12" cy="8" r="4"/>
                        </svg>
                    </div>
                    <div><b>Owner</b><small>Dashboard</small></div>
                </div>
            </header>

            <section class="kpi-grid full-kpi-grid">
                <article class="kpi-card health-kpi">
                    <div>
                        <p>BUSINESS HEALTH SCORE</p>
                        <h2>0</h2>
                        <span class="good">0</span>
                    </div>
                    <div class="mini-gauge"><i></i></div>
                </article>
                <article class="kpi-card">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/>
                            <circle cx="9.5" cy="7" r="4"/>
                            <path d="M20 8v6"/>
                            <path d="M23 11h-6"/>
                        </svg>
                    </div>
                    <div>
                        <p>TOTAL CUSTOMER</p>
                        <h2>{{ number_format($summary['total_customer']) }}</h2>
                        <span class="good">Data Admin</span>
                    </div>
                </article>
                <article class="kpi-card">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18"/>
                            <path d="M7 3v6"/>
                            <path d="M17 3v6"/>
                            <rect x="4" y="6" width="16" height="14" rx="2"/>
                            <path d="M8 14h8"/>
                            <path d="M8 17h5"/>
                        </svg>
                    </div>
                    <div>
                        <p>TOTAL HARGA JUAL</p>
                        <h2>Rp {{ number_format($keuanganSummary['harga_jual_total'], 0, ',', '.') }}</h2>
                        <span><b>Data Keuangan</b></span>
                    </div>
                </article>
                <article class="kpi-card compact">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3v18"/>
                            <path d="M7 6h10"/>
                            <path d="M6 6c0 3-2 5-3 6a4 4 0 0 0 8 0c-1-1-3-3-3-6"/>
                            <path d="M18 6c0 3 2 5 3 6a4 4 0 0 1-8 0c1-1 3-3 3-6"/>
                        </svg>
                    </div>
                    <div>
                        <p>LEGAL SELESAI</p>
                        <h2>{{ $legalSummary['serah_shm_selesai'] }}</h2>
                        <span>Serah Terima SHM</span>
                        <div class="line-progress"><i style="width:{{ $summary['total_customer'] > 0 ? min(round(($legalSummary['serah_shm_selesai'] / $summary['total_customer']) * 100), 100) : 0 }}%"></i></div>
                    </div>
                </article>
                <article class="kpi-card compact">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 20h16"/>
                            <path d="M6 20V10l6-4 6 4v10"/>
                            <path d="M10 20v-5h4v5"/>
                        </svg>
                    </div>
                    <div>
                        <p>RAB LAPANGAN</p>
                        <h2>Rp {{ number_format($lapanganSummary['rab_total'], 0, ',', '.') }}</h2>
                        <span>Selesai: {{ $lapanganSummary['selesai_pembangunan'] }}</span>
                        <div class="line-progress"><i style="width:{{ $summary['total_customer'] > 0 ? min(round(($lapanganSummary['selesai_pembangunan'] / $summary['total_customer']) * 100), 100) : 0 }}%"></i></div>
                    </div>
                </article>
            </section>

            <section class="tab-bar">
                <button class="tab-btn active" data-tab="admin">ADMIN</button>
                <button class="tab-btn" data-tab="crm">CRM</button>
                <button class="tab-btn" data-tab="keuangan">KEUANGAN</button>
                <button class="tab-btn" data-tab="legal">LEGAL</button>
                <button class="tab-btn" data-tab="lapangan">LAPANGAN</button>
            </section>

            <section class="tab-content active" id="admin">
                <div class="dashboard-grid admin-layout">
                    <article class="panel summary-panel">
                        <div class="panel-title">RINGKASAN ADMINISTRASI</div>
                        <div class="mini-grid">
                            <div class="mini-card"><span>AKAD</span><strong>{{ $summary['akad'] }}</strong><small>{{ $summary['total_customer'] > 0 ? number_format(($summary['akad'] / $summary['total_customer']) * 100, 1) : 0 }}%</small><i aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M8 7V5a4 4 0 1 1 8 0v2"/><rect x="5" y="7" width="14" height="13" rx="2"/><path d="m9.5 13 1.7 1.7L15 11"/></svg></i></div>
                            <div class="mini-card orange"><span>BELUM AKAD</span><strong>{{ $summary['belum_akad'] }}</strong><small>{{ $summary['total_customer'] > 0 ? number_format(($summary['belum_akad'] / $summary['total_customer']) * 100, 1) : 0 }}%</small><i aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg></i></div>
                            <div class="mini-card"><span>LUNAS</span><strong>{{ $summary['lunas'] }}</strong><small>{{ $summary['total_customer'] > 0 ? number_format(($summary['lunas'] / $summary['total_customer']) * 100, 1) : 0 }}%</small><i aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg></i></div>
                            <div class="mini-card blue"><span>KREDIT</span><strong>{{ $summary['kredit'] }}</strong><small>{{ $summary['total_customer'] > 0 ? number_format(($summary['kredit'] / $summary['total_customer']) * 100, 1) : 0 }}%</small><i aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18"/><path d="M7 15h3"/></svg></i></div>
                            <div class="mini-card"><span>SERAH TERIMA LAHAN</span><strong>{{ $summary['serah_terima_lahan'] }}</strong><small>{{ $summary['total_customer'] > 0 ? number_format(($summary['serah_terima_lahan'] / $summary['total_customer']) * 100, 1) : 0 }}%</small><i aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18c2-2 4-2 6 0s4 2 6 0 4-2 6 0"/><path d="M5 15V9l7-4 7 4v6"/></svg></i></div>
                            <div class="mini-card"><span>SERAH SHM</span><strong>{{ $summary['serah_terima_shm'] }}</strong><small>{{ $summary['total_customer'] > 0 ? number_format(($summary['serah_terima_shm'] / $summary['total_customer']) * 100, 1) : 0 }}%</small><i aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M7 4h7l5 5v11a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Z"/><path d="M14 4v5h5"/><path d="m9 15 2 2 4-4"/></svg></i></div>
                        </div>
                    </article>

                    <article class="panel chart-panel">
                        <div class="panel-head"><div class="panel-title">AKAD PER BULAN</div><select><option>2026</option></select></div>
                        <div class="bar-chart">
                            @foreach ($akadPerBulan as $month)
                                <div style="--h:{{ $month['height'] }}%">
                                    <i title="{{ $month['count'] }}"></i>
                                    <span>{{ $month['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </article>

                    <article class="panel donut-panel">
                        <div class="panel-title">STATUS PEMBELIAN</div>
                        <div class="donut-wrap">
                            <div class="donut">
                                <strong>{{ $summary['total_customer'] }}</strong>
                                <span>Total</span>
                            </div>
                            <ul class="legend">
                                <li><i></i>Lunas<br><small>{{ $summary['lunas'] }} ({{ $summary['total_customer'] > 0 ? number_format(($summary['lunas'] / $summary['total_customer']) * 100, 1) : 0 }}%)</small></li>
                                <li><i class="gold"></i>Kredit<br><small>{{ $summary['kredit'] }} ({{ $summary['total_customer'] > 0 ? number_format(($summary['kredit'] / $summary['total_customer']) * 100, 1) : 0 }}%)</small></li>
                                <li><i class="gray"></i>Belum Akad<br><small>{{ $summary['belum_akad'] }} ({{ $summary['total_customer'] > 0 ? number_format(($summary['belum_akad'] / $summary['total_customer']) * 100, 1) : 0 }}%)</small></li>
                            </ul>
                        </div>
                    </article>

                    <article class="panel table-panel">
                        <div class="panel-title">CUSTOMER TERBARU</div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Kavling</th>
                                    <th>Tanggal Akad</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentCustomers as $customer)
                                    <tr>
                                        <td>{{ $customer['nama'] }}</td>
                                        <td>{{ $customer['nomor_kavling_unit'] ?: '-' }}</td>
                                        <td>{{ $customer['tanggal_akad'] }}</td>
                                        <td><span class="badge {{ $customer['status_badge'] }}">{{ $customer['status'] }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4">Belum ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </article>

                    <article class="panel progress-panel">
                        <div class="panel-title">PERSENTASE KELENGKAPAN ADMINISTRASI</div>
                        <div class="progress-layout">
                            <div class="big-ring" style="background:conic-gradient(var(--green2) 0 0%,#e3e7e6 0 100%);">
                                <strong>0%</strong>
                                <span>Lengkap</span>
                            </div>
                            <div class="checklist">
                                <p>KTP <i><b style="width:0%"></b></i><em>0%</em></p>
                                <p>Kartu Keluarga <i><b style="width:0%"></b></i><em>0%</em></p>
                                <p>NPWP <i><b style="width:0%"></b></i><em>0%</em></p>
                                <p>Surat Nikah <i><b style="width:0%"></b></i><em>0%</em></p>
                                <p>SPH <i><b style="width:0%"></b></i><em>0%</em></p>
                                <p>Pembayaran <i><b style="width:0%"></b></i><em>0%</em></p>
                            </div>
                        </div>
                    </article>
                </div>
            </section>

            <section class="tab-content" id="crm">
                <div class="dashboard-grid simple-layout">
                    <article class="panel wide">
                        <h3>Ringkasan CRM</h3>
                        <div class="metric-row">
                            <div><b>{{ $crmSummary['records'] }}</b><span>Record Terisi</span></div>
                            <div><b>{{ $crmSummary['tanggal_akad_bn'] }}</b><span>Tanggal Akad BN</span></div>
                            <div><b>{{ $crmSummary['status_akad_bn'] }}</b><span>Status Akad BN</span></div>
                            <div><b>{{ $crmSummary['komplain'] }}</b><span>Komplain</span></div>
                        </div>
                    </article>
                    <article class="panel">
                        <h3>Status Akad BN</h3>
                        <div class="list-bars">
                            @foreach ($crmStatusBreakdown as $item)
                                <p>{{ $item['label'] }} <i><b style="width:{{ $crmSummary['records'] > 0 ? min(round(($item['value'] / $crmSummary['records']) * 100), 100) : 0 }}%"></b></i><em>{{ $item['value'] }}</em></p>
                            @endforeach
                        </div>
                    </article>
                    <article class="panel wide">
                        <h3>Data CRM Terbaru</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Kavling</th>
                                    <th>Tanggal Akad BN</th>
                                    <th>Status</th>
                                    <th>Komplain</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($crmRecent as $row)
                                    <tr>
                                        <td>{{ $row->nama }}</td>
                                        <td>{{ $row->nomor_kavling_unit ?: '-' }}</td>
                                        <td>{{ $row->tanggal_akad_bn ?: '-' }}</td>
                                        <td>{{ $row->status_akad_bn ?: '-' }}</td>
                                        <td>{{ $row->komplain ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5">Belum ada data CRM yang terisi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </article>
                </div>
            </section>

            <section class="tab-content" id="keuangan">
                <div class="dashboard-grid simple-layout">
                    <article class="panel wide">
                        <h3>Ringkasan Keuangan</h3>
                        <div class="metric-row">
                            <div><b>Rp {{ number_format($keuanganSummary['harga_jual_total'], 0, ',', '.') }}</b><span>Harga Jual</span></div>
                            <div><b>Rp {{ number_format($keuanganSummary['dp_total'], 0, ',', '.') }}</b><span>DP</span></div>
                            <div><b>Rp {{ number_format($keuanganSummary['angsuran_masuk_unit_total'], 0, ',', '.') }}</b><span>Angsuran Masuk Unit</span></div>
                            <div><b>Rp {{ number_format($keuanganSummary['uang_masuk_bn_total'], 0, ',', '.') }}</b><span>Uang Masuk BN</span></div>
                        </div>
                    </article>
                    <article class="panel">
                        <h3>Cakupan Kolom Keuangan</h3>
                        <div class="list-bars">
                            @foreach ($keuanganFieldCoverage as $item)
                                <p>{{ $item['label'] }} <i><b style="width:{{ $summary['total_customer'] > 0 ? min(round(($item['value'] / $summary['total_customer']) * 100), 100) : 0 }}%"></b></i><em>{{ $item['value'] }}</em></p>
                            @endforeach
                        </div>
                    </article>
                    <article class="panel wide">
                        <h3>Data Keuangan Terbaru</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Kavling</th>
                                    <th>Harga Jual</th>
                                    <th>DP</th>
                                    <th>Sisa Angsuran Unit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($keuanganRecent as $row)
                                    <tr>
                                        <td>{{ $row->nama }}</td>
                                        <td>{{ $row->nomor_kavling_unit ?: '-' }}</td>
                                        <td>Rp {{ number_format((float) ($row->harga_jual ?? 0), 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format((float) ($row->dp ?? 0), 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format((float) ($row->sisa_angsuran_unit ?? 0), 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5">Belum ada data keuangan yang terisi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </article>
                </div>
            </section>

            <section class="tab-content" id="legal">
                <div class="dashboard-grid simple-layout">
                    <article class="panel wide">
                        <h3>Ringkasan Legal</h3>
                        <div class="metric-row">
                            <div><b>{{ $legalSummary['pbg_selesai'] }}</b><span>PBG Selesai</span></div>
                            <div><b>{{ $legalSummary['slf_selesai'] }}</b><span>SLF Selesai</span></div>
                            <div><b>{{ $legalSummary['pecah_shm'] }}</b><span>Pecah SHM</span></div>
                            <div><b>{{ $legalSummary['serah_shm_selesai'] }}</b><span>Serah Terima SHM</span></div>
                        </div>
                    </article>
                    <article class="panel">
                        <h3>Status Legal</h3>
                        <div class="list-bars">
                            @foreach ($legalStatusCounts as $item)
                                <p>{{ $item['label'] }} <i><b style="width:{{ $summary['total_customer'] > 0 ? min(round(($item['value'] / $summary['total_customer']) * 100), 100) : 0 }}%"></b></i><em>{{ $item['value'] }}</em></p>
                            @endforeach
                        </div>
                    </article>
                    <article class="panel wide">
                        <h3>Data Legal Terbaru</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Kavling</th>
                                    <th>PBG</th>
                                    <th>SLF</th>
                                    <th>SHM Induk</th>
                                    <th>Serah SHM</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($legalRecent as $row)
                                    <tr>
                                        <td>{{ $row->nama }}</td>
                                        <td>{{ $row->nomor_kavling_unit ?: '-' }}</td>
                                        <td>{{ $row->pbg ?: '-' }}</td>
                                        <td>{{ $row->slf ?: '-' }}</td>
                                        <td>{{ $row->nama_shm_induk ?: '-' }}</td>
                                        <td>{{ $row->serah_terima_shm ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6">Belum ada data legal yang terisi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </article>
                </div>
            </section>

            <section class="tab-content" id="lapangan">
                <div class="dashboard-grid simple-layout">
                    <article class="panel wide">
                        <h3>Ringkasan Lapangan</h3>
                        <div class="metric-row">
                            <div><b>Rp {{ number_format($lapanganSummary['rab_total'], 0, ',', '.') }}</b><span>RAB</span></div>
                            <div><b>Rp {{ number_format($lapanganSummary['realisasi_total'], 0, ',', '.') }}</b><span>Realisasi Biaya</span></div>
                            <div><b>{{ number_format($lapanganSummary['efisiensi_rata'], 2, ',', '.') }}</b><span>Rata Efisiensi</span></div>
                            <div><b>{{ $lapanganSummary['selesai_pembangunan'] }}</b><span>Selesai Pembangunan</span></div>
                        </div>
                    </article>
                    <article class="panel">
                        <h3>Progress Lapangan</h3>
                        <div class="list-bars">
                            @foreach ($lapanganProgressCounts as $item)
                                <p>{{ $item['label'] }} <i><b style="width:{{ $summary['total_customer'] > 0 ? min(round(($item['value'] / $summary['total_customer']) * 100), 100) : 0 }}%"></b></i><em>{{ $item['value'] }}</em></p>
                            @endforeach
                        </div>
                    </article>
                    <article class="panel wide">
                        <h3>Data Lapangan Terbaru</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Kavling</th>
                                    <th>RAB</th>
                                    <th>Realisasi</th>
                                    <th>Efisiensi</th>
                                    <th>Selesai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($lapanganRecent as $row)
                                    <tr>
                                        <td>{{ $row->nama }}</td>
                                        <td>{{ $row->nomor_kavling_unit ?: '-' }}</td>
                                        <td>Rp {{ number_format((float) ($row->rab ?? 0), 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format((float) ($row->realisasi_biaya ?? 0), 0, ',', '.') }}</td>
                                        <td>{{ number_format((float) ($row->efisiensi ?? 0), 2, ',', '.') }}</td>
                                        <td>{{ $row->selesai_pembangunan ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6">Belum ada data lapangan yang terisi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </article>
                </div>
            </section>
        </main>
    </div>
    <script src="{{ asset('tampilan_dashboard/assets/js/app.js') }}"></script>
</body>
</html>
