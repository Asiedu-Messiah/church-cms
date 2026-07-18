<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage groups') ?? false;
    }

    public function rules(): array
    {
        return [
            'branch_id' => ['required', 'exists:branches,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['ministry', 'small_group', 'choir', 'ushering', 'youth', 'other'])],
            'leader_id' => ['nullable', 'exists:members,id'],
        ];
    }
}
