@extends('layouts.plantilla')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-red-800 mb-4">Bienvenido al Sistema de Gestión PQR</h1>
        <p class="text-gray-600 mb-6">
            La Inspección de Tránsito y Transporte de Barrancabermeja pone a su disposición 
            este sistema para la radicación y seguimiento de Peticiones, Quejas y Reclamos.
        </p>
        
        <div class="grid md:grid-cols-2 gap-6 mt-8">
            <div class="bg-red-50 rounded-lg p-6">
                <h2 class="text-xl font-semibold text-red-700 mb-3">¿Cómo usar el sistema?</h2>
                <p class="text-gray-600">
                    Este sistema está diseñado para facilitar la gestión de tus solicitudes. 
                    Puedes radicar una nueva queja o hacer seguimiento a las que ya has registrado.
                </p>
            </div>

            <div class="bg-blue-50 rounded-lg p-6">
                <h2 class="text-xl font-semibold text-blue-700 mb-3">¿Necesitas ayuda?</h2>
                <p class="text-gray-600">
                    Si tienes alguna duda o necesitas asistencia, no dudes en contactar a nuestro equipo de soporte a través del correo atencionalcliente@ittb.gov.co
        </div>
    </div>
</div>
@endsection