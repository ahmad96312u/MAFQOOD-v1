@extends('layouts.app')
@section('title', __('interface.post_a_report_147a9b'))
@section('content')
<div class="site-form-page max-w-4xl mx-auto px-4 py-8">
    <header class="site-page-heading"><h1> {{ __('interface.post_a_new_report_3e769b') }} </h1><p> {{ __('interface.clear_details_help_reunite_items_with_their_owners') }} </p></header>
    @include('items.partials.form-errors')
    @include('items.partials.report-form')
</div>
@endsection

