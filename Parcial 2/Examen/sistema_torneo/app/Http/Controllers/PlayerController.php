<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlayerController extends Controller
{
    // Listado de los torneos disponibles
    public function index()
    {
        $tournaments = Tournament::withCount('enrollments')
            ->where('status', 'open')
            ->where('event_date', '>', now())
            ->get()
            ->filter(function ($tournament) {
                return $tournament->enrollments_count < $tournament->capacity;
            })
            ->sortBy('event_date');

        return view('tournaments.index', compact('tournaments'));
    }

    // Detalles de un torneo con lista de participantes que ya se registraron
    public function show(Tournament $tournament)
    {
        $tournament->load('users');
        $isEnrolled = false;

        if (Auth::check()) {
            $isEnrolled = Enrollment::where('user_id', Auth::id())
                ->where('tournament_id', $tournament->id)
                ->exists();
        }

        return view('tournaments.show', compact('tournament', 'isEnrolled'));
    }

    // Inscribir al jugador autenticado 
    public function enroll(Tournament $tournament)
    {
        $user = Auth::user();

        // 1. Bloquear duplicados
        $alreadyEnrolled = Enrollment::where('user_id', $user->id)
            ->where('tournament_id', $tournament->id)
            ->exists();

        if ($alreadyEnrolled) {
            return back()->with('error', 'Ya estás inscrito en este torneo.');
        }

        // 2. Bloquear si está cerrado, lleno o fecha pasada
        if ($tournament->isClosedOrFull()) {
            return back()->with('error', 'No puedes inscribirte: el torneo está lleno, cerrado o ya finalizó.');
        }

        Enrollment::create([
            'user_id' => $user->id,
            'tournament_id' => $tournament->id,
        ]);

        return back()->with('success', '¡Te has inscrito exitosamente al torneo!');
    }

    // Ver "Mis Torneos"
    public function myTournaments()
    {
        $enrollments = Enrollment::with('tournament')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('tournaments.my_tournaments', compact('enrollments'));
    }

    // Cancelar inscripción
    public function cancelEnrollment(Tournament $tournament)
    {
        // Regla: Solo cancelar antes de la fecha del evento
        if ($tournament->event_date <= now()) {
            return back()->with('error', 'No puedes cancelar tu inscripción a un torneo que ya comenzó o finalizó.');
        }

        Enrollment::where('user_id', Auth::id())
            ->where('tournament_id', $tournament->id)
            ->delete();

        return back()->with('success', 'Inscripción cancelada. Se ha liberado un lugar.');
    }

    // si el Admin da de baja a un usuario inscrito
    public function removeUser(Tournament $tournament, $userId)
    {
        Enrollment::where('tournament_id', $tournament->id)
            ->where('user_id', $userId)
            ->delete();

        return back()->with('success', 'Jugador removido del torneo correctamente.');
    }
}
