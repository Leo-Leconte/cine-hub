<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('participe', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\Film::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(\App\Models\Acteur::class)->constrained()->cascadeOnDelete();
            $table->string('role');
            $table->integer('note')->default(0);
            $table->primary(['film_id','acteur_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participe');
    }
};
