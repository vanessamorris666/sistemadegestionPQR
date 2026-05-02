<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ITTB - Sistema de Gestión PQR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Sidebar fija y scroll independiente */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            overflow-y: auto;
            z-index: 50;
        }
        .main-content {
            margin-left: 280px;
            width: calc(100% - 280px);
        }
        /* Personalizar scrollbar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: #991b1b;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: #7f1d1d;
            border-radius: 3px;
        }
        .opcion-activa {
            background-color: #dc2626;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- ============================================== -->
    <!-- SIDEBAR ROJA (IZQUIERDA)                       -->
    <!-- ============================================== -->
    <aside class="sidebar bg-red-800 text-white flex flex-col">
        
        <!-- Logo con margen blanco alrededor -->
        <div class="p-6 mx-4 mt-6 mb-8 bg-white rounded-xl flex justify-center items-center">
            <img src="https://transitobarrancabermeja.gov.co/ittb/wp-content/uploads/2024/08/logo.png" 
                 alt="Logo ITTB" 
                 class="h-20 w-auto object-contain">
        </div>

        <!-- Menú de navegación (centrado) -->
        <nav class="flex-1 px-4">
            <ul class="space-y-3">
                
                <!-- ===== MENÚ PARA CIUDADANO (NO AUTENTICADO) ===== -->
                @guest
                    <li>
    <a href="{{ route('radicar.create') }}" 
       class="flex items-center justify-center gap-3 py-3 px-4 rounded-lg hover:bg-red-700 transition duration-200 {{ request()->routeIs('radicar.create') ? 'opcion-activa' : '' }}">
        <!-- icono -->
        <span class="font-medium">Radicar Queja</span>
    </a>
</li>
                    <li>
                        <a href="{{ route('seguimiento') }}" 
                           class="flex items-center justify-center gap-3 py-3 px-4 rounded-lg hover:bg-red-700 transition duration-200 {{ request()->routeIs('seguimiento') ? 'opcion-activa' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <span class="font-medium">Seguimiento</span>
                        </a>
                    </li>
                @endguest

                <!-- ===== MENÚ PARA ADMINISTRADOR ===== -->
                @auth
                    @if(Auth::user()->role === 'admin')
                        <li>
                            <a href="{{ route('admin.historial') }}" 
                               class="flex items-center justify-center gap-3 py-3 px-4 rounded-lg hover:bg-red-700 transition duration-200 {{ request()->routeIs('admin.historial') ? 'opcion-activa' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                                <span class="font-medium">Historial de Quejas</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.usuarios') }}" 
                               class="flex items-center justify-center gap-3 py-3 px-4 rounded-lg hover:bg-red-700 transition duration-200 {{ request()->routeIs('admin.usuarios') ? 'opcion-activa' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                <span class="font-medium">Gestión de Usuarios</span>
                            </a>
                        </li>
                    @endif

                    <!-- ===== MENÚ PARA INSPECTOR ===== -->
                    @if(Auth::user()->role === 'inspector')
                        <li>
                            <a href="{{ route('inspector.quejas') }}" 
                               class="flex items-center justify-center gap-3 py-3 px-4 rounded-lg hover:bg-red-700 transition duration-200 {{ request()->routeIs('inspector.quejas') ? 'opcion-activa' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <span class="font-medium">Quejas Asignadas</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('inspector.registrar-multa') }}" 
                               class="flex items-center justify-center gap-3 py-3 px-4 rounded-lg hover:bg-red-700 transition duration-200 {{ request()->routeIs('inspector.multas.registrar') ? 'opcion-activa' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="font-medium">Registrar Multa</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('inspector.recibos') }}" 
                               class="flex items-center justify-center gap-3 py-3 px-4 rounded-lg hover:bg-red-700 transition duration-200 {{ request()->routeIs('inspector.recibos') ? 'opcion-activa' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span class="font-medium">Historial de Recibos</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('inspector.infracciones') }}" 
                               class="flex items-center justify-center gap-3 py-3 px-4 rounded-lg hover:bg-red-700 transition duration-200 {{ request()->routeIs('inspector.infracciones') ? 'opcion-activa' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="font-medium">Catálogo de Infracciones</span>
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>
        </nav>

        <!-- Espaciador al final de sidebar (opcional) -->
        <div class="p-4 text-center text-red-300 text-xs">
            <p>ITTB - PQR System</p>
            <p>v1.0</p>
        </div>
    </aside>

    <!-- ============================================== -->
    <!-- CONTENIDO PRINCIPAL                            -->
    <!-- ============================================== -->
    <main class="main-content min-h-screen">
        <!-- Barra superior con botón de login/logout -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-8 py-4 flex justify-end items-center">
                @guest
                    <a href="{{ route('login') }}" 
                       class="bg-red-700 hover:bg-red-800 text-white font-semibold py-2 px-6 rounded-lg transition duration-200 shadow-md">
                        Iniciar Sesión
                    </a>
                @endguest

                @auth
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Bienvenido,</p>
                            <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" 
                                    class="bg-red-700 hover:bg-red-800 text-white font-semibold py-2 px-6 rounded-lg transition duration-200 shadow-md">
                                Cerrar Sesión
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </header>

        <!-- Contenido dinámico de cada página -->
        <div class="p-8">
            <!-- Indicador básico para todos los usuarios -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-r-lg">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-blue-800 font-medium">
                        Usa la barra lateral para escoger la opción que deseas
                    </p>
                </div>
            </div>

            <!-- Aquí se renderiza el contenido específico de cada vista -->
            @yield('content')
        </div>
    </main>

</body>
</html>