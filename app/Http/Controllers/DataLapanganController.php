<?php

namespace App\Http\Controllers;

use App\Models\DataLapangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class DataLapanganController extends Controller
{
    public function index(): View
    {
        return view('admin.data-lapangan.index', [
            'rows' => DataLapangan::query()->orderBy('nomor_urut')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()->route('admin.data-lapangan.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'create');
        }

        DataLapangan::query()->create($validator->validated());

        return redirect()->route('admin.data-lapangan.index')->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    public function update(Request $request, DataLapangan $dataLapangan): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()->route('admin.data-lapangan.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'edit')
                ->with('edit_id', $dataLapangan->id);
        }

        $dataLapangan->update($validator->validated());

        return redirect()->route('admin.data-lapangan.index')->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(DataLapangan $dataLapangan): RedirectResponse
    {
        $dataLapangan->delete();

        return redirect()->route('admin.data-lapangan.index')->with('success', 'Data lapangan berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'nomor_kavling_unit' => ['nullable', 'string', 'max:255'],
            'rab' => ['nullable', 'numeric'],
            'realisasi_biaya' => ['nullable', 'numeric'],
            'efisiensi' => ['nullable', 'numeric'],
            'mulai_pembangunan' => ['nullable', 'date'],
            'patok' => ['nullable', 'string', 'max:255'],
            'plang' => ['nullable', 'string', 'max:255'],
            'bonus' => ['nullable', 'string', 'max:255'],
            'selesai_pembangunan' => ['nullable', 'date'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'rab.numeric' => 'RAB harus berupa angka.',
            'realisasi_biaya.numeric' => 'Realisasi biaya harus berupa angka.',
            'efisiensi.numeric' => 'Efisiensi harus berupa angka.',
            'mulai_pembangunan.date' => 'Mulai pembangunan harus berupa tanggal yang valid.',
            'selesai_pembangunan.date' => 'Selesai pembangunan harus berupa tanggal yang valid.',
        ];
    }
}
