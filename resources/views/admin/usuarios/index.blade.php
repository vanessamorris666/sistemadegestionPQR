<div>
    <!-- Botón para crear nuevo -->
    <div class="mb-4 flex justify-end">
        <button type="button" 
                onclick="abrirModalCrear()"
                class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition">
            + Nuevo Inspector
        </button>
    </div>

    <!-- Tabla de usuarios -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
            <thead class="bg-red-100">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">ID</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Nombre</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Correo</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Estado</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Disponible</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-red-800">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm">{{ $usuario->id }}</td>
                        <td class="px-4 py-3 text-sm">{{ $usuario->name }}</td>
                        <td class="px-4 py-3 text-sm">{{ $usuario->email }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if($usuario->is_active)
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Activo</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">Inactivo</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @if($usuario->inspector)
                                @if($usuario->inspector->disponible)
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Sí</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">No</span>
                                @endif
                            @else
                                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs">N/A</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <button type="button" 
                                    onclick="abrirModalEditar({{ $usuario->id }})"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg text-xs transition">
                                Editar
                            </button>
                            <button type="button" 
                                    onclick="confirmarEliminar({{ $usuario->id }}, '{{ $usuario->name }}')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-xs transition ml-1">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                            No hay inspectores registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal para crear/editar -->
<div id="modalUsuario" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
        <div class="bg-red-700 px-6 py-4 rounded-t-lg flex justify-between items-center">
            <h3 id="modalTitulo" class="text-white font-bold text-lg">Nuevo Inspector</h3>
            <button type="button" onclick="cerrarModal()" class="text-white hover:text-gray-200 text-2xl leading-none">&times;</button>
        </div>
        <form id="formUsuario" method="POST">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Nombre completo</label>
                    <input type="text" name="name" id="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Correo electrónico</label>
                    <input type="email" name="email" id="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Contraseña</label>
                    <input type="password" name="password" id="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <p class="text-xs text-gray-500 mt-1" id="passwordHelp">Mínimo 6 caracteres. Déjalo en blanco para mantener la actual.</p>
                </div>
                <div id="disponibleDiv" class="hidden">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="disponible" id="disponible" value="1" class="mr-2">
                        <span class="text-gray-700">Disponible para recibir quejas</span>
                    </label>
                </div>
                <div id="activoDiv" class="hidden">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" class="mr-2">
                        <span class="text-gray-700">Cuenta activa</span>
                    </label>
                </div>
            </div>
            <div class="bg-gray-100 px-6 py-4 rounded-b-lg flex justify-end gap-3">
                <button type="button" onclick="cerrarModal()" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">
                    Cancelar
                </button>
                <button type="submit" class="bg-red-700 hover:bg-red-800 text-white px-4 py-2 rounded-lg">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('modalUsuario');
    const form = document.getElementById('formUsuario');
    const methodField = document.getElementById('methodField');

    function abrirModalCrear() {
        document.getElementById('modalTitulo').textContent = 'Nuevo Inspector';
        document.getElementById('name').value = '';
        document.getElementById('email').value = '';
        document.getElementById('password').value = '';
        document.getElementById('password').required = true;
        document.getElementById('passwordHelp').textContent = 'Mínimo 6 caracteres.';
        document.getElementById('disponibleDiv').classList.add('hidden');
        document.getElementById('activoDiv').classList.add('hidden');
        methodField.value = 'POST';
        form.action = "{{ route('admin.usuarios.store') }}";
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function abrirModalEditar(id) {
    fetch(`/admin/usuarios/${id}/edit`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        document.getElementById('modalTitulo').textContent = 'Editar Inspector';
        document.getElementById('name').value = data.name;
        document.getElementById('email').value = data.email;
        document.getElementById('password').value = '';
        document.getElementById('password').required = false;
        document.getElementById('passwordHelp').textContent = 'Déjalo en blanco para mantener la actual.';
        document.getElementById('disponible').checked = data.disponible === true;
        document.getElementById('is_active').checked = data.is_active === true;
        document.getElementById('disponibleDiv').classList.remove('hidden');
        document.getElementById('activoDiv').classList.remove('hidden');
        methodField.value = 'PUT';
        form.action = `/admin/usuarios/${id}`;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    })
    .catch(error => {
        console.error('Error al cargar el usuario:', error);
        alert('❌ Error al cargar los datos del inspector. Revisa la consola para más detalles.');
    });
}

    function cerrarModal() {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    function confirmarEliminar(id, nombre) {
        if (confirm(`¿Eliminar al inspector "${nombre}"?\nEsta acción no se puede deshacer.`)) {
            const formEliminar = document.createElement('form');
            formEliminar.method = 'POST';
            formEliminar.action = `/admin/usuarios/${id}`;
            formEliminar.innerHTML = '@csrf <input type="hidden" name="_method" value="DELETE">';
            document.body.appendChild(formEliminar);
            formEliminar.submit();
        }
    }

    // Cerrar modal clic fuera
    modal.addEventListener('click', function(e) {
        if (e.target === modal) cerrarModal();
    });
</script>

@if(session('success'))
<script>alert('✅ {{ session('success') }}');</script>
@endif
@if(session('error'))
<script>alert('❌ {{ session('error') }}');</script>
@endif