<?php

namespace App\Http\Controllers;

use App\Models\Association;
use App\Models\Domaine;

class HomeController extends Controller
{
    public function accueil()
    {
        return view('associations.accueil', [
            'associationsCount' => Association::count(),
            'domainesCount' => Domaine::count(),
        ]);
    }
}
