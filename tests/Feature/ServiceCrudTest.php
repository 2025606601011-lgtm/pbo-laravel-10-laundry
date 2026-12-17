<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);
        $this->seed(ServiceSeeder::class);
    }

    public function test_admin_can_view_seeded_services_and_perform_crud(): void
    {
        $admin = User::where('email', 'admin@laundrypro.test')->firstOrFail();

        $indexResponse = $this->actingAs($admin)->get(route('services.index'));
        $indexResponse->assertStatus(200)
            ->assertSee('Cuci Kering')
            ->assertSee('Cuci Setrika')
            ->assertSee('Setrika Saja')
            ->assertSee('Cuci Express')
            ->assertSee('Cuci Bed Cover')
            ->assertSee('Cuci Selimut');

        $this->actingAs($admin)->get(route('services.create'))->assertStatus(200);

        $storeResponse = $this->actingAs($admin)->post(route('services.store'), [
            'name' => 'Cuci Sepatu',
            'type' => Service::TYPE_SATUAN,
            'unit' => 'pasang',
            'price' => 30000,
            'description' => 'Cuci sepatu bersih luar dalam.',
            'is_active' => '1',
        ]);

        $storeResponse->assertRedirect(route('services.index'));
        $storeResponse->assertSessionHas('status');

        $service = Service::where('name', 'Cuci Sepatu')->firstOrFail();

        $this->actingAs($admin)->get(route('services.edit', $service))->assertStatus(200);

        $updateResponse = $this->actingAs($admin)->put(route('services.update', $service), [
            'name' => 'Cuci Sepatu Premium',
            'type' => Service::TYPE_SATUAN,
            'unit' => 'pasang',
            'price' => 35000,
            'description' => 'Deep clean sepatu.',
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('services.index'));
        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Cuci Sepatu Premium',
            'price' => 35000.00,
            'unit' => 'pasang',
            'is_active' => true,
        ]);

        $toggleOff = $this->actingAs($admin)->patch(route('services.toggle-status', $service));
        $toggleOff->assertRedirect(route('services.index'));
        $this->assertFalse($service->fresh()->is_active);

        $toggleOn = $this->actingAs($admin)->patch(route('services.toggle-status', $service));
        $toggleOn->assertRedirect(route('services.index'));
        $this->assertTrue($service->fresh()->is_active);
    }

    public function test_service_validation_rejects_negative_price(): void
    {
        $admin = User::where('email', 'admin@laundrypro.test')->firstOrFail();

        $response = $this->actingAs($admin)->from(route('services.create'))
            ->post(route('services.store'), [
                'name' => 'Layanan Salah',
                'type' => Service::TYPE_KILOAN,
                'unit' => 'kg',
                'price' => -5000,
            ]);

        $response->assertRedirect(route('services.create'));
        $response->assertSessionHasErrors('price');
        $this->assertDatabaseMissing('services', ['name' => 'Layanan Salah']);
    }

    public function test_kasir_cannot_access_any_service_routes(): void
    {
        $kasir = User::where('email', 'kasir@laundrypro.test')->firstOrFail();
        $service = Service::firstOrFail();

        $this->actingAs($kasir)->get(route('services.index'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('services.create'))->assertStatus(403);
        $this->actingAs($kasir)->post(route('services.store'), [
            'name' => 'Tes Ilegal',
            'type' => Service::TYPE_KILOAN,
            'unit' => 'kg',
            'price' => 5000,
        ])->assertStatus(403);
        $this->actingAs($kasir)->get(route('services.edit', $service))->assertStatus(403);
        $this->actingAs($kasir)->put(route('services.update', $service), [
            'name' => 'Diubah Kasir',
            'type' => Service::TYPE_KILOAN,
            'unit' => 'kg',
            'price' => 9999,
        ])->assertStatus(403);
        $this->actingAs($kasir)->patch(route('services.toggle-status', $service))->assertStatus(403);
    }
}
