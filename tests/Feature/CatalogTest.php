<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('an authenticated user can create a category', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('categories.store'), [
        'name' => 'Informatique',
        'description' => 'Matériel et accessoires informatiques.',
    ]);

    $response->assertRedirect(route('categories.index'));
    $this->assertDatabaseHas('categories', ['name' => 'Informatique']);
});

test('an authenticated user can create a product in a category', function () {
    $user = User::factory()->create();
    $category = Category::create(['name' => 'Téléphones']);

    $response = $this->actingAs($user)->post(route('products.store'), [
        'name' => 'Smartphone',
        'description' => 'Un téléphone moderne.',
        'category_id' => $category->id,
    ]);

    $response->assertRedirect(route('products.index'));
    $this->assertDatabaseHas('products', [
        'name' => 'Smartphone',
        'category_id' => $category->id,
    ]);
    expect(Product::first()->category->is($category))->toBeTrue();
});

test('an authenticated user can export categories and products as CSV', function () {
    $user = User::factory()->create();
    $category = Category::create(['name' => 'Livres']);
    Product::create(['name' => 'Roman', 'category_id' => $category->id]);

    $this->actingAs($user)
        ->get(route('categories.export'))
        ->assertOk()
        ->assertHeader('content-disposition', 'attachment; filename=categories.csv');

    $this->actingAs($user)
        ->get(route('products.export'))
        ->assertOk()
        ->assertHeader('content-disposition', 'attachment; filename=produits.csv');
});
