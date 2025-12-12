<?php

use App\Models\Film;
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
        Schema::create('medias', function (Blueprint $table) {
            $table->id();

            // Clé étrangère vers la table 'films' avec une relation "un-à-plusieurs"
            $table->foreignIdFor(Film::class)
                ->constrained() // Ca créé la contrainte
                ->onDelete('cascade');

            $table->string('type');
            $table->string('url');
            $table->text('description')->nullable();



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medias');
    }
};
