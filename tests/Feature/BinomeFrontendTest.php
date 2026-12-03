<?php

namespace Tests\Feature;

use App\Enums\StatutMemoire;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BinomeFrontendTest extends TestCase
{
    use DatabaseTransactions;

    public function test_binome_invitation_flow_renders_and_accepts_cleanly(): void
    {
        $filiere = Filiere::first();
        $annee = AnneeAcademique::first();

        $deposant = User::factory()->create([
            'role' => 'etudiant',
            'filiere_id' => $filiere->id,
            'matricule' => 'TEST9001',
        ]);
        $binome = User::factory()->create([
            'role' => 'etudiant',
            'filiere_id' => $filiere->id,
            'matricule' => 'TEST9002',
        ]);

        $memoire = Memoire::create([
            'titre' => 'Mémoire test binôme frontend',
            'resume' => 'Résumé complet pour tester la vue invitations binôme et la co-signature.',
            'mots_cles' => 'laravel, binome, test',
            'encadreur' => 'Dr. Test',
            'fichier_pdf' => 'memoires/test.pdf',
            'statut' => StatutMemoire::EnAttenteBinome->value,
            'etudiant_id' => $deposant->id,
            'filiere_id' => $filiere->id,
            'annee_academique_id' => $annee->id,
        ]);

        $memoire->auteurs()->attach($deposant->id, ['confirme_le' => now()]);
        $memoire->auteurs()->attach($binome->id, ['confirme_le' => null]);

        // Le déposant voit son mémoire en attente binôme + bouton annuler
        $this->actingAs($deposant)
            ->get(route('mes-memoires'))
            ->assertStatus(200)
            ->assertSee('Mémoire test binôme frontend')
            ->assertSee('Annuler le dépôt');

        // Le binôme voit l'alerte sur le dashboard et l'invitation sur /binome/invitations
        $this->actingAs($binome)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('invitation(s) de binôme');

        $this->actingAs($binome)
            ->get(route('binome.invitations'))
            ->assertStatus(200)
            ->assertSee('Mémoire test binôme frontend')
            ->assertSee('Accepter la co-signature');

        // Le binôme accepte la co-signature
        $this->actingAs($binome)
            ->post(route('binome.accepter', $memoire))
            ->assertRedirect(route('mes-memoires'));

        $this->assertEquals(StatutMemoire::Soumis->value, $memoire->fresh()->statut);
    }

    public function test_authenticated_common_routes_load(): void
    {
        $user = User::first();

        $this->actingAs($user)->get(route('profile.edit'))->assertStatus(200);
        $this->actingAs($user)->get(route('favoris.index'))->assertStatus(200);
        $this->actingAs($user)->get(route('historique.index'))->assertStatus(200);
    }
}
