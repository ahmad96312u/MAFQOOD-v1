@php
    $editing = isset($item);
    $record = $item ?? null;
    $selectedType = old('type', $record?->type ?? request('type', 'lost'));
@endphp

<form method="POST" action="{{ $editing ? route('items.update', $item) : route('items.store') }}"
    enctype="multipart/form-data" class="report-wizard site-surface" data-report-wizard
    data-existing-images="{{ $record?->images->count() ?? 0 }}">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <p class="report-wizard-status sr-only" data-wizard-status role="status"></p>

    <fieldset data-wizard-step="0" class="report-wizard-panel">
        <legend tabindex="-1"> {{ __('interface.tell_us_about_the_item') }} </legend>
        <p class="report-wizard-description"> {{ __('interface.start_with_the_basics_a_clear_description_makes') }} </p>
        <fieldset class="report-type-picker">
            <legend> {{ __('interface.report_type') }} <span aria-hidden="true">*</span></legend>
            <label><input type="radio" name="type" value="lost" @checked($selectedType === 'lost') required><i
                    class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span><strong>
                        {{ __('interface.i_lost_an_item') }} </strong><small>
                        {{ __('interface.i_am_looking_for_something_i_lost') }} </small></span></label>
            <label><input type="radio" name="type" value="found" @checked($selectedType === 'found') required><i
                    class="fa-solid fa-hand-holding-heart" aria-hidden="true"></i><span><strong>
                        {{ __('interface.i_found_an_item') }} </strong><small>
                        {{ __('interface.i_want_to_return_it_to_its_owner') }} </small></span></label>
        </fieldset>
        @error('type')
            <p class="site-field-error">{{ $message }}</p>
        @enderror
        <x-form.field name="title" label="{{ __('interface.a_clear_report_title') }}" :value="$record?->title"
            minlength="5" maxlength="120"
            placeholder="{{ __('interface.for_example_a_brown_leather_wallet_in_damascus') }}" required />


        <x-form.field name="category_id" label="{{ __('interface.item_category_b91800') }}" type="select" required>
            <option value=""> {{ __('interface.choose_category') }} </option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $record?->category_id) == $category->id)>
                    {{ $category->translatedName() }}
                </option>
            @endforeach
        </x-form.field>
        {{-- <x-form.field name="category_id" label="{{ __('interface.item_category_b91800') }}" type="select" required/>
            <option value=""> {{ __('interface.choose_category') }} </option>

          <select name="category_id" id="category_id">
              @foreach ($categories as $category)
                  <option value="{{ $category->id }}" @selected(old('category_id', $record?->category_id) == $category->id)>{{ $category->translatedName() }}</option>
              @endforeach
          </select> --}}
        {{-- <x-form.field/> --}}
        {{-- <p>Current locale: {{ app()->getLocale() }}</p> --}}
        {{-- <p>Category: {{ $category->translatedName() }}</p> --}}
        <div class="report-field-grid">
            <x-form.field name="model" label="{{ __('interface.model_optional') }}" :value="$record?->model" maxlength="100"
                placeholder="{{ __('interface.model_name_if_known') }}" />
            <x-form.field name="color" label="{{ __('interface.color_optional') }}" :value="$record?->color" maxlength="80"
                placeholder="{{ __('interface.for_example_black_with_brown_edges') }}" />
        </div>
        <x-form.field name="description" label="{{ __('interface.item_description') }}" type="textarea"
            :value="$record?->description" rows="4" minlength="20" maxlength="3000"
            hint="{{ __('interface.at_least_20_characters_describe_the_size_shape') }}" required />
        <div class="report-wizard-note"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
            <p> {{ __('interface.do_not_post_full_identity_numbers_serial_numbers') }} </p>
        </div>
    </fieldset>

    <fieldset data-wizard-step="1" class="report-wizard-panel">
        <legend tabindex="-1"> {{ __('interface.where_and_when_did_it_happen') }} </legend>
        <p class="report-wizard-description"> {{ __('interface.only_add_details_you_know_an_approximate_location') }}
        </p>

        <div class="report-field-grid">
            
            <x-form.field name="region_id" label="{{ __('interface.governorate_optional') }}" type="select">
                <option value=""> {{ __('interface.choose_governorate') }} </option>
                @foreach ($regions as $region)
                    <option value="{{ $region->id }}" @selected(old('region_id', $record?->region_id) == $region->id)>
                        {{ $region->getTranslation('name') }}</option>
                @endforeach
            </x-form.field>
            <x-form.field name="district" label="{{ __('interface.area_neighborhood_optional') }}" :value="$record?->district"
                maxlength="120" placeholder="{{ __('interface.for_example_al_mazzeh') }}" />
        </div>

        <x-form.field name="location_description" label="{{ __('interface.loss_or_discovery_location_optional') }}"
            :value="$record?->location_description" maxlength="255"
            placeholder="{{ __('interface.for_example_at_the_bus_stop_near_the') }}" />
        <x-form.field name="landmark" label="{{ __('interface.nearby_landmark_optional') }}" :value="$record?->landmark"
            maxlength="180" placeholder="{{ __('interface.a_nearby_street_park_or_shop') }}" />
        <div class="report-field-grid">
            <x-form.field name="event_date" label="{{ __('interface.loss_or_discovery_date_optional') }}"
                type="date" :value="$record?->event_date?->format('Y-m-d')" :max="now()->toDateString()" />
            <x-form.field name="event_time" label="{{ __('interface.approximate_time_optional') }}" type="time"
                :value="$record?->event_time ? substr($record->event_time, 0, 5) : null" />
        </div>
        <x-form.field name="circumstances" label="{{ __('interface.how_was_the_item_lost_or_found_optional') }}"
            type="textarea" :value="$record?->circumstances" rows="3" maxlength="1500"
            placeholder="{{ __('interface.for_example_in_a_taxi_or_on_a') }}" />
        <div data-report-type="lost"><x-form.field name="reward_amount"
                label="{{ __('interface.reward_for_returning_the_item_optional') }}" type="number" :value="$record?->reward_amount"
                min="0" max="9999999999.99" step="0.01"
                hint="{{ __('interface.amount_in_syrian_pounds_leave_blank_if_you') }}" /></div>
        <div data-report-type="found"><x-form.field name="verification_question"
                label="{{ __('interface.ownership_verification_question') }}" :value="$record?->verification_question" maxlength="500"
                minlength="5" hint="{{ __('interface.ask_about_a_detail_not_visible_in_the') }}"
                data-found-required /><x-form.field name="handover_details"
                label="{{ __('interface.handover_instructions_optional') }}" type="textarea" :value="$record?->handover_details"
                rows="3" maxlength="1000"
                hint="{{ __('interface.add_general_information_such_as_leaving_the_item') }}" /></div>
        <x-form.field name="whatsapp_phone" label="{{ __('interface.whatsapp_contact_number_optional') }}"
            type="tel" :value="$record?->whatsapp_phone" maxlength="30" dir="ltr" placeholder="+9639XXXXXXXX"
            hint="{{ __('interface.include_your_country_code_for_found_items_the') }}" />
        @if ($editing && $item->images->isNotEmpty())
            <div>
                <h2 class="report-photos-heading"> {{ __('interface.current_photos') }} </h2>
                <div class="report-existing-photos">
                    @foreach ($item->images as $image)
                        <div><img src="{{ asset('storage/' . $image->path) }}"
                                alt="{{ __('interface.item_photo', ['number' => $loop->iteration]) }}" width="160"
                                height="120" loading="lazy"><button type="submit"
                                form="delete-image-{{ $image->id }}"
                                onclick="return confirm(@js(__('interface.delete_this_photo')))"
                                aria-label="{{ __('interface.delete_photo', ['number' => $loop->iteration]) }}"><i
                                    class="fa-solid fa-xmark" aria-hidden="true"></i></button></div>
                    @endforeach
                </div>
            </div>
        @endif
        <x-form.field name="images[]" id="report-images" label="{{ __('interface.item_photos_optional') }}"
            type="file" multiple accept="image/jpeg,image/png,image/webp"
            hint="{{ __('interface.up_to_5_photos_in_total_each_up') }}" data-site-upload />
        @if ($errors->has('images.*'))
            <p class="site-field-error" role="alert">{{ $errors->first('images.*') }}</p>
        @endif
        <p data-wizard-files-error class="site-field-error" role="alert" hidden></p>
    </fieldset>

    <footer class="report-wizard-actions">
        <button type="button" data-wizard-back class="report-wizard-secondary" hidden><i
                class="fa-solid fa-arrow-right" aria-hidden="true"></i> {{ __('interface.previous') }} </button>
        <a href="{{ $editing ? route('items.show', $item) : route('items.index') }}" class="report-wizard-cancel">
            {{ __('interface.cancel') }} </a>
        <button type="button" data-wizard-next class="report-wizard-primary" hidden>
            {{ __('interface.next_location_and_photos') }} <i class="fa-solid fa-arrow-left"
                aria-hidden="true"></i></button>
        <button type="submit" data-wizard-publish class="report-wizard-primary"><i class="fa-solid fa-check"
                aria-hidden="true"></i>
            {{ $editing ? __('interface.save_changes') : __('interface.publish_report') }}</button>
    </footer>
</form>
@if ($editing)
    @foreach ($item->images as $image)
        <form id="delete-image-{{ $image->id }}" method="POST"
            action="{{ route('items.images.destroy', [$item, $image]) }}" hidden>@csrf @method('DELETE')
        </form>
    @endforeach
@endif
