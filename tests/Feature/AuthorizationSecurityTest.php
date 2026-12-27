<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_protected_routes(): void
    {
        $this->get('/checkout')->assertRedirect('/login');
        $this->get('/my-orders')->assertRedirect('/login');
        $this->get('/wishlist')->assertRedirect('/login');
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $order = Order::create([
            'user_id' => $owner->id,
            'grand_total' => 500,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => Order::STATUS_NEW,
            'currency' => 'EGP',
        ]);

        $this->actingAs($other)->get("/my-orders/{$order->id}")->assertForbidden();
        $this->actingAs($owner)->get("/my-orders/{$order->id}")->assertOk();
    }

    public function test_only_admins_can_access_filament_panel(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);
        $admin = User::factory()->create(['is_admin' => true]);
        $panel = Filament::getPanel('admin');

        $this->assertFalse($customer->canAccessPanel($panel));
        $this->assertTrue($admin->canAccessPanel($panel));
    }
}
