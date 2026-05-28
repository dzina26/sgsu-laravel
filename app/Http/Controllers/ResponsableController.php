<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Memoire;
use App\Models\Soutenance;
use App\Models\Salle;

class ResponsableController extends Controller
{
    public function dashboard()
    {
        $responsable = auth()->user();

        /*
        |----------------------------------
        | ETUDIANTS
        |----------------------------------
        | ⚠️ On ne charge PAS memoie ici car relation non garantie
        */
        $etudiants = User::where('role', 'etudiant')->get();

        /*
        |----------------------------------
        | ENCADREURS
        |----------------------------------
        */
        $encadreurs = User::where('role', 'encadreur')
            ->withCount('memoiresEncadres')
            ->get();

        /*
        |----------------------------------
        | MEMOIRES
        |----------------------------------
        */
        $memoires = Memoire::with(['etudiant', 'encadreur', 'soutenance'])
            ->latest()
            ->get();

        $memoiresSansEncadreur = Memoire::whereNull('encadreur_id')
            ->with('etudiant')
            ->latest()
            ->get();

        $memoiresAPlannifier = Memoire::where('statut', 'valide')
            ->whereDoesntHave('soutenance')
            ->with(['etudiant', 'encadreur'])
            ->latest()
            ->get();

        /*
        |----------------------------------
        | SOUTENANCES
        |----------------------------------
        */
        $soutenances = Soutenance::with([
                'memoire.etudiant',
                'memoire.encadreur',
                'salle'
            ])
            ->latest()
            ->get();

        /*
        |----------------------------------
        | SALLES
        |----------------------------------
        */
        $salles = Salle::all();

        /*
        |----------------------------------
        | NOTIFICATIONS
        |----------------------------------
        */
        $notifications = auth()->user()->notifications ?? collect();

        /*
        |----------------------------------
        | STATS (SAFE - jamais null)
        |----------------------------------
        */
        $stats = [
            'total_etudiants'   => $etudiants->count(),
            'memoires_soumis'   => Memoire::count(),
            'memoires_valides'  => Memoire::where('statut', 'valide')->count(),
            'encadreurs'        => $encadreurs->count(),
            'sans_encadreur'    => $memoiresSansEncadreur->count(),
            'a_planifier'       => $memoiresAPlannifier->count(),
            'soutenances_plan'  => $soutenances->count(),
        ];

        return view('dashboard.responsable', compact(
            'responsable',
            'etudiants',
            'encadreurs',
            'memoires',
            'memoiresSansEncadreur',
            'memoiresAPlannifier',
            'soutenances',
            'salles',
            'stats',
            'notifications'
        ));
    }
}