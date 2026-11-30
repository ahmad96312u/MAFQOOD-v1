<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class ReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view', $this->route('item')) === true;
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', 'in:spam,fraud,wrong_category,offensive,duplicate,other'],
            'details' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => __('interface.a_report_reason_is_required'),
            'reason.in' => __('interface.the_report_reason_is_invalid'),
        ];
    }
}
