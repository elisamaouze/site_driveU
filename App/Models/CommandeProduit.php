<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommandeProduit extends Model
{
    public $timestamps = false;
    
    public function commande()
    {
        return $this->belongsTo('App\Models\commande','commande_id');
    }
}