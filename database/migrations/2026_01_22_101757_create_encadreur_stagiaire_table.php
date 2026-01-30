<?php

use App\Models\Encadreur;
use App\Models\Stagiaire;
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
        Schema::create('encadreur_stagiaire', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encadreur_id')->constrained()->onDelete('cascade');
            $table->foreignId('stagiaire_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['principal', 'secondaire']);
            $table->timestamps();

            $table->unique(['encadreur_id', 'stagiaire_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encadreur_stagiaire');
    }
};
