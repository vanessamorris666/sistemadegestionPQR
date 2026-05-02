<?php

namespace App\Http\Controllers;

use App\Models\Ciudadano;
use App\Models\HistorialEstado;
use App\Models\Infraccion;
use App\Models\Inspector;
use App\Models\Multa;
use App\Models\Queja;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Nota;

class QuejaController extends Controller
{
    // Mostrar formulario de radicación
    public function create()
    {
        return view('radicar');
    }

    // Guardar la queja
    public function store(Request $request)
    {
        // Validar campos
        $validated = $request->validate([
            'nombres' => 'required|string|max:255',
            'cedula' => 'required|string|max:20',
            'telefono' => 'nullable|string|max:20',
            'tipo_solicitud' => 'required|in:petición,queja,reclamo',
            'descripcion' => 'required|string|min:10',
        ]);

        // Crear o buscar ciudadano por cédula
        $ciudadano = Ciudadano::firstOrCreate(
            ['cedula' => $validated['cedula']],
            [
                'nombre' => $validated['nombres'],
                'telefono' => $validated['telefono'] ?? null,
            ]
        );

        // Generar número de radicado
        $fecha = now()->format('Ymd');
        $ultimoRadicado = Queja::whereDate('created_at', today())->count();
        $numero = str_pad($ultimoRadicado + 1, 4, '0', STR_PAD_LEFT);
        $radicado = "ITTB-{$fecha}-{$numero}";

        // Crear la queja
        $queja = Queja::create([
            'radicado' => $radicado,
            'ciudadano_id' => $ciudadano->id,
            'tipo_solicitud' => $validated['tipo_solicitud'],
            'descripcion' => $validated['descripcion'],
            'estado_actual' => 'recibida',
            'inspector_id' => null,
        ]);

        // Si se asigna un inspector, actualizar la queja y registrar en historial de estados
        $inspector = Inspector::asignarInspectorDisponible();

        if ($inspector) {
            $queja->inspector_id = $inspector->id;
            $queja->fecha_asignacion = now();
            $queja->save();

            // Registrar en historial de estados
            HistorialEstado::create([
                'queja_id' => $queja->id,
                'estado_anterior' => 'recibida',
                'estado_nuevo' => 'recibida',
                'user_id' => 1,  // ID del admin por defecto, o puedes poner null
            ]);
        }

        // Redirigir con mensaje de éxito en sesión
        return redirect()->route('radicar.create')->with([
            'success' => true,
            'radicado' => $radicado
        ]);
    }

    // Mostrar historial completo para admin

    public function adminHistorial(Request $request)
    {
        $query = Queja::with(['ciudadano', 'inspector.user']);

        // Filtro por cédula si se envía
        if ($request->filled('cedula')) {
            $cedula = $request->cedula;
            $query->whereHas('ciudadano', function ($q) use ($cedula) {
                $q->where('cedula', 'like', "%$cedula%");
            });
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado_actual', $request->estado);
        }

        $quejas = $query->orderBy('created_at', 'desc')->paginate(15);
        $inspectores = Inspector::with('user')->where('disponible', true)->get();

        return view('admin.historial', compact('quejas', 'inspectores'));
    }

    public function testHistorial()
    {
        return view('admin.historial', ['quejas' => [], 'inspectores' => []]);
    }

    // Reasignar inspector a una queja
    public function reasignarInspector(Request $request, $id)
    {
        $request->validate([
            'inspector_id' => 'required|exists:inspectores,id'
        ]);

        $queja = Queja::findOrFail($id);
        $queja->inspector_id = $request->inspector_id;
        $queja->fecha_asignacion = now();
        $queja->save();

        // Registrar en historial
        HistorialEstado::create([
            'queja_id' => $queja->id,
            'estado_anterior' => $queja->estado_actual,
            'estado_nuevo' => $queja->estado_actual,
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Inspector reasignado correctamente');
    }

    // Mostrar seguimiento
    public function consultar(Request $request)
    {
        $request->validate([
            'cedula' => 'required|string'
        ], [
            'cedula.required' => 'El número de cédula es obligatorio para realizar la búsqueda.'
        ]);

        $ciudadano = Ciudadano::where('cedula', $request->cedula)->first();

        $quejas = $ciudadano 
            ? Queja::with(['inspector.user', 'multas'])
                ->where('ciudadano_id', $ciudadano->id)
                ->orderBy('created_at', 'desc')
                ->get()
            : collect(); // Retorna una colección vacía si el ciudadano no existe

        return view('seguimiento', compact('ciudadano', 'quejas'));
    }

    // Mostrar quejas asignadas al inspector logueado

    public function inspectorQuejas(Request $request)
    {
        $inspector = auth()->user()->inspector;

        if (!$inspector) {
            return redirect()->route('index')->with('error', 'No tienes un perfil de inspector asignado.');
        }

        $query = Queja::with(['ciudadano', 'inspector.user'])
            ->where('inspector_id', $inspector->id);

        // Filtrar por estado si se envía
        if ($request->filled('estado')) {
            $query->where('estado_actual', $request->estado);
        }

        $quejas = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('inspector.quejas', compact('quejas'));
    }

    // Cambiar estado de una queja
    public function cambiarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:recibida,en_proceso,resuelta'
        ]);

        $queja = Queja::findOrFail($id);

        // Verificar que la queja esté asignada al inspector logueado
        $inspector = auth()->user()->inspector;
        if ($queja->inspector_id != $inspector->id) {
            return response()->json(['error' => 'No tienes permiso para modificar esta queja.'], 403);
        }

        $estadoAnterior = $queja->estado_actual;

        // Regla de negocio: No se puede saltar de 'recibida' a 'resuelta' directamente
        if ($estadoAnterior === 'recibida' && $request->estado === 'resuelta') {
            return redirect()->back()->with('error', 'La queja debe pasar primero por el estado "En proceso" antes de ser resuelta.');
        }

        $queja->estado_actual = $request->estado;

        // Si se resuelve, guardar fecha
        if ($request->estado == 'resuelta') {
            $queja->fecha_resolucion = now();
        }

        $queja->save();

        // Guardar en historial
        HistorialEstado::create([
            'queja_id' => $queja->id,
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $request->estado,
            'user_id' => auth()->id(),
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Estado actualizado correctamente.');
    }

    // Obtener quejas disponibles para multa (asignadas al inspector, en proceso o resuelta, sin multa)

    public function quejasDisponiblesParaMulta()
    {
        $inspector = auth()->user()->inspector;

        if (!$inspector) {
            return response()->json([]);
        }

        $quejas = Queja::with(['ciudadano'])
            ->where('inspector_id', $inspector->id)
            ->whereIn('estado_actual', ['en_proceso', 'resuelta'])
            ->whereDoesntHave('multas')  // que no tenga multa ya
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($queja) {
                return [
                    'id' => $queja->id,
                    'radicado' => $queja->radicado,
                    'ciudadano_nombre' => $queja->ciudadano->nombre,
                    'tipo_solicitud' => $queja->tipo_solicitud,
                ];
            });

        return response()->json($quejas);
    }

    // Registrar una nueva multa
    public function registrarMulta(Request $request)
    {
        $request->validate([
            'queja_id' => 'required|exists:quejas,id',
            'infraccion_id' => 'required|exists:infracciones,id',
        ]);

        $queja = Queja::findOrFail($request->queja_id);
        $infraccion = Infraccion::findOrFail($request->infraccion_id);

        // Verificar que la queja esté asignada al inspector
        $inspector = auth()->user()->inspector;
        if ($queja->inspector_id != $inspector->id) {
            return redirect()->back()->with('error', 'No tienes permiso para registrar multa en esta queja.');
        }

        // Verificar que no tenga ya una multa
        if ($queja->multas()->exists()) {
            return redirect()->back()->with('error', 'Esta queja ya tiene una multa registrada.');
        }

        // Verificar que esté en estado permitido
        if (!in_array($queja->estado_actual, ['en_proceso', 'resuelta'])) {
            return redirect()->back()->with('error', 'Solo se pueden registrar multas en quejas en proceso o resueltas.');
        }

        // Crear la multa
        $multa = Multa::create([
            'queja_id' => $queja->id,
            'infraccion_id' => $infraccion->id,
            'monto_final' => $infraccion->monto_base,
        ]);

        return redirect()->route('inspector.recibos')->with('success', 'Multa registrada correctamente. Monto: $' . number_format($infraccion->monto_base, 2));
    }

    // Obtener detalles de una queja para el modal
    public function detallesQueja($id)
    {
        $queja = Queja::with(['ciudadano', 'inspector.user', 'historialEstados.user', 'multas.infraccion'])
            ->findOrFail($id);

        $inspector = auth()->user()->inspector;
        if ($queja->inspector_id != $inspector->id) {
            return response()->json(['error' => 'No tienes permiso para ver esta queja.'], 403);
        }

        return response()->json($queja);
    }

    // Mostrar formulario de seguimiento
    public function mostrarFormulario()
    {
        return view('seguimiento');
    }

    // Mostrar historial de recibos del inspector

    public function misRecibos()
    {
        $inspector = auth()->user()->inspector;

        if (!$inspector) {
            return redirect()->route('index')->with('error', 'No tienes un perfil de inspector asignado.');
        }

        $multas = Multa::with(['queja.ciudadano', 'infraccion'])
            ->whereHas('queja', function ($query) use ($inspector) {
                $query->where('inspector_id', $inspector->id);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('inspector.recibos', compact('multas'));
    }

    // Mostrar recibo imprimible de una multa
    public function verRecibo($id)
    {
        $multa = Multa::with(['queja.ciudadano', 'infraccion'])
            ->findOrFail($id);

        // Verificar que la multa pertenezca a una queja del inspector logueado
        $inspector = auth()->user()->inspector;
        if ($multa->queja->inspector_id != $inspector->id && auth()->user()->role != 'admin') {
            return redirect()->back()->with('error', 'No tienes permiso para ver este recibo.');
        }

        return view('inspector.recibo-imprimir', compact('multa'));
    }

    // Mostrar catálogo de infracciones

    public function catalogoInfracciones()
    {
        $infracciones = \App\Models\Infraccion::orderBy('codigo')->get();
        return view('inspector.infracciones', compact('infracciones'));
    }

    // Obtener conversación de una queja (para el chat)

    public function obtenerConversacion($id)
    {
        $queja = Queja::with(['notas.user'])->findOrFail($id);

        // Verificar permisos: admin o inspector asignado
        $user = auth()->user();
        $inspector = $user->inspector;

        if ($user->role !== 'admin' && ($inspector === null || $queja->inspector_id !== $inspector->id)) {
            return response()->json(['error' => 'No tienes permiso para ver estas notas.'], 403);
        }

        return response()->json($queja->notas);
    }

    // Enviar nota/comentario en una queja
    public function enviarNota(Request $request, $id)
    {
        $request->validate([
            'contenido' => 'required|string|min:1|max:5000',
        ]);

        $queja = Queja::findOrFail($id);

        // Verificar permisos
        $user = auth()->user();
        $inspector = $user->inspector;

        if ($user->role !== 'admin' && ($inspector === null || $queja->inspector_id !== $inspector->id)) {
            return response()->json(['error' => 'No tienes permiso para comentar en esta queja.'], 403);
        }

        // Crear la nota
        $nota = Nota::create([
            'queja_id' => $queja->id,
            'user_id' => $user->id,
            'contenido' => $request->contenido,
        ]);

        // Cargar el usuario para la respuesta
        $nota->load('user');

        return response()->json([
            'success' => true,
            'nota' => $nota,
            'usuario' => $user->name,
            'rol' => $user->role,
        ]);
    }
}
