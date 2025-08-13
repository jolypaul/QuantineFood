<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendeuse_id',
    ];

    public function vendeuse()
    {
        return $this->belongsTo(Vendeuse::class);
    }

    public function produits()
    {
        return $this->hasMany(Produit::class);
    }
}
// This model represents a menu that belongs to a vendeuse and can have multiple products.
// The `vendeuse_id` field is used to associate the menu with a specific vendeuse.
// The `produits` method defines a one-to-many relationship with the `Produit` model,
// allowing you to access all products associated with this menu.   