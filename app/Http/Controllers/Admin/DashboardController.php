<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Option;
use App\Models\Property;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord administratif.
     */
    public function index()
    {
        // Compte le nombre total de biens immobiliers.
        $totalProperties = Property::count();

        // Compte les biens qui ne sont pas encore vendus.
        $availableProperties = Property::where('sold', false)->count();

        // Compte les biens déjà vendus.
        $soldProperties = Property::where('sold', true)->count();

        // Compte le nombre total d'options disponibles.
        $totalOptions = Option::count();

        // Récupère les 5 derniers biens avec leurs images en une requête optimisée.
        $latestProperties = Property::with('pictures')
             ->latest()
              ->take(5)
              ->get();
        // Transmet toutes les statistiques à la vue.
        return view('admin.dashboard', compact(
            'totalProperties',
            'availableProperties',
            'soldProperties',
            'totalOptions',
            'latestProperties'
        ));
    }
}
