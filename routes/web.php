<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\uDriveC;
use App\Http\Controllers\ProduitC;
use App\Http\Controllers\MagasinC;
use App\Http\Controllers\CommandeC;
use App\Http\Controllers\ClientC;

// Page d'accueil
Route::get('/',             [uDriveC::class,'index'])->name('index');

// Pages affichant des produits
Route::get('/recherche',    [ProduitC::class,'recherche'])->name('recherche');
Route::get('/produit/{id}', [ProduitC::class,'produit'])->name('produit');
Route::get('/catalogue',    [ProduitC::class,'catalogue'])->name('catalogue');

// Pages affichant des magasins
Route::get('/magasins',     [MagasinC::class,'magasins'])->name('magasins');
Route::get('/magasin/{id}', [MagasinC::class,'magasin'])->name('magasin');
Route::post('changerMagasin',[MagasinC::class,'changerMagasin']);

// Pages affichant des commandes et le panier
Route::get('/commande',     [CommandeC::class,'commande'])->name('commande');
Route::get('/commander',    [CommandeC::class,'commander']);
Route::get('/panier',       [CommandeC::class,'panier'])->name('panier');
Route::get('/ajouterProduit',[CommandeC::class,'ajouterProduit']);
Route::get('/viderPanier',  [CommandeC::class,'viderPanier']);
Route::get('retirerProduit/{id}',[CommandeC::class,'retirerProduit']);

// Pages d'intéractions des utilisateurs
Route::get('/connexion',    [ClientC::class,'connexion'])->name('connexion');
Route::post('connecter',    [ClientC::class,'connecterClient']);
Route::get('/compte',       [ClientC::class,'compte'])->name('compte');
// ||
Route::get('/inscription',  [ClientC::class,'inscription'])->name('inscription');
Route::post('inscrire',     [ClientC::class,'ajouterClient']);
// ||
Route::get('deconnecter',   [ClientC::class,'deconnecterClient']);