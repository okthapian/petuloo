<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(['slug' => 'minuman'], ['name' => 'Minuman']);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Teh Susu',
            'slug' => 'teh-susu-'.Product::count(),
            'description' => 'Minuman segar',
            'price' => 12000,
            'is_active' => true,
            'is_available' => true,
            ...$attributes,
        ]);
    }

    public function test_only_admin_can_access_cashier_and_orders(): void
    {
        $this->get('/admin-internal/pembelian')->assertRedirect('/admin-internal/login');
        $this->get('/admin-internal/pembelian/create')->assertRedirect('/admin-internal/login');
        $this->post('/admin-internal/pembelian', [])->assertRedirect('/admin-internal/login');
        $this->actingAs(User::factory()->create())->get('/admin-internal/pembelian')->assertForbidden();
        $this->get('/admin-internal/pembelian/create')->assertForbidden();
        $this->post('/admin-internal/pembelian', [])->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get('/admin-internal/pembelian')->assertOk()->assertSee('Buat order');
    }

    public function test_cashier_records_multiple_items_with_server_prices_and_change(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $tea = $this->product();
        $coffee = $this->product(['name' => 'Kopi', 'price' => 18000]);
        $this->actingAs($admin)->get('/admin-internal/pembelian/create')
            ->assertOk()->assertSee('Teh Susu')->assertSee('Kopi');

        $this->post('/admin-internal/pembelian', [
            'quantities' => [$tea->id => 2, $coffee->id => 1],
            'cash_received' => 50000,
            'total' => 1,
        ])->assertRedirect('/admin-internal/pembelian/1');

        $order = Order::firstOrFail();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'user_id' => $admin->id, 'total' => 42000, 'cash_received' => 50000, 'change_amount' => 8000]);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'product_name' => 'Teh Susu', 'unit_price' => 12000, 'quantity' => 2, 'subtotal' => 24000]);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'product_name' => 'Kopi', 'unit_price' => 18000, 'quantity' => 1, 'subtotal' => 18000]);

        $tea->update(['name' => 'Teh Baru', 'price' => 25000]);
        $this->get('/admin-internal/pembelian/'.$order->id)->assertOk()->assertSee('Teh Susu')->assertSee('Rp 12.000')->assertSee('Rp 8.000')->assertDontSee('Teh Baru');
        $this->get('/admin-internal/pembelian')->assertOk()->assertSee('Rp 42.000');
        $tea->delete();
        $this->get('/admin-internal/pembelian/'.$order->id)->assertOk()->assertSee('Teh Susu');
    }

    public function test_cashier_rejects_empty_cart_insufficient_cash_and_invalid_quantities(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $tea = $this->product();
        $this->post('/admin-internal/pembelian', ['quantities' => [$tea->id => 0], 'cash_received' => 20000])->assertSessionHasErrors('quantities');
        $this->post('/admin-internal/pembelian', ['quantities' => [$tea->id => 2], 'cash_received' => 10000])->assertSessionHasErrors('cash_received');
        $this->post('/admin-internal/pembelian', ['quantities' => [$tea->id => -1], 'cash_received' => 20000])->assertSessionHasErrors('quantities.'.$tea->id);
        $this->post('/admin-internal/pembelian', ['quantities' => [$tea->id => 101], 'cash_received' => 20000])->assertSessionHasErrors('quantities.'.$tea->id);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    public function test_cashier_rejects_draft_unavailable_or_deleted_products(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $tea = $this->product();
        $tea->update(['is_available' => false]);
        $this->get('/admin-internal/pembelian/create')->assertOk()->assertDontSee('Teh Susu');
        $this->post('/admin-internal/pembelian', ['quantities' => [$tea->id => 1], 'cash_received' => 20000])->assertSessionHasErrors('quantities');
        $tea->update(['is_available' => true, 'is_active' => false]);
        $this->post('/admin-internal/pembelian', ['quantities' => [$tea->id => 1], 'cash_received' => 20000])->assertSessionHasErrors('quantities');
        $tea->delete();
        $this->post('/admin-internal/pembelian', ['quantities' => [$tea->id => 1], 'cash_received' => 20000])->assertSessionHasErrors('quantities');
        $this->assertDatabaseCount('orders', 0);
    }
}
