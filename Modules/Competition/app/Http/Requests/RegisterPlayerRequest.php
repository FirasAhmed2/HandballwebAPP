<?php

namespace Modules\Competition\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterPlayerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
{
    return [
        'player_id' => [
            'required',
            Rule::exists('players', 'id')->where('status', 'approved'),
            Rule::unique('competition_player')->where(
                'competition_id', $this->route('competition')
            )
        ]
    ];
}
}
