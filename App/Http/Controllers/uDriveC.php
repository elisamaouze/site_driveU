<?php

namespace App\Http\Controllers;

class uDriveC extends Controller
{
    // Renvoie la page principale du site
    public function index()
    {
        return view('indexV');
    }
}