@extends('layouts.plantilla')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-3xl">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            
            <!-- Título -->
            <div class="bg-red-700 py-4">
                <h1 class="text-white text-2xl font-bold text-center">Registrar Multa</h1>
            </div>

            <div class="p-8">
                <form method="POST" action="{{ route('inspector.multas.registrar.store') }}" class="space-y-6">
                    @csrf
                    
                    <!-- Seleccionar Queja -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Queja a multar *</label>
                        <select name="queja_id" id="queja_select" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500" required>
                            <option value="">-- Seleccione una queja --</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Solo se muestran quejas en proceso o resueltas sin multa previa.</p>
                    </div>
                    
                    <!-- Mostrar datos de la queja seleccionada -->
                    <div id="queja_info" class="bg-gray-50 p-4 rounded-lg hidden">
                        <p class="text-sm font-semibold mb-2">📋 Queja seleccionada:</p>
                        <div class="grid grid-cols-2 gap-2 text-sm">
                            <span class="text-gray-600">Radicado:</span>
                            <span id="info_radicado" class="font-mono"></span>
                            <span class="text-gray-600">Ciudadano:</span>
                            <span id="info_ciudadano"></span>
                            <span class="text-gray-600">Tipo:</span>
                            <span id="info_tipo" class="capitalize"></span>
                        </div>
                    </div>
                    
                    <!-- Seleccionar Infracción -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Infracción *</label>
                        <select name="infraccion_id" id="infraccion_select" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500" required>
                            <option value="">-- Seleccione una infracción --</option>
                            <!-- Se llenará con JavaScript -->
                        </select>
                    </div>
                    
                    <!-- Mostrar monto de la infracción seleccionada -->
                    <div id="infraccion_info" class="bg-green-50 p-4 rounded-lg hidden">
                        <p class="text-sm font-semibold mb-2">💰 Monto de la multa:</p>
                        <p class="text-2xl font-bold text-green-700" id="info_monto">$0.00</p>
                        <p class="text-xs text-gray-500 mt-1">El monto se calcula automáticamente según la infracción seleccionada.</p>
                    </div>
                    
                    <!-- Botón submit -->
                    <div class="flex justify-center pt-4">
                        <button type="submit" class="bg-red-700 hover:bg-red-800 text-white font-bold py-3 px-12 rounded-lg shadow-md transition">
                            Registrar Multa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const quejaSelect = document.getElementById('queja_select');
    const infraccionSelect = document.getElementById('infraccion_select');
    const quejaInfo = document.getElementById('queja_info');
    const infraccionInfo = document.getElementById('infraccion_info');
    const infoRadicado = document.getElementById('info_radicado');
    const infoCiudadano = document.getElementById('info_ciudadano');
    const infoTipo = document.getElementById('info_tipo');
    const infoMonto = document.getElementById('info_monto');
    
    // Cargar catálogo de infracciones al inicio
    fetch('/api/infracciones')
        .then(response => response.json())
        .then(data => {
            infraccionSelect.innerHTML = '<option value="">-- Seleccione una infracción --</option>';
            data.forEach(infraccion => {
                infraccionSelect.innerHTML += `<option value="${infraccion.id}" data-monto="${infraccion.monto_base}">${infraccion.codigo} - ${infraccion.descripcion} - $${parseFloat(infraccion.monto_base).toFixed(2)}</option>`;
            });
        })
        .catch(error => {
            console.error('Error al cargar infracciones:', error);
            infraccionSelect.innerHTML = '<option value="">Error al cargar infracciones</option>';
        });
    
    // Cargar quejas disponibles
    function cargarQuejasDisponibles() {
    fetch('/inspector/multas/quejas-disponibles')
        .then(response => response.json())
        .then(data => {
            quejaSelect.innerHTML = '<option value="">-- Seleccione una queja --</option>';
            data.forEach(queja => {
                quejaSelect.innerHTML += `<option value="${queja.id}" 
                    data-radicado="${queja.radicado}"
                    data-ciudadano="${queja.ciudadano_nombre}"
                    data-tipo="${queja.tipo_solicitud}">
                    ${queja.radicado} - ${queja.ciudadano_nombre}
                </option>`;
            });
        })
        .catch(error => {
            console.error('Error al cargar quejas:', error);
            quejaSelect.innerHTML = '<option value="">Error al cargar quejas disponibles</option>';
        });
}
    
    // Mostrar info de la queja seleccionada
    quejaSelect.addEventListener('change', function() {
    const selectedOption = quejaSelect.options[quejaSelect.selectedIndex];
    if (quejaSelect.value) {
        // Extraer datos de los atributos data-* o del texto
        const radicado = selectedOption.getAttribute('data-radicado') || '';
        const ciudadano = selectedOption.getAttribute('data-ciudadano') || '';
        const tipo = selectedOption.getAttribute('data-tipo') || '';
        
        infoRadicado.textContent = radicado;
        infoCiudadano.textContent = ciudadano;
        infoTipo.textContent = tipo;
        quejaInfo.classList.remove('hidden');
    } else {
        quejaInfo.classList.add('hidden');
    }
});
    
    // Mostrar monto de la infracción seleccionada
    infraccionSelect.addEventListener('change', function() {
        const selectedOption = infraccionSelect.options[infraccionSelect.selectedIndex];
        if (infraccionSelect.value) {
            const monto = selectedOption.getAttribute('data-monto');
            infoMonto.textContent = `$${parseFloat(monto).toFixed(2)}`;
            infraccionInfo.classList.remove('hidden');
        } else {
            infraccionInfo.classList.add('hidden');
        }
    });
    
    // Cargar quejas al iniciar
    cargarQuejasDisponibles();
</script>
@endsection