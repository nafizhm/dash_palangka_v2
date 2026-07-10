@extends('layouts.admin', ['title' => 'Data CRM'])

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <style>
        .page-shell {
            display: grid;
            gap: 18px;
        }

        .page-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            padding: 20px;
        }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }

        .page-head h1,
        .page-head p {
            margin: 0;
        }

        .page-head p {
            color: #6b7280;
            margin-top: 6px;
        }

        .btn-primary,
        .btn-light,
        .btn-danger {
            border: 0;
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-light {
            background: #eef2ff;
            color: #1f2937;
        }

        .btn-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .flash {
            padding: 14px 16px;
            border-radius: 14px;
            font-weight: 600;
        }

        .flash.success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .flash.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.48);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 1000;
        }

        .modal-backdrop.active {
            display: flex;
        }

        .modal-card {
            width: min(760px, 100%);
            max-height: calc(100vh - 40px);
            overflow: auto;
            background: #fff;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.18);
        }

        .modal-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }

        .modal-head h2,
        .modal-head p {
            margin: 0;
        }

        .modal-head p {
            color: #6b7280;
            margin-top: 4px;
        }

        .modal-close {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            border: 0;
            background: #f3f4f6;
            font-size: 20px;
            cursor: pointer;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .form-field {
            display: grid;
            gap: 6px;
        }

        .form-field.full {
            grid-column: 1 / -1;
        }

        .form-field label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .form-field input,
        .form-field select,
        .form-field textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            padding: 11px 12px;
            outline: none;
        }

        .form-field textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-error {
            font-size: 12px;
            color: #b91c1c;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px;
        }

        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.38);
            border-top-color: #fff;
            border-radius: 999px;
            display: none;
            animation: spin .8s linear infinite;
        }

        .submit-btn.loading .spinner {
            display: inline-block;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 860px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .page-head {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
@endpush

@section('content')
    <div class="page-shell">
        @if (session('success'))
            <div class="flash success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="flash error">{{ $errors->first() }}</div>
        @endif

        <section class="page-card">
            <div class="page-head">
                <div>
                    <h1>Data CRM</h1>
                    <p>Kelola data CRM dari tabel <code>data_crm</code> dengan form modal dan tampilan DataTable.</p>
                </div>
                <button class="btn-primary" type="button" data-open-create>
                    <span>Tambah Data</span>
                </button>
            </div>

            <table id="data-crm-table" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kavling / Unit</th>
                        <th>Tanggal Akad BN</th>
                        <th>Status Akad BN</th>
                        <th>Komplain</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->nama ?: '-' }}</td>
                            <td>{{ $row->nomor_kavling_unit ?: '-' }}</td>
                            <td>{{ $row->tanggal_akad_bn ?: '-' }}</td>
                            <td>{{ $row->status_akad_bn ?: '-' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($row->komplain ?: '-', 70) }}</td>
                            <td>
                                <div class="action-row">
                                    <button
                                        class="btn-light"
                                        type="button"
                                        data-open-edit
                                        data-id="{{ $row->id }}"
                                    >
                                        Edit
                                    </button>
                                    <form method="post" action="{{ route('admin.data-crm.destroy', $row) }}" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>

    <div class="modal-backdrop" id="data-crm-modal" aria-hidden="true">
        <div class="modal-card">
            <div class="modal-head">
                <div>
                    <h2 id="modal-title">Tambah Data CRM</h2>
                    <p id="modal-subtitle">Lengkapi data CRM agar informasi progress pelanggan mudah dipantau.</p>
                </div>
                <button class="modal-close" type="button" data-close-modal>&times;</button>
            </div>

            <form id="data-crm-form" method="post" action="{{ route('admin.data-crm.store') }}">
                @csrf
                <input id="form-method" type="hidden" name="_method" value="POST">

                <div class="form-grid">
                    <div class="form-field full">
                        <label for="nama">Nama</label>
                        <input id="nama" name="nama" type="text" value="{{ old('nama') }}">
                        @error('nama') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-field">
                        <label for="nomor_kavling_unit">Nomor Kavling / Unit</label>
                        <input id="nomor_kavling_unit" name="nomor_kavling_unit" type="text" value="{{ old('nomor_kavling_unit') }}">
                    </div>
                    <div class="form-field">
                        <label for="tanggal_akad_bn">Tanggal Akad BN</label>
                        <input id="tanggal_akad_bn" name="tanggal_akad_bn" type="date" value="{{ old('tanggal_akad_bn') }}">
                        @error('tanggal_akad_bn') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-field full">
                        <label for="status_akad_bn">Status Akad BN</label>
                        <select id="status_akad_bn" name="status_akad_bn">
                            <option value="">Pilih status akad BN</option>
                            @foreach ($statusOptions as $option)
                                <option value="{{ $option }}" @selected(old('status_akad_bn') === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field full">
                        <label for="komplain">Komplain</label>
                        <textarea id="komplain" name="komplain">{{ old('komplain') }}</textarea>
                    </div>
                </div>

                <div class="modal-actions">
                    <button class="btn-light" type="button" data-close-modal>Batal</button>
                    <button class="btn-primary submit-btn" id="submit-btn" type="submit">
                        <span class="spinner" aria-hidden="true"></span>
                        <span class="submit-label">Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @php
        $recordsById = $rows->mapWithKeys(function ($row) {
            return [
                $row->id => [
                    'nama' => $row->nama,
                    'nomor_kavling_unit' => $row->nomor_kavling_unit,
                    'tanggal_akad_bn' => $row->tanggal_akad_bn_input,
                    'status_akad_bn' => $row->status_akad_bn,
                    'komplain' => $row->komplain,
                ],
            ];
        })->all();
    @endphp
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script>
        const modal = document.getElementById('data-crm-modal');
        const form = document.getElementById('data-crm-form');
        const formMethod = document.getElementById('form-method');
        const submitBtn = document.getElementById('submit-btn');
        const modalTitle = document.getElementById('modal-title');
        const modalSubtitle = document.getElementById('modal-subtitle');

        const fields = [
            'nama',
            'nomor_kavling_unit',
            'tanggal_akad_bn',
            'status_akad_bn',
            'komplain'
        ];

        const recordsById = @json($recordsById);
        const oldFormData = @json(session()->getOldInput());

        const openModal = () => {
            modal.classList.add('active');
            modal.setAttribute('aria-hidden', 'false');
        };

        const closeModal = () => {
            modal.classList.remove('active');
            modal.setAttribute('aria-hidden', 'true');
        };

        const ensureSelectOption = (select, value) => {
            if (!select || !value) {
                return;
            }

            const exists = Array.from(select.options).some((option) => option.value === value);

            if (!exists) {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = value;
                select.appendChild(option);
            }
        };

        const fillFormValues = (values = {}) => {
            fields.forEach((field) => {
                const input = document.getElementById(field);

                if (!input) {
                    return;
                }

                if (input.tagName === 'SELECT') {
                    ensureSelectOption(input, values[field] ?? '');
                }

                input.value = values[field] ?? '';
            });
        };

        const resetFormState = () => {
            form.reset();
            form.action = @json(route('admin.data-crm.store'));
            formMethod.value = 'POST';
            modalTitle.textContent = 'Tambah Data CRM';
            modalSubtitle.textContent = 'Lengkapi data CRM agar informasi progress pelanggan mudah dipantau.';
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            submitBtn.querySelector('.submit-label').textContent = 'Simpan';
        };

        document.querySelector('[data-open-create]').addEventListener('click', () => {
            resetFormState();
            openModal();
        });

        document.querySelectorAll('[data-open-edit]').forEach((button) => {
            button.addEventListener('click', () => {
                resetFormState();
                const record = recordsById[button.dataset.id] ?? {};

                form.action = @json(url('/admin/data-crm')) + '/' + button.dataset.id;
                formMethod.value = 'PUT';
                modalTitle.textContent = 'Edit Data CRM';
                modalSubtitle.textContent = 'Perbarui data CRM tanpa meninggalkan halaman tabel.';

                fillFormValues({
                    nama: record.nama ?? '',
                    nomor_kavling_unit: record.nomor_kavling_unit ?? '',
                    tanggal_akad_bn: record.tanggal_akad_bn ?? '',
                    status_akad_bn: record.status_akad_bn ?? '',
                    komplain: record.komplain ?? '',
                });

                openModal();
            });
        });

        document.querySelectorAll('[data-close-modal]').forEach((button) => {
            button.addEventListener('click', closeModal);
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        form.addEventListener('submit', () => {
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            submitBtn.querySelector('.submit-label').textContent = 'Menyimpan...';
        });

        $(function () {
            $('#data-crm-table').DataTable({
                pageLength: 10,
                order: [[0, 'asc']],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    paginate: {
                        previous: 'Sebelumnya',
                        next: 'Berikutnya'
                    },
                    zeroRecords: 'Data tidak ditemukan'
                }
            });
        });

        @if (session('open_modal') === 'create')
            resetFormState();
            fillFormValues(oldFormData);
            openModal();
        @endif

        @if (session('open_modal') === 'edit' && session('edit_id'))
            document.querySelector('[data-open-edit][data-id="{{ session('edit_id') }}"]')?.click();
            fillFormValues(oldFormData);
        @endif
    </script>
@endpush
