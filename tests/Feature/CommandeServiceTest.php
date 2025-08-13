<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Vendeuse;
use App\Models\Menu;
use App\Models\Produit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use App\Services\CommandeService;
use App\Notifications\NouvelleCommandeNotification;

class CommandeServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_commande_est_creee_avec_produits_et_notification()
    {
        Notification::fake();

        // Créer un utilisateur étudiant
        $userEtudiant = User::factory()->create();
        $etudiant = Etudiant::factory()->create(['user_id' => $userEtudiant->id]);

        // Créer une vendeuse + menu + produits
        $userVendeuse = User::factory()->create();
        $vendeuse = Vendeuse::factory()->create(['user_id' => $userVendeuse->id]);
        $menu = Menu::factory()->create(['vendeuse_id' => $vendeuse->id]);

        // Deux produits du menu
        $produits = Produit::factory()->count(2)->create(['menu_id' => $menu->id]);

        // Construire les données de commande
        $data = [
            'produits' => $produits->map(fn($p) => [
                'id' => $p->id,
                'quantite' => rand(1, 3)
            ])->toArray()
        ];

        // Appeler le service
        $service = new CommandeService();
        $commande = $service->creerCommande($data, $userEtudiant);

        // ASSERTIONS

        // La commande est créée
        $this->assertDatabaseHas('commandes', [
            'id' => $commande->id,
            'etudiant_id' => $etudiant->id,
        ]);

        // Chaque produit est attaché avec la bonne quantité
        foreach ($data['produits'] as $item) {
            $this->assertDatabaseHas('commande_produit', [
                'commande_id' => $commande->id,
                'produit_id' => $item['id'],
                'quantite' => $item['quantite'],
            ]);
        }

        // Notification envoyée à la vendeuse
        Notification::assertSentTo(
            $userVendeuse,
            NouvelleCommandeNotification::class,
            fn ($notification) => $notification->commande->id === $commande->id
        );
    }
}
