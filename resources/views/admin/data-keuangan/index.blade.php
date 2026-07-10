@extends('layouts.admin', ['title' => 'Data Keuangan'])

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <style>
        .page-shell,.form-grid{display:grid;gap:18px}.page-card{background:#fff;border:1px solid #e5e7eb;border-radius:18px;box-shadow:0 10px 30px rgba(15,23,42,.05);padding:20px}.page-head,.action-row,.modal-head,.modal-actions{display:flex;gap:16px}.page-head,.modal-head{justify-content:space-between;align-items:center}.page-head{margin-bottom:18px}.page-head h1,.page-head p,.modal-head h2,.modal-head p{margin:0}.page-head p,.modal-head p{color:#6b7280;margin-top:6px}.btn-primary,.btn-light,.btn-danger{border:0;border-radius:12px;padding:10px 16px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:10px;text-decoration:none}.btn-primary{background:#2563eb;color:#fff}.btn-light{background:#eef2ff;color:#1f2937}.btn-danger{background:#fee2e2;color:#991b1b}.action-row{flex-wrap:wrap}.flash{padding:14px 16px;border-radius:14px;font-weight:600}.flash.success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}.flash.error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}.modal-backdrop{position:fixed;inset:0;background:rgba(15,23,42,.48);display:none;align-items:center;justify-content:center;padding:20px;z-index:1000}.modal-backdrop.active{display:flex}.modal-card{width:min(980px,100%);max-height:calc(100vh - 40px);overflow:auto;background:#fff;border-radius:20px;padding:22px;box-shadow:0 30px 80px rgba(15,23,42,.18)}.modal-close{width:36px;height:36px;border-radius:999px;border:0;background:#f3f4f6;font-size:20px;cursor:pointer}.form-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.form-field{display:grid;gap:6px}.form-field.full{grid-column:1/-1}.form-field label{font-size:13px;font-weight:600;color:#374151}.form-field input{width:100%;border:1px solid #d1d5db;border-radius:12px;padding:11px 12px;outline:none}.form-error{font-size:12px;color:#b91c1c}.modal-actions{justify-content:flex-end;margin-top:18px}.spinner{width:16px;height:16px;border:2px solid rgba(255,255,255,.38);border-top-color:#fff;border-radius:999px;display:none;animation:spin .8s linear infinite}.submit-btn.loading .spinner{display:inline-block}@keyframes spin{to{transform:rotate(360deg)}}@media (max-width:860px){.form-grid{grid-template-columns:1fr}.page-head{flex-direction:column;align-items:flex-start}}
    </style>
@endpush

@section('content')
    <div class="page-shell">
        @if (session('success')) <div class="flash success">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="flash error">{{ $errors->first() }}</div> @endif
        <section class="page-card">
            <div class="page-head">
                <div>
                    <h1>Data Keuangan</h1>
                    <p>Kelola data keuangan dari tabel <code>data_keuangan</code> dengan form modal dan DataTable.</p>
                </div>
                <button class="btn-primary" type="button" data-open-create>Tambah Data</button>
            </div>
            <table id="data-keuangan-table" class="display" style="width:100%">
                <thead><tr><th>No</th><th>Nama</th><th>Kavling / Unit</th><th>Harga Jual</th><th>DP</th><th>Uang Masuk BN</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->nama ?: '-' }}</td>
                            <td>{{ $row->nomor_kavling_unit ?: '-' }}</td>
                            <td>{{ $row->harga_jual !== null ? number_format((float) $row->harga_jual, 2, ',', '.') : '-' }}</td>
                            <td>{{ $row->dp !== null ? number_format((float) $row->dp, 2, ',', '.') : '-' }}</td>
                            <td>{{ $row->uang_masuk_bn !== null ? number_format((float) $row->uang_masuk_bn, 2, ',', '.') : '-' }}</td>
                            <td><div class="action-row"><button class="btn-light" type="button" data-open-edit data-id="{{ $row->id }}">Edit</button><form method="post" action="{{ route('admin.data-keuangan.destroy', $row) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE') <button class="btn-danger" type="submit">Hapus</button></form></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
    <div class="modal-backdrop" id="data-keuangan-modal" aria-hidden="true">
        <div class="modal-card">
            <div class="modal-head"><div><h2 id="modal-title">Tambah Data Keuangan</h2><p id="modal-subtitle">Lengkapi nilai keuangan utama pelanggan.</p></div><button class="modal-close" type="button" data-close-modal>&times;</button></div>
            <form id="data-keuangan-form" method="post" action="{{ route('admin.data-keuangan.store') }}">@csrf <input id="form-method" type="hidden" name="_method" value="POST">
                <div class="form-grid">
                    <div class="form-field full"><label for="nama">Nama</label><input id="nama" name="nama" type="text" value="{{ old('nama') }}">@error('nama') <div class="form-error">{{ $message }}</div> @enderror</div>
                    <div class="form-field"><label for="nomor_kavling_unit">Nomor Kavling / Unit</label><input id="nomor_kavling_unit" name="nomor_kavling_unit" type="text" value="{{ old('nomor_kavling_unit') }}"></div>
                    <div class="form-field"><label for="harga_jual">Harga Jual</label><input id="harga_jual" name="harga_jual" type="number" step="0.01" value="{{ old('harga_jual') }}"></div>
                    <div class="form-field"><label for="dp">DP</label><input id="dp" name="dp" type="number" step="0.01" value="{{ old('dp') }}"></div>
                    <div class="form-field"><label for="angsuran_unit">Angsuran Unit</label><input id="angsuran_unit" name="angsuran_unit" type="number" step="0.01" value="{{ old('angsuran_unit') }}"></div>
                    <div class="form-field"><label for="tenor_unit">Tenor Unit</label><input id="tenor_unit" name="tenor_unit" type="number" value="{{ old('tenor_unit') }}"></div>
                    <div class="form-field"><label for="angsuran_masuk_unit">Angsuran Masuk Unit</label><input id="angsuran_masuk_unit" name="angsuran_masuk_unit" type="number" step="0.01" value="{{ old('angsuran_masuk_unit') }}"></div>
                    <div class="form-field"><label for="sisa_angsuran_unit">Sisa Angsuran Unit</label><input id="sisa_angsuran_unit" name="sisa_angsuran_unit" type="number" step="0.01" value="{{ old('sisa_angsuran_unit') }}"></div>
                    <div class="form-field"><label for="bulan_lunas">Bulan Lunas</label><input id="bulan_lunas" name="bulan_lunas" type="text" value="{{ old('bulan_lunas') }}"></div>
                    <div class="form-field"><label for="biaya_bn">Biaya BN</label><input id="biaya_bn" name="biaya_bn" type="number" step="0.01" value="{{ old('biaya_bn') }}"></div>
                    <div class="form-field"><label for="cicilan_bn">Cicilan BN</label><input id="cicilan_bn" name="cicilan_bn" type="number" step="0.01" value="{{ old('cicilan_bn') }}"></div>
                    <div class="form-field"><label for="tenor_bn">Tenor BN</label><input id="tenor_bn" name="tenor_bn" type="number" value="{{ old('tenor_bn') }}"></div>
                    <div class="form-field"><label for="uang_masuk_bn">Uang Masuk BN</label><input id="uang_masuk_bn" name="uang_masuk_bn" type="number" step="0.01" value="{{ old('uang_masuk_bn') }}"></div>
                    <div class="form-field"><label for="sisa_angsuran_bn">Sisa Angsuran BN</label><input id="sisa_angsuran_bn" name="sisa_angsuran_bn" type="number" step="0.01" value="{{ old('sisa_angsuran_bn') }}"></div>
                </div>
                <div class="modal-actions"><button class="btn-light" type="button" data-close-modal>Batal</button><button class="btn-primary submit-btn" id="submit-btn" type="submit"><span class="spinner" aria-hidden="true"></span><span class="submit-label">Simpan</span></button></div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @php
        $recordsById = $rows->mapWithKeys(fn ($row) => [$row->id => ['nama' => $row->nama, 'nomor_kavling_unit' => $row->nomor_kavling_unit, 'harga_jual' => $row->harga_jual, 'dp' => $row->dp, 'angsuran_unit' => $row->angsuran_unit, 'tenor_unit' => $row->tenor_unit, 'angsuran_masuk_unit' => $row->angsuran_masuk_unit, 'sisa_angsuran_unit' => $row->sisa_angsuran_unit, 'bulan_lunas' => $row->bulan_lunas, 'biaya_bn' => $row->biaya_bn, 'cicilan_bn' => $row->cicilan_bn, 'tenor_bn' => $row->tenor_bn, 'uang_masuk_bn' => $row->uang_masuk_bn, 'sisa_angsuran_bn' => $row->sisa_angsuran_bn]])->all();
    @endphp
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script>
        const modal=document.getElementById('data-keuangan-modal'),form=document.getElementById('data-keuangan-form'),formMethod=document.getElementById('form-method'),submitBtn=document.getElementById('submit-btn'),modalTitle=document.getElementById('modal-title'),modalSubtitle=document.getElementById('modal-subtitle'),recordsById=@json($recordsById),oldFormData=@json(session()->getOldInput()),fields=['nama','nomor_kavling_unit','harga_jual','dp','angsuran_unit','tenor_unit','angsuran_masuk_unit','sisa_angsuran_unit','bulan_lunas','biaya_bn','cicilan_bn','tenor_bn','uang_masuk_bn','sisa_angsuran_bn'];
        const openModal=()=>{modal.classList.add('active');modal.setAttribute('aria-hidden','false')},closeModal=()=>{modal.classList.remove('active');modal.setAttribute('aria-hidden','true')},fillFormValues=(values={})=>fields.forEach((field)=>{const input=document.getElementById(field); if(input){input.value=values[field] ?? ''}}),resetFormState=()=>{form.reset();form.action=@json(route('admin.data-keuangan.store'));formMethod.value='POST';modalTitle.textContent='Tambah Data Keuangan';modalSubtitle.textContent='Lengkapi nilai keuangan utama pelanggan.';submitBtn.classList.remove('loading');submitBtn.disabled=false;submitBtn.querySelector('.submit-label').textContent='Simpan';};
        document.querySelector('[data-open-create]').addEventListener('click',()=>{resetFormState();openModal();});
        document.querySelectorAll('[data-open-edit]').forEach((button)=>button.addEventListener('click',()=>{resetFormState();const record=recordsById[button.dataset.id] ?? {};form.action=@json(url('/admin/data-keuangan'))+'/'+button.dataset.id;formMethod.value='PUT';modalTitle.textContent='Edit Data Keuangan';modalSubtitle.textContent='Perbarui data keuangan tanpa meninggalkan halaman tabel.';fillFormValues(record);openModal();}));
        document.querySelectorAll('[data-close-modal]').forEach((button)=>button.addEventListener('click',closeModal));modal.addEventListener('click',(event)=>{if(event.target===modal){closeModal();}});form.addEventListener('submit',()=>{submitBtn.classList.add('loading');submitBtn.disabled=true;submitBtn.querySelector('.submit-label').textContent='Menyimpan...';});
        $(function(){$('#data-keuangan-table').DataTable({pageLength:10,order:[[0,'asc']],language:{search:'Cari:',lengthMenu:'Tampilkan _MENU_ data',info:'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',paginate:{previous:'Sebelumnya',next:'Berikutnya'},zeroRecords:'Data tidak ditemukan'}});});
        @if (session('open_modal') === 'create') resetFormState(); fillFormValues(oldFormData); openModal(); @endif
        @if (session('open_modal') === 'edit' && session('edit_id')) document.querySelector('[data-open-edit][data-id="{{ session('edit_id') }}"]')?.click(); fillFormValues(oldFormData); @endif
    </script>
@endpush
