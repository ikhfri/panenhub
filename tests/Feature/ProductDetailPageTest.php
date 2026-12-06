<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $farmerUser = User::factory()->create(['role' => 'farmer', 'is_active' => true]);

    $farmerProfile = $farmerUser->farmerProfile()->create([
        'farm_name' => 'Kebun Makmur',
        'city' => 'Bogor',
        'province' => 'Jawa Barat',
        'verification_status' => 'verified',
    ]);

    $category = Category::create(['name' => 'Sayuran', 'slug' => 'sayuran', 'is_active' => true]);

    $this->farmerUser = $farmerUser;
    $this->product = Product::create([
        'farmer_id' => $farmerProfile->id,
        'category_id' => $category->id,
        'name' => 'Tomat Segar',
        'slug' => 'tomat-segar',
        'price' => 12000,
        'unit' => 'kg',
        'stock' => 8,
        'status' => 'active',
    ]);
});

test('guest sees login call to action and seller info', function () {
    $this->get(route('products.show', $this->product->id))
        ->assertOk()
        ->assertSee('Masuk untuk membeli')
        ->assertSee('Kebun Makmur')
        ->assertSee('Bogor, Jawa Barat')
        ->assertSee('Sisa 8 kg')
        ->assertSee('Belum ada ulasan')
        ->assertDontSee('Tambah ke keranjang');
});

test('buyer sees quantity stepper limited to stock', function () {
    $buyer = User::factory()->create(['role' => 'buyer', 'is_active' => true]);

    $this->actingAs($buyer)
        ->get(route('products.show', $this->product->id))
        ->assertOk()
        ->assertSee('Tambah ke keranjang')
        ->assertSee('max="8"', false)
        ->assertSee('Subtotal')
        ->assertDontSee('Masuk untuk membeli');
});

test('farmer is told only buyer accounts can purchase', function () {
    $this->actingAs($this->farmerUser)
        ->get(route('products.show', $this->product->id))
        ->assertOk()
        ->assertSee('Kamu masuk sebagai petani.')
        ->assertDontSee('Tambah ke keranjang');
});
