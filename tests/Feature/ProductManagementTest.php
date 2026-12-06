<?php

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->category = ProductCategory::factory()->create(['name' => 'Coffee']);
});

it('creates a product with a generated slug', function () {
    $response = $this->actingAs($this->admin)->postJson(route('admin.products.store'), [
        'product_category_id' => $this->category->id,
        'name' => 'Iced Latte',
        'description' => 'Chilled espresso and milk',
        'price' => 750.5,
        'is_available' => 1,
    ]);

    $response->assertOk()->assertJson(['success' => true]);

    $this->assertDatabaseHas('products', [
        'name' => 'Iced Latte',
        'slug' => 'iced-latte',
        'product_category_id' => $this->category->id,
        'price' => 750.50,
        'is_available' => 1,
    ]);
});

it('stores an uploaded product image on the public disk', function () {
    Storage::fake('public');

    $response = $this->actingAs($this->admin)->post(
        route('admin.products.store'),
        [
            'product_category_id' => $this->category->id,
            'name' => 'Cappuccino',
            'price' => 650,
            'is_available' => 1,
            'image' => UploadedFile::fake()->image('cappuccino.jpg'),
        ],
        ['X-Requested-With' => 'XMLHttpRequest'],
    );

    $response->assertOk()->assertJson(['success' => true]);

    $product = Product::firstWhere('slug', 'cappuccino');

    expect($product)->not->toBeNull();
    expect($product->image_path)->not->toBeNull();
    Storage::disk('public')->assertExists($product->image_path);
});

it('validates product input', function () {
    $response = $this->actingAs($this->admin)->postJson(route('admin.products.store'), [
        'product_category_id' => 9999,
        'name' => '',
        'price' => 'not-a-number',
    ]);

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors(['product_category_id', 'name', 'price']);
});

it('updates a product price and availability', function () {
    $product = Product::factory()->for($this->category, 'category')->create([
        'price' => 500,
        'is_available' => true,
    ]);

    $response = $this->actingAs($this->admin)->putJson(route('admin.products.update', $product), [
        'product_category_id' => $this->category->id,
        'name' => $product->name,
        'price' => 899.99,
        'is_available' => 0,
    ]);

    $response->assertOk()->assertJson(['success' => true]);

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'price' => 899.99,
        'is_available' => 0,
    ]);
});

it('toggles product availability', function () {
    $product = Product::factory()->for($this->category, 'category')->create(['is_available' => true]);

    $this->actingAs($this->admin)
        ->patchJson(route('admin.products.availability', $product))
        ->assertOk()
        ->assertJson(['success' => true]);

    expect($product->fresh()->is_available)->toBeFalse();
});

it('deletes a product', function () {
    $product = Product::factory()->for($this->category, 'category')->create();

    $this->actingAs($this->admin)
        ->deleteJson(route('admin.products.destroy', $product))
        ->assertOk()
        ->assertJson(['success' => true]);

    $this->assertDatabaseMissing('products', ['id' => $product->id]);
});

it('filters products by search term', function () {
    Product::factory()->for($this->category, 'category')->create(['name' => 'Flat White']);
    Product::factory()->for($this->category, 'category')->create(['name' => 'Chicken Wrap']);

    $response = $this->actingAs($this->admin)->get(
        route('admin.products.index', ['search' => 'Flat']),
        ['X-Requested-With' => 'XMLHttpRequest'],
    );

    $response->assertOk()
        ->assertSee('Flat White')
        ->assertDontSee('Chicken Wrap');
});
