<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>{{ (! empty($title) ? $title . " - " : "") . config("app.name") }}</title>

    @cspMetaTag
    
    @if (!empty($meta))
      {{ $meta }}
    @endif

    @if (isset($open_graph) && is_array($open_graph))
      @foreach ($open_graph as $key => $value)
        @if ($value !== null)
          <meta property="og:{{ $key }}" content="{{ $value }}" />
        @endif
      @endforeach
    @endif

    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="shortcut icon" href="/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="MyWebSite" />
    <link rel="manifest" href="/site.webmanifest" />

    @vite(["resources/kocina/scss/app.scss", "resources/kocina/js/bootstrap.js"])

    {!! JsonLd::generate() !!}
  </head>
  <body 
    @class([
      $bodyClasses ?? null
    ])
  >
    {{ $slot }}

    @stack("scripts")
  </body>
</html>
