<?php

namespace Tests\Feature\Etudiant;

use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecuriteEtEmpruntsTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_ne_peut_pas_consulter_mes_emprunts(): void
    {
        $this->get('/mes-emprunts')
            ->assertRedirect('/connexion');
    }

    public function test_une_fiche_empruntee_n_affiche_pas_le_bouton_emprunter(): void
    {
        $livre = Livre::factory()->create(['disponible' => false]);
        $user = $this->adherent();
        Emprunt::create([
            'user_id' => $user->id,
            'livre_id' => $livre->id,
            'emprunte_le' => now(),
            'retour_prevu_le' => now()->addDays(21),
        ]);

        $this->actingAs($user)
            ->get(route('livres.show', $livre->id))
            ->assertOk()
            ->assertDontSee(route('livres.emprunter', $livre));
    }
}
