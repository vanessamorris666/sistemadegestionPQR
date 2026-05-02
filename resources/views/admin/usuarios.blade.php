@extends('layouts.plantilla')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-6xl">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            
            <!-- Título -->
            <div class="bg-red-700 py-4">
                <h1 class="text-white text-2xl font-bold text-center">Gestión de Usuarios</h1>
            </div>

            <div class="p-6">
                @if(request('tab', 'usuarios') == 'usuarios')
                    @include('admin.usuarios.index')
                @endif
            </div>
        </div>
        
    </div>
</div>
@endsection