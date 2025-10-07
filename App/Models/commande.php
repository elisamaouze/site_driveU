<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class commande extends Model
{
    public $timestamps = false;

    public function commandeProduit()
    {
        return $this->belongsTo('App\Models\CommandeProduit','commande_id');
    }

    public function produits()
    {
        return $this->belongsToMany(produit::class,'commande_produits','commande_id','produit_id')->withPivot('quantite');

    }
}