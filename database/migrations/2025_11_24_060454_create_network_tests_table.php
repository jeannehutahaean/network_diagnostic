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
        Schema::create('network_tests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wifi_id')->nullable(); // relasi ke wifi_networks
            $table->integer('ping')->nullable();
            $table->float('download_speed')->nullable();
            $table->float('upload_speed')->nullable();
            $table->integer('latency')->nullable();
            $table->string('server_tested')->nullable();
            $table->json('result_json')->nullable();
            $table->timestamp('tested_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            // Optional foreign key
            // $table->foreign('wifi_id')->references('id')->on('wifi_networks')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('network_tests');
    }
};
