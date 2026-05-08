@component('mail::message')
# {{ __('Verify Email Address') }}

{{ __('Please click the button below to verify your email address.') }}

@component('mail::button', ['url' => $actionUrl ?? $url])
{{ $actionText ?? __('Verify Email Address') }}
@endcomponent

{{ __('If you did not create an account, no further action is required.') }}

{{ __('Thanks,') }}<br>
{{ config('app.name') }}
@endcomponent