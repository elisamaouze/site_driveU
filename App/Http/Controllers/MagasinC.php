<?php

namespace App\Http\Controllers;

use App\Models\magasin;
use App\Models\client;

use Illuminate\Http\Request;

class MagasinC extends Controller
{
    // Renvoie la liste des magasins
    public function magasins(Request $request)
    {
        // Si une recherche est effectuée, on renvoie les magasins correspondants
        if (isset($request->recherche))
        {
            $rech = $request->recherche;
            $magasins = magasin::whereRaw("lower(ville) like '%".strtolower($rech)."%' or lower(codepostal) like '%".strtolower($rech)."%' or lower(adresse1) like '%".strtolower($rech)."%'")->get();

            return view('magasinsV', ['recherche'=>$rech,'magasins'=>$magasins]);
        }
        // On renvoie tous les magasins
        else
        {
            return view('magasinsV', ['magasins'=>magasin::orderBy('ville')->get()]);
        }
    }

    // Renvoie la page du magasin correspondant à l'id
    public function magasin(int $id)
    {
        // On récupère le magasin correspondant à l'id
        $magasin = magasin::where('id', '=', $id)->first();

        return view('magasinV', ['magasin'=>$magasin]);
    }

    // Change le magasin par défaut de l'utilisateur
    public function changerMagasin (Request $request)
    {
        // On met à jour le magasin par défaut de l'utilisateur
        client::where('id', '=', $request->id)->update(['magasin_id'=> $request->magasin_id]);
        session_start();
        // On met à jour la variable session
        $_SESSION["magasin"] = $request->magasin_id;

        return redirect()->route('magasins');
    }
}
