@if($errors->any())
    <div role="alert" tabindex="-1" data-site-errors class="profile-error-summary">
        <strong> {{ __('interface.check_these_fields_to_complete_your_report') }} </strong>
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
