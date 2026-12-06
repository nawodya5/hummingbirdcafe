<?php

use App\Models\Product;
use App\Models\ProductCategory;

it('shows products from active categories with availability states', function () {
    $active = ProductCategory::factory()->create(['name' => 'Coffee']);
    $inactive = ProductCategory::factory()->inactive()->create(['name' => 'Retired']);

    Product::factory()->for($active, 'category')->create(['name' => 'Visible Latte']);
    Product::factory()->for($active, 'category')->unavailable()->create(['name' => 'Sold Out Cake']);
    Product::factory()->for($inactive, 'category')->create(['name' => 'Hidden Mocha']);

    $this->get(route('menu.index'))
        ->assertOk()
        ->assertSee('Visible Latte')
        ->assertSee('Sold Out Cake')
        ->assertSee('Unavailable')
        ->assertDontSee('Hidden Mocha');
});

it('filters the menu by search term over ajax', function () {
    $category = ProductCategory::factory()->create(['name' => 'Coffee']);

    Product::factory()->for($category, 'category')->create(['name' => 'Cappuccino']);
    Product::factory()->for($category, 'category')->create(['name' => 'Butter Cake']);

    $response = $this->get(
        route('menu.index', ['search' => 'Cappuccino']),
        ['X-Requested-With' => 'XMLHttpRequest'],
    );

    $response->assertOk()
        ->assertSee('Cappuccino')
        ->assertDontSee('Butter Cake')
        ->assertDontSee('Create account');
});

it('filters the menu by category slug', function () {
    $coffee = ProductCategory::factory()->create(['name' => 'Coffee', 'slug' => 'coffee']);
    $desserts = ProductCategory::factory()->create(['name' => 'Desserts', 'slug' => 'desserts']);

    Product::factory()->for($coffee, 'category')->create(['name' => 'Espresso']);
    Product::factory()->for($desserts, 'category')->create(['name' => 'Brownie']);

    $this->get(route('menu.index', ['category' => 'coffee']))
        ->assertOk()
        ->assertSee('Espresso')
        ->assertDontSee('Brownie');
});

it('shows a product detail page', function () {
    $category = ProductCategory::factory()->create();
    $product = Product::factory()->for($category, 'category')->create([
        'name' => 'Ceylon Black Tea',
        'description' => 'Freshly brewed Ceylon tea.',
    ]);

    $this->get(route('menu.show', $product))
        ->assertOk()
        ->assertSee('Ceylon Black Tea')
        ->assertSee('Freshly brewed Ceylon tea.');
});

it('returns not found for products in inactive categories', function () {
    $category = ProductCategory::factory()->inactive()->create();
    $product = Product::factory()->for($category, 'category')->create();

    $this->get(route('menu.show', $product))->assertNotFound();
});
