<?php

namespace Tests\Feature;

use App\Livewire\ProductsPage;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductsFilteringTest extends TestCase
{
    use RefreshDatabase;

    public function test_brand_and_category_filters_chain_correctly_and_respect_price(): void
    {
        $skincare = Category::create(['name' => 'Skincare', 'slug' => 'skincare', 'is_active' => true]);
        $haircare = Category::create(['name' => 'Haircare', 'slug' => 'haircare', 'is_active' => true]);

        $ordinary = Brand::create(['name' => 'The Ordinary', 'slug' => 'the-ordinary', 'is_active' => true]);
        $cerave = Brand::create(['name' => 'CeraVe', 'slug' => 'cerave', 'is_active' => true]);

        $match = Product::create([
            'category_id' => $skincare->id,
            'brand_id' => $ordinary->id,
            'name' => 'Niacinamide Serum',
            'slug' => 'niacinamide-serum',
            'sku' => 'SKU-1',
            'price' => 500,
            'original_price' => 600,
            'selling_price' => 500,
            'in_stock' => 10,
            'skin_type' => 'oily',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $skincare->id,
            'brand_id' => $cerave->id,
            'name' => 'CeraVe Expensive Cream',
            'slug' => 'cerave-cream',
            'sku' => 'SKU-2',
            'price' => 1200,
            'original_price' => 1200,
            'selling_price' => 1200,
            'in_stock' => 10,
            'skin_type' => 'dry',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $haircare->id,
            'brand_id' => $ordinary->id,
            'name' => 'Peptide Hair Serum',
            'slug' => 'peptide-hair-serum',
            'sku' => 'SKU-3',
            'price' => 700,
            'original_price' => 700,
            'selling_price' => 700,
            'in_stock' => 0,
            'hair_type' => 'fine',
            'is_active' => true,
        ]);

        Livewire::test(ProductsPage::class)
            ->set('selected_catagres', [$skincare->id])
            ->set('select_brand', [$ordinary->id])
            ->set('price_rang', 600)
            ->assertSee($match->name)
            ->assertDontSee('CeraVe Expensive Cream')
            ->assertDontSee('Peptide Hair Serum');
    }

    public function test_search_and_skin_type_filter_work(): void
    {
        $skincare = Category::create(['name' => 'Skincare', 'slug' => 'skincare', 'is_active' => true]);
        $brand = Brand::create(['name' => 'La Roche', 'slug' => 'la-roche', 'is_active' => true]);

        Product::create([
            'category_id' => $skincare->id,
            'brand_id' => $brand->id,
            'name' => 'Anthelios SPF 50',
            'slug' => 'anthelios-spf-50',
            'sku' => 'LRP-SPF-50',
            'price' => 800,
            'original_price' => 800,
            'selling_price' => 800,
            'in_stock' => 15,
            'skin_type' => 'sensitive',
            'ingredients' => 'Thermal Spring Water, Mexoryl',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $skincare->id,
            'brand_id' => $brand->id,
            'name' => 'Effaclar Gel',
            'slug' => 'effaclar-gel',
            'sku' => 'LRP-EFF',
            'price' => 450,
            'original_price' => 450,
            'selling_price' => 450,
            'in_stock' => 15,
            'skin_type' => 'oily',
            'is_active' => true,
        ]);

        Livewire::test(ProductsPage::class)
            ->set('search', 'Mexoryl')
            ->assertSee('Anthelios SPF 50')
            ->assertDontSee('Effaclar Gel');

        Livewire::test(ProductsPage::class)
            ->set('selected_skin_types', ['oily'])
            ->assertSee('Effaclar Gel')
            ->assertDontSee('Anthelios SPF 50');
    }

    public function test_sorting_by_price_ascending_and_descending(): void
    {
        $category = Category::create(['name' => 'Makeup', 'slug' => 'makeup', 'is_active' => true]);
        $brand = Brand::create(['name' => 'Maybelline', 'slug' => 'maybelline', 'is_active' => true]);

        Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Expensive Palette',
            'slug' => 'expensive-palette',
            'price' => 900,
            'original_price' => 900,
            'selling_price' => 900,
            'in_stock' => 5,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Budget Gloss',
            'slug' => 'budget-gloss',
            'price' => 150,
            'original_price' => 150,
            'selling_price' => 150,
            'in_stock' => 5,
            'is_active' => true,
        ]);

        Livewire::test(ProductsPage::class)
            ->set('sort', 'price_asc')
            ->assertSeeInOrder(['Budget Gloss', 'Expensive Palette']);

        Livewire::test(ProductsPage::class)
            ->set('sort', 'price_desc')
            ->assertSeeInOrder(['Expensive Palette', 'Budget Gloss']);
    }
}
