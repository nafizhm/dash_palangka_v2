@extends('layouts.admin', ['title' => 'Data Lapangan'])

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <style>
        .page-shell,.form-grid{display:grid;gap:18px}.page-card{background:#fff;border:1px solid #e5e7eb;border-radius:18px;box-shadow:0 10px 30px rgba(15,23,42,.05);padding:20px}.page-head,.action-row,.modal-head,.modal-actions{display:flex;gap:16px}.page-head,.modal-head{justify-content:space-between;align-items:center}.page-head{margin-bottom:18px}.page-head h1,.page-head p,.modal-head h2,.modal-head p{margin:0}.page-head p,.modal-head p{color:#6b7280;margin-top:6px}.btn-primary,.btn-light,.btn-danger{border:0;border-radius:12px;padding:10px 16px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:10px;text-decoration:none}.btn-primary{background:#2563eb;color:#fff}.btn-light{background:#eef2ff;color:#1f2937}.btn-danger{background:#fee2e2;color:#991b1b}.action-row{flex-wrap:wrap}.flash{padding:14px 16px;border-radius:14px;font-weight:600}.flash.success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}.flash.error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}.modal-backdrop{position:fixed;inset:0;background:rgba(15,23,42,.48);display:none;align-items:center;justify-content:center;padding:20px;z-index:1000}.modal-backdrop.active{display:flex}.modal-card{width:min(920px,100%);max-height:calc(100vh - 40px);overflow:auto;background:#fff;border-radius:20px;padding:22px;box-shadow:0 30px 80px rgba(15,23,42,.18)}.modal-close{width:36px;height:36px;border-radius:999px;border:0;background:#f3f4f6;font-size:20px;cursor:pointer}.form-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.form-field{display:grid;gap:6px}.form-field.full{grid-column:1/-1}.form-field label{font-size:13px;font-weight:600;color:#374151}.form-field input{width:100%;border:1px solid #d1d5db;border-radius:12px;padding:11px 12px;outline:none}.form-error{font-size:12px;color:#b91c1c}.modal-actions{justify-content:flex-end;margin-top:18px}.spinner{width:16px;height:16px;border:2px solid rgba(255,255,255,.38);border-top-color:#fff;border-radius:999px;display:none;animation:spin .8s linear infinite}.submit-btn.loading .spinner{display:inline-block}@keyframes spin{to{transform:rotate(360deg)}}@media (max-width:860px){.form-grid{grid-template-columns:1fr}.page-head{flex-direction:column;align-items:flex-start}}
    </style>
@endpush

@section('content')
    <div class="page-shell">
        @if (session('success')) <div class="flash success">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="flash error">{{ $errors->first() }}</div> @endif
        <section class="page-card">
            <div class="page-head"><div><h1>Data Lapangan</h1><p>Kelola data lapangan dari tabel <code>data_lapangan</code> dengan form modal dan DataTable.</p></div><button class="btn-primary" type="button" data-open-create>Tambah Data</button></div>
            <table id="data-lapangan-table" class="display" style="width:100%">
                <thead><tr><th>No</th><th>Nama</th><th>Kavling / Unit</th><th>RAB</th><th>Realisasi</th><th>Selesai</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td><td>{{ $row->nama ?: '-' }}</td><td>{{ $row->nomor_kavling_unit ?: '-' }}</td><td>{{ $row->rab !== null ? number_format((float) $row->rab, 2, ',', '.') : '-' }}</td><td>{{ $row->realisasi_biaya !== null ? number_format((float) $row->realisasi_biaya, 2, ',', '.') : '-' }}</td><td>{{ $row->selesai_pembangunan ?: '-' }}</td>
                            <td><div class="action-row"><button class="btn-light" type="button" data-open-edit data-id="{{ $row->id }}">Edit</button><form method="post" action="{{ route('admin.data-lapangan.destroy', $row) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE') <button class="btn-danger" type="submit">Hapus</button></form></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
    <div class="modal-backdrop" id="data-lapangan-modal" aria-hidden="true"><div class="modal-card"><div class="modal-head"><div><h2 id="modal-title">Tambah Data Lapangan</h2><p id="modal-subtitle">Lengkapi progres lapangan utama pelanggan.</p></div><button class="modal-close" type="button" data-close-modal>&times;</button></div>
        <form id="data-lapangan-form" method="post" action="{{ route('admin.data-lapangan.store') }}">@csrf <input id="form-method" type="hidden" name="_method" value="POST"><div class="form-grid">
            <div class="form-field full"><label for="nama">Nama</label><input id="nama" name="nama" type="text" value="{{ old('nama') }}">@error('nama') <div class="form-error">{{ $message }}</div> @enderror</div>
            <div class="form-field"><label for="nomor_kavling_unit">Nomor Kavling / Unit</label><input id="nomor_kavling_unit" name="nomor_kavling_unit" type="text" value="{{ old('nomor_kavling_unit') }}"></div>
            <div class="form-field"><label for="rab">RAB</label><input id="rab" name="rab" type="number" step="0.01" value="{{ old('rab') }}"></div>
            <div class="form-field"><label for="realisasi_biaya">Realisasi Biaya</label><input id="realisasi_biaya" name="realisasi_biaya" type="number" step="0.01" value="{{ old('realisasi_biaya') }}"></div>
            <div class="form-field"><label for="efisiensi">Efisiensi</label><input id="efisiensi" name="efisiensi" type="number" step="0.01" value="{{ old('efisiensi') }}"></div>
            <div class="form-field"><label for="mulai_pembangunan">Mulai Pembangunan</label><input id="mulai_pembangunan" name="mulai_pembangunan" type="date" value="{{ old('mulai_pembangunan') }}"></div>
            <div class="form-field"><label for="patok">Patok</label><input id="patok" name="patok" type="text" value="{{ old('patok') }}"></div>
            <div class="form-field"><label for="plang">Plang</label><input id="plang" name="plang" type="text" value="{{ old('plang') }}"></div>
            <div class="form-field"><label for="bonus">Bonus</label><input id="bonus" name="bonus" type="text" value="{{ old('bonus') }}"></div>
            <div class="form-field"><label for="selesai_pembangunan">Selesai Pembangunan</label><input id="selesai_pembangunan" name="selesai_pembangunan" type="date" value="{{ old('selesai_pembangunan') }}"></div>
        </div><div class="modal-actions"><button class="btn-light" type="button" data-close-modal>Batal</button><button class="btn-primary submit-btn" id="submit-btn" type="submit"><span class="spinner" aria-hidden="true"></span><span class="submit-label">Simpan</span></button></div></form>
    </div></div>
@endsection

@push('scripts')
    @php
        $recordsById = $rows->mapWithKeys(fn ($row) => [$row->id => ['nama' => $row->nama, 'nomor_kavling_unit' => $row->nomor_kavling_unit, 'rab' => $row->rab, 'realisasi_biaya' => $row->realisasi_biaya, 'efisiensi' => $row->efisiensi, 'mulai_pembangunan' => $row->mulai_pembangunan_input, 'patok' => $row->patok, 'plang' => $row->plang, 'bonus' => $row->bonus, 'selesai_pembangunan' => $row->selesai_pembangunan_input]])->all();
    @endphp
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script>
        const modal=document.getElementById('data-lapangan-modal'),form=document.getElementById('data-lapangan-form'),formMethod=document.getElementById('form-method'),submitBtn=document.getElementById('submit-btn'),modalTitle=document.getElementById('modal-title'),modalSubtitle=document.getElementById('modal-subtitle'),recordsById=@json($recordsById),oldFormData=@json(session()->getOldInput()),fields=['nama','nomor_kavling_unit','rab','realisasi_biaya','efisiensi','mulai_pembangunan','patok','plang','bonus','selesai_pembangunan'];
        const openModal=()=>{modal.classList.add('active');modal.setAttribute('aria-hidden','false')},closeModal=()=>{modal.classList.remove('active');modal.setAttribute('aria-hidden','true')},fillFormValues=(values={})=>fields.forEach((field)=>{const input=document.getElementById(field); if(input){input.value=values[field] ?? ''}}),resetFormState=()=>{form.reset();form.action=@json(route('admin.data-lapangan.store'));formMethod.value='POST';modalTitle.textContent='Tambah Data Lapangan';modalSubtitle.textContent='Lengkapi progres lapangan utama pelanggan.';submitBtn.classList.remove('loading');submitBtn.disabled=false;submitBtn.querySelector('.submit-label').textContent='Simpan';};
        document.querySelector('[data-open-create]').addEventListener('click',()=>{resetFormState();openModal();});
        document.querySelectorAll('[data-open-edit]').forEach((button)=>button.addEventListener('click',()=>{resetFormState();const record=recordsById[button.dataset.id] ?? {};form.action=@json(url('/admin/data-lapangan'))+'/'+button.dataset.id;formMethod.value='PUT';modalTitle.textContent='Edit Data Lapangan';modalSubtitle.textContent='Perbarui data lapangan tanpa meninggalkan halaman tabel.';fillFormValues(record);openModal();}));
        document.querySelectorAll('[data-close-modal]').forEach((button)=>button.addEventListener('click',closeModal));modal.addEventListener('click',(event)=>{if(event.target===modal){closeModal();}});form.addEventListener('submit',()=>{submitBtn.classList.add('loading');submitBtn.disabled=true;submitBtn.querySelector('.submit-label').textContent='Menyimpan...';});
        $(function(){$('#data-lapangan-table').DataTable({pageLength:10,order:[[0,'asc']],language:{search:'Cari:',lengthMenu:'Tampilkan _MENU_ data',info:'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',paginate:{previous:'Sebelumnya',next:'Berikutnya'},zeroRecords:'Data tidak ditemukan'}});});
        @if (session('open_modal') === 'create') resetFormState(); fillFormValues(oldFormData); openModal(); @endif
        @if (session('open_modal') === 'edit' && session('edit_id')) document.querySelector('[data-open-edit][data-id="{{ session('edit_id') }}"]')?.click(); fillFormValues(oldFormData); @endif
    </script>
@endpush
