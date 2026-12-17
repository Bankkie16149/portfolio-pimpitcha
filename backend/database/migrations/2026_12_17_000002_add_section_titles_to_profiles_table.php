<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('education_title')->nullable()->after('cohort');
            $table->string('skills_title')->nullable()->after('education_subtitle');
            $table->string('works_title')->nullable()->after('skills_subtitle');
            $table->string('activities_title')->nullable()->after('works_subtitle');
            $table->string('awards_title')->nullable()->after('activities_subtitle');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn([
                'education_title',
                'skills_title',
                'works_title',
                'activities_title',
                'awards_title',
            ]);
        });
    }
};
