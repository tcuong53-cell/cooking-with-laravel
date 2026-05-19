<x-kocina.app :body-classes="$bodyClasses" {{ $attributes }}>
  <div class="absolute top-4 right-4">
    <x-language-switcher />
  </div>  

  <div class="container">
    {{ $slot }}
  </div>  

  <div class="container footer">
    <div class="footer-text">
      {!! __("app.copyright") !!}
    </div>
    <div class="footer-links"><a href="{{ route('privacy.' . app()->getLocale()) }}">Privacy</a></div>
  </div>
</x-kocina.app>