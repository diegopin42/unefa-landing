<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LandingController extends Controller
{
    /**
     * Mostrar la Landing Page (Vista Principal)
     */
    public function index()
    {
        return view('welcome');
    }

    /**
     * Mostrar la página de agradecimiento
     */
    public function thanks()
    {
        return view('thanks');
    }

    /**
     * Procesar el formulario y enviarlo a la API externa (Sistema de Tesis)
     */
    public function submit(Request $request)
    {
        // 1. Validar datos localmente
        $validated = $request->validate([
            'nombre'  => 'required|string|max:255',
            'correo'  => 'required|email|max:255',
            'mensaje' => 'required|string',
        ]);

        // 2. Obtener URL de la API desde .env
        $apiUrl = env('TESIS_API_URL', 'http://host.docker.internal:8000/api/v1') . '/solicitudes';

        try {
            // 3. Enviar a la API del Sistema de Tesis
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])->post($apiUrl, $validated);

            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => '¡Solicitud enviada con éxito al sistema central!'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'El sistema central respondió con un error: ' . ($response->json()['message'] ?? 'Error desconocido')
            ], $response->status());

        } catch (\Exception $e) {
            Log::error('Error conectando con la API de Tesis: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'No se pudo establecer conexión con el servidor central. Verifica que el sistema de tesis esté encendido.'
            ], 500);
        }
    }
}
