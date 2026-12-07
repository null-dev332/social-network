<?php

namespace App\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLikeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'post_id' => [
                'required', 'integer', 'exists:posts,id',
                Rule::unique('post_likes', 'post_id')
                    ->where('user_id', (int) $this->input('user_id'))
                    ->ignore($this->route('like')->id),
            ],
        ];
    }
}
