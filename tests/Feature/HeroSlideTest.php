<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeroSlideTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_hero_slides_render_in_order_and_respect_locale_and_images(): void
    {
        HeroSlide::create([
            'image' => 'hero-slides/uploaded-slide.jpg',
            'image_url' => 'https://example.com/should-be-overridden.jpg',
            'title_en' => 'Second Hero Title',
            'title_ar' => 'عنوان ثاني',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        HeroSlide::create([
            'image_url' => 'https://example.com/first-slide.jpg',
            'title_en' => 'First Hero Title',
            'title_ar' => 'عنوان أول',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        HeroSlide::create([
            'image_url' => 'https://example.com/hidden-slide.jpg',
            'title_en' => 'Inactive Hero Title',
            'title_ar' => 'عنوان غير نشط',
            'sort_order' => 0,
            'is_active' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['First Hero Title', 'Second Hero Title'])
            ->assertSee('https://example.com/first-slide.jpg', false)
            ->assertSee('storage/hero-slides/uploaded-slide.jpg', false)
            ->assertDontSee('should-be-overridden.jpg', false)
            ->assertDontSee('Inactive Hero Title');

        $this->withSession(['locale' => 'ar'])
            ->get('/')
            ->assertOk()
            ->assertSeeInOrder(['عنوان أول', 'عنوان ثاني'])
            ->assertDontSee('عنوان غير نشط');
    }

    public function test_admin_can_access_hero_slides_resource_in_both_languages(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $slide = HeroSlide::create([
            'image_url' => 'https://example.com/slide.jpg',
            'title_en' => 'Editable Slide',
            'title_ar' => 'شريحة قابلة للتعديل',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get('/admin/hero-slides')
            ->assertOk()
            ->assertSee('Hero Slides');

        $this->actingAs($admin)
            ->get("/admin/hero-slides/{$slide->id}/edit")
            ->assertOk()
            ->assertSee('Editable Slide');

        $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->get('/admin/hero-slides')
            ->assertOk()
            ->assertSee('صور السلايدر الرئيسي');
    }

    public function test_non_admin_cannot_access_hero_slides_resource(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customer)
            ->get('/admin/hero-slides')
            ->assertForbidden();
    }
}
