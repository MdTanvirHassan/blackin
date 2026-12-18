<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('landing_pages')) {
            return;
        }

        Schema::table('landing_pages', function (Blueprint $table) {
            if (!Schema::hasColumn('landing_pages', 'hero_video_url')) {
                $table->text('hero_video_url')->nullable()->after('hero_image');
            }
            if (!Schema::hasColumn('landing_pages', 'videos_json')) {
                $table->longText('videos_json')->nullable()->after('gallery_images');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('landing_pages')) {
            return;
        }

        Schema::table('landing_pages', function (Blueprint $table) {
            if (Schema::hasColumn('landing_pages', 'hero_video_url')) {
                $table->dropColumn('hero_video_url');
            }
            if (Schema::hasColumn('landing_pages', 'videos_json')) {
                $table->dropColumn('videos_json');
            }
        });
    }
};
