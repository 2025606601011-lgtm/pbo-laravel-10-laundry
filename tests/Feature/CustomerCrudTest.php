<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);
    }

    public function test_admin_and_kasir_can_perform_customer_crud(): void
    {
        $admin = User::where('email', 'admin@laundrypro.test')->firstOrFail();
        $kasir = User::where('email', 'kasir@laundrypro.test')->firstOrFail();

        $this->actingAs($kasir)->get(route('customers.index'))->assertStatus(200);
        $this->actingAs($kasir)->get(route('customers.create'))->assertStatus(200);

        $storeResponse = $this->actingAs($kasir)->post(route('customers.store'), [
            'name' => 'Siti Aminah',
            'phone' => '081234567890',
            'email' => 'siti@example.com',
            'address' => 'Jl. Melati No. 10',
        ]);

        $storeResponse->assertRedirect(route('customers.index'));
        $storeResponse->assertSessionHas('status');

        $customer = Customer::where('name', 'Siti Aminah')->firstOrFail();

        $this->actingAs($admin)->get(route('customers.show', $customer))
            ->assertStatus(200)
            ->assertSee('Siti Aminah')
            ->assertSee('081234567890');

        $this->actingAs($admin)->get(route('customers.edit', $customer))
            ->assertStatus(200);

        $updateResponse = $this->actingAs($admin)->put(route('customers.update', $customer), [
            'name' => 'Siti Aminah Updated',
            'phone' => '089876543210',
            'email' => 'siti.baru@example.com',
            'address' => 'Jl. Mawar No. 22',
        ]);

        $updateResponse->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Siti Aminah Updated',
            'phone' => '089876543210',
            'address' => 'Jl. Mawar No. 22',
        ]);

        $deleteResponse = $this->actingAs($kasir)->delete(route('customers.destroy', $customer));
        $deleteResponse->assertRedirect(route('customers.index'));
        $deleteResponse->assertSessionHas('status');
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_customer_search_filters_by_name_phone_or_address(): void
    {
        $kasir = User::where('email', 'kasir@laundrypro.test')->firstOrFail();

        Customer::create([
            'name' => 'Andi Wijaya',
            'phone' => '081111222333',
            'address' => 'Jl. Anggrek Raya',
        ]);

        Customer::create([
            'name' => 'Rina Kartika',
            'phone' => '085555666777',
            'address' => 'Jl. Kenanga Selatan',
        ]);

        $this->actingAs($kasir)->get(route('customers.index', ['search' => 'Andi']))
            ->assertStatus(200)
            ->assertSee('Andi Wijaya')
            ->assertDontSee('Rina Kartika');

        $this->actingAs($kasir)->get(route('customers.index', ['search' => '085555']))
            ->assertStatus(200)
            ->assertSee('Rina Kartika')
            ->assertDontSee('Andi Wijaya');

        $this->actingAs($kasir)->get(route('customers.index', ['search' => 'Anggrek']))
            ->assertStatus(200)
            ->assertSee('Andi Wijaya')
            ->assertDontSee('Rina Kartika');
    }

    public function test_customer_validation_rejects_invalid_input(): void
    {
        $admin = User::where('email', 'admin@laundrypro.test')->firstOrFail();

        $response = $this->actingAs($admin)->from(route('customers.create'))
            ->post(route('customers.store'), [
                'name' => '',
                'phone' => '081234567890123456',
                'email' => 'bukan-email',
            ]);

        $response->assertRedirect(route('customers.create'));
        $response->assertSessionHasErrors(['name', 'phone', 'email']);
    }

    public function test_customer_with_orders_cannot_be_deleted(): void
    {
        $admin = User::where('email', 'admin@laundrypro.test')->firstOrFail();

        $customer = Customer::create([
            'name' => 'Pelanggan Bertransaksi',
            'phone' => '081299887766',
            'address' => 'Jl. Sudirman',
        ]);

        Order::create([
            'order_code' => 'ORD-TEST-001',
            'customer_id' => $customer->id,
            'order_date' => now()->toDateString(),
            'status' => Order::STATUS_DITERIMA,
            'total_price' => 16000,
        ]);

        $response = $this->actingAs($admin)->delete(route('customers.destroy', $customer));

        $response->assertRedirect(route('customers.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('customers', ['id' => $customer->id]);
    }
}
