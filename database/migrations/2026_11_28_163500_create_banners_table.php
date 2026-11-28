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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('title_highlight')->nullable();
            $table->text('subtitle')->nullable();
            $table->string('badge')->nullable();
            $table->string('offer_price')->nullable();
            $table->string('regular_price')->nullable();
            $table->string('discount_tag')->nullable();
            $table->string('btn_text')->nullable();
            $table->string('btn_url')->nullable();
            $table->string('image')->nullable();
            $table->string('bg_color')->nullable()->default('slide-bg-dark');
            $table->boolean('status')->default(1);
            $table->integer('sort_order')->default(0);
            $table->timestamp('date')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
