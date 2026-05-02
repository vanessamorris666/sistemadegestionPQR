@extends('layouts.plantilla')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-5xl">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            
            <!-- Título -->
            <div class="bg-red-700 py-4">
                <h1 class="text-white text-2xl font-bold text-center">Catálogo de Infracciones</h1>
            </div>

            <div class="p-6">
                @if($infracciones->isEmpty())
                    <div class="text-center py-12 text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-lg font-medium">No hay infracciones registradas</p>
                        <p class="text-sm">El administrador debe cargar el catálogo de infracciones.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                            <thead class="bg-red-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Código</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Descripción</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Monto Base</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($infracciones as $infraccion)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-mono font-bold">{{ $infraccion->codigo }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $infraccion->descripcion }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-green-700">
                                        ${{ number_format($infraccion->monto_base, 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Contador de infracciones -->
                    <div class="mt-4 text-center text-sm text-gray-500">
                        Total de infracciones: {{ $infracciones->count() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection