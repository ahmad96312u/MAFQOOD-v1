@extends('layouts.app')
@section('title', __('interface.edit_report'))
@section('content')
<div class="site-form-page max-w-4xl mx-auto px-4 py-8">
    <header class="site-page-heading"><h1> {{ __('interface.edit_report') }} </h1><p> {{ __('interface.review_the_item_and_location_details_then_save') }} </p></header>
    @include('items.partials.form-errors')
    @include('items.partials.report-form')
</div>
@endsection
