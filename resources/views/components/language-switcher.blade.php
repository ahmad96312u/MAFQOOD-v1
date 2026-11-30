@props(['admin' => false])
<nav class="mb-5 flex flex-wrap justify-center gap-2" aria-label="{{ __('interface.language') }}" data-language-switcher>
    @foreach(\Melbedran\Multira\Facades\Multira::getSupportedLocales() as $locale => $properties)
        <a href="{{ route($admin ? 'admin.locale.switch' : 'multira.locale.switch', $locale) }}"
           lang="{{ $locale }}" hreflang="{{ $locale }}"
           class="rounded-lg border border-brand px-3 py-2 text-sm font-semibold text-brand hover:bg-primary-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-focus"
           @if(app()->getLocale() === $locale) aria-current="true" @endif>{{ $properties['native'] }}</a>
    @endforeach
</nav>
