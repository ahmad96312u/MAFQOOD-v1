<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SiteReportRequest extends FormRequest
{
    // public function authorize(): bool
    // {
    //     return $this->user()?->isAdmin() === true;
    // }

    public function rules(): array
    {
        return [
            'from' => ['required', 'date_format:Y-m-d'],
            'to' => ['required', 'date_format:Y-m-d', 'after_or_equal:from'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->mergeIfMissing([
            'from' => now()->subDays(29)->toDateString(),
            'to' => now()->toDateString(),
        ]);
    }

    public function attributes(): array
    {
        return ['from' => __('interface.period_start'), 'to' => __('interface.period_end')];
    }

    public function messages(): array
    {
        return [
            '*.required' => __('interface.please_specify_attribute'),
            '*.date_format' => __('interface.attribute_must_use_the_yyyy_mm_dd_date'),
            'to.after_or_equal' => __('interface.the_end_date_must_be_on_or_after_10ed72'),
        ];
    }
}
