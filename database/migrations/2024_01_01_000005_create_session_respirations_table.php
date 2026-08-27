<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_respirations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_utilisateur')->nullable()->constrained('utilisateurs')->nullOnDelete();
            $table->foreignId('id_exercice')->constrained('exercice_respirations')->cascadeOnDelete();
            $table->integer('nb_cycles')->default(0);
            $table->integer('duree_secondes')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_respirations');
    }
};
