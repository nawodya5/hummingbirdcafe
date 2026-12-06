<?php

use App\Models\Booking;
use App\Models\CafeTable;
use App\Models\Floor;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

it('lists floors for administrators', function () {
    Floor::factory()->count(2)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.floors.index'))
        ->assertOk()
        ->assertViewHas('floors', fn ($floors) => $floors->count() === 2);
});

it('creates a floor over ajax', function () {
    $response = $this->actingAs($this->admin)->postJson(route('admin.floors.store'), [
        'name' => 'Rooftop',
        'description' => 'Evening seating',
        'is_active' => 1,
    ]);

    $response->assertOk()->assertJson(['success' => true]);
    $this->assertDatabaseHas('floors', ['name' => 'Rooftop', 'is_active' => 1]);
});

it('rejects duplicate floor names', function () {
    Floor::factory()->create(['name' => 'Rooftop']);

    $this->actingAs($this->admin)
        ->postJson(route('admin.floors.store'), ['name' => 'Rooftop'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('name');
});

it('refuses to delete a floor that still has tables', function () {
    $floor = Floor::factory()->create();
    CafeTable::factory()->for($floor)->create();

    $this->actingAs($this->admin)
        ->deleteJson(route('admin.floors.destroy', $floor))
        ->assertStatus(422)
        ->assertJson(['success' => false]);

    $this->assertDatabaseHas('floors', ['id' => $floor->id]);
});

it('saves a floor layout with new and updated tables', function () {
    $floor = Floor::factory()->create(['layout_version' => 1]);
    $existing = CafeTable::factory()->for($floor)->create(['code' => 'A1', 'capacity' => 2]);

    $response = $this->actingAs($this->admin)->putJson(route('admin.floors.layout', $floor), [
        'layout_version' => 1,
        'tables' => [
            [
                'id' => $existing->id,
                'code' => 'A1',
                'capacity' => 4,
                'shape' => 'square',
                'x_percent' => 25.5,
                'y_percent' => 40,
                'is_active' => true,
            ],
            [
                'id' => null,
                'code' => 'A2',
                'capacity' => 2,
                'shape' => 'round',
                'x_percent' => 60,
                'y_percent' => 45,
                'is_active' => true,
            ],
        ],
        'deleted_table_ids' => [],
    ]);

    $response->assertOk()->assertJson(['success' => true]);
    expect($response->json('data.layout_version'))->toBe(2);

    expect($existing->refresh())
        ->capacity->toBe(4)
        ->shape->toBe('square');

    $this->assertDatabaseHas('cafe_tables', ['floor_id' => $floor->id, 'code' => 'A2']);
});

it('renders the floor layout editor with existing tables', function () {
    $floor = Floor::factory()->create(['name' => 'Terrace']);
    CafeTable::factory()->for($floor)->create(['code' => 'T1', 'capacity' => 4]);

    $this->actingAs($this->admin)
        ->get(route('admin.floors.edit', $floor))
        ->assertOk()
        ->assertSee('Terrace')
        ->assertSee('T1')
        ->assertSee('Save layout');
});

it('rejects a stale layout version', function () {
    $floor = Floor::factory()->create(['layout_version' => 3]);

    $this->actingAs($this->admin)
        ->putJson(route('admin.floors.layout', $floor), [
            'layout_version' => 2,
            'tables' => [],
            'deleted_table_ids' => [],
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('layout');
});

it('rejects duplicate table codes within a layout', function () {
    $floor = Floor::factory()->create();

    $this->actingAs($this->admin)
        ->putJson(route('admin.floors.layout', $floor), [
            'layout_version' => 1,
            'tables' => [
                ['id' => null, 'code' => 'T1', 'capacity' => 2, 'shape' => 'round', 'x_percent' => 10, 'y_percent' => 10, 'is_active' => true],
                ['id' => null, 'code' => 't1', 'capacity' => 4, 'shape' => 'round', 'x_percent' => 20, 'y_percent' => 20, 'is_active' => true],
            ],
            'deleted_table_ids' => [],
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('tables');
});

it('blocks deleting a table with future bookings', function () {
    $floor = Floor::factory()->create();
    $table = CafeTable::factory()->for($floor)->create();
    Booking::factory()->for($table)->create(['starts_at' => now()->addDays(2), 'ends_at' => now()->addDays(2)->addMinutes(90)]);

    $this->actingAs($this->admin)
        ->putJson(route('admin.floors.layout', $floor), [
            'layout_version' => 1,
            'tables' => [],
            'deleted_table_ids' => [$table->id],
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('tables');
});
