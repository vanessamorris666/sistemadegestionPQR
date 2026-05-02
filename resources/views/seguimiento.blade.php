@extends('layouts.plantilla')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-6xl">
        <!-- Tarjeta blanca con sombra -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            
            <!-- Título -->
            <div class="bg-red-700 py-4">
                <h1 class="text-white text-2xl font-bold text-center">Consulte el estado de su PQR</h1>
            </div>

            <div class="p-8">
                <!-- Buscador por cédula -->
                <form method="GET" action="{{ route('seguimiento.consultar') }}" class="mb-8">
                    @csrf
                    <div class="flex flex-col md:flex-row gap-4 items-end">
                        <div class="flex-1">
                            <label for="cedula" class="block text-gray-700 font-medium mb-1">Número de cédula</label>
                            <input type="text" 
                                   name="cedula" 
                                   id="cedula" 
                                   value="{{ request('cedula') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"
                                   placeholder="Ej: 12345678">
                            @error('cedula')
                                <p class="text-red-600 text-sm mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <button type="submit" 
                                    class="bg-red-700 hover:bg-red-800 text-white font-semibold py-2 px-8 rounded-lg transition duration-200 shadow-md">
                                Buscar
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Resultados: Tabla de PQR -->
                @if(isset($quejas))
                    <hr class="my-6 border-gray-200">
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                            <thead class="bg-red-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800 border-b">Nombre</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800 border-b">Cédula</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800 border-b">Teléfono</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800 border-b">Tipo</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800 border-b">Inspector</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800 border-b">Estado</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800 border-b">Fecha radicado</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800 border-b">Fecha solución</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($quejas as $queja)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-3 text-sm">{{ $queja->ciudadano->nombre }}</td>
                                        <td class="px-4 py-3 text-sm">{{ $queja->ciudadano->cedula }}</td>
                                        <td class="px-4 py-3 text-sm">{{ $queja->ciudadano->telefono ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm capitalize">{{ $queja->tipo_solicitud }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            @if($queja->inspector && $queja->inspector->user)
                                                {{ $queja->inspector->user->name }}
                                            @else
                                                <span class="text-yellow-600 font-medium">Pendiente</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                                @if($queja->estado_actual == 'recibida') bg-yellow-100 text-yellow-800
                                                @elseif($queja->estado_actual == 'en_proceso') bg-blue-100 text-blue-800
                                                @elseif($queja->estado_actual == 'resuelta') bg-green-100 text-green-800
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ ucfirst($queja->estado_actual) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm">{{ $queja->created_at->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            @if($queja->fecha_resolucion)
                                                {{ \Carbon\Carbon::parse($queja->fecha_resolucion)->format('d/m/Y') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                            No se encontraron PQR asociadas a esta cédula.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection