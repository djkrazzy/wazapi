<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">CRM WhatsApp</h1>
    
    <!-- Estado de conexión -->
    <div class="mb-6 p-4 bg-gray-100 rounded">
        Estado de instancia: 
        @php
            // Corrección: Obtenemos el estado de forma segura (soporta Evolution v1 y v2)
            // Si la clave 'state' no existe, usamos null coalescing operator (??) para evitar el error.
            $currentState = $status['instance']['state'] ?? $status['state'] ?? 'desconocido';
        @endphp
        
        <span class="font-bold {{ $currentState === 'open' ? 'text-green-600' : 'text-red-600' }}">
            {{ ucfirst($currentState) }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Lista de Clientes -->
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-semibold mb-4">Clientes</h2>
            <ul>
                @foreach($clients as $client)
                <li class="border-b py-3 flex justify-between items-center">
                    <div>
                        <p class="font-bold">{{ $client->name }}</p>
                        <p class="text-sm text-gray-500">{{ $client->phone }}</p>
                    </div>
                    <button onclick="openModal({{ $client->id }}, '{{ $client->name }}')" 
                            class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                        Enviar Mensaje
                    </button>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Historial Rápido (Opcional) -->
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-semibold mb-4">Últimos Mensajes</h2>
            <!-- Aquí podrías iterar sobre los últimos mensajes globales o seleccionados -->
            <p class="text-gray-500 italic">Selecciona un cliente para ver detalles...</p>
        </div>
    </div>
</div>

<!-- Modal Simple para Enviar -->
<div id="msgModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded shadow-lg w-96">
        <h3 class="text-lg font-bold mb-4">Enviar a <span id="modalClientName"></span></h3>
        <form action="{{ route('crm.send') }}" method="POST">
            @csrf
            <input type="hidden" name="client_id" id="modalClientId">
            <textarea name="message" class="w-full border p-2 rounded mb-4" rows="4" placeholder="Escribe tu mensaje..."></textarea>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('msgModal').classList.add('hidden')" class="px-4 py-2 text-gray-600">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Enviar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id, name) {
    document.getElementById('modalClientId').value = id;
    document.getElementById('modalClientName').innerText = name;
    document.getElementById('msgModal').classList.remove('hidden');
}
</script>