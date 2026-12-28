<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_access_products_and_login(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $this->get('/product')->assertRedirect('/login');
        $this->actingAs($user)->get('/product')->assertForbidden();
        $this->post('/logout')->assertForbidden();
        auth()->logout();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect('/product');
        $this->assertAuthenticatedAs($admin);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_can_create_category_and_products_with_unique_permanent_slugs(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->post('/product/categories', ['name' => 'Kopi Susu', 'sort_order' => 0])
            ->assertRedirect('/product/categories');
        $category = Category::firstOrFail();
        $this->get('/product/categories')->assertOk()->assertSee('Kopi Susu');
        $this->get('/product/create')->assertOk()->assertSee('Kopi Susu');

        $data = [
            'category_id' => $category->id,
            'name' => 'Es Kopi Susu',
            'description' => 'Segar dan nikmat.',
            'price' => 25000,
            'sort_order' => 0,
            'is_active' => 1,
            'is_available' => 1,
            'is_featured' => 1,
        ];

        $this->post('/product', $data)->assertRedirect('/product');
        $this->post('/product', $data)->assertRedirect('/product');
        $this->assertDatabaseHas('products', ['slug' => 'es-kopi-susu']);
        $this->assertDatabaseHas('products', ['slug' => 'es-kopi-susu-2']);

        $product = Product::where('slug', 'es-kopi-susu')->firstOrFail();
        $this->get('/product')->assertOk()->assertSee('Es Kopi Susu');
        $this->get('/product/'.$product->id.'/edit')->assertOk()->assertSee('Es Kopi Susu');
        $this->put('/product/'.$product->id, [...$data, 'name' => 'Kopi Baru'])
            ->assertRedirect('/product');
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Kopi Baru', 'slug' => 'es-kopi-susu']);
        $this->get('/menu/es-kopi-susu')->assertOk()->assertSee('Kopi Baru')->assertSee('Rp 25.000');
        $this->get('/')->assertOk()->assertSee('/menu/es-kopi-susu');
    }

    public function test_drafts_are_hidden_and_unavailable_products_remain_visible(): void
    {
        $category = Category::create(['name' => 'Makanan', 'slug' => 'makanan']);
        $draft = Product::create([
            'category_id' => $category->id, 'name' => 'Rahasia', 'slug' => 'rahasia',
            'description' => 'Menu draf', 'price' => 10000, 'is_active' => false,
        ]);
        $soldOut = Product::create([
            'category_id' => $category->id, 'name' => 'Roti', 'slug' => 'roti',
            'description' => 'Menu habis', 'price' => 15000, 'is_active' => true,
            'is_available' => false, 'is_featured' => true,
        ]);

        $this->get('/menu/'.$draft->slug)->assertNotFound();
        $this->get('/menu')->assertOk()->assertDontSee('Rahasia')->assertSee('Roti');
        $this->get('/menu/'.$soldOut->slug)->assertOk()->assertSee('Sedang habis');
        $this->get('/')->assertOk()->assertDontSee('Rahasia')->assertSee('Roti');
    }

    public function test_admin_uploads_replaces_and_deletes_product_images(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $category = Category::create(['name' => 'Minuman', 'slug' => 'minuman']);
        $data = [
            'category_id' => $category->id, 'name' => 'Teh', 'description' => 'Teh hangat',
            'price' => 9000, 'sort_order' => 0,
        ];

        $this->post('/product', [...$data, 'image' => UploadedFile::fake()->image('teh.jpg')])
            ->assertRedirect('/product');
        $product = Product::firstOrFail();
        Storage::disk('public')->assertExists($product->image_path);
        $firstImage = $product->image_path;

        $this->put('/product/'.$product->id, [...$data, 'image' => UploadedFile::fake()->image('baru.png')])
            ->assertRedirect('/product');
        $product->refresh();
        Storage::disk('public')->assertMissing($firstImage);
        Storage::disk('public')->assertExists($product->image_path);
        $secondImage = $product->image_path;

        $this->delete('/product/'.$product->id)->assertRedirect('/product');
        Storage::disk('public')->assertMissing($secondImage);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_invalid_product_data_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post('/product', [
            'category_id' => 999, 'name' => '', 'description' => '',
            'price' => -1, 'sort_order' => -1,
        ])->assertSessionHasErrors(['category_id', 'name', 'description', 'price', 'sort_order']);
        $this->assertDatabaseCount('products', 0);
    }
}
