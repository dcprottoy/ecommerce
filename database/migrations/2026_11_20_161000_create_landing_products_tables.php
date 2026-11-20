<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Products Table
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('badge')->nullable()->default('৪০% মেগা ছাড়');
            $table->decimal('original_price', 10, 2)->default(2500);
            $table->decimal('sale_price', 10, 2)->default(1850);
            $table->decimal('rating', 2, 1)->default(4.9);
            $table->integer('reviews_count')->default(2350);
            $table->integer('stock_percentage')->default(74);
            $table->integer('timer_hours')->default(6);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Product Color & Gallery Images
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('color_name'); // e.g. ডিপ ইন্ডিগো ব্লু, জেট ব্ল্যাক
            $table->string('image_url');
            $table->string('thumb_url')->nullable();
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. Multi-Buy Combo Packages
        Schema::create('product_combos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g. ৩ পিস আল্টিমেট কম্বো
            $table->string('package_key'); // single, combo-2, combo-3
            $table->integer('quantity')->default(1);
            $table->decimal('original_price', 10, 2);
            $table->decimal('sale_price', 10, 2);
            $table->string('badge')->nullable(); // e.g. সবচেয়ে জনপ্রিয়, বেস্ট ভ্যালু
            $table->string('gift_text')->nullable(); // e.g. + ১টি লেদার বেল্ট একদম ফ্রি
            $table->boolean('is_free_delivery')->default(false);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 4. Product Features & USPs
        Schema::create('product_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('icon')->default('fas fa-check-circle');
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 5. Customer Reviews
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('location')->nullable();
            $table->tinyInteger('rating')->default(5);
            $table->text('comment');
            $table->string('date_text')->nullable(); // e.g. ২ দিন আগে
            $table->string('avatar')->nullable();
            $table->boolean('is_verified')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 6. Frequently Asked Questions
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('product_features');
        Schema::dropIfExists('product_combos');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
    }
};
