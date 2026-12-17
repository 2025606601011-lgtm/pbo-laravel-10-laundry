<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar pelanggan dengan pencarian nama, nomor HP, atau alamat.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $customers = Customer::query()
            ->withCount('orders')
            ->when($search !== '', function ($query) use ($search) {
                $like = "%{$search}%";
                $query->where(function ($subQuery) use ($like) {
                    $subQuery->where('name', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('address', 'like', $like);
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', [
            'customers' => $customers,
            'search' => $search,
        ]);
    }

    /**
     * Menampilkan formulir tambah pelanggan baru.
     */
    public function create(): View
    {
        return view('customers.create');
    }

    /**
     * Menyimpan data pelanggan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCustomer($request);

        Customer::create($validated);

        return redirect()
            ->route('customers.index')
            ->with('status', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pelanggan dan riwayat order terkait.
     */
    public function show(Customer $customer): View
    {
        $customer->loadCount('orders');

        $recentOrders = $customer->orders()
            ->latest('order_date')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('customers.show', [
            'customer' => $customer,
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * Menampilkan formulir ubah data pelanggan.
     */
    public function edit(Customer $customer): View
    {
        return view('customers.edit', [
            'customer' => $customer,
        ]);
    }

    /**
     * Memperbarui data pelanggan yang dipilih.
     */
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $this->validateCustomer($request);

        $customer->update($validated);

        return redirect()
            ->route('customers.index')
            ->with('status', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Menghapus data pelanggan jika belum memiliki transaksi order.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->orders()->exists()) {
            return redirect()
                ->route('customers.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena masih memiliki transaksi atau order.');
        }

        try {
            $customer->delete();
        } catch (QueryException) {
            return redirect()
                ->route('customers.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena masih terhubung dengan data transaksi.');
        }

        return redirect()
            ->route('customers.index')
            ->with('status', 'Data pelanggan berhasil dihapus.');
    }

    /**
     * Memvalidasi input pelanggan sesuai struktur tabel customers.
     *
     * @return array<string, mixed>
     */
    private function validateCustomer(Request $request): array
    {
        return $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'phone' => ['required', 'string', 'max:15', 'regex:/^[0-9+\-\s()]+$/'],
                'email' => ['nullable', 'email', 'max:255'],
                'address' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'name.required' => 'Nama pelanggan wajib diisi.',
                'name.max' => 'Nama pelanggan maksimal 255 karakter.',
                'phone.required' => 'Nomor HP wajib diisi.',
                'phone.max' => 'Nomor HP maksimal 15 karakter.',
                'phone.regex' => 'Format nomor HP hanya boleh berisi angka, spasi, +, -, atau tanda kurung.',
                'email.email' => 'Format alamat email tidak valid.',
                'email.max' => 'Alamat email maksimal 255 karakter.',
                'address.max' => 'Alamat maksimal 1000 karakter.',
            ]
        );
    }
}
