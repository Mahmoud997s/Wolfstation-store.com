@component('mail::layout')
@slot('header')
    @component('mail::header', ['url' => config('app.url')])
        {{ config('app.name') }}
    @endcomponent
@endslot

# كود التحقق

عزيزي المستخدم،

كود التحقق الخاص بك هو:

<div style="text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 5px; margin: 20px 0;">
    {{ $code }}
</div>

هذا الكود صالح لمدة 30 دقيقة.

شكراً لاستخدامكم منصتنا،
{{ config('app.name') }}

@slot('footer')
    @component('mail::footer')
        © {{ date('Y') }} {{ config('app.name') }}. جميع الحقوق محفوظة.
    @endcomponent
@endslot
@endcomponent
