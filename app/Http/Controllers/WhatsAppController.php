<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Services\EvolutionService;
use App\Jobs\SendWhatsAppJob; // Usaremos el Job en lugar del servicio directo


class WhatsAppController extends Controller
{
    //
    protected $evolutionService;

    public function __construct(EvolutionService $evolutionService)
    {
        $this->evolutionService = $evolutionService;
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'message' => 'required|string|max:1000',
        ]);

        $client = Client::find($request->client_id);

        // Opción A: Envío asíncrono (Recomendado para producción)
        // Esto envía la tarea a la cola y libera al usuario inmediatamente.
        SendWhatsAppJob::dispatch($client, $request->message);

        // Opción B: Envío síncrono (Solo para pruebas)
        // $this->evolutionService->sendText($client->phone, $request->message);

        return back()->with('success', 'El mensaje se está procesando en segundo plano.');
    }
    
    public function index()
    {
        $clients = Client::with('messages')->get(); // Traemos mensajes también
        $status = $this->evolutionService->checkConnectionState();
        
        return view('crm.dashboard', compact('clients', 'status'));
    }
}


