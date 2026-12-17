<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ModulePlaceholderController extends Controller
{
    /**
     * Menampilkan halaman placeholder untuk modul yang akan dibangun pada tahap CRUD berikutnya.
     */
    public function payments(): View
    {
        return $this->renderPlaceholder(
            title: 'Pembayaran',
            subtitle: 'Pencatatan pembayaran tunai, transfer, QRIS, dan pelunasan',
            accessScope: 'Admin & Kasir',
            description: 'Halaman pembayaran dan cetak nota transaksi (menggunakan Opsi A tanpa migration tambahan) akan diimplementasikan pada tahap berikutnya.'
        );
    }

    public function reports(): View
    {
        return $this->renderPlaceholder(
            title: 'Laporan',
            subtitle: 'Rekapitulasi transaksi, omzet, dan status cucian',
            accessScope: 'Khusus Admin',
            description: 'Halaman laporan keuangan dan operasional akan diimplementasikan setelah modul transaksi dan pembayaran selesai.'
        );
    }

    public function users(): View
    {
        return $this->renderPlaceholder(
            title: 'Manajemen Pengguna',
            subtitle: 'Pengelolaan akun Admin dan Kasir LaundryPro',
            accessScope: 'Khusus Admin',
            description: 'Halaman pengelolaan akun pengguna (Admin & Kasir) akan diimplementasikan pada tahap CRUD berikutnya.'
        );
    }

    private function renderPlaceholder(
        string $title,
        string $subtitle,
        string $accessScope,
        string $description
    ): View {
        return view('modules.placeholder', compact(
            'title',
            'subtitle',
            'accessScope',
            'description'
        ));
    }
}
