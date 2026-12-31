<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerAndStaffTest extends TestCase
{
    use RefreshDatabase;

    private function product(): Product
    {
        $category = Category::create(['name' => 'Minuman', 'slug' => 'minuman']);

        return Product::create([
            'category_id' => $category->id, 'name' => 'Teh', 'slug' => 'teh',
            'description' => 'Teh hangat', 'price' => 12000,
            'is_active' => true, 'is_available' => true,
        ]);
    }

    public function test_cashier_creates_unique_placeholders_only_for_successful_orders(): void
    {
        $product = $this->product();
        $this->actingAs(User::factory()->create(['is_admin' => true, 'role' => 'karyawan']));
        $cart = ['quantities' => [$product->id => 1], 'cash_received' => 20000];

        $this->post(route('orders.store'), [...$cart, 'cash_received' => 1000])->assertSessionHasErrors('cash_received');
        $this->assertDatabaseCount('customers', 0);
        $this->post(route('orders.store'), $cart)->assertRedirect(route('orders.show', 1));
        $this->post(route('orders.store'), $cart)->assertRedirect(route('orders.show', 2));

        $this->assertDatabaseHas('customers', ['id' => 1, 'name' => 'buyer1', 'phone' => null, 'is_placeholder' => true]);
        $this->assertDatabaseHas('customers', ['id' => 2, 'name' => 'buyer2', 'is_placeholder' => true]);
        $this->assertDatabaseHas('orders', ['id' => 2, 'customer_id' => 2]);
        $this->get(route('customers.index'))->assertOk()->assertSee('buyer1')->assertSee('Data sementara');
    }

    public function test_cashier_can_register_or_reuse_customers_and_complete_placeholders(): void
    {
        $product = $this->product();
        $this->actingAs(User::factory()->create(['is_admin' => true, 'role' => 'karyawan']));
        $cart = ['quantities' => [$product->id => 1], 'cash_received' => 20000];

        $this->post(route('orders.store'), [...$cart, 'customer_name' => 'Ani', 'customer_phone' => '081234567890', 'customer_address' => 'Jalan Melati'])
            ->assertRedirect(route('orders.show', 1));
        $customer = Customer::firstOrFail();
        $this->assertFalse($customer->is_placeholder);
        $this->post(route('orders.store'), [...$cart, 'customer_id' => $customer->id])->assertRedirect(route('orders.show', 2));
        $this->assertDatabaseCount('customers', 1);
        $this->assertSame(2, $customer->orders()->count());
        $this->get(route('customers.show', $customer))->assertOk()->assertSee('Rp 24.000');
        $this->post(route('orders.store'), [...$cart, 'customer_phone' => '081234567890', 'customer_name' => 'Duplikat'])->assertSessionHasErrors('customer_phone');
        $this->post(route('orders.store'), [...$cart, 'customer_id' => $customer->id, 'customer_name' => 'Campur'])->assertSessionHasErrors('customer_id');
        $this->assertDatabaseCount('orders', 2);

        $this->post(route('orders.store'), $cart);
        $placeholder = Customer::where('is_placeholder', true)->firstOrFail();
        $this->put(route('customers.update', $placeholder), ['name' => 'Budi', 'phone' => '081111111111'])
            ->assertRedirect(route('customers.show', $placeholder));
        $this->assertDatabaseHas('customers', ['id' => $placeholder->id, 'name' => 'Budi', 'is_placeholder' => false]);
        $this->get(route('orders.show', Order::orderByDesc('id')->first()))->assertSee('Budi');
    }

    public function test_customer_photo_requires_admin_and_can_be_replaced(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->post(route('customers.store'), [
            'name' => 'Rani', 'phone' => '081234567892', 'photo' => UploadedFile::fake()->image('rani.jpg'),
        ])->assertRedirect();
        $customer = Customer::firstOrFail();
        Storage::disk('local')->assertExists($customer->photo_path);
        $this->get(route('customers.photo', $customer))->assertOk();
        $previous = $customer->photo_path;
        $this->put(route('customers.update', $customer), [
            'name' => 'Rani', 'phone' => '081234567892', 'photo' => UploadedFile::fake()->image('baru.png'),
        ])->assertRedirect();
        $customer->refresh();
        Storage::disk('local')->assertMissing($previous);
        Storage::disk('local')->assertExists($customer->photo_path);
        auth()->logout();
        $this->get(route('customers.photo', $customer))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('customers.photo', $customer))->assertForbidden();
    }

    public function test_cashier_can_upload_new_customer_photo_and_search_by_phone(): void
    {
        Storage::fake('local');
        $product = $this->product();
        $this->actingAs(User::factory()->create(['is_admin' => true, 'role' => 'karyawan']));
        $this->post(route('orders.store'), [
            'quantities' => [$product->id => 1], 'cash_received' => 12000,
            'customer_name' => 'Sari', 'customer_phone' => '081234567893',
            'customer_photo' => UploadedFile::fake()->image('sari.jpg'),
        ])->assertRedirect(route('orders.show', 1));

        $customer = Customer::firstOrFail();
        Storage::disk('local')->assertExists($customer->photo_path);
        $this->get(route('customers.index', ['q' => '081234567893']))->assertOk()->assertSee('Sari');
        $this->get(route('customers.photo', $customer))->assertOk();
        $this->post(route('orders.store'), [
            'quantities' => [$product->id => 1], 'cash_received' => 12000,
            'customer_phone' => 'invalid', 'customer_name' => 'Salah',
        ])->assertSessionHasErrors('customer_phone');
        $this->assertDatabaseCount('customers', 1);
    }

    public function test_only_owner_can_manage_staff_and_catalog(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'role' => 'owner']);
        $employee = User::factory()->create(['is_admin' => true, 'role' => 'karyawan']);
        $this->actingAs($employee)->get(route('dashboard'))->assertOk()->assertSee('Workspace kasir')->assertDontSee('Tambah produk');
        $this->get(route('staff.index'))->assertForbidden();
        $this->post(route('staff.store'), ['name' => 'Tidak boleh'])->assertForbidden();
        $this->get(route('products.index'))->assertForbidden();
        $this->post(route('categories.store'), ['name' => 'Tidak boleh'])->assertForbidden();
        $this->get(route('customers.index'))->assertOk();

        $this->actingAs($owner)->post(route('staff.store'), [
            'name' => 'Kasir', 'email' => 'kasir@example.com', 'role' => 'karyawan',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('staff.index'));
        $staff = User::where('email', 'kasir@example.com')->firstOrFail();
        $this->assertTrue($staff->is_admin);
        $this->assertTrue(password_verify('password123', $staff->password));
        $this->put(route('staff.update', $owner), [
            'name' => $owner->name, 'email' => $owner->email, 'role' => 'karyawan',
        ])->assertSessionHasErrors('role');
        $this->assertSame('owner', $owner->fresh()->role);
        $this->put(route('staff.update', $staff), [
            'name' => 'Kasir Baru', 'email' => $staff->email, 'role' => 'owner',
        ])->assertRedirect(route('staff.index'));
        $this->assertSame('owner', $staff->fresh()->role);
    }
}
