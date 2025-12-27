<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Client;
use App\Models\Message;
use App\Services\EvolutionService;

class SendWhatsAppJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $client;
    protected $messageBody;

    public function __construct(Client $client, string $messageBody)
    {
        $this->client = $client;
        $this->messageBody = $messageBody;
    }

    public function handle(EvolutionService $service)
    {
        // 1. Guardar mensaje en BD como 'pending'
        $dbMessage = Message::create([
            'client_id' => $this->client->id,
            'type' => 'sent',
            'body' => $this->messageBody,
            'status' => 'pending'
        ]);

        // 2. Enviar a la API
        $response = $service->sendText($this->client->phone, $this->messageBody);

        // 3. Actualizar estado
        if (!isset($response['error'])) {
            $dbMessage->update(['status' => 'sent']);
        } else {
            // Manejar error o reintentar
            \Log::error('Fallo al enviar a ' . $this->client->phone);
        }
    }
}

