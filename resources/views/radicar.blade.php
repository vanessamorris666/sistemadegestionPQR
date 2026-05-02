@extends('layouts.plantilla')

@section('content')
@if(session('success'))
<script>
    alert('✅ ¡Queja radicada exitosamente!\nNúmero de radicado: {{ session('radicado') }}\nGuarde este número para hacer seguimiento.');
    window.location.href = "{{ route('index') }}";
</script>
@endif
<div class="flex justify-center">
    <div class="w-full max-w-3xl">
        <!-- Tarjeta blanca con sombra grande -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            
            <!-- Título rojo centrado -->
            <div class="bg-red-700 py-4">
                <h1 class="text-white text-2xl font-bold text-center">Radicación de PQR</h1>
            </div>

            <!-- Formulario -->
            <form method="POST" action="{{ route('radicar.store') }}" class="p-8">
                @csrf

                <!-- Datos personales -->
                <div class="mb-6">
                    <h2 class="text-red-700 font-semibold text-lg border-l-4 border-red-700 pl-3 mb-4">Datos personales</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="nombres" class="block text-gray-700 font-medium mb-1">Nombres completos *</label>
                            <input type="text" 
                                   name="nombres" 
                                   id="nombres" 
                                   value="{{ old('nombres') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"
                                   required>
                            @error('nombres')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="cedula" class="block text-gray-700 font-medium mb-1">Cédula *</label>
                            <input type="text" 
                                   name="cedula" 
                                   id="cedula" 
                                   value="{{ old('cedula') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"
                                   required>
                            @error('cedula')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="telefono" class="block text-gray-700 font-medium mb-1">Teléfono (opcional)</label>
                            <input type="tel" 
                                   name="telefono" 
                                   id="telefono" 
                                   value="{{ old('telefono') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none">
                            @error('telefono')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Datos de radicado -->
                <div class="mb-8">
                    <h2 class="text-red-700 font-semibold text-lg border-l-4 border-red-700 pl-3 mb-4">Datos de radicado</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="tipo_solicitud" class="block text-gray-700 font-medium mb-1">Tipo de solicitud *</label>
                            <select name="tipo_solicitud" 
                                    id="tipo_solicitud" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"
                                    required>
                                <option value="">Seleccione una opción</option>
                                <option value="petición" {{ old('tipo_solicitud') == 'petición' ? 'selected' : '' }}>Petición</option>
                                <option value="queja" {{ old('tipo_solicitud') == 'queja' ? 'selected' : '' }}>Queja</option>
                                <option value="reclamo" {{ old('tipo_solicitud') == 'reclamo' ? 'selected' : '' }}>Reclamo</option>
                            </select>
                            @error('tipo_solicitud')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="descripcion" class="block text-gray-700 font-medium mb-1">Descripción *</label>
                            <textarea name="descripcion" 
                                      id="descripcion" 
                                      rows="5"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"
                                      required>{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-gray-400 text-xs mt-1">Mínimo 10 caracteres. Describa detalladamente su solicitud.</p>
                        </div>
                    </div>
                </div>

                <!-- Botón enviar -->
                <div class="flex justify-center">
                    <button type="submit" 
                            class="bg-red-700 hover:bg-red-800 text-white font-bold py-3 px-12 rounded-lg shadow-md transition duration-200 transform hover:scale-105">
                        Enviar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection