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
        Schema::create('rds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('num_rmp');
            $table->date('date_detention')->nullable();
            $table->date('date_map')->nullable();
            $table->date('date_odp')->nullable();
            $table->date('date_oc')->nullable();
            $table->text('observation')->nullable();
            $table->timestamps();

            $table->foreign('num_rmp')->references('num_rmp')->on('rmps')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rds');
    }
};
