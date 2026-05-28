<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soutenances', function (Blueprint $table) {

            $table->id();

            // mémoire liée
            $table->foreignId('memoire_id')
                ->constrained('memoires')
                ->onDelete('cascade');

            // salle (peut être supprimée sans casser la soutenance)
            $table->foreignId('salle_id')
                ->nullable()
                ->constrained('salles')
                ->nullOnDelete();

            // date et heure
            $table->dateTime('date_heure');

            // statut
            $table->string('statut')->default('planifiee');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soutenances');
    }
};