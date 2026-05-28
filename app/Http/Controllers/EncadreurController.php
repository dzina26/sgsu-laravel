<?php

namespace App\Http\Controllers;

use App\Models\Memoire;
use App\Models\Observation;
use App\Models\Soutenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class EncadreurController extends Controller
{
    public function dashboard()
    {
        $encadreur = Auth::user();

        $memoires = Memoire::with([
                'etudiant',
                'observations',
                'soutenance'
            ])
            ->where('encadreur_id', $encadreur->id)
            ->latest()
            ->get();

        $stats = [
            'total' => $memoires->count(),
            'soumis' => $memoires->whereIn('statut', ['soumis', 'en_revision'])->count(),
            'valides' => $memoires->where('statut', 'valide')->count(),
            'rejetes' => $memoires->where('statut', 'rejete')->count(),
            'progression_moy' => $memoires->count() > 0
                ? $memoires->avg('progression')
                : 0,
        ];

        $soutenances = Soutenance::with(['memoire.etudiant'])
            ->whereHas('memoire', function ($q) use ($encadreur) {
                $q->where('encadreur_id', $encadreur->id);
            })
            ->latest()
            ->get();

        $observationsRecentes = Observation::with(['memoire.etudiant'])
            ->whereHas('memoire', function ($q) use ($encadreur) {
                $q->where('encadreur_id', $encadreur->id);
            })
            ->latest()
            ->take(5)
            ->get();

        // NOTIFICATIONS SAFE
        if (Schema::hasTable('notifications')) {
            $notifications = $encadreur->unreadNotifications()
                ->latest()
                ->take(10)
                ->get();
        } else {
            $notifications = collect();
        }

        return view('dashboard.encadreur', compact(
            'encadreur',
            'memoires',
            'stats',
            'soutenances',
            'observationsRecentes',
            'notifications'
        ));
    }

    public function voirMemoire(Memoire $memoire)
    {
        if ($memoire->encadreur_id !== Auth::id()) abort(403);

        $memoire->load(['etudiant', 'observations', 'soutenance']);

        return view('encadreur.memoire-show', compact('memoire'));
    }

    public function ajouterObservation(Request $request, Memoire $memoire)
    {
        if ($memoire->encadreur_id !== Auth::id()) abort(403);

        $request->validate([
            'type' => 'required',
            'contenu' => 'required'
        ]);

        Observation::create([
            'memoire_id' => $memoire->id,
            'user_id' => Auth::id(),
            'type' => $request->type,
            'contenu' => $request->contenu,
        ]);

        return back()->with('success', 'Observation ajoutée.');
    }

    public function validerMemoire(Memoire $memoire)
    {
        if ($memoire->encadreur_id !== Auth::id()) abort(403);

        $memoire->update([
            'statut' => 'valide',
            'progression' => 100,
        ]);

        return back()->with('success', 'Mémoire validé.');
    }

    public function rejeterMemoire(Request $request, Memoire $memoire)
    {
        if ($memoire->encadreur_id !== Auth::id()) abort(403);

        $request->validate([
            'motif_rejet' => 'required'
        ]);

        $memoire->update([
            'statut' => 'rejete',
            'motif_rejet' => $request->motif_rejet,
        ]);

        return back()->with('success', 'Mémoire rejeté.');
    }

    public function updateProgression(Request $request, Memoire $memoire)
    {
        if ($memoire->encadreur_id !== Auth::id()) abort(403);

        $request->validate([
            'progression' => 'required|integer|min:0|max:100',
        ]);

        $memoire->update([
            'progression' => $request->progression,
        ]);

        return response()->json(['success' => true]);
    }

    public function marquerNotificationLue(Request $request)
    {
        if (Schema::hasTable('notifications')) {
            $notification = Auth::user()
                ->notifications()
                ->where('id', $request->id)
                ->first();

            if ($notification) {
                $notification->markAsRead();
            }
        }

        return response()->json(['success' => true]);
    }
}