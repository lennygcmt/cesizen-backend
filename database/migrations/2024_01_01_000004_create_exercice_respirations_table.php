<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercice_respirations', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->tinyInteger('duree_inspiration')->unsigned();
            $table->tinyInteger('duree_apnee')->unsigned()->default(0);
            $table->tinyInteger('duree_expiration')->unsigned();
            $table->tinyInteger('actif')->default(1);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercice_respirations');
    }
};
