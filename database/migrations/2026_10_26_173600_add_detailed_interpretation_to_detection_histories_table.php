<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detection_histories', function (Blueprint $table) {
            if (! Schema::hasColumn('detection_histories', 'gemini_detailed_interpretation')) {
                $table->longText('gemini_detailed_interpretation')->nullable()->after('gemini_interpretation');
            }
        });
    }

    public function down(): void
    {
        Schema::table('detection_histories', function (Blueprint $table) {
            if (Schema::hasColumn('detection_histories', 'gemini_detailed_interpretation')) {
                $table->dropColumn('gemini_detailed_interpretation');
            }
        });
    }
};
