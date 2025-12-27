<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvolutionService
{
    protected $baseUrl;
    protected $apiKey;
    protected $instance;

    public function __construct()
    {
        $this->baseUrl = env('EVOLUTION_API_URL');
        $this->apiKey = env('EVOLUTION_API_KEY');
        $this->instance = env('EVOLUTION_INSTANCE');
    }

    /**
     * Enviar mensaje de texto simple
     */
    public function sendText(string $phone, string $message)
    {
        // Evolution API requiere el número con código de país (ej: 521...)
        // Asegúrate de formatear el número antes de enviarlo aquí.
        
        $endpoint = "{$this->baseUrl}/message/sendText/{$this->instance}";

        try {
            
            $response = Http::withHeaders([
                'apikey' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($endpoint, [
                'number' => $phone,
                'options' => [
                    'delay' => 1200,
                    'presence' => 'composing',
                ],
                'textMessage' => [
                    'text' => $message
                ]
            ]);

            return $response->json();

        } catch (\Exception $e) {
            Log::error("Error enviando WhatsApp: " . $e->getMessage());
            return ['error' => true, 'message' => $e->getMessage()];
        }
    }

    /**
     * Verificar estado de la instancia
     */
    public function checkConnectionState()
    {
        $endpoint = "{$this->baseUrl}/instance/connectionState/{$this->instance}";
        
        $response = Http::withoutVerifying([
            'apikey' => $this->apiKey
        ])->get($endpoint);

        return $response->json();
    }
}