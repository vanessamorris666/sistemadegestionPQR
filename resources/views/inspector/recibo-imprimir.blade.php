<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo - {{ $multa->queja->radicado }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none;
            }
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .recibo-container {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto">
        <!-- Botón imprimir (solo en pantalla) -->
        <div class="no-print text-right mb-4">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                🖨️ Imprimir / Guardar PDF
            </button>
            <a href="{{ route('inspector.recibos') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow ml-2">
                ← Volver
            </a>
        </div>
        
        <!-- Recibo -->
        <div class="recibo-container bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Encabezado ITTB -->
            <div class="bg-red-700 py-6 text-center">
                <div class="flex justify-center mb-3">
                    <img src="https://transitobarrancabermeja.gov.co/ittb/wp-content/uploads/2024/08/logo.png" 
                         alt="ITTB Logo" 
                         class="h-16 w-auto bg-white rounded-lg p-2">
                </div>
                <h1 class="text-white text-2xl font-bold">COMPROBANTE DE MULTA</h1>
                <p class="text-red-200 text-sm mt-1">Inspección de Tránsito y Transporte de Barrancabermeja</p>
            </div>
            
            <div class="p-8">
                <!-- Número de radicado -->
                <div class="text-center mb-6">
                    <p class="text-gray-500 text-sm">Número de radicado</p>
                    <p class="text-2xl font-mono font-bold text-red-700 tracking-wider">{{ $multa->queja->radicado }}</p>
                </div>
                
                <!-- Información del ciudadano -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="font-semibold text-gray-700 mb-3 border-b pb-2">📋 DATOS DEL CIUDADANO</h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <span class="text-gray-500">Nombre:</span>
                            <p class="font-medium">{{ $multa->queja->ciudadano->nombre }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Cédula:</span>
                            <p class="font-medium">{{ $multa->queja->ciudadano->cedula }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Teléfono:</span>
                            <p class="font-medium">{{ $multa->queja->ciudadano->telefono ?? 'No registrado' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Tipo de solicitud:</span>
                            <p class="font-medium capitalize">{{ $multa->queja->tipo_solicitud }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Información de la infracción -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="font-semibold text-gray-700 mb-3 border-b pb-2">🚨 DETALLES DE LA INFRACCIÓN</h3>
                    <div class="space-y-2 text-sm">
                        <div>
                            <span class="text-gray-500">Código:</span>
                            <p class="font-mono font-bold">{{ $multa->infraccion->codigo }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Descripción:</span>
                            <p class="font-medium">{{ $multa->infraccion->descripcion }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Monto base:</span>
                            <p class="font-bold text-green-700 text-lg">${{ number_format($multa->monto_final, 2) }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Información adicional -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="font-semibold text-gray-700 mb-3 border-b pb-2">📅 INFORMACIÓN ADICIONAL</h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <span class="text-gray-500">Fecha de radicado:</span>
                            <p>{{ $multa->queja->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Fecha de multa:</span>
                            <p>{{ $multa->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Inspector:</span>
                            <p>{{ $multa->queja->inspector->user->name ?? 'No asignado' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Estado de la queja:</span>
                            <p class="capitalize">{{ $multa->queja->estado_actual }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Descripción de la queja -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-700 mb-3 border-b pb-2">📝 DESCRIPCIÓN DE LA QUEJA</h3>
                    <p class="text-sm text-gray-600">{{ $multa->queja->descripcion }}</p>
                </div>
                
                <!-- Pie de página -->
                <div class="text-center mt-8 pt-4 border-t border-gray-200">
                    <p class="text-xs text-gray-400">Este comprobante es válido como constancia de la multa generada.</p>
                    <p class="text-xs text-gray-400 mt-1">ITTB - Sistema de Gestión PQR</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>