<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $tournament->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            <div class="bg-white p-6 rounded shadow mb-6">
                <h3 class="text-2xl font-bold mb-2">{{ $tournament->name }}</h3>
                <p class="text-gray-600 mb-4">{{ $tournament->description ?? 'Sin descripción disponible.' }}</p>
                <div class="grid grid-cols-2 gap-4 text-sm mb-6">
                    <div><strong>Deporte/Juego:</strong> {{ $tournament->sport_or_game }}</div>
                    <div><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($tournament->event_date)->format('d/m/Y H:i') }}</div>
                    <div><strong>Lugares ocupados:</strong> {{ $tournament->users->count() }} / {{ $tournament->capacity }}</div>
                    <div><strong>Estado:</strong> {{ $tournament->status === 'open' ? 'Abierto' : 'Cerrado' }}</div>
                </div>

                @auth
                    @if(Auth::user()->role === 'player')
                        @if($isEnrolled)
                            <div class="bg-green-50 border border-green-200 text-green-800 p-3 rounded font-semibold text-center mb-2">
                                ✓ Ya estás inscrito en este torneo
                            </div>
                        @else
                            <form action="{{ route('tournaments.enroll', $tournament) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    Inscribirme
                                </button>
                            </form>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block text-center bg-gray-600 text-white py-2 rounded">
                        Inicia sesión como Jugador para inscribirte
                    </a>
                @endauth
            </div>

            <!-- Lista de Participantes Inscritos -->
            <div class="bg-white p-6 rounded shadow">
                <h4 class="font-bold text-lg mb-4">Lista de Participantes ({{ $tournament->users->count() }})</h4>
                <ul class="divide-y divide-gray-200">
                    @forelse($tournament->users as $user)
                        <li class="py-2 flex justify-between items-center">
                            <span>{{ $user->name }}</span>
                            @if(Auth::check() && Auth::user()->role === 'admin')
                                <form action="{{ route('admin.tournaments.removeUser', [$tournament, $user->id]) }}" method="POST" onsubmit="return confirm('¿Dar de baja a este jugador?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 text-sm hover:underline">Dar de baja</button>
                                </form>
                            @endif
                        </li>
                    @empty
                        <li class="text-gray-500 py-2">Aún no hay participantes inscritos.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>