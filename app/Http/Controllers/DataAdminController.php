<?php

namespace App\Http\Controllers;

use App\Models\DataAdmin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class DataAdminController extends Controller
{
    public function index(): View
    {
        $rows = DataAdmin::query()->orderBy('nomor_urut')->orderBy('id')->get();

        return view('admin.data-admin.index', [
            'rows' => $rows,
            'skemaOptions' => $rows->pluck('skema_pembelian')->filter(fn (?string $value): bool => filled($value))->unique()->sort()->values(),
            'paketOptions' => $rows->pluck('paket_non_paket_bn')->filter(fn (?string $value): bool => filled($value))->unique()->sort()->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()
                ->route('admin.data-admin.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'create');
        }

        $validated = $validator->validated();
        $payload = $this->buildPayload($validated);
        $payload['lampiran_foto_dokumen'] = $this->storeAttachments($request->file('lampiran_foto_dokumen', []));

        DataAdmin::query()->create($payload);

        return redirect()
            ->route('admin.data-admin.index')
            ->with('success', 'Data admin berhasil ditambahkan.');
    }

    public function update(Request $request, DataAdmin $dataAdmin): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return redirect()
                ->route('admin.data-admin.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'edit')
                ->with('edit_id', $dataAdmin->id);
        }

        $validated = $validator->validated();
        $payload = $this->buildPayload($validated);
        $removedPaths = collect($validated['removed_attachments'] ?? [])
            ->filter(fn (mixed $path): bool => is_string($path) && $path !== '')
            ->values();

        $existingAttachments = collect($dataAdmin->lampiran_foto_dokumen ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['path'] ?? null))
            ->reject(fn (array $item): bool => $removedPaths->contains($item['path']))
            ->values();

        foreach ($removedPaths as $path) {
            Storage::disk('public')->delete($path);
        }

        $payload['lampiran_foto_dokumen'] = $existingAttachments
            ->concat($this->storeAttachments($request->file('lampiran_foto_dokumen', [])))
            ->values()
            ->all();

        $dataAdmin->update($payload);

        return redirect()
            ->route('admin.data-admin.index')
            ->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroy(DataAdmin $dataAdmin): RedirectResponse
    {
        foreach ($dataAdmin->lampiran_foto_dokumen ?? [] as $attachment) {
            if (is_array($attachment) && filled($attachment['path'] ?? null)) {
                Storage::disk('public')->delete($attachment['path']);
            }
        }

        $dataAdmin->delete();

        return redirect()
            ->route('admin.data-admin.index')
            ->with('success', 'Data admin berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'nomor_kavling_unit' => ['nullable', 'string', 'max:255'],
            'luas_kavling_type_unit' => ['nullable', 'string', 'max:255'],
            'no_telpon' => ['nullable', 'string', 'max:255'],
            'tanggal_akad' => ['nullable', 'date'],
            'skema_pembelian' => ['nullable', 'string', 'max:255'],
            'serah_terima_lahan' => ['nullable', 'date'],
            'serah_terima_shm' => ['nullable', 'date'],
            'paket_non_paket_bn' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'lampiran_foto_dokumen' => ['nullable', 'array'],
            'lampiran_foto_dokumen.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],
            'removed_attachments' => ['nullable', 'array'],
            'removed_attachments.*' => ['string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'tanggal_akad.date' => 'Tanggal akad harus berupa tanggal yang valid.',
            'serah_terima_lahan.date' => 'Tanggal serah terima lahan harus berupa tanggal yang valid.',
            'serah_terima_shm.date' => 'Tanggal serah terima SHM harus berupa tanggal yang valid.',
            'lampiran_foto_dokumen.*.file' => 'Lampiran yang diunggah tidak valid.',
            'lampiran_foto_dokumen.*.mimes' => 'Lampiran hanya boleh berupa JPG, PNG, WEBP, PDF, DOC, DOCX, XLS, atau XLSX.',
            'lampiran_foto_dokumen.*.max' => 'Ukuran tiap lampiran maksimal 10 MB.',
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildPayload(array $validated): array
    {
        $payload = Arr::except($validated, ['keterangan', 'lampiran_foto_dokumen', 'removed_attachments']);
        $payload['link_arsip_foto_dokumen'] = $validated['keterangan'] ?? null;

        return $payload;
    }

    /**
     * @param  array<int, UploadedFile>|UploadedFile|null  $files
     * @return array<int, array{name: string, path: string, mime_type: string|null, size: int|null}>
     */
    private function storeAttachments(array|UploadedFile|null $files): array
    {
        if ($files instanceof UploadedFile) {
            $files = [$files];
        }

        return collect($files ?? [])
            ->filter(fn (mixed $file): bool => $file instanceof UploadedFile)
            ->map(function (UploadedFile $file): array {
                $path = $file->store('data-admin-attachments', 'public');

                return [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'mime_type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ];
            })
            ->values()
            ->all();
    }
}
