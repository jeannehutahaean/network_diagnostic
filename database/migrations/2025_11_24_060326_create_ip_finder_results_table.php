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
        Schema::create('ip_finder_results', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address');
            $table->string('mac_address')->nullable();
            $table->string('hostname')->nullable();
            $table->string('status')->default('unknown'); // bebas mau nullable juga
            $table->timestamp('scanned_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ip_finder_results');
    }
};
