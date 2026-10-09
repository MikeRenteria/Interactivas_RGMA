<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Crear Nuevo Torneo</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.tournaments.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nombre del Torneo *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded-md shadow-sm">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Juego o Deporte *</label>
                            <input type="text" name="sport_or_game" value="{{ old('sport_or_game') }}" class="w-full border-gray-300 rounded-md shadow-sm">
                            @error('sport_or_game') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Fecha y Hora *</label>
                            <input type="datetime-local" name="event_date" value="{{ old('event_date') }}" class="w-full border-gray-300 rounded-md shadow-sm">
                            @error('event_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Cupo (2 - 100)</label>
                            <input type="number" name="capacity" value="{{ old('capacity', 16) }}" min="2" max="100" class="w-full border-gray-300 rounded-md shadow-sm">
                            @error('capacity') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Estado *</label>
                            <select name="status" class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="open" {{ old('status') == 'open' ? 'selected' : '' }}>Abierto</option>
                                <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Cerrado</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Descripción (Opcional)</label>
                        <textarea name="description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.tournaments.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Guardar Torneo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>