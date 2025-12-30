<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreMessageRequest;
use App\Models\Conversation;

class MessageController extends Controller
{

    public function store(StoreMessageRequest $request, Conversation $conversation)
    {

        $this->authorize('reply', $conversation);

        $user = $request->user();

        $message = $conversation->messages()->create([
            'user_id' => $user->id,
            'body' => $request->validated()['body'],
        ]);


        $conversation->participants()->updateExistingPivot($user->id, [
            'last_read_at' => now(),
        ]);

        $message->load('author:id,name');

        return response()->json([
            'message' => $message,
        ], 201);
    }
}
