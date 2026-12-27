<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('career_applications', function (Blueprint $table) {
            if (! Schema::hasColumn('career_applications', 'resume_path')) {
                $table->string('resume_path')->nullable()->after('about');
            }
            if (! Schema::hasColumn('career_applications', 'resume_original_name')) {
                $table->string('resume_original_name')->nullable()->after('resume_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('career_applications', function (Blueprint $table) {
            $table->dropColumn(['resume_path', 'resume_original_name']);
        });
    }
};
