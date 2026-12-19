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
            if (!Schema::hasColumn('landing_pages', 'product_ids_json')) {
                $table->longText('product_ids_json')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('landing_pages', 'group_product_ids_json')) {
                $table->longText('group_product_ids_json')->nullable()->after('product_ids_json');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('landing_pages')) {
            return;
        }

        Schema::table('landing_pages', function (Blueprint $table) {
            if (Schema::hasColumn('landing_pages', 'product_ids_json')) {
                $table->dropColumn('product_ids_json');
            }
            if (Schema::hasColumn('landing_pages', 'group_product_ids_json')) {
                $table->dropColumn('group_product_ids_json');
            }
        });
    }
};
