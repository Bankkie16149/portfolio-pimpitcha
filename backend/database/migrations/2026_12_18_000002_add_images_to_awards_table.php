<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('awards', function (Blueprint $table) {
            if (! Schema::hasColumn('awards', 'image_url')) {
                $table->string('image_url', 1000)->nullable()->after('organization');
            }
            if (! Schema::hasColumn('awards', 'gallery_images')) {
                $table->jsonb('gallery_images')->nullable()->after('image_url');
            }
            if (! Schema::hasColumn('awards', 'image_alt')) {
                $table->string('image_alt', 255)->nullable()->after('gallery_images');
            }
        });
    }

    public function down(): void
    {
        Schema::table('awards', function (Blueprint $table) {
            $table->dropColumn(['image_url', 'gallery_images', 'image_alt']);
        });
    }
};
