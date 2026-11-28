<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->foreignId('auteur_id')->nullable()->after('titre')->constrained('auteurs')->nullOnDelete();
        });

        foreach (DB::table('livres')->whereNotNull('auteur')->get(['id', 'auteur']) as $livre) {
            $nomComplet = trim($livre->auteur);
            if ($nomComplet === '') {
                continue;
            }

            $morceaux = preg_split('/\s+/', $nomComplet, 2);
            $prenom = count($morceaux) > 1 ? $morceaux[0] : null;
            $nom = count($morceaux) > 1 ? $morceaux[1] : $morceaux[0];
            $auteurId = DB::table('auteurs')
                ->where('prenom', $prenom)
                ->where('nom', $nom)
                ->value('id');

            if ($auteurId === null) {
                $auteurId = DB::table('auteurs')->insertGetId([
                    'prenom' => $prenom,
                    'nom' => $nom,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('livres')->where('id', $livre->id)->update(['auteur_id' => $auteurId]);
        }

        Schema::table('livres', function (Blueprint $table) {
            $table->dropColumn('auteur');
        });
    }

    public function down(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->string('auteur')->nullable();
        });

        foreach (DB::table('livres')
            ->join('auteurs', 'livres.auteur_id', '=', 'auteurs.id')
            ->get(['livres.id', 'auteurs.prenom', 'auteurs.nom']) as $livre) {
            DB::table('livres')->where('id', $livre->id)->update([
                'auteur' => trim(($livre->prenom ? $livre->prenom.' ' : '').$livre->nom),
            ]);
        }

        Schema::table('livres', function (Blueprint $table) {
            $table->dropConstrainedForeignId('auteur_id');
        });
    }
};
