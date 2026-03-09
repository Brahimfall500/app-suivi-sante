<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    // Spécifiez le nom de la table si elle est différente du nom du modèle
    protected $table = 'produits';

    // Spécifiez les champs remplissables pour l'assignation de masse
    protected $fillable = ['nom', 'prix'];

    // Ajoutez ici d'autres méthodes ou relations si nécessaire
}