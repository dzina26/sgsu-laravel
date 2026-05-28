<?php

namespace App\Http\Controllers;

use App\Models\Memoire;
use Illuminate\Support\Facades\Schema;
use Illuminate\Notifications\DatabaseNotification;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        /*
        |---------------------------------------------------
        | MEMOIRE ETUDIANT
        |---------------------------------------------------
        */

        $memoire = Memoire::with([
                'observations.auteur',
                'encadreur',
                'soutenance'
            ])
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        /*
        |---------------------------------------------------
        | NOTIFICATIONS SAFE
        |---------------------------------------------------
        */

        if (Schema::hasTable('notifications')) {

            $notifications = DatabaseNotification::where('notifiable_id', $user->id)
                ->where('notifiable_type', get_class($user))
                ->latest()
                ->get();

            $unreadCount = DatabaseNotification::where('notifiable_id', $user->id)
                ->where('notifiable_type', get_class($user))
                ->whereNull('read_at')
                ->count();

        } else {

            $notifications = collect();
            $unreadCount = 0;
        }

        /*
        |---------------------------------------------------
        | OBSERVATIONS NON LUES
        |---------------------------------------------------
        */

        $observationsNonLues = 0;

        if ($memoire) {

            if ($memoire->observations) {

                $observationsNonLues = $memoire->observations
                    ->where('lu', false)
                    ->count();
            }
        }

        /*
        |---------------------------------------------------
        | VIEW
        |---------------------------------------------------
        */

        return view('dashboard.etudiant', [

            'memoire' => $memoire,

            'notifications' => $notifications,

            'unreadCount' => $unreadCount,

            'observationsNonLues' => $observationsNonLues,
        ]);
    }
}