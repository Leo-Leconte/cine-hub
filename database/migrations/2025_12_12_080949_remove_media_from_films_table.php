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
        Schema::table('films', function (Blueprint $table) {
            $table->dropColumn('media');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('films', function (Blueprint $table) {
            $table->string('media')->nullable()->after('note');
            // le after note c'est pour qu'il l'ajoute après note (au cas où on ait besoin d'ajouter des autres colonnes à la suite plus tard, sinon on pourrait avoir des soucis de position je pense)
        });
    }
};
