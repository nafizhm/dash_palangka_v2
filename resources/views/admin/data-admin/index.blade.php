@extends('layouts.admin', ['title' => 'Data Admin'])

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
        .btn-danger,
        .btn-linkish {
            border: 0;
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-light,
        .btn-linkish {
            background: #eef2ff;
            color: #1f2937;
        }

        .btn-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-linkish {
            padding: 8px 12px;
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
            width: min(860px, 100%);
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
            min-height: 92px;
            resize: vertical;
        }

        .form-help {
            font-size: 12px;
            color: #6b7280;
        }

        .attachment-status {
            margin-top: 8px;
            padding: 10px 12px;
            border-radius: 12px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 12px;
            line-height: 1.5;
        }

        .form-error {
            font-size: 12px;
            color: #b91c1c;
        }

        .attachment-panel {
            display: grid;
            gap: 12px;
            padding: 14px;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            background: #f8fafc;
        }

        .attachment-list {
            display: grid;
            gap: 10px;
        }

        .attachment-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid #dbeafe;
            border-radius: 14px;
            background: #fff;
        }

        .attachment-meta {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .attachment-thumb {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #dbeafe;
            background: #eff6ff;
            flex: 0 0 auto;
        }

        .attachment-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            cursor: zoom-in;
        }

        .attachment-thumb-fallback {
            width: 100%;
            height: 100%;
            display: grid;
            place-items: center;
            color: #2563eb;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            text-align: center;
            padding: 6px;
        }

        .attachment-item.is-removed {
            opacity: .55;
            border-style: dashed;
        }

        .attachment-item strong,
        .attachment-item span {
            display: block;
        }

        .attachment-item span {
            color: #6b7280;
            font-size: 12px;
            margin-top: 2px;
        }

        .attachment-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .empty-state {
            color: #6b7280;
            font-size: 13px;
        }

        .image-viewer {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.82);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            z-index: 1100;
        }

        .image-viewer.active {
            display: flex;
        }

        .image-viewer-card {
            position: relative;
            max-width: min(980px, 100%);
            max-height: calc(100vh - 48px);
        }

        .image-viewer-card img {
            display: block;
            max-width: 100%;
            max-height: calc(100vh - 48px);
            border-radius: 16px;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.35);
        }

        .image-viewer-close {
            position: absolute;
            top: -14px;
            right: -14px;
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: 0;
            background: #fff;
            color: #111827;
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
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

        .submit-btn.loading .submit-label {
            opacity: .9;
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

            .page-head,
            .attachment-item {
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
                    <h1>Data Admin</h1>
                    <p>Kelola data inti admin dari tabel <code>data_admin</code> dengan form modal dan tampilan DataTable.</p>
                </div>
                <button class="btn-primary" type="button" data-open-create>
                    <span>Tambah Data</span>
                </button>
            </div>

            <table id="data-admin-table" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kavling / Unit</th>
                        <th>Telpon</th>
                        <th>Tanggal Akad</th>
                        <th>Skema</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>{{ $row->nomor_kavling_unit ?: '-' }}</td>
                            <td>{{ $row->no_telpon ?: '-' }}</td>
                            <td>{{ $row->tanggal_akad ?: '-' }}</td>
                            <td>{{ $row->skema_pembelian ?: '-' }}</td>
                            <td>{{ $row->serah_terima_shm ?: ($row->serah_terima_lahan ?: '-') }}</td>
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
                                    <form method="post" action="{{ route('admin.data-admin.destroy', $row) }}" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                                <template id="attachments-template-{{ $row->id }}">
                                    @forelse ($row->lampiran_items as $index => $attachment)
                                        <div class="attachment-item" data-attachment-path="{{ $attachment['path'] }}">
                                            <div class="attachment-meta">
                                                <div class="attachment-thumb">
                                                    @if (str_starts_with((string) ($attachment['mime_type'] ?? ''), 'image/'))
                                                        <img
                                                            src="{{ $attachment['url'] }}"
                                                            alt="{{ $attachment['name'] }}"
                                                            data-preview-image="{{ $attachment['url'] }}"
                                                        >
                                                    @else
                                                        <div class="attachment-thumb-fallback">
                                                            {{ strtoupper(pathinfo($attachment['name'], PATHINFO_EXTENSION) ?: 'FILE') }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <strong>{{ $attachment['name'] }}</strong>
                                                    <span>
                                                        {{ collect([$attachment['mime_type'] ?? null, isset($attachment['size']) ? number_format(((int) $attachment['size']) / 1024, 1).' KB' : null])->filter()->join(' | ') ?: 'Lampiran tersimpan' }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="attachment-actions">
                                                <a class="btn-linkish" href="{{ $attachment['url'] }}" target="_blank" rel="noopener">Lihat</a>
                                                <button
                                                    class="btn-danger"
                                                    type="button"
                                                    data-toggle-remove="{{ $attachment['path'] }}"
                                                >
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="empty-state">Belum ada lampiran.</div>
                                    @endforelse
                                </template>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>

    <div class="modal-backdrop" id="data-admin-modal" aria-hidden="true">
        <div class="modal-card">
            <div class="modal-head">
                <div>
                    <h2 id="modal-title">Tambah Data Admin</h2>
                    <p id="modal-subtitle">Lengkapi data yang mewakili informasi utama agar tabel tetap rapi.</p>
                </div>
                <button class="modal-close" type="button" data-close-modal>&times;</button>
            </div>

            <form id="data-admin-form" method="post" action="{{ route('admin.data-admin.store') }}" enctype="multipart/form-data">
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
                        <label for="luas_kavling_type_unit">Luas Kavling / Type Unit</label>
                        <input id="luas_kavling_type_unit" name="luas_kavling_type_unit" type="text" value="{{ old('luas_kavling_type_unit') }}">
                    </div>
                    <div class="form-field">
                        <label for="no_telpon">No. Telpon</label>
                        <input id="no_telpon" name="no_telpon" type="text" value="{{ old('no_telpon') }}">
                    </div>
                    <div class="form-field">
                        <label for="tanggal_akad">Tanggal Akad</label>
                        <input id="tanggal_akad" name="tanggal_akad" type="date" value="{{ old('tanggal_akad') }}">
                        @error('tanggal_akad') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-field">
                        <label for="skema_pembelian">Skema Pembelian</label>
                        <select id="skema_pembelian" name="skema_pembelian">
                            <option value="">Pilih skema pembelian</option>
                            @foreach ($skemaOptions as $option)
                                <option value="{{ $option }}" @selected(old('skema_pembelian') === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="paket_non_paket_bn">Paket BN</label>
                        <select id="paket_non_paket_bn" name="paket_non_paket_bn">
                            <option value="">Pilih paket BN</option>
                            @foreach ($paketOptions as $option)
                                <option value="{{ $option }}" @selected(old('paket_non_paket_bn') === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="serah_terima_lahan">Tanggal Serah Terima Lahan</label>
                        <input id="serah_terima_lahan" name="serah_terima_lahan" type="date" value="{{ old('serah_terima_lahan') }}">
                        @error('serah_terima_lahan') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-field">
                        <label for="serah_terima_shm">Tanggal Serah Terima SHM</label>
                        <input id="serah_terima_shm" name="serah_terima_shm" type="date" value="{{ old('serah_terima_shm') }}">
                        @error('serah_terima_shm') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-field full">
                        <label for="keterangan">Keterangan</label>
                        <textarea id="keterangan" name="keterangan">{{ old('keterangan') }}</textarea>
                    </div>
                    <div class="form-field full">
                        <label for="lampiran_foto_dokumen">Upload Foto / Dokumen</label>
                        <input id="lampiran_foto_dokumen" name="lampiran_foto_dokumen[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx">
                        <div class="form-help">Bisa upload banyak file sekaligus. Format yang didukung: JPG, PNG, WEBP, PDF, DOC, DOCX, XLS, XLSX. Maksimal 10 MB per file.</div>
                        <div id="attachment-status" class="attachment-status">Belum ada lampiran tersimpan untuk data ini.</div>
                        @error('lampiran_foto_dokumen') <div class="form-error">{{ $message }}</div> @enderror
                        @error('lampiran_foto_dokumen.*') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-field full">
                        <div class="attachment-panel">
                            <div>
                                <label>Lampiran Tersimpan</label>
                                <div class="form-help">File yang dihapus akan diproses saat form disimpan.</div>
                            </div>
                            <div id="existing-attachments" class="attachment-list">
                                <div class="empty-state">Belum ada lampiran.</div>
                            </div>
                        </div>
                    </div>
                    <div class="form-field full">
                        <div class="attachment-panel">
                            <div>
                                <label>File Yang Akan Diunggah</label>
                                <div class="form-help">Cek file baru sebelum menyimpan.</div>
                            </div>
                            <div id="selected-attachments" class="attachment-list">
                                <div class="empty-state">Belum ada file baru yang dipilih.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="removed-attachments-wrapper"></div>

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

    <div class="image-viewer" id="image-viewer" aria-hidden="true">
        <div class="image-viewer-card">
            <button class="image-viewer-close" type="button" id="image-viewer-close">&times;</button>
            <img id="image-viewer-preview" src="" alt="Preview lampiran">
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
                    'luas_kavling_type_unit' => $row->luas_kavling_type_unit,
                    'no_telpon' => $row->no_telpon,
                    'tanggal_akad' => $row->tanggal_akad_input,
                    'skema_pembelian' => $row->skema_pembelian,
                    'serah_terima_lahan' => $row->serah_terima_lahan_input,
                    'serah_terima_shm' => $row->serah_terima_shm_input,
                    'paket_non_paket_bn' => $row->paket_non_paket_bn,
                    'keterangan' => $row->keterangan,
                    'attachments' => $row->lampiran_items,
                ],
            ];
        })->all();
    @endphp
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script>
        const modal = document.getElementById('data-admin-modal');
        const form = document.getElementById('data-admin-form');
        const formMethod = document.getElementById('form-method');
        const submitBtn = document.getElementById('submit-btn');
        const modalTitle = document.getElementById('modal-title');
        const modalSubtitle = document.getElementById('modal-subtitle');
        const fileInput = document.getElementById('lampiran_foto_dokumen');
        const attachmentStatus = document.getElementById('attachment-status');
        const existingAttachments = document.getElementById('existing-attachments');
        const selectedAttachments = document.getElementById('selected-attachments');
        const removedAttachmentsWrapper = document.getElementById('removed-attachments-wrapper');
        const imageViewer = document.getElementById('image-viewer');
        const imageViewerPreview = document.getElementById('image-viewer-preview');
        const imageViewerClose = document.getElementById('image-viewer-close');

        const fields = [
            'nama',
            'nomor_kavling_unit',
            'luas_kavling_type_unit',
            'no_telpon',
            'tanggal_akad',
            'skema_pembelian',
            'serah_terima_lahan',
            'serah_terima_shm',
            'paket_non_paket_bn',
            'keterangan'
        ];

        let currentExistingAttachments = [];
        let currentRecordId = null;
        let removedAttachmentPaths = new Set();
        let selectedFileUrls = [];

        const recordsById = @json($recordsById);
        const oldFormData = @json(session()->getOldInput());
        const oldRemovedAttachments = @json(old('removed_attachments', []));

        const escapeHtml = (value) => {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        };

        const formatBytes = (bytes) => {
            if (!bytes) {
                return '';
            }

            const units = ['B', 'KB', 'MB', 'GB'];
            let size = Number(bytes);
            let unitIndex = 0;

            while (size >= 1024 && unitIndex < units.length - 1) {
                size /= 1024;
                unitIndex++;
            }

            return `${size.toFixed(size >= 10 || unitIndex === 0 ? 0 : 1)} ${units[unitIndex]}`;
        };

        const isImageFile = (name = '', mimeType = '') => {
            return String(mimeType).startsWith('image/') || /\.(jpg|jpeg|png|webp|gif|bmp|svg)$/i.test(String(name));
        };

        const resetSelectedFileUrls = () => {
            selectedFileUrls.forEach((url) => URL.revokeObjectURL(url));
            selectedFileUrls = [];
        };

        const openImageViewer = (src) => {
            if (!src) {
                return;
            }

            imageViewerPreview.src = src;
            imageViewer.classList.add('active');
            imageViewer.setAttribute('aria-hidden', 'false');
        };

        const closeImageViewer = () => {
            imageViewer.classList.remove('active');
            imageViewer.setAttribute('aria-hidden', 'true');
            imageViewerPreview.src = '';
        };

        const buildPreviewThumb = (url, name, isImage, fallbackLabel = 'FILE') => {
            if (isImage) {
                return `
                    <div class="attachment-thumb">
                        <img src="${url}" alt="${escapeHtml(name)}" data-preview-image="${url}">
                    </div>
                `;
            }

            return `
                <div class="attachment-thumb">
                    <div class="attachment-thumb-fallback">${escapeHtml(fallbackLabel)}</div>
                </div>
            `;
        };

        const openModal = () => {
            modal.classList.add('active');
            modal.setAttribute('aria-hidden', 'false');
        };

        const closeModal = () => {
            modal.classList.remove('active');
            modal.setAttribute('aria-hidden', 'true');
        };

        const renderRemovedAttachmentInputs = () => {
            removedAttachmentsWrapper.innerHTML = '';

            Array.from(removedAttachmentPaths).forEach((path) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'removed_attachments[]';
                input.value = path;
                removedAttachmentsWrapper.appendChild(input);
            });
        };

        const renderExistingAttachments = () => {
            const activeAttachments = currentExistingAttachments.filter((attachment) => !removedAttachmentPaths.has(attachment.path));

            attachmentStatus.textContent = activeAttachments.length
                ? `${activeAttachments.length} file sudah tersimpan untuk data ini. Browser tidak menampilkan file lama di input upload, jadi cek daftar "Lampiran Tersimpan" di bawah.`
                : 'Belum ada lampiran tersimpan untuk data ini.';

            if (!currentExistingAttachments.length) {
                existingAttachments.innerHTML = '<div class="empty-state">Belum ada lampiran.</div>';
                renderRemovedAttachmentInputs();
                return;
            }

            const template = document.getElementById(`attachments-template-${currentRecordId}`);
            existingAttachments.innerHTML = template ? template.innerHTML : '<div class="empty-state">Belum ada lampiran.</div>';

            existingAttachments.querySelectorAll('[data-attachment-path]').forEach((element) => {
                const path = element.getAttribute('data-attachment-path');

                if (path && removedAttachmentPaths.has(path)) {
                    element.classList.add('is-removed');
                }
            });

            existingAttachments.querySelectorAll('[data-preview-image]').forEach((element) => {
                element.addEventListener('click', () => openImageViewer(element.getAttribute('data-preview-image')));
            });

            existingAttachments.querySelectorAll('[data-toggle-remove]').forEach((button) => {
                button.addEventListener('click', () => {
                    const path = button.getAttribute('data-toggle-remove');

                    if (!path) {
                        return;
                    }

                    if (removedAttachmentPaths.has(path)) {
                        removedAttachmentPaths.delete(path);
                    } else {
                        removedAttachmentPaths.add(path);
                    }

                    const item = button.closest('[data-attachment-path]');

                    if (item) {
                        item.classList.toggle('is-removed', removedAttachmentPaths.has(path));
                    }

                    button.className = removedAttachmentPaths.has(path) ? 'btn-light' : 'btn-danger';
                    button.textContent = removedAttachmentPaths.has(path) ? 'Batal Hapus' : 'Hapus';
                    const remaining = currentExistingAttachments.filter((attachment) => !removedAttachmentPaths.has(attachment.path)).length;
                    attachmentStatus.textContent = remaining
                        ? `${remaining} file sudah tersimpan untuk data ini. Browser tidak menampilkan file lama di input upload, jadi cek daftar "Lampiran Tersimpan" di bawah.`
                        : 'Belum ada lampiran tersimpan untuk data ini.';

                    renderRemovedAttachmentInputs();
                });
            });

            renderRemovedAttachmentInputs();
        };

        const renderSelectedAttachments = () => {
            resetSelectedFileUrls();
            const selectedFiles = Array.from(fileInput.files || []);

            if (!selectedFiles.length) {
                selectedAttachments.innerHTML = '<div class="empty-state">Belum ada file baru yang dipilih.</div>';
                return;
            }

            selectedAttachments.innerHTML = selectedFiles.map((file, index) => {
                const previewUrl = URL.createObjectURL(file);
                selectedFileUrls.push(previewUrl);
                const meta = [file.type || 'File', formatBytes(file.size)].filter(Boolean).join(' | ');
                const image = isImageFile(file.name, file.type);

                return `
                    <div class="attachment-item">
                        <div class="attachment-meta">
                            ${buildPreviewThumb(
                                previewUrl,
                                file.name || `File ${index + 1}`,
                                image,
                                file.type ? file.type.split('/').pop() : 'FILE'
                            )}
                            <div>
                                <strong>${escapeHtml(file.name || `File ${index + 1}`)}</strong>
                                <span>${escapeHtml(meta)}</span>
                            </div>
                        </div>
                        <div class="attachment-actions">
                            <a class="btn-linkish" href="${previewUrl}" target="_blank" rel="noopener">Lihat</a>
                        </div>
                    </div>
                `;
            }).join('');

            selectedAttachments.querySelectorAll('[data-preview-image]').forEach((element) => {
                element.addEventListener('click', () => openImageViewer(element.getAttribute('data-preview-image')));
            });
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
            form.action = @json(route('admin.data-admin.store'));
            formMethod.value = 'POST';
            modalTitle.textContent = 'Tambah Data Admin';
            modalSubtitle.textContent = 'Lengkapi data yang mewakili informasi utama agar tabel tetap rapi.';
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            submitBtn.querySelector('.submit-label').textContent = 'Simpan';
            currentRecordId = null;
            currentExistingAttachments = [];
            removedAttachmentPaths = new Set();
            resetSelectedFileUrls();
            fileInput.value = '';
            renderExistingAttachments();
            renderSelectedAttachments();
        };

        document.querySelector('[data-open-create]').addEventListener('click', () => {
            resetFormState();
            openModal();
        });

        document.querySelectorAll('[data-open-edit]').forEach((button) => {
            button.addEventListener('click', () => {
                resetFormState();
                const record = recordsById[button.dataset.id] ?? {};
                currentRecordId = button.dataset.id;

                form.action = @json(url('/admin/data-admin')) + '/' + button.dataset.id;
                formMethod.value = 'PUT';
                modalTitle.textContent = 'Edit Data Admin';
                modalSubtitle.textContent = 'Perbarui data tanpa meninggalkan halaman tabel.';

                fillFormValues({
                    nama: record.nama ?? '',
                    nomor_kavling_unit: record.nomor_kavling_unit ?? '',
                    luas_kavling_type_unit: record.luas_kavling_type_unit ?? '',
                    no_telpon: record.no_telpon ?? '',
                    tanggal_akad: record.tanggal_akad ?? '',
                    skema_pembelian: record.skema_pembelian ?? '',
                    serah_terima_lahan: record.serah_terima_lahan ?? '',
                    serah_terima_shm: record.serah_terima_shm ?? '',
                    paket_non_paket_bn: record.paket_non_paket_bn ?? '',
                    keterangan: record.keterangan ?? '',
                });

                currentExistingAttachments = Array.isArray(record.attachments) ? record.attachments : [];
                renderExistingAttachments();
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

        imageViewerClose.addEventListener('click', closeImageViewer);
        imageViewer.addEventListener('click', (event) => {
            if (event.target === imageViewer) {
                closeImageViewer();
            }
        });

        fileInput.addEventListener('change', () => {
            renderSelectedAttachments();
        });

        form.addEventListener('submit', () => {
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            submitBtn.querySelector('.submit-label').textContent = 'Menyimpan...';
        });

        $(function () {
            $('#data-admin-table').DataTable({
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
            removedAttachmentPaths = new Set(oldRemovedAttachments || []);
            renderExistingAttachments();
        @endif
    </script>
@endpush
