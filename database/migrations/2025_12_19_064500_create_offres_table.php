<?php

use App\Models\Niveau;
use App\Models\Domaine;
use App\Models\TypeOffre;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offres', function (Blueprint $table) {
            $table->id();

            // 🔹 Informations principales
            $table->string('titre');
            $table->string('reference')->unique();
            $table->text('description');

            // 🔹 Dates
            $table->date('date_debut');
            $table->date('date_fin');
            $table->date('date_limite')->nullable();

            // 🔹 Détails
            $table->integer('nbre_places');
            $table->string('duree')->nullable();
            $table->string('lieu')->nullable();
            $table->string('type_stage')->nullable(); // Présentiel | Télétravail | Hybride
            $table->decimal('remuneration', 10, 2)->nullable();

            // 🔹 Statut
            $table->string('status')->default('en cours');
            $table->boolean('is_active')->default(true);

            // 🔹 Relations
            $table->foreignIdFor(Domaine::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(TypeOffre::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();

            // 🔹 Traçabilité
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offres');
    }
};
