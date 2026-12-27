<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Bundle;
use App\Models\BundleItem;
use App\Models\Concern;
use App\Models\Faq;
use App\Models\HeroSlide;
use App\Models\Policy;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class VeloraFeaturesSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Store Settings (admin-configurable)
        StoreSetting::firstOrCreate(
            ['key' => 'free_shipping_threshold'],
            ['value' => '1500', 'group' => 'shipping', 'label' => 'Free Shipping Threshold (EGP)']
        );
        StoreSetting::firstOrCreate(
            ['key' => 'newsletter_welcome_coupon_code'],
            ['value' => 'WELCOME10', 'group' => 'newsletter', 'label' => 'Newsletter Welcome Coupon Code']
        );
        StoreSetting::firstOrCreate(
            ['key' => 'whatsapp_number'],
            ['value' => '01207391561', 'group' => 'support', 'label' => 'WhatsApp Support Number']
        );

        // 2. Shop by Concern (Skin, Hair, Body)
        $concernData = [
            ['name' => 'Acne & Blemishes', 'name_ar' => 'حب الشباب والشوائب', 'slug' => 'acne', 'group' => 'skin', 'description' => 'Clarifying botanical care to calm breakouts and refine pores.'],
            ['name' => 'Oily Skin', 'name_ar' => 'البشرة الدهنية', 'slug' => 'oily-skin', 'group' => 'skin', 'description' => 'Lightweight balancing formulas that control excess shine.'],
            ['name' => 'Dryness & Dehydration', 'name_ar' => 'الجفاف وقلة الترطيب', 'slug' => 'dryness', 'group' => 'skin', 'description' => 'Deeply replenishing ceramides and humectants for soft skin.'],
            ['name' => 'Dark Spots & Glow', 'name_ar' => 'البقع الداكنة والنضارة', 'slug' => 'dark-spots', 'group' => 'skin', 'description' => 'Brightening serums for even tone and luminous radiance.'],
            ['name' => 'Anti-Aging', 'name_ar' => 'مكافحة علامات التقدم', 'slug' => 'anti-aging', 'group' => 'skin', 'description' => 'Targeted peptides and antioxidants for firmer, smoother skin.'],
            ['name' => 'Sensitive Skin', 'name_ar' => 'البشرة الحساسة', 'slug' => 'sensitive-skin', 'group' => 'skin', 'description' => 'Soothing, fragrance-free formulas for delicate barriers.'],
            ['name' => 'Hair Loss & Thinning', 'name_ar' => 'تساقط الشعر', 'slug' => 'hair-loss', 'group' => 'hair', 'description' => 'Nourishing oils and treatments to strengthen roots.'],
            ['name' => 'Dandruff & Scalp Care', 'name_ar' => 'القشرة والعناية بالفروة', 'slug' => 'dandruff', 'group' => 'hair', 'description' => 'Gentle scalp-clarifying care for lasting comfort.'],
            ['name' => 'Body Hydration', 'name_ar' => 'ترطيب الجسم', 'slug' => 'body-hydration', 'group' => 'body', 'description' => 'Rich botanical lotions for velvety-smooth skin all day.'],
        ];

        $concerns = [];
        foreach ($concernData as $index => $data) {
            $concerns[$data['slug']] = Concern::firstOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true, 'sort_order' => $index + 1])
            );
        }

        // Attach concerns + mark trending & daily essentials on existing products
        $allProducts = Product::all();
        foreach ($allProducts as $i => $product) {
            $product->update([
                'is_trending' => $i % 2 === 0,
                'is_daily_essential' => in_array($product->skin_type, ['all', 'dry', 'sensitive'], true) || $i < 4,
            ]);

            $attachIds = [];
            if ($product->skin_type === 'oily') {
                $attachIds[] = $concerns['oily-skin']->id;
                $attachIds[] = $concerns['acne']->id;
            }
            if ($product->skin_type === 'dry') {
                $attachIds[] = $concerns['dryness']->id;
                $attachIds[] = $concerns['body-hydration']->id;
            }
            if ($product->skin_type === 'sensitive') {
                $attachIds[] = $concerns['sensitive-skin']->id;
            }
            if ($product->hair_type) {
                $attachIds[] = $concerns['hair-loss']->id;
                $attachIds[] = $concerns['dandruff']->id;
            }
            if (empty($attachIds)) {
                $attachIds[] = $concerns['dark-spots']->id;
            }
            $product->concerns()->syncWithoutDetaching($attachIds);
        }

        // 3. Bundles & Routines
        if ($allProducts->count() >= 3) {
            $picks = $allProducts->take(6)->values();
            $bundleDefs = [
                [
                    'name' => 'The Everyday Glow Routine',
                    'name_ar' => 'روتين الإشراقة اليومي',
                    'slug' => 'everyday-glow-routine',
                    'description' => 'Cleanse, treat, and balance with our three most-loved skincare essentials.',
                    'description_ar' => 'نظفي وعالجي ورطبي بشرتكِ مع أكثر 3 منتجات عناية مبيعاً لدينا.',
                    'discount' => 0.15,
                    'products' => $picks->slice(0, 3),
                ],
                [
                    'name' => 'Total Botanical Hydration Set',
                    'name_ar' => 'مجموعة الترطيب النباتي المتكاملة',
                    'slug' => 'total-botanical-hydration-set',
                    'description' => 'Head-to-toe moisture pairing curated for Egyptian weather.',
                    'description_ar' => 'ترطيب متكامل من الرأس حتى القدمين مصمم لأجواء مصر.',
                    'discount' => 0.18,
                    'products' => $picks->slice(1, 3),
                ],
                [
                    'name' => 'The Complete Self-Care Edit',
                    'name_ar' => 'مجموعة العناية الذاتية الكاملة',
                    'slug' => 'complete-self-care-edit',
                    'description' => 'A curated beauty routine combining makeup, fragrance, and skincare.',
                    'description_ar' => 'روتين جمال مختار يجمع بين العناية بالبشرة والمكياج والعطور.',
                    'discount' => 0.20,
                    'products' => $picks->slice(2, 3),
                ],
            ];

            foreach ($bundleDefs as $idx => $def) {
                $orig = $def['products']->sum(fn (Product $p) => $p->effective_price);
                $bundlePrice = round($orig * (1 - $def['discount']), 2);

                $bundle = Bundle::firstOrCreate(
                    ['slug' => $def['slug']],
                    [
                        'name' => $def['name'],
                        'name_ar' => $def['name_ar'],
                        'description' => $def['description'],
                        'description_ar' => $def['description_ar'],
                        'original_price' => $orig,
                        'bundle_price' => $bundlePrice,
                        'is_featured' => true,
                        'is_active' => true,
                        'sort_order' => $idx + 1,
                    ]
                );

                foreach ($def['products'] as $p) {
                    BundleItem::firstOrCreate([
                        'bundle_id' => $bundle->id,
                        'product_id' => $p->id,
                    ], ['quantity' => 1]);
                }
            }
        }

        // 4. FAQs (EN + AR)
        $faqs = [
            [
                'category' => 'Shipping',
                'question' => 'How long does delivery take across Egypt?',
                'question_ar' => 'كم تستغرق مدة التوصيل داخل مصر؟',
                'answer' => 'Cairo & Giza orders arrive within 1–2 business days. Alexandria and Delta take 2–3 days, and Upper Egypt takes 3–5 business days.',
                'answer_ar' => 'القاهرة والجيزة خلال 1-2 يوم عمل. الإسكندرية والدلتا خلال 2-3 أيام عمل، والصعيد خلال 3-5 أيام عمل.',
            ],
            [
                'category' => 'Orders',
                'question' => 'Is Cash on Delivery available?',
                'question_ar' => 'هل خدمة الدفع عند الاستلام متاحة؟',
                'answer' => 'Yes! Cash on Delivery is available for all governorates across Egypt in EGP.',
                'answer_ar' => 'نعم، الدفع عند الاستلام متاح لجميع محافظات مصر بالجنيه المصري.',
            ],
            [
                'category' => 'Products',
                'question' => 'Are all Velora products 100% authentic?',
                'question_ar' => 'هل جميع منتجات Velora أصلية 100%؟',
                'answer' => 'Every product is sourced directly from authorized distributors and carefully stored in climate-controlled facilities.',
                'answer_ar' => 'جميع منتجاتنا مستوردة من موزعين معتمدين ومخزنة بعناية في بيئة مكيفة للحفاظ على جودتها.',
            ],
            [
                'category' => 'Returns',
                'question' => 'Can I return an unopened product?',
                'question_ar' => 'هل يمكنني استرجاع منتج غير مفتوح؟',
                'answer' => 'Yes, unopened and sealed products can be returned within 14 days of delivery.',
                'answer_ar' => 'نعم، يمكن استرجاع المنتجات المغلقة وغير المستخدمة خلال 14 يوماً من تاريخ الاستلام.',
            ],
        ];

        foreach ($faqs as $i => $faq) {
            Faq::firstOrCreate(
                ['question' => $faq['question']],
                array_merge($faq, ['sort_order' => $i + 1, 'is_active' => true])
            );
        }

        // 5. Policies (shipping, returns, refunds, privacy)
        $policies = [
            [
                'slug' => 'shipping',
                'title' => 'Shipping Policy',
                'title_ar' => 'سياسة الشحن',
                'content' => "We deliver across all Egyptian governorates.\n\n- **Cairo & Giza:** 1–2 business days (50 EGP)\n- **Alexandria & Delta:** 2–4 business days (60–70 EGP)\n- **Upper Egypt:** 3–6 business days (90–110 EGP)\n- **Free Shipping:** Available automatically on orders above the configured free shipping threshold (default 1,500 EGP).",
                'content_ar' => "نقوم بالتوصيل لجميع محافظات مصر.\n\n- **القاهرة والجيزة:** 1-2 يوم عمل (50 ج.م)\n- **الإسكندرية والدلتا:** 2-4 أيام عمل (60-70 ج.م)\n- **الصعيد:** 3-6 أيام عمل (90-110 ج.م)\n- **الشحن المجاني:** متاح تلقائياً للطلبات التي تتجاوز الحد المحدد (1,500 ج.م افتراضياً).",
            ],
            [
                'slug' => 'returns',
                'title' => 'Returns Policy',
                'title_ar' => 'سياسة الاسترجاع',
                'content' => "For hygiene and safety reasons, cosmetics may only be returned if they are **unopened, sealed, and unused** within **14 days** of delivery. Damaged or incorrect items are replaced free of charge.",
                'content_ar' => "لأسباب صحية، يمكن استرجاع مستحضرات التجميل فقط إذا كانت **غير مفتوحة ومغلفة وفي حالتها الأصلية** خلال **14 يوماً** من الاستلام. يتم استبدال المنتجات التالفة أو الخاطئة مجاناً.",
            ],
            [
                'slug' => 'refunds',
                'title' => 'Refund Policy',
                'title_ar' => 'سياسة الاسترداد',
                'content' => "Approved refunds are processed within **5–7 business days** after we receive and inspect the returned item. Cash on Delivery refunds are issued via bank transfer or mobile wallet.",
                'content_ar' => "تتم معالجة طلبات الاسترداد المقبولة خلال **5-7 أيام عمل** بعد استلام وفحص المنتج. بالنسبة لطلبات الدفع عند الاستلام يتم التحويل عبر المحفظة الإلكترونية أو الحساب البنكي.",
            ],
            [
                'slug' => 'privacy',
                'title' => 'Privacy Policy',
                'title_ar' => 'سياسة الخصوصية',
                'content' => "Velora respects your privacy. We collect only the information needed to process orders, provide customer support, and send newsletter updates when you opt in. We never sell your personal data to third parties.",
                'content_ar' => "تحترم Velora خصوصيتكِ. نجمع فقط البيانات اللازمة لمعالجة الطلبات وتقديم الدعم وإرسال النشرة البريدية عند اشتراككِ، ولا نبيع بياناتكِ الشخصية لأي طرف ثالث.",
            ],
        ];

        foreach ($policies as $policy) {
            Policy::firstOrCreate(['slug' => $policy['slug']], array_merge($policy, ['is_active' => true]));
        }

        // 6. Bilingual Announcements
        $announcements = [
            [
                'text_en' => 'Free delivery across Egypt on orders over :amount EGP',
                'text_ar' => 'شحن مجاني لجميع محافظات مصر للطلبات فوق :amount ج.م',
                'link_url' => '/products',
                'sort_order' => 1,
            ],
            [
                'text_en' => 'Use code WELCOME10 for 10% off your first Velora ritual',
                'text_ar' => 'استخدمي كود WELCOME10 لخصم 10% على أول طلب من فيلورا',
                'link_url' => '/products?selected_sale[0]=1',
                'sort_order' => 2,
            ],
            [
                'text_en' => 'Curated Skincare & Beauty Bundles — Save up to 20%',
                'text_ar' => 'مجموعات العناية والروتين المتكاملة — وفّري حتى 20%',
                'link_url' => '/bundles',
                'sort_order' => 3,
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::firstOrCreate(
                ['text_en' => $item['text_en']],
                array_merge($item, ['is_active' => true])
            );
        }

        // 7. Hero Slider Slides (Dashboard-managed images & bilingual copy)
        $enSlides = trans('store.hero_slides', [], 'en');
        $arSlides = trans('store.hero_slides', [], 'ar');

        foreach ($enSlides as $idx => $en) {
            $ar = $arSlides[$idx] ?? [];
            HeroSlide::firstOrCreate(
                ['title_en' => $en['title']],
                [
                    'image_url' => $en['image'] ?? null,
                    'image_alt_en' => $en['image_alt'] ?? null,
                    'image_alt_ar' => $ar['image_alt'] ?? null,
                    'tag_en' => $en['tag'] ?? null,
                    'tag_ar' => $ar['tag'] ?? null,
                    'offer_en' => $en['offer'] ?? null,
                    'offer_ar' => $ar['offer'] ?? null,
                    'title_ar' => $ar['title'] ?? $en['title'],
                    'subtitle_en' => $en['subtitle'] ?? null,
                    'subtitle_ar' => $ar['subtitle'] ?? null,
                    'cta_label_en' => $en['cta_label'] ?? null,
                    'cta_label_ar' => $ar['cta_label'] ?? null,
                    'cta_href' => $en['cta_href'] ?? '/products',
                    'secondary_label_en' => $en['secondary_label'] ?? null,
                    'secondary_label_ar' => $ar['secondary_label'] ?? null,
                    'secondary_href' => $en['secondary_href'] ?? null,
                    'badge_eyebrow_en' => $en['badge_eyebrow'] ?? null,
                    'badge_eyebrow_ar' => $ar['badge_eyebrow'] ?? null,
                    'badge_title_en' => $en['badge_title'] ?? null,
                    'badge_title_ar' => $ar['badge_title'] ?? null,
                    'badge_code' => $en['badge_code'] ?? null,
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
