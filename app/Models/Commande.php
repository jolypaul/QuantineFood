<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function produits()
    {
        return $this->belongsToMany(Produit::class)->withPivot('quantite');
    }
    protected $fillable = [
    'etudiant_id',
    'statut',
    'reference',
    // tout autre champ que tu veux autoriser
    ];


}
