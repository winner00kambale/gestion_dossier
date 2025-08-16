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
        Schema::create('classeurs', function (Blueprint $table) {
            $table->id('code_classeur');
            $table->string('designation', 50)->nullable();
            $table->unsignedBigInteger('code_niveau');
            $table->foreign('code_niveau')->references('code_niveau')->on('niveau_etageres')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classeurs');
    }
};
