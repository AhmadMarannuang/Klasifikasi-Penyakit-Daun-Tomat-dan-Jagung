<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detection_histories', function (Blueprint $table) {
            $table->string('secondary_disease_name')->nullable()->after('disease_name');
            $table->decimal('secondary_confidence', 5, 2)->nullable()->after('confidence');
        });
    }

    public function down(): void
    {
        Schema::table('detection_histories', function (Blueprint $table) {
            $table->dropColumn(['secondary_disease_name', 'secondary_confidence']);
        });
    }
};
