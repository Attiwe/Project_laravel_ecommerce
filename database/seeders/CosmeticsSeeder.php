<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ShippingZone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CosmeticsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Core Cosmetics Categories
        $categoryNames = [
            'Skincare',
            'Haircare',
            'Makeup',
            'Body Care',
            'Fragrance',
            'Personal Care',
            'Beauty Tools',
        ];

        $categories = [];
        foreach ($categoryNames as $name) {
            $categories[$name] = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true]
            );
        }

        // 2. Cosmetics Brands
        $brandNames = [
            'The Ordinary',
            'CeraVe',
            'La Roche-Posay',
            'L\'Oreal Paris',
            'Maybelline',
            'Nivea',
            'Garnier',
            'Bath & Body Works',
        ];

        $brands = [];
        foreach ($brandNames as $name) {
            $brands[$name] = Brand::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true]
            );
        }

        // 3. Sample Cosmetics Products
        $products = [
            [
                'category' => 'Skincare',
                'brand' => 'The Ordinary',
                'name' => 'Niacinamide 10% + Zinc 1% Serum',
                'sku' => 'TO-NIA-30ML',
                'barcode' => '769915190311',
                'size' => '30ml',
                'original_price' => 650,
                'selling_price' => 549,
                'in_stock' => 25,
                'low_stock_threshold' => 5,
                'skin_type' => 'oily',
                'hair_type' => null,
                'is_featured' => true,
                'descriptian' => 'High-strength vitamin and mineral blemish formula to reduce the appearance of blemishes and congestion.',
                'ingredients' => 'Aqua, Niacinamide, Pentylene Glycol, Zinc PCA, Dimethyl Isosorbide, Tamarindus Indica Seed Gum.',
                'usage_instructions' => 'Apply to entire face morning and evening before heavier creams.',
                'warnings' => 'If irritation occurs, cease use and consult a physician. Patch test before use.',
            ],
            [
                'category' => 'Skincare',
                'brand' => 'CeraVe',
                'name' => 'Hydrating Facial Cleanser',
                'sku' => 'CV-HFC-236ML',
                'barcode' => '3606000537750',
                'size' => '236ml',
                'original_price' => 520,
                'selling_price' => 475,
                'in_stock' => 4, // intentional low-stock sample
                'low_stock_threshold' => 5,
                'skin_type' => 'dry',
                'hair_type' => null,
                'is_featured' => true,
                'descriptian' => 'Gentle non-foaming cleanser with ceramides and hyaluronic acid for normal to dry skin.',
                'ingredients' => 'Aqua, Glycerin, Cetearyl Alcohol, Ceramide NP, Ceramide AP, Hyaluronic Acid.',
                'usage_instructions' => 'Massage cleanser onto wet skin and rinse thoroughly.',
                'warnings' => 'Avoid direct contact with eyes.',
            ],
            [
                'category' => 'Haircare',
                'brand' => 'L\'Oreal Paris',
                'name' => 'Elvive Extraordinary Oil Serum',
                'sku' => 'LP-ELV-100ML',
                'barcode' => '3600522425977',
                'size' => '100ml',
                'original_price' => 380,
                'selling_price' => 340,
                'in_stock' => 18,
                'low_stock_threshold' => 5,
                'skin_type' => null,
                'hair_type' => 'dry',
                'is_featured' => false,
                'descriptian' => 'Nourishing leave-in hair oil infused with 6 precious flower extracts.',
                'ingredients' => 'Cyclopentasiloxane, Dimethiconol, Chamomilla Recutita Extract, Cocos Nucifera Oil.',
                'usage_instructions' => 'Rub 2-3 drops between palms and apply through lengths and ends.',
                'warnings' => 'For external use only. Keep away from open flame.',
            ],
            [
                'category' => 'Makeup',
                'brand' => 'Maybelline',
                'name' => 'Lash Sensational Sky High Mascara',
                'sku' => 'MB-SKY-7ML',
                'barcode' => '041554587340',
                'size' => '7.2ml',
                'original_price' => 490,
                'selling_price' => 420,
                'in_stock' => 30,
                'low_stock_threshold' => 5,
                'skin_type' => 'all',
                'hair_type' => null,
                'is_featured' => true,
                'descriptian' => 'Lengthening and volumizing mascara infused with bamboo extract and fibers.',
                'ingredients' => 'Aqua, Propylene Glycol, Styrene/Acrylates Copolymer, Beeswax, Bamboo Extract.',
                'usage_instructions' => 'Hold flexible brush against lashes and extend from root to tip.',
                'warnings' => 'Do not share mascara. Discontinue use if eye irritation occurs.',
            ],
            [
                'category' => 'Body Care',
                'brand' => 'Nivea',
                'name' => 'Cocoa Butter Body Lotion',
                'sku' => 'NV-CBB-400ML',
                'barcode' => '4005808247561',
                'size' => '400ml',
                'original_price' => 260,
                'selling_price' => 260,
                'in_stock' => 40,
                'low_stock_threshold' => 8,
                'skin_type' => 'dry',
                'hair_type' => null,
                'is_featured' => false,
                'descriptian' => '48-hour deep moisture body lotion enriched with cocoa butter and vitamin E.',
                'ingredients' => 'Aqua, Glycerin, Cetearyl Alcohol, Theobroma Cacao Seed Butter, Tocopheryl Acetate.',
                'usage_instructions' => 'Apply daily all over your body.',
                'warnings' => 'For external use only.',
            ],
            [
                'category' => 'Fragrance',
                'brand' => 'Bath & Body Works',
                'name' => 'A Thousand Wishes Fine Fragrance Mist',
                'sku' => 'BBW-ATW-236ML',
                'barcode' => '0667555863201',
                'size' => '236ml',
                'original_price' => 890,
                'selling_price' => 799,
                'in_stock' => 12,
                'low_stock_threshold' => 3,
                'skin_type' => 'all',
                'hair_type' => null,
                'is_featured' => true,
                'descriptian' => 'Warm blend of pink prosecco, sparkling quince, crystal peonies, and gilded amber.',
                'ingredients' => 'Alcohol Denat., Water, Fragrance, Propylene Glycol.',
                'usage_instructions' => 'Spritz lightly over skin or clothing.',
                'warnings' => 'Flammable. Keep away from heat and flame.',
            ],
            [
                'category' => 'Personal Care',
                'brand' => 'Garnier',
                'name' => 'Micellar Cleansing Water Pink Cap',
                'sku' => 'GN-MCW-400ML',
                'barcode' => '3600541358577',
                'size' => '400ml',
                'original_price' => 310,
                'selling_price' => 280,
                'in_stock' => 22,
                'low_stock_threshold' => 5,
                'skin_type' => 'sensitive',
                'hair_type' => null,
                'is_featured' => false,
                'descriptian' => 'All-in-1 cleanser and makeup remover for sensitive skin.',
                'ingredients' => 'Aqua, Hexylene Glycol, Glycerin, Poloxamer 184, Disodium Cocoamphodiacetate.',
                'usage_instructions' => 'Soak a cotton pad and gently wipe face, eyes, and lips.',
                'warnings' => 'External use only.',
            ],
            [
                'category' => 'Beauty Tools',
                'brand' => 'L\'Oreal Paris',
                'name' => 'Precision Blending Makeup Sponge Set',
                'sku' => 'BT-SPG-02',
                'barcode' => '6221000001023',
                'size' => '2 Pieces',
                'original_price' => 180,
                'selling_price' => 150,
                'in_stock' => 3, // low stock sample
                'low_stock_threshold' => 5,
                'skin_type' => 'all',
                'hair_type' => null,
                'is_featured' => false,
                'descriptian' => 'Latex-free ultra-soft blending sponges for seamless foundation application.',
                'ingredients' => 'Latex-free hydrophilic polyurethane.',
                'usage_instructions' => 'Dampen with water, squeeze excess, and bounce product onto skin.',
                'warnings' => 'Wash regularly with mild soap and air dry.',
            ],
        ];

        foreach ($products as $data) {
            $category = $categories[$data['category']];
            $brand = $brands[$data['brand']];
            $slug = Str::slug($data['name']);

            Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'brand_id' => $brand->id,
                    'name' => $data['name'],
                    'sku' => $data['sku'],
                    'barcode' => $data['barcode'],
                    'size' => $data['size'],
                    'price' => $data['selling_price'],
                    'original_price' => $data['original_price'],
                    'selling_price' => $data['selling_price'],
                    'in_stock' => $data['in_stock'],
                    'low_stock_threshold' => $data['low_stock_threshold'],
                    'skin_type' => $data['skin_type'],
                    'hair_type' => $data['hair_type'],
                    'is_active' => true,
                    'is_featured' => $data['is_featured'],
                    'descriptian' => $data['descriptian'],
                    'ingredients' => $data['ingredients'],
                    'usage_instructions' => $data['usage_instructions'],
                    'warnings' => $data['warnings'],
                ]
            );
        }

        // 4. Egyptian Governorates Shipping Zones
        $zones = [
            ['governorate' => 'Cairo', 'governorate_ar' => 'القاهرة', 'shipping_fee' => 50, 'estimated_days' => '1-2 days'],
            ['governorate' => 'Giza', 'governorate_ar' => 'الجيزة', 'shipping_fee' => 50, 'estimated_days' => '1-2 days'],
            ['governorate' => 'Alexandria', 'governorate_ar' => 'الإسكندرية', 'shipping_fee' => 60, 'estimated_days' => '2-3 days'],
            ['governorate' => 'Qalyubia', 'governorate_ar' => 'القليوبية', 'shipping_fee' => 60, 'estimated_days' => '2-3 days'],
            ['governorate' => 'Dakahlia', 'governorate_ar' => 'الدقهلية', 'shipping_fee' => 70, 'estimated_days' => '2-4 days'],
            ['governorate' => 'Sharqia', 'governorate_ar' => 'الشرقية', 'shipping_fee' => 70, 'estimated_days' => '2-4 days'],
            ['governorate' => 'Gharbia', 'governorate_ar' => 'الغربية', 'shipping_fee' => 70, 'estimated_days' => '2-4 days'],
            ['governorate' => 'Suez', 'governorate_ar' => 'السويس', 'shipping_fee' => 75, 'estimated_days' => '2-4 days'],
            ['governorate' => 'Port Said', 'governorate_ar' => 'بورسعيد', 'shipping_fee' => 75, 'estimated_days' => '2-4 days'],
            ['governorate' => 'Ismailia', 'governorate_ar' => 'الإسماعيلية', 'shipping_fee' => 75, 'estimated_days' => '2-4 days'],
            ['governorate' => 'Assiut', 'governorate_ar' => 'أسيوط', 'shipping_fee' => 90, 'estimated_days' => '3-5 days'],
            ['governorate' => 'Luxor', 'governorate_ar' => 'الأقصر', 'shipping_fee' => 100, 'estimated_days' => '3-5 days'],
            ['governorate' => 'Aswan', 'governorate_ar' => 'أسوان', 'shipping_fee' => 110, 'estimated_days' => '4-6 days'],
        ];

        foreach ($zones as $zone) {
            ShippingZone::firstOrCreate(
                ['governorate' => $zone['governorate']],
                [
                    'governorate_ar' => $zone['governorate_ar'],
                    'shipping_fee' => $zone['shipping_fee'],
                    'free_shipping_threshold' => 1500,
                    'estimated_days' => $zone['estimated_days'],
                    'is_active' => true,
                ]
            );
        }

        // 5. Sample Coupons
        Coupon::firstOrCreate(
            ['code' => 'WELCOME10'],
            [
                'description' => '10% off your first cosmetics order',
                'type' => 'percentage',
                'value' => 10,
                'min_order_amount' => 300,
                'max_discount_amount' => 250,
                'per_user_limit' => 1,
                'is_active' => true,
            ]
        );

        Coupon::firstOrCreate(
            ['code' => 'GLOW100'],
            [
                'description' => '100 EGP off orders above 1000 EGP',
                'type' => 'fixed',
                'value' => 100,
                'min_order_amount' => 1000,
                'is_active' => true,
            ]
        );
    }
}
