<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test index retrieves paginated list of couriers sorted by name (default).
     */
    public function test_can_list_couriers_with_default_sorting_by_name(): void
    {
        Courier::factory()->create(['full_name' => 'Charlie Pratama']);
        Courier::factory()->create(['full_name' => 'Agus Setiawan']);
        Courier::factory()->create(['full_name' => 'Budi Santoso']);

        $response = $this->getJson('/api/couriers');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'full_name',
                        'email',
                        'phone',
                        'address',
                        'vechile_type',
                        'license_plate',
                        'level',
                        'rating',
                        'task_status',
                        'courier_status',
                        'is_active',
                        'created_at',
                        'updated_at',
                    ]
                ],
                'links',
                'meta'
            ]);

        $names = collect($response->json('data'))->pluck('full_name')->toArray();
        $this->assertEquals(['Agus Setiawan', 'Budi Santoso', 'Charlie Pratama'], $names);
    }

    /**
     * Test index can override default sort by registered date (created_at).
     */
    public function test_can_sort_couriers_by_registered_date(): void
    {
        $oldCourier = Courier::factory()->create([
            'full_name' => 'Zack Senior',
            'created_at' => now()->subDays(10),
        ]);

        $newCourier = Courier::factory()->create([
            'full_name' => 'Adam Junior',
            'created_at' => now(),
        ]);

        // Request sort by created_at desc
        $response = $this->getJson('/api/couriers?sort_by=created_at&sort_dir=desc');

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertEquals($newCourier->id, $data[0]['id']);
        $this->assertEquals($oldCourier->id, $data[1]['id']);
    }

    /**
     * Test index search matches full/partial names like 'budi agung' matching 'Budiono Hadi Agung'.
     */
    public function test_can_search_courier_by_name_matching_partial_and_multi_word(): void
    {
        $targetCourier = Courier::factory()->create([
            'full_name' => 'Budiono Hadi Agung',
        ]);

        Courier::factory()->create([
            'full_name' => 'Siti Rahmawati',
        ]);

        // Search for 'budi agung'
        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertCount(1, $data);
        $this->assertEquals($targetCourier->id, $data[0]['id']);
        $this->assertEquals('Budiono Hadi Agung', $data[0]['full_name']);
    }

    /**
     * Test index filters couriers by level (e.g., ?level=2,3).
     */
    public function test_can_filter_couriers_by_specific_levels(): void
    {
        $level1 = Courier::factory()->create(['level' => 1]);
        $level2 = Courier::factory()->create(['level' => 2]);
        $level3 = Courier::factory()->create(['level' => 3]);
        $level5 = Courier::factory()->create(['level' => 5]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertStatus(200);
        $levelsInResponse = collect($response->json('data'))->pluck('level')->unique()->sort()->values()->toArray();

        $this->assertEquals([2, 3], $levelsInResponse);
    }

    /**
     * Test show returns detail data of a specific courier.
     */
    public function test_can_show_single_courier_details(): void
    {
        $courier = Courier::factory()->create([
            'full_name' => 'Hendra Wijaya',
            'level' => 4,
        ]);

        $response = $this->getJson('/api/couriers/' . $courier->id);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'id' => $courier->id,
                    'full_name' => 'Hendra Wijaya',
                    'level' => 4,
                ]
            ]);
    }

    /**
     * Test store creates a new courier and asserts database persistence.
     */
    public function test_can_store_new_courier_and_verify_in_database(): void
    {
        $payload = [
            'full_name' => 'Bambang Pamungkas',
            'email' => 'bambang@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 45 Jakarta',
            'vechile_type' => 'Motor',
            'license_plate' => 'B 9999 XYZ',
            'level' => 3,
            'rating' => 4.8,
            'task_status' => 'available',
            'courier_status' => 'active',
            'is_active' => true,
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'message' => 'Courier successfully created.',
                'data' => [
                    'full_name' => 'Bambang Pamungkas',
                    'email' => 'bambang@example.com',
                    'level' => 3,
                ]
            ]);

        $this->assertDatabaseHas('couriers', [
            'full_name' => 'Bambang Pamungkas',
            'email' => 'bambang@example.com',
            'phone' => '081234567890',
            'level' => 3,
        ]);
    }

    /**
     * Test store input validation fails when level is out of bounds (level 1-5).
     */
    public function test_store_fails_validation_when_level_is_invalid(): void
    {
        $payload = [
            'full_name' => 'Invalid Level Courier',
            'email' => 'invalid@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Sudirman',
            'vechile_type' => 'Motor',
            'level' => 10, // Invalid: level must be 1-5
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['level']);
    }

    /**
     * Test update modifies courier data and asserts database update.
     */
    public function test_can_update_courier_and_verify_in_database(): void
    {
        $courier = Courier::factory()->create([
            'full_name' => 'Lama Supriadi',
            'level' => 1,
        ]);

        $updatePayload = [
            'full_name' => 'Baru Supriadi',
            'level' => 4,
        ];

        $response = $this->putJson('/api/couriers/' . $courier->id, $updatePayload);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'id' => $courier->id,
                    'full_name' => 'Baru Supriadi',
                    'level' => 4,
                ]
            ]);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'full_name' => 'Baru Supriadi',
            'level' => 4,
        ]);
    }

    /**
     * Test destroy deletes courier and asserts database missing.
     */
    public function test_can_destroy_courier_and_verify_database_deletion(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson('/api/couriers/' . $courier->id);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Courier successfully deleted.',
            ]);

        $this->assertDatabaseMissing('couriers', [
            'id' => $courier->id,
        ]);
    }
}
