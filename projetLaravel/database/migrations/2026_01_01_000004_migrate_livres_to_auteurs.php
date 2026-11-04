<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->foreignId('auteur_id')->nullable()->after('titre')->constrained('auteurs')->nullOnDelete();
        });

        Schema::table('livres', function (Blueprint $table) {
            $table->dropColumn('auteur');
        });
    }

    public function down(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->string('auteur')->nullable();
        });
        Schema::table('livres', function (Blueprint $table) {
            $table->dropConstrainedForeignId('auteur_id');
        });
    }
};
