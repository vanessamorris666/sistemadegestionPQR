@extends('layouts.plantilla')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-7xl">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            
            <!-- Título -->
            <div class="bg-red-700 py-4">
                <h1 class="text-white text-2xl font-bold text-center">Mis Quejas Asignadas</h1>
            </div>

            <div class="p-6">
                <!-- Filtros -->
                <form method="GET" action="{{ route('inspector.quejas') }}" class="mb-6">
                    <div class="flex flex-wrap gap-4 items-end">
                        <div class="w-64">
                            <label class="block text-gray-700 text-sm font-medium mb-1">Filtrar por estado</label>
                            <select name="estado" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                <option value="">Todos</option>
                                <option value="recibida" {{ request('estado') == 'recibida' ? 'selected' : '' }}>Recibida</option>
                                <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                                <option value="resuelta" {{ request('estado') == 'resuelta' ? 'selected' : '' }}>Resuelta</option>
                                <option value="cerrada" {{ request('estado') == 'cerrada' ? 'selected' : '' }}>Cerrada</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="bg-red-700 text-white px-4 py-2 rounded-lg hover:bg-red-800">
                                Filtrar
                            </button>
                        </div>
                        @if(request()->has('estado'))
                        <div>
                            <a href="{{ route('inspector.quejas') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                                Limpiar
                            </a>
                        </div>
                        @endif
                    </div>
                </form>

                <!-- Tabla de quejas -->
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                        <thead class="bg-red-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Radicado</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Ciudadano</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Cédula</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Teléfono</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Tipo</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Descripción</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Estado</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Fecha</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Acciones</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Notas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($quejas as $queja)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm font-mono">{{ $queja->radicado }}</td>
                                <td class="px-4 py-3 text-sm">{{ $queja->ciudadano->nombre }}</td>
                                <td class="px-4 py-3 text-sm">{{ $queja->ciudadano->cedula }}</td>
                                <td class="px-4 py-3 text-sm">{{ $queja->ciudadano->telefono ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm capitalize">{{ $queja->tipo_solicitud }}</td>
                                <td class="px-4 py-3 text-sm">
                                    {{ Str::limit($queja->descripcion, 60) }}
                                    @if(strlen($queja->descripcion) > 60)
                                        <button type="button" onclick="verDetalles({{ $queja->id }})" class="text-blue-600 text-xs hover:underline ml-1">ver más</button>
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
                                    <button type="button" 
                                            onclick="abrirModalEstado({{ $queja->id }}, '{{ $queja->estado_actual }}')"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg text-xs transition">
                                        Cambiar Estado
                                    </button>
                                    <button type="button" 
                                            onclick="verDetalles({{ $queja->id }})"
                                            class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded-lg text-xs transition ml-1">
                                        Ver
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-sm">
    <button type="button" 
            onclick="abrirChat({{ $queja->id }}, '{{ $queja->radicado }}')"
            class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1 rounded-lg text-xs transition">
        💬 Ver Chat
    </button>
</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-4 py-6 text-center text-gray-500">
                                    No tienes quejas asignadas.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="mt-6">
                    {{ $quejas->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para cambiar estado -->
<div id="modalEstado" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <div class="bg-red-700 px-6 py-4 rounded-t-lg flex justify-between items-center">
            <h3 class="text-white font-bold text-lg">Cambiar Estado</h3>
            <button type="button" onclick="cerrarModalEstado()" class="text-white hover:text-gray-200 text-2xl leading-none">&times;</button>
        </div>
        <form id="formEstado" method="POST">
            @csrf
            <div class="p-6">
                <p class="text-gray-600 mb-4">Queja: <span id="radicadoEstado" class="font-mono font-bold"></span></p>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Nuevo estado</label>
                    <select name="estado" id="selectEstado" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                        <option value="recibida">Recibida</option>
                        <option value="en_proceso">En proceso</option>
                        <option value="resuelta">Resuelta</option>
                    </select>
                </div>
            </div>
            <div class="bg-gray-100 px-6 py-4 rounded-b-lg flex justify-end gap-3">
                <button type="button" onclick="cerrarModalEstado()" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">
                    Cancelar
                </button>
                <button type="submit" class="bg-red-700 hover:bg-red-800 text-white px-4 py-2 rounded-lg">
                    Actualizar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal para ver detalles de la queja -->
<div id="modalDetalles" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl mx-4 max-h-[90vh] overflow-y-auto">
        <div class="bg-red-700 px-6 py-4 rounded-t-lg flex justify-between items-center sticky top-0">
            <h3 class="text-white font-bold text-lg">Detalles de la Queja</h3>
            <button type="button" onclick="cerrarModalDetalles()" class="text-white hover:text-gray-200 text-2xl leading-none">&times;</button>
        </div>
        <div id="detallesContenido" class="p-6">
            <!-- Cargado dinámicamente -->
        </div>
    </div>
</div>

<script>
    let quejaIdActual = null;

    function abrirModalEstado(id, estadoActual) {
        quejaIdActual = id;
        const modal = document.getElementById('modalEstado');
        const form = document.getElementById('formEstado');
        const select = document.getElementById('selectEstado');
        
        form.action = `/inspector/quejas/${id}/cambiar-estado`;
        select.value = estadoActual;
        
        // Deshabilitar la opción 'Resuelta' si el estado actual es 'Recibida'
        const optionResuelta = select.querySelector('option[value="resuelta"]');
        if (estadoActual === 'recibida') {
            optionResuelta.disabled = true;
        } else {
            optionResuelta.disabled = false;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function cerrarModalEstado() {
        document.getElementById('modalEstado').classList.remove('flex');
        document.getElementById('modalEstado').classList.add('hidden');
    }

    function verDetalles(id) {
        fetch(`/inspector/quejas/${id}/detalles`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            const contenido = `
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs text-gray-500">Radicado</label>
                            <p class="font-mono font-bold">${data.radicado}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Estado</label>
                            <p class="capitalize font-semibold">${data.estado_actual}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Ciudadano</label>
                            <p>${data.ciudadano.nombre}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Cédula</label>
                            <p>${data.ciudadano.cedula}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Teléfono</label>
                            <p>${data.ciudadano.telefono || '-'}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Tipo</label>
                            <p class="capitalize">${data.tipo_solicitud}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Fecha radicado</label>
                            <p>${new Date(data.created_at).toLocaleDateString()}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Fecha resolución</label>
                            <p>${data.fecha_resolucion ? new Date(data.fecha_resolucion).toLocaleDateString() : '-'}</p>
                        </div>
                    </div>
                    
                    <div>
                        <label class="text-xs text-gray-500">Descripción completa</label>
                        <p class="text-sm bg-gray-50 p-3 rounded-lg mt-1">${data.descripcion}</p>
                    </div>
                    
                    <div>
                        <label class="text-xs text-gray-500">Historial de cambios</label>
                        <div class="mt-2 space-y-2">
                            ${data.historial_estados && data.historial_estados.length > 0 ? 
                                data.historial_estados.map(h => `
                                    <div class="text-sm border-l-4 border-red-300 pl-3 py-1">
                                        <span class="font-medium">${h.estado_anterior || 'Inicio'}</span> 
                                        → <span class="font-medium">${h.estado_nuevo}</span>
                                        <span class="text-gray-500 text-xs ml-2">
                                            ${new Date(h.created_at).toLocaleString()}
                                        </span>
                                    </div>
                                `).join('') : 
                                '<p class="text-gray-500 text-sm">No hay cambios registrados.</p>'
                            }
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('detallesContenido').innerHTML = contenido;
            document.getElementById('modalDetalles').classList.remove('hidden');
            document.getElementById('modalDetalles').classList.add('flex');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ Error al cargar los detalles de la queja.');
        });
    }

    function cerrarModalDetalles() {
        document.getElementById('modalDetalles').classList.remove('flex');
        document.getElementById('modalDetalles').classList.add('hidden');
    }

    // Cerrar modales al hacer clic fuera
    document.getElementById('modalEstado').addEventListener('click', function(e) {
        if (e.target === this) cerrarModalEstado();
    });
    document.getElementById('modalDetalles').addEventListener('click', function(e) {
        if (e.target === this) cerrarModalDetalles();
    });
</script>

@if(session('success'))
<script>alert('✅ {{ session('success') }}');</script>
@endif
@if(session('error'))
<script>alert('❌ {{ session('error') }}');</script>
@endif

<!-- Modal de Chat -->
<div id="modalChat" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] flex flex-col">
        <div class="bg-purple-700 px-6 py-4 rounded-t-lg flex justify-between items-center">
            <h3 class="text-white font-bold text-lg">💬 Conversación</h3>
            <div>
                <span id="chatRadicado" class="text-purple-200 text-sm mr-4 font-mono"></span>
                <button type="button" onclick="cerrarChat()" class="text-white hover:text-gray-200 text-2xl leading-none">&times;</button>
            </div>
        </div>
        
        <!-- Contenedor de mensajes (tipo chat) -->
        <div id="chatMensajes" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50 min-h-[400px] max-h-[500px]">
            <!-- Los mensajes se cargarán dinámicamente -->
        </div>
        
        <!-- Formulario para enviar mensaje -->
        <div class="border-t p-4 bg-white rounded-b-lg">
            <form id="formEnviarMensaje" onsubmit="enviarMensaje(event)">
                @csrf
                <input type="hidden" id="chatQuejaId" name="queja_id">
                <div class="flex gap-2">
                    <input type="text" 
                           id="chatMensajeInput" 
                           name="contenido" 
                           placeholder="Escribe tu mensaje..." 
                           class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none"
                           required>
                    <button type="submit" 
                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition">
                        Enviar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let chatQuejaIdActual = null;
    let chatInterval = null;
    
    function abrirChat(quejaId, radicado) {
        chatQuejaIdActual = quejaId;
        document.getElementById('chatRadicado').textContent = radicado;
        document.getElementById('chatQuejaId').value = quejaId;
        
        cargarConversacion(quejaId);
        
        const modal = document.getElementById('modalChat');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Actualizar mensajes cada 5 segundos
        if (chatInterval) clearInterval(chatInterval);
        chatInterval = setInterval(() => {
            if (chatQuejaIdActual) cargarConversacion(chatQuejaIdActual, true);
        }, 5000);
    }
    
    function cerrarChat() {
        const modal = document.getElementById('modalChat');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        if (chatInterval) {
            clearInterval(chatInterval);
            chatInterval = null;
        }
        chatQuejaIdActual = null;
    }
    
    function cargarConversacion(quejaId, mantenerScroll = false) {
        const scrollContainer = document.getElementById('chatMensajes');
        const wasScrolledToBottom = scrollContainer.scrollHeight - scrollContainer.scrollTop <= scrollContainer.clientHeight + 50;
        
        fetch(`/quejas/${quejaId}/conversacion`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('chatMensajes');
            const userId = {{ auth()->id() }};
            
            if (data.length === 0) {
                container.innerHTML = '<div class="text-center text-gray-500 py-8">No hay mensajes. Escribe el primero.</div>';
                return;
            }
            
            let html = '';
            data.forEach(nota => {
                const esMio = nota.user_id === userId;
                const nombreUsuario = nota.user.name;
                const rol = nota.user.role === 'admin' ? '👑 Admin' : '👮 Inspector';
                
                if (esMio) {
                    html += `
                        <div class="flex justify-end">
                            <div class="bg-purple-600 text-white rounded-lg rounded-tr-none px-4 py-2 max-w-[70%]">
                                <div class="text-xs opacity-75 mb-1">${rol} - ${nombreUsuario}</div>
                                <p class="text-sm">${escapeHtml(nota.contenido)}</p>
                                <div class="text-xs opacity-50 text-right mt-1">${new Date(nota.created_at).toLocaleTimeString()}</div>
                            </div>
                        </div>
                    `;
                } else {
                    html += `
                        <div class="flex justify-start">
                            <div class="bg-gray-200 text-gray-800 rounded-lg rounded-tl-none px-4 py-2 max-w-[70%]">
                                <div class="text-xs text-purple-600 font-semibold mb-1">${rol} - ${nombreUsuario}</div>
                                <p class="text-sm">${escapeHtml(nota.contenido)}</p>
                                <div class="text-xs opacity-50 text-right mt-1">${new Date(nota.created_at).toLocaleTimeString()}</div>
                            </div>
                        </div>
                    `;
                }
            });
            container.innerHTML = html;
            
            if (!mantenerScroll || wasScrolledToBottom) {
                container.scrollTop = container.scrollHeight;
            }
        })
        .catch(error => {
            console.error('Error al cargar conversación:', error);
        });
    }
    
    function enviarMensaje(event) {
        event.preventDefault();
        const quejaId = document.getElementById('chatQuejaId').value;
        const contenido = document.getElementById('chatMensajeInput').value;
        
        if (!contenido.trim()) return;
        
        fetch(`/quejas/${quejaId}/notas`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ contenido: contenido })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('chatMensajeInput').value = '';
                cargarConversacion(quejaId);
            } else {
                alert('Error: ' + (data.error || 'No se pudo enviar el mensaje'));
            }
        })
        .catch(error => {
            console.error('Error al enviar mensaje:', error);
            alert('Error al enviar el mensaje');
        });
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Cerrar modal al hacer clic fuera
    document.getElementById('modalChat').addEventListener('click', function(e) {
        if (e.target === this) cerrarChat();
    });
</script>
@endsection