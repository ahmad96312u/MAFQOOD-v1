@extends('layouts.guest')
@section('title', 'إنشاء حساب')
@section('content')
<div class="signup-intro">
    <span class="signup-symbol" aria-hidden="true"><i class="fa-solid fa-hand-holding-heart"></i></span>
    <h1>خلّينا نرجّع الضايع لأصحابه.</h1>
    <p>أنشئ حسابك لتنشر بلاغاتك وتتواصل مع أصحاب الأغراض.</p>
</div>
@if($errors->any())
    <div role="alert" tabindex="-1" data-site-errors class="signup-error-summary">راجع الحقول المعلّمة تحت، وعدّلها لتكمل إنشاء الحساب.</div>
@endif
<form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="signup-form signup-registration">
    @csrf
    <fieldset class="signup-section">
        <legend>البيانات الشخصية</legend>
        <p class="signup-section-description">الاسم واسم الأب وتاريخ الميلاد مطلوبة لإكمال التسجيل.</p>
        <x-form.field name="name" label="الاسم الكامل" autocomplete="name" maxlength="255" placeholder="مثلًا محمد أحمد" required />
        <x-form.field name="father_name" label="اسم الأب" maxlength="255" placeholder="اسم الأب" required />
        <x-form.field name="birth_date" label="تاريخ الميلاد" type="date" autocomplete="bday" :max="now()->toDateString()" required />
    </fieldset>

    <fieldset class="signup-section">
        <legend>بيانات الحساب</legend>
        <x-form.field name="email" label="البريد الإلكتروني" type="email" autocomplete="email" dir="ltr" maxlength="255" placeholder="name@example.com" required />
        <x-form.field name="phone" label="رقم الهاتف (اختياري)" type="tel" autocomplete="tel" dir="ltr" maxlength="20" placeholder="+963 9XX XXX XXX" />
        <x-form.field name="password" label="كلمة المرور" type="password" autocomplete="new-password" minlength="8" hint="استخدم 8 أحرف على الأقل." required />
        <x-form.field name="password_confirmation" label="تأكيد كلمة المرور" type="password" autocomplete="new-password" minlength="8" required />
    </fieldset>

    <fieldset class="signup-section">
        <legend>الموقع والصورة <small>اختياري</small></legend>
        <p class="signup-section-description">يمكنك ترك هذه البيانات فارغة وإنشاء حسابك.</p>
        <x-form.field name="region_id" label="المحافظة" type="select" autocomplete="address-level1">
            <option value="">اختر المحافظة</option>
            @foreach($governorates as $governorate)
                <option value="{{ $governorate->id }}" @selected(old('region_id') == $governorate->id)>{{ $governorate->name }}</option>
            @endforeach
        </x-form.field>
        <x-form.field name="district" label="المنطقة / الحي" autocomplete="address-level2" maxlength="120" placeholder="مثلًا: المزة" hint="اكتب المنطقة أو الحي دون عنوانك التفصيلي." />
        <x-form.field name="avatar" label="الصورة الشخصية" type="file" accept="image/jpeg,image/png,image/webp" hint="JPG أو PNG أو WebP، بحد أقصى 2 ميغابايت." data-site-upload />
    </fieldset>
    <p class="signup-privacy">تعرّف على طريقة استخدام بياناتك في <a href="{{ route('privacy') }}">سياسة الخصوصية</a>.</p>
    <button type="submit" class="signup-submit">إنشاء الحساب <i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
    <p class="signup-login">عندك حساب؟ <a href="{{ route('login') }}">تسجيل الدخول</a></p>
</form>
@endsection
