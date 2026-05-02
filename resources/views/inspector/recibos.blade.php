@extends('layouts.plantilla')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-6xl">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            
            <!-- Título -->
            <div class="bg-red-700 py-4">
                <h1 class="text-white text-2xl font-bold text-center">Historial de Recibos</h1>
            </div>

            <div class="p-6">
                @if($multas->isEmpty())
                    <div class="text-center py-12 text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-lg font-medium">No hay recibos generados</p>
                        <p class="text-sm">Aún no has registrado ninguna multa. Las multas que registres aparecerán aquí.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                            <thead class="bg-red-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Radicado</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Ciudadano</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Infracción</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Monto</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Fecha</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($multas as $multa)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-mono">{{ $multa->queja->radicado }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $multa->queja->ciudadano->nombre }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $multa->infraccion->codigo }} - {{ $multa->infraccion->descripcion }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-green-700">${{ number_format($multa->monto_final, 2) }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $multa->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <a href="{{ route('inspector.recibos.ver', $multa->id) }}" 
                                           target="_blank"
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg text-xs transition inline-block">
                                            Ver Recibo
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Paginación -->
                    <div class="mt-6">
                        {{ $multas->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<script>alert('✅ {{ session('success') }}');</script>
@endif
@if(session('error'))
<script>alert('❌ {{ session('error') }}');</script>
@endif
@endsection