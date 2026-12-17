<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Menampilkan daftar layanan laundry beserta filter tipe dan status.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $type = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');

        $services = Service::query()
            ->when($search !== '', function ($query) use ($search) {
                $like = "%{$search}%";
                $query->where(function ($subQuery) use ($like) {
                    $subQuery->where('name', 'like', $like)
                        ->orWhere('unit', 'like', $like)
                        ->orWhere('description', 'like', $like);
                });
            })
            ->when(in_array($type, [Service::TYPE_KILOAN, Service::TYPE_SATUAN], true), function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->when(in_array($status, ['active', 'inactive'], true), function ($query) use ($status) {
                $query->where('is_active', $status === 'active');
            })
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view('services.index', [
            'services' => $services,
            'search' => $search,
            'type' => $type,
            'status' => $status,
        ]);
    }

    /**
     * Menampilkan formulir tambah layanan laundry baru.
     */
    public function create(): View
    {
        return view('services.create');
    }

    /**
     * Menyimpan layanan laundry baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateService($request);
        $validated['is_active'] = $request->has('is_active')
            ? $request->boolean('is_active')
            : true;

        Service::create($validated);

        return redirect()
            ->route('services.index')
            ->with('status', 'Layanan laundry berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir ubah layanan laundry.
     */
    public function edit(Service $service): View
    {
        return view('services.edit', [
            'service' => $service,
        ]);
    }

    /**
     * Memperbarui data layanan laundry.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $this->validateService($request);
        $validated['is_active'] = $request->boolean('is_active');

        $service->update($validated);

        return redirect()
            ->route('services.index')
            ->with('status', 'Layanan laundry berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan layanan laundry.
     */
    public function toggleStatus(Service $service): RedirectResponse
    {
        $service->update([
            'is_active' => ! $service->is_active,
        ]);

        $statusLabel = $service->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('services.index')
            ->with('status', "Layanan \"{$service->name}\" berhasil {$statusLabel}.");
    }

    /**
     * Memvalidasi input layanan sesuai struktur tabel services.
     *
     * @return array<string, mixed>
     */
    private function validateService(Request $request): array
    {
        return $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'type' => ['required', Rule::in([Service::TYPE_KILOAN, Service::TYPE_SATUAN])],
                'unit' => ['required', 'string', 'max:20'],
                'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
                'description' => ['nullable', 'string', 'max:1000'],
                'is_active' => ['nullable', 'boolean'],
            ],
            [
                'name.required' => 'Nama layanan wajib diisi.',
                'name.max' => 'Nama layanan maksimal 255 karakter.',
                'type.required' => 'Tipe layanan wajib dipilih.',
                'type.in' => 'Tipe layanan harus kiloan atau satuan.',
                'unit.required' => 'Satuan layanan wajib diisi.',
                'unit.max' => 'Satuan layanan maksimal 20 karakter.',
                'price.required' => 'Harga layanan wajib diisi.',
                'price.numeric' => 'Harga layanan harus berupa angka.',
                'price.min' => 'Harga layanan tidak boleh bernilai negatif.',
                'price.max' => 'Harga layanan melebihi batas maksimum.',
                'description.max' => 'Deskripsi layanan maksimal 1000 karakter.',
            ]
        );
    }
}
