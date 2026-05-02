<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ITTB PQR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        .custom-shadow {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="min-h-screen flex">
    <!-- Columna izquierda (1/3) - Tarjeta blanca -->
    <div class="w-1/3 bg-white min-h-screen flex flex-col">
        <!-- Logo centrado -->
        <div class="flex justify-center pt-16 pb-8">
            <img src="https://transitobarrancabermeja.gov.co/ittb/wp-content/uploads/2024/08/logo.png" 
                 alt="ITTB Logo" 
                 class="w-48 h-auto">
        </div>

        <!-- Tarjeta roja de login -->
        <div class="flex justify-center px-8">
            <div class="bg-red-700 rounded-lg shadow-2xl custom-shadow p-8 w-full max-w-md">
                <h2 class="text-white text-2xl font-bold text-center mb-6">Iniciar Sesión</h2>

                <!-- Mostrar errores -->
                @if ($errors->any())
                    <div class="bg-red-900 text-white p-3 rounded-lg mb-4 text-sm">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- Formulario de login -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="block text-white text-sm font-medium mb-2">Correo Electrónico</label>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               value="{{ old('email') }}"
                               class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                               placeholder="ejemplo@ittb.gov.co"
                               required>
                    </div>

                    <div class="mb-6">
                        <label for="password" class="block text-white text-sm font-medium mb-2">Contraseña</label>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                               placeholder="••••••••"
                               required>
                    </div>

                    <button type="submit" 
                            class="w-full bg-white text-red-700 font-bold py-2 px-4 rounded-lg hover:bg-gray-100 transition duration-200 shadow-md">
                        Ingresar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Columna derecha (2/3) - Rojo sólido -->
    <div class="w-2/3 bg-red-700 min-h-screen">
        <!-- Espacio para contenido decorativo o mensajes -->
        <div class="h-full flex items-center justify-center">
            <div class="text-white text-center px-8">
                <h1 class="text-4xl font-bold mb-4">Sistema de Gestión PQR</h1>
                <p class="text-lg">Inspección de Tránsito y Transporte de Barrancabermeja</p>
            </div>
        </div>
    </div>
</body>
</html>