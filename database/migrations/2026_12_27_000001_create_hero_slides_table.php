<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->string('image_alt_en')->nullable();
            $table->string('image_alt_ar')->nullable();
            $table->string('tag_en')->nullable();
            $table->string('tag_ar')->nullable();
            $table->string('offer_en')->nullable();
            $table->string('offer_ar')->nullable();
            $table->string('title_en');
            $table->string('title_ar');
            $table->text('subtitle_en')->nullable();
            $table->text('subtitle_ar')->nullable();
            $table->string('cta_label_en')->nullable();
            $table->string('cta_label_ar')->nullable();
            $table->string('cta_href')->default('/products');
            $table->string('secondary_label_en')->nullable();
            $table->string('secondary_label_ar')->nullable();
            $table->string('secondary_href')->nullable();
            $table->string('badge_eyebrow_en')->nullable();
            $table->string('badge_eyebrow_ar')->nullable();
            $table->string('badge_title_en')->nullable();
            $table->string('badge_title_ar')->nullable();
            $table->string('badge_code', 60)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
