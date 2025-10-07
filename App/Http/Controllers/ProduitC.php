<?php

namespace App\Http\Controllers;

use App\Models\rayon;
use App\Models\produit;
use App\Models\famille;

use Illuminate\Http\Request;

class ProduitC extends Controller
{

    // Renvoie les produits correspondant à la recherche
    public function recherche(Request $request)
    {
        $rech = $request->recherche;
        // On récupère les produits correspondant à la recherche
        $produits = produit::whereRaw("lower(libelle) like '%".strtolower($rech)."%'");
        // On compte le nombre de produits récupérés
        $nbProduits = $produits->count();
        // On détermine s'il y a une pagination nécessaire
        if (!isset($request->page) || $request->page == 0)
        {
            // On considère qu'il n'y a pas de page donc on retourne jusqu'à 50 produits
            $produits = $produits->take(50)->get();
            $page = 0;
        }
        else
        {
            // On considère qu'il y a de la pagination donc on retourne les 50 produits de la page demandée
            $produits = $produits->skip($request->page * 50)->take(50)->get();
            $page = $request->page;
        }

        // On renvoie la vue avec les produits correspondant à la recherche
        return view('rechercheV', ['produits'=>$produits, 'recherche'=>$rech, 'page'=>$page, 'nbProduits'=>$nbProduits]);
    }

    // Renvoie la page produit correspondant à l'id
    public function produit(int $id)
    {
        $produit = produit::where('id', '=', $id)->first();
        $similaires = produit::where('famille_id', '=', $produit->famille_id)->take(50)->get();
        return view('produitV', data: ['produit'=>$produit, 'similaires'=>$similaires, 'famille'=>famille::where('id', '=', $produit->famille_id)->first()]);
    }

    // Renvoie la page catalogue avec les rayons, familles et produits correspondant aux paramètres séléctionnés
    public function catalogue(Request $request)
    {
        // On vérifie si un rayon est séléctionné
        if (isset($request->rayon))
        {   
            // On vérifie si une famille est séléctionnée
            if (isset($request->famille))
            {
                // On récupère les familles correspondant au rayon séléctionné
                $familles = famille::where('rayon_id', '=', $request->rayon)->get();
                // On séléctionne les produits correspondant à la famille et au rayon séléctionné
                $produits = produit::where('famille_id', '=', $request->famille);
                // On compte le nombre de produits récupérés
                $nbProduits = $produits->count();
                // On détermine s'il y a une pagination nécessaire
                if (!isset($request->page) || $request->page == 0)
                {
                    // On considère qu'il n'y a pas de page donc on retourne jusqu'à 50 produits
                    $produits = $produits->take(50)->get();
                    $page = 0;
                }
                else
                {
                    // On considère qu'il y a de la pagination donc on retourne les 50 produits de la page demandée
                    $produits = $produits->skip($request->page * 50)->take(50)->get();
                    $page = $request->page;
                }

                // On renvoie la vue avec les rayons, familles et produits correspondant aux paramètres séléctionnés
                return view('catalogueV', ['rayons'=>rayon::all(), 'familles'=>$familles, 'produits'=>$produits,'page'=>$page, 'famille_id'=>$request->famille, 'rayon_id'=>$request->rayon,'nbProduits'=>$nbProduits]);
                
            }
            else
            {
                // On récupère les familles correspondant au rayon séléctionné
                $familles = famille::where('rayon_id', '=', $request->rayon)->get();
                // On retourne la vue avec les rayons et familles correspondant au rayon séléctionné
                return view('catalogueV', ['rayons'=>rayon::all(), 'familles'=>$familles]);
            }
        }
        else
        {
            if (isset($request->famille))
            {
                $rayon = famille::where('id', '=', $request->famille)->first()->rayon_id;
                // On retourne la vue avec les rayons, familles et produits correspondant à la famille séléctionnée
                return view('catalogueV', ['rayons'=>rayon::all(), 'familles'=>famille::all(), 'produits'=>produit::where('famille_id', '=', $request->famille)->get()]);
            }
            // On retourne la vue avec les rayons pour qu'ils puissent être séléctionnés
            return view('catalogueV', ['rayons'=>rayon::all()]);
        }
    }

    

}
