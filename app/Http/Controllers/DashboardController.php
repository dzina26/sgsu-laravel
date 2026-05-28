<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Memoire;
use Illuminate\Support\Facades\Schema;
use Illuminate\Notifications\DatabaseNotification;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $memoire = Memoire::with([
                'observations',
                'encadreur',
                'soutenance'
            ])
            ->where('user_id', $user->id)
            ->latest()
            ->first();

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

        $observationsNonLues = $memoire
            ? $memoire->observations->where('lu', false)->count()
            : 0;

        return view('dashboard.etudiant', compact(
            'memoire',
            'notifications',
            'unreadCount',
            'observationsNonLues'
        ));
    }
}