<?php

namespace App\Http\Controllers;

use App\Models\DataLegal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class DataLegalController extends Controller
{
    public function index(): View
    {
        return view('admin.data-legal.index', [
            'rows' => DataLegal::query()->orderBy('nomor_urut')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()->route('admin.data-legal.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'create');
        }

        DataLegal::query()->create($validator->validated());

        return redirect()->route('admin.data-legal.index')->with('success', 'Data legal berhasil ditambahkan.');
    }

    public function update(Request $request, DataLegal $dataLegal): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()->route('admin.data-legal.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'edit')
                ->with('edit_id', $dataLegal->id);
        }

        $dataLegal->update($validator->validated());

        return redirect()->route('admin.data-legal.index')->with('success', 'Data legal berhasil diperbarui.');
    }

    public function destroy(DataLegal $dataLegal): RedirectResponse
    {
        $dataLegal->delete();

        return redirect()->route('admin.data-legal.index')->with('success', 'Data legal berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'nomor_kavling_unit' => ['nullable', 'string', 'max:255'],
            'pbg' => ['nullable', 'string', 'max:255'],
            'slf' => ['nullable', 'string', 'max:255'],
            'nama_shm_induk' => ['nullable', 'string', 'max:255'],
            'pecah_shm' => ['nullable', 'string', 'max:255'],
            'bphtb' => ['nullable', 'string', 'max:255'],
            'pph' => ['nullable', 'string', 'max:255'],
            'ajb' => ['nullable', 'string', 'max:255'],
            'serah_terima_shm' => ['nullable', 'string', 'max:255'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
        ];
    }
}
