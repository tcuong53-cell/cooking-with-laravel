@component('mail::message')
# {{ __('auth.emails.verify_email.subject') }}

{{ __('auth.emails.verify_email.line_1') }}

@component('mail::button', ['url' => $actionUrl ?? $url])
{{ $actionText ?? __('auth.emails.verify_email.action') }}
@endcomponent

{{ __('auth.emails.verify_email.line_2') }}

{{ __('auth.emails.general.thanks') }}<br>
{{ config('app.name') }}
@endcomponent