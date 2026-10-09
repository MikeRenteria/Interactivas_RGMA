<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    // Listado de torneos para el Admin
    public function index()
    {
        $tournaments = Tournament::withCount('enrollments')->latest()->paginate(10);
        return view('admin.tournaments.index', compact('tournaments'));
    }

    // Formulario de creación
    public function create()
    {
        return view('admin.tournaments.create');
    }

    // Guardar nuevo torneo
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sport_or_game' => 'required|string|max:255',
            'event_date' => 'required|date|after:now',
            'capacity' => 'nullable|integer|min:2|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:open,closed',
        ], [
            'name.required' => 'El nombre del torneo es obligatorio.',
            'sport_or_game.required' => 'El deporte o juego es obligatorio.',
            'event_date.required' => 'La fecha del evento es obligatoria.',
            'event_date.after' => 'La fecha del torneo debe ser futura.',
            'capacity.min' => 'El cupo mínimo debe ser 2.',
            'capacity.max' => 'El cupo máximo no puede exceder 100.',
        ]);

        Tournament::create([
            'name' => $request->name,
            'sport_or_game' => $request->sport_or_game,
            'event_date' => $request->event_date,
            'capacity' => $request->capacity ?? 16,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.tournaments.index')->with('success', 'Torneo creado exitosamente.');
    }

    // Formulario de edición
    public function edit(Tournament $tournament)
    {
        return view('admin.tournaments.edit', compact('tournament'));
    }

    // Actualizar torneo con validación de cupo mínimo por inscritos
    public function update(Request $request, Tournament $tournament)
    {
        $currentEnrolled = $tournament->enrollments()->count();

        $request->validate([
            'name' => 'required|string|max:255',
            'sport_or_game' => 'required|string|max:255',
            'event_date' => 'required|date',
            'capacity' => 'required|integer|min:' . max(2, $currentEnrolled) . '|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:open,closed',
        ], [
            'capacity.min' => "El cupo no puede ser menor a $currentEnrolled (jugadores ya inscritos).",
            'event_date.required' => 'La fecha es obligatoria.',
        ]);

        $tournament->update($request->all());

        return redirect()->route('admin.tournaments.index')->with('success', 'Torneo actualizado exitosamente.');
    }

    // Eliminar torneo
    public function destroy(Tournament $tournament)
    {
        $tournament->delete(); // Elimina en cascada las inscripciones
        return redirect()->route('admin.tournaments.index')->with('success', 'Torneo eliminado correctamente.');
    }
}
