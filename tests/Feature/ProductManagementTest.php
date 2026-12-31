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

        $this->get('/admin-internal/login')->assertOk()->assertSee('Selamat datang');
        $this->get('/admin-internal/product')->assertRedirect('/admin-internal/login');
        $this->get('/admin-internal')->assertRedirect('/admin-internal/login');
        $this->actingAs($user)->get('/admin-internal/product')->assertForbidden();
        $this->post('/admin-internal/logout')->assertForbidden();
        auth()->logout();
        $this->post('/admin-internal/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/admin-internal/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect('/admin-internal');
        $this->assertAuthenticatedAs($admin);
        $this->get('/admin-internal')->assertOk()->assertSee('Dashboard');
        $this->post('/admin-internal/logout')->assertRedirect('/admin-internal/login');
        $this->assertGuest();
        $this->get('/product')->assertNotFound();
    }

    public function test_admin_can_create_category_and_products_with_unique_permanent_slugs(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->post('/admin-internal/product/categories', ['name' => 'Kopi Susu', 'sort_order' => 0])
            ->assertRedirect('/admin-internal/product/categories');
        $category = Category::firstOrFail();
        $this->get('/admin-internal/product/categories')->assertOk()->assertSee('Kopi Susu');
        $this->get('/admin-internal/product/create')->assertOk()->assertSee('Kopi Susu');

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

        $this->post('/admin-internal/product', $data)->assertRedirect('/admin-internal/product');
        $this->post('/admin-internal/product', $data)->assertRedirect('/admin-internal/product');
        $this->assertDatabaseHas('products', ['slug' => 'es-kopi-susu']);
        $this->assertDatabaseHas('products', ['slug' => 'es-kopi-susu-2']);

        $product = Product::where('slug', 'es-kopi-susu')->firstOrFail();
        $this->get('/admin-internal/product')->assertOk()->assertSee('Es Kopi Susu');
        $this->get('/admin-internal/product/'.$product->id.'/edit')->assertOk()->assertSee('Es Kopi Susu');
        $this->put('/admin-internal/product/'.$product->id, [...$data, 'name' => 'Kopi Baru'])
            ->assertRedirect('/admin-internal/product');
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

    public function test_home_category_grid_shows_lowest_active_price_in_rupiah(): void
    {
        $category = Category::create(['name' => 'Minuman', 'slug' => 'minuman']);
        foreach ([25000 => true, 12500 => true, 5000 => false] as $price => $isActive) {
            Product::create([
                'category_id' => $category->id,
                'name' => 'Minuman '.$price,
                'slug' => 'minuman-'.$price,
                'description' => 'Pilihan minuman',
                'price' => $price,
                'is_active' => $isActive,
            ]);
        }

        $this->get('/')->assertOk()->assertSee('Mulai Rp 12.500')->assertDontSee('Rp 5.000');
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

        $this->post('/admin-internal/product', [...$data, 'image' => UploadedFile::fake()->image('teh.jpg')])
            ->assertRedirect('/admin-internal/product');
        $product = Product::firstOrFail();
        Storage::disk('public')->assertExists($product->image_path);
        $firstImage = $product->image_path;

        $this->put('/admin-internal/product/'.$product->id, [...$data, 'image' => UploadedFile::fake()->image('baru.png')])
            ->assertRedirect('/admin-internal/product');
        $product->refresh();
        Storage::disk('public')->assertMissing($firstImage);
        Storage::disk('public')->assertExists($product->image_path);
        $secondImage = $product->image_path;

        $this->delete('/admin-internal/product/'.$product->id)->assertRedirect('/admin-internal/product');
        Storage::disk('public')->assertMissing($secondImage);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_image_can_be_saved_when_temporary_path_is_readable_but_cannot_be_resolved(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $category = Category::create(['name' => 'Minuman', 'slug' => 'minuman']);
        $image = UploadedFile::fake()->image('teh.jpg');
        $upload = new class($image->getPathname(), 'teh.jpg', 'image/jpeg', UPLOAD_ERR_OK, true) extends UploadedFile
        {
            public function getRealPath(): string|false
            {
                return false;
            }
        };

        $this->post('/admin-internal/product', [
            'category_id' => $category->id,
            'name' => 'Teh',
            'description' => 'Teh hangat',
            'price' => 9000,
            'sort_order' => 0,
            'image' => $upload,
        ])->assertRedirect('/admin-internal/product')->assertSessionHasNoErrors();

        Storage::disk('public')->assertExists(Product::firstOrFail()->image_path);
    }

    public function test_invalid_product_data_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->from('/admin-internal/product/create')->followingRedirects()->post('/admin-internal/product', [
            'category_id' => 999, 'name' => '', 'description' => '',
            'price' => -1, 'sort_order' => -1,
        ])->assertOk()
            ->assertSee('Produk belum bisa disimpan. Perbaiki kolom berikut:')
            ->assertSee('Kategori: The selected category id is invalid.')
            ->assertSee('href="#category_id"', false)
            ->assertSee('Nama menu: The name field is required.');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_invalid_image_is_rejected_without_creating_a_product(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $category = Category::create(['name' => 'Minuman', 'slug' => 'minuman']);

        $this->post('/admin-internal/product', [
            'category_id' => $category->id,
            'name' => 'Teh',
            'description' => 'Teh hangat',
            'price' => 9000,
            'sort_order' => 0,
            'image' => UploadedFile::fake()->create('dokumen.txt', 1, 'text/plain'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('products', 0);
    }
}
