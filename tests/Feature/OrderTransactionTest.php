<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTransactionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);
        $this->seed(ServiceSeeder::class);
    }

    public function test_guest_cannot_access_order_routes(): void
    {
        $this->get(route('orders.index'))->assertRedirect(route('login'));
        $this->get(route('orders.create'))->assertRedirect(route('login'));
    }

    public function test_admin_and_kasir_can_create_multi_item_order_with_accurate_totals(): void
    {
        $kasir = User::where('email', 'kasir@laundrypro.test')->firstOrFail();
        $admin = User::where('email', 'admin@laundrypro.test')->firstOrFail();

        $customer = Customer::create([
            'name' => 'Dewi Lestari',
            'phone' => '081234567899',
            'address' => 'Jl. Diponegoro No. 5',
        ]);

        $cuciKering = Service::where('name', 'Cuci Kering')->firstOrFail(); // 6000.00 / kg
        $bedCover = Service::where('name', 'Cuci Bed Cover')->firstOrFail(); // 25000.00 / pcs

        $this->actingAs($kasir)->get(route('orders.create'))->assertStatus(200);

        $response = $this->actingAs($kasir)->post(route('orders.store'), [
            'customer_id' => $customer->id,
            'order_date' => '2026-12-16',
            'estimated_finish' => '2026-12-18',
            'notes' => 'Pewangi sakura',
            'items' => [
                [
                    'service_id' => $cuciKering->id,
                    'quantity' => 2.5,
                    'notes' => 'Baju harian',
                ],
                [
                    'service_id' => $bedCover->id,
                    'quantity' => 1,
                    'notes' => 'Bed cover king',
                ],
            ],
        ]);

        $order = Order::with('orderDetails')->firstOrFail();

        $response->assertRedirect(route('orders.show', $order));
        $response->assertSessionHas('status');

        $this->assertEquals($customer->id, $order->customer_id);
        $this->assertEquals(Order::STATUS_DITERIMA, $order->status);
        $this->assertEquals('40000.00', $order->total_price);
        $this->assertCount(2, $order->orderDetails);

        $this->assertDatabaseHas('order_details', [
            'order_id' => $order->id,
            'service_id' => $cuciKering->id,
            'quantity' => 2.50,
            'unit_price' => 6000.00,
            'subtotal' => 15000.00,
        ]);

        $this->assertDatabaseHas('order_details', [
            'order_id' => $order->id,
            'service_id' => $bedCover->id,
            'quantity' => 1.00,
            'unit_price' => 25000.00,
            'subtotal' => 25000.00,
        ]);

        $this->actingAs($admin)->get(route('orders.show', $order))
            ->assertStatus(200)
            ->assertSee($order->order_code)
            ->assertSee('Dewi Lestari')
            ->assertSee('Cuci Kering')
            ->assertSee('Cuci Bed Cover');
    }

    public function test_service_price_snapshot_remains_unchanged_when_service_price_updates(): void
    {
        $admin = User::where('email', 'admin@laundrypro.test')->firstOrFail();

        $customer = Customer::create([
            'name' => 'Rudi Hartono',
            'phone' => '081355566677',
        ]);

        $cuciSetrika = Service::where('name', 'Cuci Setrika')->firstOrFail(); // 8000.00

        $this->actingAs($admin)->post(route('orders.store'), [
            'customer_id' => $customer->id,
            'order_date' => '2026-12-16',
            'items' => [
                [
                    'service_id' => $cuciSetrika->id,
                    'quantity' => 3,
                ],
            ],
        ]);

        $order = Order::with('orderDetails')->firstOrFail();
        $this->assertEquals('24000.00', $order->total_price);

        // Admin menaikkan tarif layanan setelah transaksi sudah tersimpan
        $cuciSetrika->update(['price' => 12000.00]);

        $order->refresh();
        $detail = $order->orderDetails->firstOrFail();

        $this->assertEquals('8000.00', $detail->unit_price);
        $this->assertEquals('24000.00', $detail->subtotal);
        $this->assertEquals('24000.00', $order->total_price);
    }

    public function test_order_validation_rejects_invalid_items_dates_and_inactive_services(): void
    {
        $kasir = User::where('email', 'kasir@laundrypro.test')->firstOrFail();

        $customer = Customer::create([
            'name' => 'Pelanggan Validasi',
            'phone' => '081200001111',
        ]);

        $inactiveService = Service::where('name', 'Cuci Express')->firstOrFail();
        $inactiveService->update(['is_active' => false]);

        // Tanggal estimasi lebih awal dan item kosong
        $invalidHeader = $this->actingAs($kasir)->from(route('orders.create'))
            ->post(route('orders.store'), [
                'customer_id' => $customer->id,
                'order_date' => '2026-12-16',
                'estimated_finish' => '2026-12-15',
                'items' => [],
            ]);

        $invalidHeader->assertRedirect(route('orders.create'));
        $invalidHeader->assertSessionHasErrors(['estimated_finish', 'items']);
        $this->assertDatabaseCount('orders', 0);

        // Layanan nonaktif dan qty 0
        $invalidItem = $this->actingAs($kasir)->from(route('orders.create'))
            ->post(route('orders.store'), [
                'customer_id' => $customer->id,
                'order_date' => '2026-12-16',
                'items' => [
                    [
                        'service_id' => $inactiveService->id,
                        'quantity' => 0,
                    ],
                ],
            ]);

        $invalidItem->assertRedirect(route('orders.create'));
        $invalidItem->assertSessionHasErrors(['items.0.quantity']);
        $this->assertDatabaseCount('orders', 0);

        // Layanan nonaktif dengan qty valid tetap ditolak
        $inactiveSubmit = $this->actingAs($kasir)->from(route('orders.create'))
            ->post(route('orders.store'), [
                'customer_id' => $customer->id,
                'order_date' => '2026-12-16',
                'items' => [
                    [
                        'service_id' => $inactiveService->id,
                        'quantity' => 2,
                    ],
                ],
            ]);

        $inactiveSubmit->assertRedirect(route('orders.create'));
        $inactiveSubmit->assertSessionHasErrors(['items.0.service_id']);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_details', 0);
    }

    public function test_admin_and_kasir_can_update_order_status_and_filter_index(): void
    {
        $kasir = User::where('email', 'kasir@laundrypro.test')->firstOrFail();
        $admin = User::where('email', 'admin@laundrypro.test')->firstOrFail();

        $customerA = Customer::create(['name' => 'Ahmad Fauzi', 'phone' => '081100001111']);
        $customerB = Customer::create(['name' => 'Bella Saphira', 'phone' => '082200002222']);
        $service = Service::where('name', 'Setrika Saja')->firstOrFail();

        $this->actingAs($kasir)->post(route('orders.store'), [
            'customer_id' => $customerA->id,
            'order_date' => '2026-12-16',
            'items' => [['service_id' => $service->id, 'quantity' => 2]],
        ]);

        $this->actingAs($kasir)->post(route('orders.store'), [
            'customer_id' => $customerB->id,
            'order_date' => '2026-12-16',
            'items' => [['service_id' => $service->id, 'quantity' => 4]],
        ]);

        $orderA = Order::where('customer_id', $customerA->id)->firstOrFail();
        $orderB = Order::where('customer_id', $customerB->id)->firstOrFail();

        // Update status ke selesai oleh Kasir
        $statusResponse = $this->actingAs($kasir)->patch(route('orders.update-status', $orderA), [
            'status' => Order::STATUS_SELESAI,
        ]);

        $statusResponse->assertRedirect(route('orders.show', $orderA));
        $statusResponse->assertSessionHas('status');
        $this->assertEquals(Order::STATUS_SELESAI, $orderA->fresh()->status);

        // Status tidak valid ditolak
        $this->actingAs($admin)->from(route('orders.show', $orderA))
            ->patch(route('orders.update-status', $orderA), ['status' => 'dibatalkan'])
            ->assertRedirect(route('orders.show', $orderA))
            ->assertSessionHasErrors('status');

        // Pencarian & filter status pada index
        $this->actingAs($admin)->get(route('orders.index', ['search' => $orderA->order_code]))
            ->assertStatus(200)
            ->assertSee('Ahmad Fauzi')
            ->assertDontSee('Bella Saphira');

        $this->actingAs($kasir)->get(route('orders.index', ['status' => Order::STATUS_SELESAI]))
            ->assertStatus(200)
            ->assertSee($orderA->order_code)
            ->assertDontSee($orderB->order_code);
    }
}
