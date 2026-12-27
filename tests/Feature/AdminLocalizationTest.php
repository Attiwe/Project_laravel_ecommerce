<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_in_english_ltr_by_default(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk()
            ->assertSee('dir="ltr"', false)
            ->assertSee('Plus Jakarta Sans', false)
            ->assertSee('Cairo', false)
            ->assertSee('Orders')
            ->assertSee('Products')
            ->assertSee('AR');
    }

    public function test_admin_dashboard_switches_to_arabic_rtl_and_persists_in_session(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->get('/admin')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('الطلبات')
            ->assertSee('المنتجات')
            ->assertSee('الكتالوج')
            ->assertSee('EN');
    }

    public function test_lang_switch_route_updates_session_locale(): void
    {
        $this->from('/admin')
            ->get('/lang/ar')
            ->assertRedirect('/admin')
            ->assertSessionHas('locale', 'ar');

        $this->from('/admin')
            ->get('/lang/en')
            ->assertRedirect('/admin')
            ->assertSessionHas('locale', 'en');
    }
}
