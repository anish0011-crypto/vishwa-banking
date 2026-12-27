<?php

namespace App\Services;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnsureSubmissionColumns
{
    private static bool $synced = false;

    public static function sync(): void
    {
        if (self::$synced) {
            return;
        }

        if (Schema::hasTable('career_applications')) {
            if (! Schema::hasColumn('career_applications', 'resume_path')) {
                Schema::table('career_applications', function (Blueprint $table) {
                    $table->string('resume_path')->nullable()->after('about');
                });
            }

            if (! Schema::hasColumn('career_applications', 'resume_original_name')) {
                Schema::table('career_applications', function (Blueprint $table) {
                    $table->string('resume_original_name')->nullable()->after('resume_path');
                });
            }
        }

        if (Schema::hasTable('contact_enquiries') && ! Schema::hasColumn('contact_enquiries', 'email')) {
            Schema::table('contact_enquiries', function (Blueprint $table) {
                $table->string('email')->nullable()->after('name');
            });
        }

        self::$synced = true;
    }
}
