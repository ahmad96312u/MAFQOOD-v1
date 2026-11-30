<fieldset class="site-field" data-multira-translations="{{ $field }}">
    <legend class="site-field-label">{{ $label }}</legend>
    @if(session('translated_field') === $field)
        @if(session('translation_message'))<p role="status">{{ __('website.translation_saved') }}</p>@endif
        @if(session('translation_error'))<p class="admin-field-error" role="alert">{{ session('translation_error') }}</p>@endif
    @endif
    @foreach(config('multira.target_locales', []) as $locale)
        @php
            $inputName = $field.'_translations['.$locale.']';
            $value = old($field.'_translations.'.$locale, $translations[$locale] ?? '');
        @endphp
        <x-form.field :name="$inputName" :label="strtoupper($locale)" :type="$multiline ? 'textarea' : 'text'" :value="$value" dir="ltr" maxlength="5000" />
        <div class="flex flex-wrap gap-2">
            <button type="submit" formnovalidate formmethod="post" formaction="{{ route('multira.translations.update', ['group' => $group, 'field' => $field]) }}" name="locale" value="{{ $locale }}" class="admin-button admin-button-secondary">{{ __('website.save_translation') }}</button>
            @if(filled($translations[$locale] ?? null))
                <button type="submit" formnovalidate formmethod="post" formaction="{{ route('multira.translations.destroy', ['group' => $group, 'field' => $field]) }}" name="locale" value="{{ $locale }}" class="admin-button admin-button-secondary" onclick="return confirm(@js(__('website.confirm_translation_delete')))">{{ __('website.delete_translation') }}</button>
            @endif
        </div>
    @endforeach
</fieldset>
