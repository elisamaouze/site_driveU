<?php

namespace App\Http\Controllers;

session_start();

use Illuminate\Http\Request;
use App\Models\Client;

class ClientC extends Controller
{

    // Renvoie la page du compte actuellement connecté
    public function compte()
    {
        // Récupère les informations du client connecté
        $client = client::where('id','=',$_SESSION['id'])->first();
        session_abort();
        return view('compteV', ['client'=>$client]);
    }

    // Renvoie la page de connexion
    public function connexion()
    {
        session_abort();
        return view('connexionV');
    }

    // Renvoie la page d'inscription
    public function inscription()
    {
        session_abort();
        return view('inscriptionV');
    }

    // Ajoute un client à la base de données et le connecte
    public function ajouterClient(Request $request)
    {
        // Crée un nouveau client avec les informations rentrées
        $data = new Client();
        $data->nom = $request->nom;
        $data->prenom = $request->prenom;
        $data->adresse1 = $request->adresse;
        $data->adresse2 = "".$request->complementAdresse;
        $data->codepostal = $request->codePostal;
        $data->ville = $request->ville;
        $data->telephone = $request->telephone;
        $data->mail = $request->mail;
        $data->motpasse= $request->motDePasse;
        // Ajoute le client à la base de données
        $data->save();

        // Ajoute des informations dans les variables sessions

        // récupérer l'id de l'utilisateur et le mettre en variable session
        $_SESSION["id"] = $data->id;
        $_SESSION["mail"] = $request->mail;
        $_SESSION["nom"] = $request->nom;
        $_SESSION["prenom"] = $request->prenom;

        return redirect()->route('compte');
    }
    
    // Connecte l'utilisateur si les informations rentrées sont correctes
    public function connecterClient(Request $request)
    {
        // Récupère les informations du client correspondant aux informations rentrées
        $client = client::whereRaw("mail='".$request->mail."' and motpasse='".$request->motDePasse."'")->firstOrFail();
        
        // Ajoute des informations dans les variables sessions
        $_SESSION["id"]     = $client->id;
        $_SESSION["nom"]    = $client->nom;
        $_SESSION["prenom"] = $client->prenom;
        $_SESSION["mail"]   = $request->mail;
        $_SESSION["magasin"]= $client->magasin_id;
        $_SESSION["client"] = $client;
        
        return redirect()->route('compte');
    }

    // Vide les variables sessions afin de déconnecter l'utilisateur et de vider le panier
    public function deconnecterClient()
    {
        // Vide les variables sessions
        session_destroy();

        return redirect()->route('index');
    }
}