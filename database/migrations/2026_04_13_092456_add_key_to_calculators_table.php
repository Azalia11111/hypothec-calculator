<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('calculators', function (Blueprint $table) {
            $table->string('key')->unique()->nullable()->default(null); // Или другое значение по умолчанию, если требуется
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('calculators', function (Blueprint $table) {
            $table->dropColumn('key');
        });
    }
};