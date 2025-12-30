<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreConversationRequest;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversationController extends Controller
{
    /**
     * GET /api/conversations
     * Lista conversaciones del usuario (inbox list)
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Listar SOLO conversaciones donde el usuario es participante
        $conversations = Conversation::query()
            ->whereHas('participants', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with([
                'lastMessage.author:id,name',
                'participants:id,name',
            ])
            // Trae last_read_at del usuario actual (subquery a pivot)
            ->addSelect([
                'last_read_at' => DB::table('conversation_user')
                    ->select('last_read_at')
                    ->whereColumn('conversation_id', 'conversations.id')
                    ->where('user_id', $user->id)
                    ->limit(1),
            ])
            // Ordenar por actividad reciente (último mensaje)
            ->withMax('messages', 'created_at')
            ->orderByDesc('messages_max_created_at')
            ->paginate(20);

        return response()->json($conversations);
    }

    /**
     * GET /api/conversations/{conversation}
     * Ver una conversación y los mensajes
     */
    public function show(Request $request, Conversation $conversation)
    {
        // Policy: valida que el usuario pertenece a la conversación
        $this->authorize('view', $conversation);

        $user = $request->user();

        // Paginar los mensajes
        $messages = $conversation->messages()
            ->with('author:id,name')
            ->orderBy('created_at')
            ->paginate(30);

        // Marcar como leído
        $conversation->participants()->updateExistingPivot($user->id, [
            'last_read_at' => now(),
        ]);

        // Cargar participantes/lastMessage
        $conversation->load([
            'participants:id,name',
            'lastMessage.author:id,name',
        ]);

        return response()->json([
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }


    public function store(StoreConversationRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        $conversation = Conversation::create([
            'subject' => $data['subject'] ?? null,
        ]);

        $participantIds = array_values(array_unique([
            $user->id,
            ...$data['participant_ids'],
        ]));

        $conversation->participants()->attach($participantIds);

        if (!empty($data['body'])) {
            $conversation->messages()->create([
                'user_id' => $user->id,
                'body' => $data['body'],
            ]);
        }

        $conversation->load(['participants:id,name', 'lastMessage.author:id,name']);

        return response()->json([
            'conversation' => $conversation,
        ], 201);
    }

}
