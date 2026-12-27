<?php

namespace App\Livewire;

use Illuminate\Routing\Exceptions\UrlGenerationException;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Beauty Journal — Velora')]
class BlogPostPage extends Component
{
    public string $slug;

    private const ARTICLES = [
        'build-a-simple-skincare-routine' => [
            'category' => 'SKINCARE',
            'title' => 'How to Build a Simple Skincare Routine',
            'intro' => 'A good routine does not need to be complicated. Start with a few consistent steps and choose products that suit your skin.',
            'sections' => [
                ['heading' => 'Start with the basics', 'body' => 'A gentle cleanser, a moisturizer and daily sunscreen are a useful starting point for many routines.'],
                ['heading' => 'Introduce products gradually', 'body' => 'Add one new product at a time and pay attention to how your skin responds. Avoid changing everything at once.'],
                ['heading' => 'Consistency matters', 'body' => 'Keep your routine comfortable and realistic. If you have persistent irritation or a skin concern, ask a qualified dermatologist.'],
            ],
        ],
        'understand-your-skin-type' => [
            'category' => 'SKINCARE',
            'title' => 'Getting to Know Your Skin Type',
            'intro' => 'Understanding how your skin feels through the day can help you make more informed product choices.',
            'sections' => [
                ['heading' => 'Notice how your skin feels', 'body' => 'Think about whether your skin often feels tight, shiny, balanced or different across areas of your face.'],
                ['heading' => 'Keep your routine gentle', 'body' => 'Choose gentle products and avoid harsh changes based on a single day or one online trend.'],
                ['heading' => 'Get professional advice when needed', 'body' => 'A dermatologist can help with persistent acne, irritation, unusual changes or other concerns.'],
            ],
        ],
        'small-habits-big-self-care' => [
            'category' => 'WELLNESS',
            'title' => 'Small Self-Care Habits That Make a Difference',
            'intro' => 'Self-care can be a collection of small, repeatable choices rather than a complicated routine.',
            'sections' => [
                ['heading' => 'Make it manageable', 'body' => 'Choose one small habit you can realistically repeat, such as setting aside a few quiet minutes.'],
                ['heading' => 'Prepare your space', 'body' => 'Keeping everyday essentials organized can make your routine feel easier.'],
                ['heading' => 'Be kind to yourself', 'body' => 'Your routine should support you, not become another source of pressure.'],
            ],
        ],
    ];

    public function mount(string $slug): void
    {
        abort_unless(isset(self::ARTICLES[$slug]), 404);
        $this->slug = $slug;
    }

    public function render()
    {
        return view('livewire.blog-post-page', [
            'article' => self::ARTICLES[$this->slug],
        ]);
    }
}
