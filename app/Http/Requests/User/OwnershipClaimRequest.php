<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class OwnershipClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('item');

        return $this->user() && (int) $item->user_id !== (int) $this->user()->id
            && Gate::allows('view', $item);
    }

    public function rules(): array
    {
        return ['answer' => ['required', 'string', 'min:2', 'max:1500']];
    }

    public function attributes(): array
    {
        return ['answer' => __('interface.ownership_verification_answer')];
    }
}
