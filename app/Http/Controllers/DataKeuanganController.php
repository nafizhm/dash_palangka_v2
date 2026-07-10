<?php

namespace App\Http\Controllers;

use App\Models\DataKeuangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class DataKeuanganController extends Controller
{
    public function index(): View
    {
        return view('admin.data-keuangan.index', [
            'rows' => DataKeuangan::query()->orderBy('nomor_urut')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()->route('admin.data-keuangan.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'create');
        }

        DataKeuangan::query()->create($validator->validated());

        return redirect()->route('admin.data-keuangan.index')->with('success', 'Data keuangan berhasil ditambahkan.');
    }

    public function update(Request $request, DataKeuangan $dataKeuangan): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()->route('admin.data-keuangan.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'edit')
                ->with('edit_id', $dataKeuangan->id);
        }

        $dataKeuangan->update($validator->validated());

        return redirect()->route('admin.data-keuangan.index')->with('success', 'Data keuangan berhasil diperbarui.');
    }

    public function destroy(DataKeuangan $dataKeuangan): RedirectResponse
    {
        $dataKeuangan->delete();

        return redirect()->route('admin.data-keuangan.index')->with('success', 'Data keuangan berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'nomor_kavling_unit' => ['nullable', 'string', 'max:255'],
            'harga_jual' => ['nullable', 'numeric'],
            'dp' => ['nullable', 'numeric'],
            'angsuran_unit' => ['nullable', 'numeric'],
            'tenor_unit' => ['nullable', 'integer'],
            'angsuran_masuk_unit' => ['nullable', 'numeric'],
            'sisa_angsuran_unit' => ['nullable', 'numeric'],
            'bulan_lunas' => ['nullable', 'string', 'max:255'],
            'biaya_bn' => ['nullable', 'numeric'],
            'cicilan_bn' => ['nullable', 'numeric'],
            'tenor_bn' => ['nullable', 'integer'],
            'uang_masuk_bn' => ['nullable', 'numeric'],
            'sisa_angsuran_bn' => ['nullable', 'numeric'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'harga_jual.numeric' => 'Harga jual harus berupa angka.',
            'dp.numeric' => 'DP harus berupa angka.',
            'angsuran_unit.numeric' => 'Angsuran unit harus berupa angka.',
            'angsuran_masuk_unit.numeric' => 'Angsuran masuk unit harus berupa angka.',
            'sisa_angsuran_unit.numeric' => 'Sisa angsuran unit harus berupa angka.',
            'biaya_bn.numeric' => 'Biaya BN harus berupa angka.',
            'cicilan_bn.numeric' => 'Cicilan BN harus berupa angka.',
            'uang_masuk_bn.numeric' => 'Uang masuk BN harus berupa angka.',
            'sisa_angsuran_bn.numeric' => 'Sisa angsuran BN harus berupa angka.',
        ];
    }
}
