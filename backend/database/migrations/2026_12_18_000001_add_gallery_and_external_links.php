<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'gallery_images')) {
                $table->jsonb('gallery_images')->nullable()->after('image_url');
            }
            if (! Schema::hasColumn('projects', 'external_url')) {
                $table->string('external_url', 1000)->nullable()->after('image_alt');
            }
            if (! Schema::hasColumn('projects', 'external_label')) {
                $table->string('external_label', 100)->nullable()->after('external_url');
            }
        });

        Schema::table('activities', function (Blueprint $table) {
            if (! Schema::hasColumn('activities', 'external_url')) {
                $table->string('external_url', 1000)->nullable()->after('image_alt');
            }
            if (! Schema::hasColumn('activities', 'external_label')) {
                $table->string('external_label', 100)->nullable()->after('external_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['gallery_images', 'external_url', 'external_label']);
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn(['external_url', 'external_label']);
        });
    }
};
