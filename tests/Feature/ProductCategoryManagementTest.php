<?php

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

it('lists categories for administrators', function () {
    ProductCategory::factory()->create(['name' => 'Coffee']);

    $this->actingAs($this->admin)
        ->get(route('admin.categories.index'))
        ->assertOk()
        ->assertSee('Coffee');
});

it('creates a category', function () {
    $response = $this->actingAs($this->admin)->postJson(route('admin.categories.store'), [
        'name' => 'Pastries',
        'description' => 'Sweet baked goods',
        'sort_order' => 3,
        'is_active' => 1,
    ]);

    $response->assertOk()->assertJson(['success' => true]);

    $this->assertDatabaseHas('product_categories', [
        'name' => 'Pastries',
        'slug' => 'pastries',
        'sort_order' => 3,
        'is_active' => 1,
    ]);
});

it('validates category input', function () {
    $response = $this->actingAs($this->admin)->postJson(route('admin.categories.store'), [
        'name' => '',
        'sort_order' => -1,
    ]);

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors(['name', 'sort_order']);
});

it('updates a category and keeps its slug when the name is unchanged', function () {
    $category = ProductCategory::factory()->create(['name' => 'Coffee', 'slug' => 'coffee']);

    $response = $this->actingAs($this->admin)->putJson(route('admin.categories.update', $category), [
        'name' => 'Coffee',
        'description' => 'Updated description',
        'sort_order' => 5,
        'is_active' => 1,
    ]);

    $response->assertOk()->assertJson(['success' => true]);

    $this->assertDatabaseHas('product_categories', [
        'id' => $category->id,
        'slug' => 'coffee',
        'description' => 'Updated description',
        'sort_order' => 5,
    ]);
});

it('toggles category visibility', function () {
    $category = ProductCategory::factory()->create(['is_active' => true]);

    $this->actingAs($this->admin)
        ->patchJson(route('admin.categories.toggle', $category))
        ->assertOk()
        ->assertJson(['success' => true]);

    expect($category->fresh()->is_active)->toBeFalse();
});

it('prevents deleting a category that still has products', function () {
    $category = ProductCategory::factory()->create();
    Product::factory()->for($category, 'category')->create();

    $this->actingAs($this->admin)
        ->deleteJson(route('admin.categories.destroy', $category))
        ->assertUnprocessable();

    $this->assertDatabaseHas('product_categories', ['id' => $category->id]);
});

it('deletes an empty category', function () {
    $category = ProductCategory::factory()->create();

    $this->actingAs($this->admin)
        ->deleteJson(route('admin.categories.destroy', $category))
        ->assertOk()
        ->assertJson(['success' => true]);

    $this->assertDatabaseMissing('product_categories', ['id' => $category->id]);
});
