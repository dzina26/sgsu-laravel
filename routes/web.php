<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemoireController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\EncadreurController;
use App\Http\Controllers\ResponsableController;

use App\Models\Memoire;
use App\Models\Soutenance;
use App\Models\Jury;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('home.index'));

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| ROUTES PROTÉGÉES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD GLOBAL
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | ÉTUDIANT
    |--------------------------------------------------------------------------
    */
    Route::prefix('etudiant')->name('etudiant.')->group(function () {

        Route::get('/dashboard', [StudentDashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('/memoire', [MemoireController::class, 'store'])
            ->name('memoire.store');

        Route::post('/memoire/upload', [MemoireController::class, 'upload'])
            ->name('memoire.upload');
    });

    /*
    |--------------------------------------------------------------------------
    | RESPONSABLE
    |--------------------------------------------------------------------------
    */
    Route::prefix('responsable')->name('responsable.')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [ResponsableController::class, 'dashboard'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | PAGE PROGRAMMATION
        |--------------------------------------------------------------------------
        */
        Route::get('/programmer', function () {
            return view('dashboard.programmer');
        })->name('programmer');

        /*
        |--------------------------------------------------------------------------
        | PROGRAMMER SOUTENANCE
        |--------------------------------------------------------------------------
        */
        Route::post('/programmer', function (Request $request) {

            $request->validate([
                'memoire_id'   => 'required|exists:memoires,id',
                'date_heure'   => 'required|date',
                'duree'        => 'required|integer',
                'salle_id'     => 'required|exists:salles,id',

                'president_id'  => 'required|exists:users,id',
                'directeur_id'  => 'required|exists:users,id',
                'rapporteur_id' => 'required|exists:users,id',
            ]);

            $jury = [
                $request->president_id,
                $request->directeur_id,
                $request->rapporteur_id,
            ];

            if (count(array_unique($jury)) < 3) {
                return back()->with('error', 'Un enseignant ne peut pas avoir deux rôles dans le jury.');
            }

            $memoire = Memoire::findOrFail($request->memoire_id);

            $soutenance = Soutenance::create([
                'memoire_id' => $memoire->id,
                'date_heure' => $request->date_heure,
                'duree'      => $request->duree,
                'salle_id'   => $request->salle_id,
                'statut'     => 'planifiee',
            ]);

            Jury::create([
                'soutenance_id' => $soutenance->id,
                'enseignant_id' => $request->president_id,
                'role_jury'     => 'president',
            ]);

            Jury::create([
                'soutenance_id' => $soutenance->id,
                'enseignant_id' => $request->directeur_id,
                'role_jury'     => 'directeur',
            ]);

            Jury::create([
                'soutenance_id' => $soutenance->id,
                'enseignant_id' => $request->rapporteur_id,
                'role_jury'     => 'rapporteur',
            ]);

            return back()->with('success', 'Soutenance programmée avec succès.');

        })->name('programmer.store');

        /*
        |--------------------------------------------------------------------------
        | AFFECTATION ENCADREUR
        |--------------------------------------------------------------------------
        */
        Route::post('/affecter', function (Request $request) {

            $request->validate([
                'memoire_id'   => 'required|exists:memoires,id',
                'encadreur_id' => 'required|exists:users,id',
            ]);

            Memoire::findOrFail($request->memoire_id)->update([
                'encadreur_id' => $request->encadreur_id
            ]);

            return back()->with('success', 'Encadreur affecté avec succès.');

        })->name('affecter');

        /*
        |--------------------------------------------------------------------------
        | ANNULER SOUTENANCE
        |--------------------------------------------------------------------------
        */
        Route::patch('/soutenance/{soutenance}/annuler', function (Soutenance $soutenance) {

            $soutenance->update([
                'statut' => 'annulee'
            ]);

            return back()->with('success', 'Soutenance annulée.');

        })->name('annuler');

    });

    /*
    |--------------------------------------------------------------------------
    | ENCADREUR
    |--------------------------------------------------------------------------
    */
    Route::prefix('encadreur')->name('encadreur.')->group(function () {

        Route::get('/dashboard', [EncadreurController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/memoire/{memoire}', [EncadreurController::class, 'voirMemoire'])
            ->name('memoire.voir');

        Route::post('/memoire/{memoire}/observation', [EncadreurController::class, 'ajouterObservation'])
            ->name('memoire.observation');

        Route::post('/memoire/{memoire}/valider', [EncadreurController::class, 'validerMemoire'])
            ->name('memoire.valider');

        Route::post('/memoire/{memoire}/rejeter', [EncadreurController::class, 'rejeterMemoire'])
            ->name('memoire.rejeter');
    });

});