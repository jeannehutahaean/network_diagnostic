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
        Schema::create('speed_logs', function (Blueprint $table) {
        $table->id();
        $table->string('isp')->nullable();
        $table->string('internal_ip')->nullable();
        $table->string('external_ip')->nullable();
        $table->string('server_name')->nullable();
        $table->string('server_location')->nullable();
        $table->integer('ping')->nullable();
        $table->float('download')->nullable();
        $table->float('upload')->nullable();
        $table->string('result_url')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('speed_logs');
    }
};
