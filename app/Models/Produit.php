<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $fillable = [
    'menu_id',
    'categorie_id', 
    'nom',
    'description',
    'prix',
    'stock',
];


    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function commandes()
    {
        return $this->belongsToMany(Commande::class)->withPivot('quantite');
    }
}
// This model represents a product that belongs to a menu and can be associated with multiple orders.
// The `menu_id` field is used to associate the product with a specific menu.
// The `categorie` method defines a relationship with the `Categorie` model, allowing you to
// access the category of the product.
// The `commandes` method defines a many-to-many relationship with the `Commande` model,
// allowing you to access all orders that include this product along with the quantity ordered.