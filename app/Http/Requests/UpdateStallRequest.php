<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStallRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['vendor', 'admin']);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive']
        ];
    }
}
