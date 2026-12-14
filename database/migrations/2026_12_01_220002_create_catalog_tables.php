<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('sort')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('scent_family', 60)->nullable()->index();
            $table->string('image')->nullable();
            $table->integer('sort')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_id')->nullable()->constrained('collections')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->longText('description')->nullable();
            $table->string('notes_top')->nullable();
            $table->string('notes_heart')->nullable();
            $table->string('notes_base')->nullable();
            $table->string('scent_family', 60)->nullable()->index(); // floral, woody, citrus, gourmand, fresh
            $table->string('wax_type', 60)->nullable()->index();
            $table->string('wick_type', 60)->nullable()->index();
            $table->string('container_type', 60)->nullable()->index();
            $table->string('country', 100)->nullable();
            $table->string('manufacturer')->nullable();
            $table->text('safety_text')->nullable();
            $table->string('certificate_path')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_hit')->default(false)->index();
            $table->boolean('is_new')->default(false)->index();
            $table->integer('sort')->default(0)->index();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('sku', 80)->unique();
            $table->string('ean', 32)->nullable();
            $table->string('name')->nullable(); // e.g., "200g / Dusty Rose Glass"
            $table->json('attributes')->nullable(); // weight_g, burn_time_hours, capacity, color, dimensions
            $table->unsignedInteger('pack_qty')->default(1); // units per box (wholesale multiple)
            $table->unsignedInteger('min_wholesale_qty')->default(12);
            $table->unsignedInteger('stock')->default(0)->index();
            $table->unsignedInteger('reserved')->default(0);
            $table->decimal('retail_price', 12, 2)->index();
            $table->unsignedInteger('weight_gross')->default(0); // grams
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('product_category', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->primary(['product_id', 'category_id']);
        });

        Schema::create('price_tiers', function (Blueprint $table) {
            $table->id();
            $table->string('scope', 20)->default('global')->index(); // global, category, product
            $table->unsignedBigInteger('scope_id')->nullable()->index();
            $table->unsignedInteger('min_qty')->index();
            $table->decimal('discount_percent', 5, 2)->nullable();
            $table->decimal('fixed_price', 12, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('price_tiers');
        Schema::dropIfExists('product_category');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
        Schema::dropIfExists('collections');
        Schema::dropIfExists('categories');
    }
};
