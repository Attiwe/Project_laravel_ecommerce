<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Beauty Journal — Velora')]
class BlogPage extends Component
{
    public function render()
    {
        return view('livewire.blog-page', [
            'articles' => [
                ['slug' => 'build-a-simple-skincare-routine', 'category' => 'SKINCARE', 'title' => 'How to Build a Simple Skincare Routine', 'excerpt' => 'A practical guide to creating a routine that feels easy to follow, morning and night.', 'read_time' => '4 min read'],
                ['slug' => 'understand-your-skin-type', 'category' => 'SKINCARE', 'title' => 'Getting to Know Your Skin Type', 'excerpt' => 'Learn the basics of identifying what your skin may need before choosing products.', 'read_time' => '5 min read'],
                ['slug' => 'small-habits-big-self-care', 'category' => 'WELLNESS', 'title' => 'Small Self-Care Habits That Make a Difference', 'excerpt' => 'Simple ways to make a little space for yourself in a busy day.', 'read_time' => '3 min read'],
            ],
        ]);
    }
}
