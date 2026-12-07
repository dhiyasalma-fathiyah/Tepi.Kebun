<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoleAuthTest extends TestCase
{
    use RefreshDatabase;

    private function order(User $owner): Order
    {
        return Order::create([
            'user_id' => $owner->id, 'customer_name' => 'Budi', 'phone' => '081234567890',
            'address' => 'Jl. Merdeka 1', 'city' => 'Bandung', 'postal_code' => '40111',
            'payment_method' => 'transfer', 'status' => 'pending', 'total_amount' => 100000,
        ]);
    }

    public function test_login_redirects_each_role_to_its_own_area(): void
    {
        User::factory()->admin()->create(['email' => 'a@example.com', 'password' => 'secret123']);
        User::factory()->create(['email' => 'c@example.com', 'password' => 'secret123']);

        $this->post('/login', ['email' => 'a@example.com', 'password' => 'secret123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['email' => 'c@example.com', 'password' => 'secret123'])
            ->assertRedirect(route('account.dashboard'));
    }

    public function test_wrong_password_is_rejected(): void
    {
        User::factory()->create(['email' => 'c@example.com', 'password' => 'secret123']);

        $this->post('/login', ['email' => 'c@example.com', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registration_creates_customer_and_ignores_role_input(): void
    {
        $this->post('/daftar', [
            'name' => 'Sari', 'email' => 'sari@example.com', 'password' => 'secret123',
            'password_confirmation' => 'secret123', 'role' => 'admin',
        ])->assertRedirect(route('account.dashboard'));

        $user = User::firstWhere('email', 'sari@example.com');
        $this->assertTrue($user->isCustomer());
        $this->assertFalse($user->isAdmin());
    }

    public function test_guest_must_login_to_order_and_admin_cannot_order(): void
    {
        $this->get('/pesan')->assertRedirect(route('login'));
        $this->get('/akun')->assertRedirect(route('login'));

        $this->actingAs(User::factory()->admin()->create())->get('/pesan')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get('/akun')->assertForbidden();
    }

    public function test_logged_in_users_are_redirected_away_from_login(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/login')->assertRedirect(route('admin.dashboard'));
        $this->actingAs(User::factory()->create())->get('/login')->assertRedirect(route('account.dashboard'));
    }

    public function test_customer_cannot_view_other_customers_order(): void
    {
        $owner = User::factory()->create();
        $order = $this->order($owner);

        $this->actingAs($owner)->get(route('account.orders.show', $order))->assertOk();
        $this->actingAs(User::factory()->create())->get(route('account.orders.show', $order))->assertNotFound();
    }

    public function test_customer_uploads_payment_proof_and_admin_can_verify_it(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $order = $this->order($owner);

        $this->actingAs($owner)->post(route('account.orders.proof', $order), [
            'payment_proof' => UploadedFile::fake()->image('bukti.jpg', 400, 400),
        ])->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('waiting', $order->payment_status);
        Storage::disk('local')->assertExists($order->payment_proof);

        // File private: pemilik & admin boleh, customer lain tidak.
        $this->actingAs($owner)->get(route('orders.proof', $order))->assertOk();
        $this->actingAs(User::factory()->create())->get(route('orders.proof', $order))->assertNotFound();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->put(route('admin.orders.payment', $order), ['action' => 'paid']);
        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    public function test_payment_proof_rejects_invalid_file(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $order = $this->order($owner);

        $this->actingAs($owner)->post(route('account.orders.proof', $order), [
            'payment_proof' => UploadedFile::fake()->create('virus.exe', 100),
        ])->assertSessionHasErrors('payment_proof');
    }

    public function test_customer_cancel_restores_stock(): void
    {
        $owner = User::factory()->create();
        $category = Category::create(['name' => 'Tropis', 'slug' => 'tropis', 'icon' => '🍍']);
        $product = Product::create([
            'category_id' => $category->id, 'product_name' => 'Pisang', 'slug' => 'pisang', 'grade' => 'A',
            'ripeness_percentage' => 80, 'weight_per_box' => 10, 'price_per_box' => 100000, 'stock' => 5,
        ]);
        $order = $this->order($owner);
        $order->items()->create([
            'product_id' => $product->id, 'product_name' => 'Pisang', 'unit_price' => 100000, 'quantity' => 3, 'subtotal' => 300000,
        ]);

        $this->actingAs($owner)->post(route('account.orders.cancel', $order));

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_customer_can_upload_avatar(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('account.profile.update'), [
            'name' => $user->name, 'email' => $user->email,
            'avatar' => UploadedFile::fake()->image('me.jpg', 300, 300),
        ])->assertSessionHasNoErrors();

        Storage::disk('public')->assertExists($user->fresh()->avatar);
    }
}
