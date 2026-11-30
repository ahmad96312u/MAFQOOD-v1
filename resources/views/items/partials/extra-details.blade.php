@php
    $extraDetails = array_filter([
        __('interface.brand') => $item->brand,
        __('interface.model') => $item->model,
        __('interface.color') => $item->color,
        __('interface.material') => $item->material,
        __('interface.item_condition') => ['new' => __('interface.new'), 'good' => __('interface.good_condition'), 'worn' => __('interface.user_4b9ba4'), 'damaged' => __('interface.damaged')][$item->item_condition] ?? null,
        __('interface.area_neighborhood') => $item->district,
        __('interface.nearby_landmark') => $item->landmark,
        __('interface.approximate_time') => $item->event_time ? substr($item->event_time, 0, 5) : null,
        __('interface.reward') => $item->type === 'lost' && $item->reward_amount !== null ? number_format((float) $item->reward_amount, 2).' '.__('interface.syp') : null,
    ], fn ($value) => $value !== null && $value !== '');
@endphp
@if($extraDetails)
    <dl class="report-extra-details">@foreach($extraDetails as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach</dl>
@endif
@if($item->circumstances)
    <section class="mb-6"><h2 class="font-bold text-lg mb-2">{{ $item->type === 'lost' ? __('interface.loss_circumstances') : __('interface.discovery_circumstances') }}</h2><p class="site-description whitespace-pre-line">{{ $item->circumstances }}</p></section>
@endif
@if($item->type === 'found' && $item->handover_details)
    <section class="mb-6"><h2 class="font-bold text-lg mb-2"> {{ __('interface.handover_instructions') }} </h2><p class="site-description whitespace-pre-line">{{ $item->handover_details }}</p></section>
@endif
