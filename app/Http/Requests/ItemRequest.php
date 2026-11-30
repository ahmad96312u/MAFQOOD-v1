<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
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
                $validator->errors()->add('images', 'الحد الأقصى 5 صور إجمالاً. احذف صورة قديمة قبل إضافة صور جديدة.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'brand' => 'الماركة', 'model' => 'الموديل', 'color' => 'اللون', 'material' => 'الخامة',
            'item_condition' => 'حالة الغرض', 'district' => 'المنطقة / الحي', 'landmark' => 'المعلم القريب',
            'event_time' => 'الوقت التقريبي', 'circumstances' => 'ظروف الفقدان أو العثور',
            'reward_amount' => 'المكافأة', 'handover_details' => 'تعليمات الاستلام',
            'verification_question' => 'سؤال إثبات الملكية', 'whatsapp_phone' => 'رقم واتساب',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان الإعلان مطلوب',
            'title.min' => 'العنوان يجب أن يكون 5 أحرف على الأقل',
            'description.required' => 'وصف الشيء مطلوب',
            'description.min' => 'الوصف يجب أن يكون 20 حرفًا على الأقل',
            'type.required' => 'نوع الإعلان مطلوب',
            'category_id.required' => 'التصنيف مطلوب',
            'images.*.image' => 'الملف يجب أن يكون صورة',
            'images.*.max' => 'حجم الصورة يجب أن يكون أقل من 4 ميجابايت',
            'verification_question.required_if' => 'ضع سؤالاً لإثبات ملكية الغرض الموجود قبل نشره.',
            'whatsapp_phone.regex' => 'اكتب رقم واتساب بالصيغة الدولية، مثل +9639XXXXXXXX.',
        ];
    }
}
