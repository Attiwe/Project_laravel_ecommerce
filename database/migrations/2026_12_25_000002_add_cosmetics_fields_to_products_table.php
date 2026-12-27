<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'sku')) {
                $table->string('sku', 100)->nullable()->unique()->after('slug');
            }
            if (! Schema::hasColumn('products', 'barcode')) {
                $table->string('barcode', 100)->nullable()->index()->after('sku');
            }
            if (! Schema::hasColumn('products', 'size')) {
                $table->string('size', 60)->nullable()->after('descriptian');
            }
            if (! Schema::hasColumn('products', 'ingredients')) {
                $table->longText('ingredients')->nullable()->after('size');
            }
            if (! Schema::hasColumn('products', 'skin_type')) {
                $table->string('skin_type', 50)->nullable()->index()->after('ingredients');
            }
            if (! Schema::hasColumn('products', 'hair_type')) {
                $table->string('hair_type', 50)->nullable()->index()->after('skin_type');
            }
            if (! Schema::hasColumn('products', 'usage_instructions')) {
                $table->longText('usage_instructions')->nullable()->after('hair_type');
            }
            if (! Schema::hasColumn('products', 'warnings')) {
                $table->text('warnings')->nullable()->after('usage_instructions');
            }
            if (! Schema::hasColumn('products', 'original_price')) {
                $table->decimal('original_price', 10, 2)->nullable()->after('price');
            }
            if (! Schema::hasColumn('products', 'selling_price')) {
                $table->decimal('selling_price', 10, 2)->nullable()->after('original_price');
            }
            if (! Schema::hasColumn('products', 'discount_percentage')) {
                $table->decimal('discount_percentage', 5, 2)->default(0)->after('selling_price');
            }
            if (! Schema::hasColumn('products', 'low_stock_threshold')) {
                $table->unsignedInteger('low_stock_threshold')->default(5)->after('in_stock');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'sku',
                'barcode',
                'size',
                'ingredients',
                'skin_type',
                'hair_type',
                'usage_instructions',
                'warnings',
                'original_price',
                'selling_price',
                'discount_percentage',
                'low_stock_threshold',
            ]);
        });
    }
};
