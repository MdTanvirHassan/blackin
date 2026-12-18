<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('landing_pages')) {
            Schema::create('landing_pages', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->boolean('status')->default(true);
                $table->string('eyebrow')->nullable();
                $table->string('hero_title')->nullable();
                $table->text('hero_subtitle')->nullable();
                $table->string('hero_image')->nullable();
                $table->string('offer_badge')->nullable();
                $table->string('cta_text')->nullable();
                $table->unsignedBigInteger('product_id')->nullable();
                $table->text('gallery_images')->nullable();
                $table->longText('highlights_json')->nullable();
                $table->longText('reviews_json')->nullable();
                $table->longText('custom_html')->nullable();
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_pages');
    }
};
