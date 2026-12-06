<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function createVerifiedFarmer(): User
{
    $farmer = User::factory()->create(['role' => 'farmer', 'is_active' => true]);

    $farmer->farmerProfile()->create([
        'farm_name' => 'Kebun Uji',
        'verification_status' => 'verified',
    ]);

    return $farmer;
}

function validProductPayload(Category $category, array $overrides = []): array
{
    return array_merge([
        'category_id' => $category->id,
        'name' => 'Tomat Segar',
        'price' => 15000,
        'unit' => 'kg',
        'stock' => 10,
        'status' => 'active',
    ], $overrides);
}

beforeEach(function () {
    $this->category = Category::create([
        'name' => 'Sayur',
        'slug' => 'sayur',
        'is_active' => true,
    ]);
});

test('farmer can add product images by url alongside uploaded files', function () {
    Storage::fake('public');
    $farmer = createVerifiedFarmer();

    $this->actingAs($farmer)
        ->post(route('farmer.products.store'), validProductPayload($this->category, [
            'images' => [UploadedFile::fake()->image('tomat.jpg')],
            'image_urls' => "https://example.com/tomat-1.jpg\n\n  https://example.com/tomat-2.jpg  ",
        ]))
        ->assertRedirect(route('farmer.products.index'))
        ->assertSessionHasNoErrors();

    $images = Product::firstOrFail()->images()->orderBy('sort_order')->get();

    expect($images)->toHaveCount(3)
        ->and($images[0]->is_primary)->toBeTrue()
        ->and($images[0]->url)->toContain('/storage/products/')
        ->and($images[1]->url)->toBe('https://example.com/tomat-1.jpg')
        ->and($images[1]->is_primary)->toBeFalse()
        ->and($images[2]->url)->toBe('https://example.com/tomat-2.jpg');
});

test('url image becomes primary when product has no images yet', function () {
    $farmer = createVerifiedFarmer();

    $this->actingAs($farmer)
        ->post(route('farmer.products.store'), validProductPayload($this->category, [
            'image_urls' => 'https://example.com/tomat.jpg',
        ]))
        ->assertSessionHasNoErrors();

    $image = ProductImage::firstOrFail();

    expect($image->is_primary)->toBeTrue()
        ->and($image->url)->toBe('https://example.com/tomat.jpg');
});

test('invalid image url is rejected', function () {
    $farmer = createVerifiedFarmer();

    $this->actingAs($farmer)
        ->post(route('farmer.products.store'), validProductPayload($this->category, [
            'image_urls' => "javascript:alert(1)\nbukan-url",
        ]))
        ->assertSessionHasErrors(['image_urls.0', 'image_urls.1']);

    expect(Product::count())->toBe(0);
});

test('total of uploaded files and urls cannot exceed five', function () {
    Storage::fake('public');
    $farmer = createVerifiedFarmer();

    $this->actingAs($farmer)
        ->post(route('farmer.products.store'), validProductPayload($this->category, [
            'images' => [
                UploadedFile::fake()->image('a.jpg'),
                UploadedFile::fake()->image('b.jpg'),
                UploadedFile::fake()->image('c.jpg'),
            ],
            'image_urls' => "https://example.com/1.jpg\nhttps://example.com/2.jpg\nhttps://example.com/3.jpg",
        ]))
        ->assertSessionHasErrors('images');

    expect(Product::count())->toBe(0);
});

test('farmer can append url images when updating a product', function () {
    $farmer = createVerifiedFarmer();

    $this->actingAs($farmer)
        ->post(route('farmer.products.store'), validProductPayload($this->category, [
            'image_urls' => 'https://example.com/lama.jpg',
        ]));

    $product = Product::firstOrFail();

    $this->actingAs($farmer)
        ->put(route('farmer.products.update', $product), validProductPayload($this->category, [
            'image_urls' => 'https://example.com/baru.jpg',
        ]))
        ->assertSessionHasNoErrors();

    $images = $product->images()->orderBy('sort_order')->get();

    expect($images)->toHaveCount(2)
        ->and($images[0]->is_primary)->toBeTrue()
        ->and($images[1]->is_primary)->toBeFalse()
        ->and($images[1]->url)->toBe('https://example.com/baru.jpg');
});
