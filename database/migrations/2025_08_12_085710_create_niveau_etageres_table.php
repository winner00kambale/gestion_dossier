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
        Schema::create('niveau_etageres', function (Blueprint $table) {
            $table->id('code_niveau');
            $table->string('designation', 50)->nullable();
            $table->unsignedBigInteger('code_etagere');
            $table->foreign('code_etagere')->references('code_etagere')->on('etageres')->onDelete('cascade');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('niveau_etageres');
    }
};
