<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Seed data layanan laundry awal secara idempoten.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Cuci Kering',
                'type' => Service::TYPE_KILOAN,
                'unit' => 'kg',
                'price' => 6000.00,
                'description' => 'Layanan cuci bersih dan pengeringan tanpa setrika.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Setrika',
                'type' => Service::TYPE_KILOAN,
                'unit' => 'kg',
                'price' => 8000.00,
                'description' => 'Layanan cuci bersih, kering, dan setrika uap rapi.',
                'is_active' => true,
            ],
            [
                'name' => 'Setrika Saja',
                'type' => Service::TYPE_KILOAN,
                'unit' => 'kg',
                'price' => 5000.00,
                'description' => 'Jasa setrika uap rapi dan pewangi pakaian.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Express',
                'type' => Service::TYPE_KILOAN,
                'unit' => 'kg',
                'price' => 12000.00,
                'description' => 'Layanan cuci setrika kilat selesai lebih cepat.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Bed Cover',
                'type' => Service::TYPE_SATUAN,
                'unit' => 'pcs',
                'price' => 25000.00,
                'description' => 'Perawatan cuci bersih dan pengeringan khusus bed cover.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Selimut',
                'type' => Service::TYPE_SATUAN,
                'unit' => 'pcs',
                'price' => 18000.00,
                'description' => 'Perawatan cuci bersih dan pewangi khusus selimut.',
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['name' => $service['name']],
                $service
            );
        }
    }
}
