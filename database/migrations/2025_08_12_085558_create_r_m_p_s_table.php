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
        Schema::create('rmps', function (Blueprint $table) {
           $table->id('num_rmp');
            $table->unsignedBigInteger('num_dossier');
            $table->text('di')->nullable();
            $table->text('da')->nullable();
            $table->text('map')->nullable();
            $table->text('odp')->nullable();
            $table->text('oc')->nullable();
            $table->text('observation')->nullable();
            $table->timestamps();

            $table->foreign('num_dossier')->references('num_dossier')->on('res')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rmps');
    }
};
