<?php

namespace App\Services;

use App\Models\Commande;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Notifications\NouvelleCommandeNotification;

class CommandeService
{
    public function creerCommande(array $data, User $etudiant): Commande
    {
        return DB::transaction(function () use ($data, $etudiant) {
            // Génération d'une référence unique (ex. : CMD-5F23A71D23)
            $reference = 'CMD-' . strtoupper(uniqid());

            $commande = Commande::create([
                'etudiant_id' => $etudiant->etudiant->id,
                'statut' => 'en_attente',
                'reference' => $reference, // 🔴 ajout nécessaire
            ]);

            foreach ($data['produits'] as $item) {
                $produit = Produit::findOrFail($item['id']);
                $commande->produits()->attach($produit->id, [
                    'quantite' => $item['quantite']
                ]);

                // Notifie la vendeuse du produit
                $vendeuse = $produit->menu->vendeuse->user;
                $vendeuse->notify(new NouvelleCommandeNotification($commande));
            }

            return $commande->load('produits');
        });
    }
}
