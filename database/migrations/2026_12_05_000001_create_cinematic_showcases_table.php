<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cinematic_showcases')) {
            return;
        }

        Schema::create('cinematic_showcases', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('category_id')->unique();
            $table->boolean('selected')->default(0);
            $table->boolean('status')->default(1);
            $table->string('title', 200)->nullable();
            $table->string('heading', 120)->nullable();
            $table->string('subtitle', 200)->nullable();
            $table->text('description')->nullable();
            $table->string('badge', 120)->nullable();
            $table->string('cta_text', 120)->nullable();
            $table->string('cta_url', 500)->nullable();
            $table->string('image', 100)->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cinematic_showcases');
    }
};
