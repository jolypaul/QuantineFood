<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Commande;
use App\Models\Etudiant;
use App\Notifications\NouvelleCommandeNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;

class NouvelleCommandeNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_is_sent_and_data_is_correct()
    {
        Notification::fake();

        // Créer un étudiant (lié à un user)
        $user = User::factory()->create();
        $etudiant = Etudiant::factory()->create([
            'user_id' => $user->id
        ]);

        // Créer une commande avec la factory (génère aussi reference)
        $commande = Commande::factory()->create([
            'etudiant_id' => $etudiant->id,
        ]);

        // Envoie la notification
        $user->notify(new NouvelleCommandeNotification($commande));

        // Assertion : notification envoyée avec bonnes données
        Notification::assertSentTo(
            $user,
            NouvelleCommandeNotification::class,
            function ($notification, $channels) use ($commande, $user) {
                $data = $notification->toDatabase($user);
                return $data['commande_id'] === $commande->id &&
                       str_contains($data['message'], (string) $commande->etudiant_id);
            }
        );
    }
}
