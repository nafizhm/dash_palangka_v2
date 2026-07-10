<?php

namespace App\Http\Controllers;

use App\Models\DataCrm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class DataCrmController extends Controller
{
    public function index(): View
    {
        $rows = DataCrm::query()->orderBy('nomor_urut')->orderBy('id')->get();

        return view('admin.data-crm.index', [
            'rows' => $rows,
            'statusOptions' => $rows->pluck('status_akad_bn')
                ->filter(fn (?string $value): bool => filled($value))
                ->unique()
                ->sort()
                ->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()
                ->route('admin.data-crm.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'create');
        }

        DataCrm::query()->create($validator->validated());

        return redirect()
            ->route('admin.data-crm.index')
            ->with('success', 'Data CRM berhasil ditambahkan.');
    }

    public function update(Request $request, DataCrm $dataCrm): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()
                ->route('admin.data-crm.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'edit')
                ->with('edit_id', $dataCrm->id);
        }

        $dataCrm->update($validator->validated());

        return redirect()
            ->route('admin.data-crm.index')
            ->with('success', 'Data CRM berhasil diperbarui.');
    }

    public function destroy(DataCrm $dataCrm): RedirectResponse
    {
        $dataCrm->delete();

        return redirect()
            ->route('admin.data-crm.index')
            ->with('success', 'Data CRM berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'nomor_kavling_unit' => ['nullable', 'string', 'max:255'],
            'tanggal_akad_bn' => ['nullable', 'date'],
            'status_akad_bn' => ['nullable', 'string', 'max:255'],
            'komplain' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'tanggal_akad_bn.date' => 'Tanggal akad BN harus berupa tanggal yang valid.',
        ];
    }
}
