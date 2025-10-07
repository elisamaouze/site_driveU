<?php

namespace App\Http\Controllers;

use App\Models\CommandeProduit;
use App\Models\produit;
use App\Models\commande;
use Illuminate\Http\Request;

class CommandeC extends Controller
{
    // On affiche toutes les commandes du client
    public function commande()
    {
        session_start();
        // On vérifie que le client est connecté
        if (isset($_SESSION["id"]))
        {
            // On récupère toutes les commandes du client dans l'ordre de la plus récente à la plus ancienne
            $commandes = Commande::where('client_id', '=', $_SESSION["id"])->orderByDesc('dateheure')->get();

            // On vérifie si le panier est vide ou non pour l'afficher ou non
            if (isset($_SESSION["panier"]))
            {
                $produitsDansPanier = produit::where('id', 'in', $_SESSION["panier"])->get();
                session_abort();
                $panier = [];
                // On ajoute chaque produit du panier à la variable panier
                foreach ($_SESSION["panier"] as $produit)
                {
                    $produit = produit::where('id', '=', $produit)->first();
                    array_push($panier, $produit);
                }

                session_abort();
                // On retourne les variables qui ne sont pas vide
                return view('commandeV',["commandes"=>$commandes,'produits'=>$panier]);
            }
            else
            {
                session_abort();
                // On retourne les commandes
                return view('commandeV',["commandes"=>$commandes,]);
            }
        }
        else
        {
            session_abort();
            return redirect()->route('connexion');
        }
    }

    // On affiche le panier
    public function panier()
    {
        session_start();
        // On vérifie si le panier existe ou non
        if (isset($_SESSION["panier"]))
        {
            $produitsDansPanier = produit::where('id', 'in', $_SESSION["panier"])->get();
            session_abort();
            $panier = [];
            // On ajoute chaque produit du panier dans la variable panier
            foreach ($_SESSION["panier"] as $produit)
            {
                $produit = produit::where('id', '=', $produit)->first();
                array_push($panier, $produit);
            }

            return view('panierV', ['produits'=>$panier]);
        }
        else
        {
            return view('panierV');
        }
    }

    // On ajoute un produit au panier
    public function ajouterProduit(Request $request)
    {
        session_start();
        // On répète l'opération pour chaque produit du panier
        foreach ($_SESSION['panier'] as $key => $produit)
        {
            // On vérifie si le produit est déjà dans le panier
            if ($produit == $request->produit)
            {
                // On ajoute la quantité du produit au panier
                $_SESSION['panierQuantite'][$key] += $request->quantite;
                // On renvoie à la page du produit
                return redirect()->route('produit',['id'=>$request->produit]);
            }
        }
        // On ajoute le produit et sa quantité au panier
        $_SESSION['panier'][] = $request->produit;
        $_SESSION['panierQuantite'][] = $request->quantite;

        return redirect()->route('produit',['id'=>$request->produit]);
    }

    // Valide le panier et crée une commande
    public function commander()
    {
        // Crée la commande à  partir du panier
        session_start();
        $commande = new Commande();
        $mtn = date('Y-m-d H:i:s', time());
        $demain = date('Y-m-d H:i:s', strtotime('+2 days', strtotime($mtn)));
        $commande->dateheure = $mtn;
        $commande->dateheureretrait = $demain;
        $commande->prepareok = 0;
        $commande->livreok = 0;
        $commande->client_id = $_SESSION["id"];
        $commande->save();

        // Crée les données dans la table associative commande_produit pour chaque produit du panier
        for ($i = 0; $i < count($_SESSION["panier"]);$i++)
        {
            $commandeProduit = new CommandeProduit();
            $commandeProduit->commande_id = $commande->id;
            $commandeProduit->produit_id = $_SESSION["panier"][$i];
            $commandeProduit->quantite = $_SESSION["panierQuantite"][$i];
            $commandeProduit->save();
        }
        
        // Vide le panier
        $_SESSION['panier'] = [];
        $_SESSION['panierQuantite'] = [];
        return redirect()->route('commande');
    }

    // Vide le panier
    public function viderPanier()
    {
        session_start();
        $_SESSION['panier'] = [];
        $_SESSION['panierQuantite'] = [];

        return redirect()->route('panier');
    }

    // Retire du panier le produit séléctionné
    public function retirerProduit(int $id)
    {
        session_start();
        $newPanier = [];
        $newPanierQuantite = [];
        // On retire le produit du panier
        // On répète l'opération pour chaque produit du panier
        for ($i = 0; $i < count($_SESSION['panier']); $i++)
        {
            // On vérifie si le produit n'est pas celui à retirer
            if ($_SESSION['panier'][$i] != $id)
            {
                $newPanier[] = $_SESSION['panier'][$i];
                $newPanierQuantite[] = $_SESSION['panierQuantite'][$i];
            }
        }
        // On remplace le panier par le nouveau panier
        $_SESSION['panier'] = array_values($newPanier);
        $_SESSION['panierQuantite'] = array_values($newPanierQuantite);

        return redirect()->route('panier');
    }
}
