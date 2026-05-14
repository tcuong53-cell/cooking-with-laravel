@component('mail::message')
# {{ __('auth.emails.verify_email.subject') }}

{{ __('auth.emails.verify_email.line_1') }}

@component('mail::button', ['url' => $url])
{{ __('auth.emails.verify_email.action') }}
@endcomponent

{{ __('auth.emails.verify_email.line_2', ['count' => config('auth.verification.expire', 60)]) }}
 
 {{ __('auth.emails.verify_email.line_3') }}

{{ __('auth.emails.general.thanks') }}<br>
{{ config('app.name') }}

@slot('subcopy')
{{ __('auth.emails.general.trouble_clicking', ['actionText' => __('auth.emails.verify_email.action')]) }}
[{{ $url }}]({{ $url }})
@endslot
@endcomponent