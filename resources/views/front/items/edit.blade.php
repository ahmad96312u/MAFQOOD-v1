@extends('layouts.app')
@section('title', 'تعديل البلاغ')
@section('content')
<div class="site-form-page max-w-4xl mx-auto px-4 py-8">
    <header class="site-page-heading"><h1>تعديل البلاغ</h1><p>راجع مواصفات الغرض ومعلومات المكان، ثم احفظ التغييرات.</p></header>
    @include('items.partials.form-errors')
    @include('items.partials.report-form')
</div>
@endsection
