<x-kocina.app body-classes="navbar-layout">
    <x-kocina.navbar />
    <x-kocina.flash-messages />

    {{ $slot }}

    <div class="container footer">
      <div class="footer-text">
        {!! __("app.copyright") !!}
      </div>
      <div class="footer-links"><a href="{{ route('privacy.' . app()->getLocale()) }}">Privacy</a></div>
    </div>
</x-kocina.app>