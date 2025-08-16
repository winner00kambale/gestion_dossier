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
        Schema::create('omps', function (Blueprint $table) {
            $table->id('matricule');
            $table->string('nom', 50)->nullable();
            $table->string('post_nom', 50)->nullable();
            $table->string('prenom', 50)->nullable();
            $table->char('sexe', 1)->nullable();
            $table->string('telephone', 15)->nullable();
            $table->unsignedBigInteger('code_grade');
            $table->foreign('code_grade')->references('code_grade')->on('grades')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('omps');
    }
};
