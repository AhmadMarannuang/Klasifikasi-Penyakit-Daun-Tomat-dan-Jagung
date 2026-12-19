<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detection_histories', function (Blueprint $table) {
            if (! Schema::hasColumn('detection_histories', 'image_path')) {
                $table->string('image_path')->nullable()->after('user_id');
            }

            if (! Schema::hasColumn('detection_histories', 'gemini_interpretation')) {
                $table->longText('gemini_interpretation')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('detection_histories', function (Blueprint $table) {
            if (Schema::hasColumn('detection_histories', 'gemini_interpretation')) {
                $table->dropColumn('gemini_interpretation');
            }
        });
    }
};
