@extends('layouts.app')
@section('title', 'نشر بلاغ')
@section('content')
<div class="site-form-page max-w-4xl mx-auto px-4 py-8">
    <header class="site-page-heading"><h1>نشر بلاغ جديد</h1><p>تفاصيل واضحة تقرّب الغرض من صاحبه.</p></header>
    @include('items.partials.form-errors')
    @include('items.partials.report-form')
</div>
@endsection
