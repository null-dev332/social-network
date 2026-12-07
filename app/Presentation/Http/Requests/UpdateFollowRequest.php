<?php

namespace App\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFollowRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'follower_id' => ['required', 'integer', 'exists:users,id'],
            'followed_id' => [
                'required', 'integer', 'exists:users,id', 'different:follower_id',
                Rule::unique('follows', 'followed_id')
                    ->where('follower_id', (int) $this->input('follower_id'))
                    ->ignore($this->route('follow')->id),
            ],
        ];
    }
}
