<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_informations', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 191);
            $table->string('slug', 191)->unique();
            $table->longText('contenu')->nullable();
            $table->foreignId('id_menu')->nullable()->constrained('menus')->nullOnDelete();
            $table->tinyInteger('publiee')->default(0);
            $table->foreignId('id_auteur')->nullable()->constrained('utilisateurs')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_informations');
    }
};
