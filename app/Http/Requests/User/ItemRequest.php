<?php

namespace App\Http\Requests\User;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('item');

        return $this->user() && (! $item || $this->user()->can('update', $item));
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'type' => ['required', 'in:lost,found'],
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['nullable', 'exists:regions,id'],
            'location_description' => ['nullable', 'string', 'max:255'],
            'event_date' => ['nullable', 'date', 'before_or_equal:today'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:80'],
            'material' => ['nullable', 'string', 'max:100'],
            'item_condition' => ['nullable', 'in:new,good,worn,damaged'],
            'district' => ['nullable', 'string', 'max:120'],
            'landmark' => ['nullable', 'string', 'max:180'],
            'event_time' => ['nullable', 'date_format:H:i'],
            'circumstances' => ['nullable', 'string', 'max:1500'],
            'reward_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
            'handover_details' => ['nullable', 'string', 'max:1000'],
            'verification_question' => ['required_if:type,found', 'nullable', 'string', 'min:5', 'max:500'],
            'whatsapp_phone' => ['nullable', 'string', 'regex:/^\+[1-9][0-9]{7,14}$/'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('type') === 'found') {
            $this->merge(['reward_amount' => null]);
        } elseif ($this->input('type') === 'lost') {
            $this->merge(['handover_details' => null, 'verification_question' => null]);
        }
        if (is_string($this->input('whatsapp_phone'))) {
            $phone = preg_replace('/[\s()\-]/', '', $this->input('whatsapp_phone'));
            $this->merge(['whatsapp_phone' => str_starts_with($phone, '00') ? '+'.substr($phone, 2) : $phone]);
        }
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $item = $this->route('item');
            $existing = $item instanceof Item ? $item->images()->count() : 0;
            $uploads = $this->file('images', []);
            if (is_array($uploads) && $existing + count($uploads) > 5) {
                $validator->errors()->add('images', __('interface.up_to_5_photos_in_total_delete_an'));
            }
        });
    }

    public function attributes(): array
    {
        return [
            'brand' => __('interface.brand'), 'model' => __('interface.model'), 'color' => __('interface.color'), 'material' => __('interface.material'),
            'item_condition' => __('interface.item_condition'), 'district' => __('interface.area_neighborhood'), 'landmark' => __('interface.nearby_landmark_996145'),
            'event_time' => __('interface.approximate_time'), 'circumstances' => __('interface.loss_or_discovery_circumstances'),
            'reward_amount' => __('interface.reward'), 'handover_details' => __('interface.handover_instructions'),
            'verification_question' => __('interface.ownership_verification_question'), 'whatsapp_phone' => __('interface.whatsapp_number'),
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => __('interface.the_item_title_is_required'),
            'title.min' => __('interface.the_title_must_contain_at_least_5_characters'),
            'description.required' => __('interface.an_item_description_is_required'),
            'description.min' => __('interface.the_description_must_contain_at_least_20_characters'),
            'type.required' => __('interface.the_item_type_is_required'),
            'category_id.required' => __('interface.a_category_is_required'),
            'images.*.image' => __('interface.the_file_must_be_an_image'),
            'images.*.max' => __('interface.the_image_must_be_smaller_than_4_mb'),
            'verification_question.required_if' => __('interface.add_an_ownership_verification_question_before_posting_a'),
            'whatsapp_phone.regex' => __('interface.enter_a_whatsapp_number_in_international_format_such'),
        ];
    }
}
