<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('detection_histories')) {
            return;
        }

        Schema::create('detection_histories', function (Blueprint $table) {
            $table->id();
            $table->string('disease_name');
            $table->decimal('confidence', 5, 2);
            $table->string('status', 30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detection_histories');
    }
};
