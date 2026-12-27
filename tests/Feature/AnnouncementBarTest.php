<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementBarTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_announcements_render_in_order_and_respect_locale(): void
    {
        Announcement::create([
            'text_en' => 'Second English Notice',
            'text_ar' => 'إعلان عربي ثاني',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Announcement::create([
            'text_en' => 'First English Notice',
            'text_ar' => 'إعلان عربي أول',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Announcement::create([
            'text_en' => 'Hidden Inactive Notice',
            'text_ar' => 'إعلان غير نشط',
            'sort_order' => 0,
            'is_active' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['First English Notice', 'Second English Notice'])
            ->assertDontSee('Hidden Inactive Notice');

        $this->withSession(['locale' => 'ar'])
            ->get('/')
            ->assertOk()
            ->assertSeeInOrder(['إعلان عربي أول', 'إعلان عربي ثاني'])
            ->assertDontSee('إعلان غير نشط');
    }

    public function test_admin_can_access_announcements_resource_in_both_languages(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get('/admin/announcements')
            ->assertOk()
            ->assertSee('Announcements');

        $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->get('/admin/announcements')
            ->assertOk()
            ->assertSee('شريط الإعلانات');
    }
}
