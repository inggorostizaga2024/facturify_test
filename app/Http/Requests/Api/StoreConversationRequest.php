<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreConversationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array {
        return [
            'subject' => ['nullable','string','max:190'],
            'participant_ids' => ['required','array','min:1'],
            'participant_ids.*' => ['integer','exists:users,id'],
            'body' => ['nullable','string','min:1'],
        ];
    }
}
