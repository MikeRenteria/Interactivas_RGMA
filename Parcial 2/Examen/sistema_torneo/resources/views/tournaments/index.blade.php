<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Torneos Disponibles</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($tournaments as $tournament)
                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-gray-800">{{ $tournament->name }}</h3>
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $tournament->sport_or_game }}</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($tournament->description, 100, '...') }}</p>
                        
                        <div class="text-sm text-gray-500 mb-4">
                            <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($tournament->event_date)->format('d/m/Y H:i') }}</p>
                            <p><strong>Cupo:</strong> {{ $tournament->enrollments_count }} / {{ $tournament->capacity }} lugares</p>
                        </div>

                        <a href="{{ route('tournaments.show', $tournament) }}" class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            Ver Detalle
                        </a>
                    </div>
                @empty
                    <div class="col-span-3 bg-white p-6 text-center text-gray-500 rounded shadow">
                        No hay torneos disponibles en este momento.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>