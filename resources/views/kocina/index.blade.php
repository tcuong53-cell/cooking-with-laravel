<x-kocina.layout>
  <div class="container recipes-page">
    <div class="hero hero-plates-mirrored">
      <div class="hero-overlay"></div>
      <h1 class="hero-title">{{ __('home.hero_title') }}</h1>
      <p class="hero-text">
        {{ __('home.hero_text') }}
      </p>
      <div class="hero-import">
        @auth
          <a href="{{ route('users.my-recipes.' . app()->getLocale()) }}" class="button button-primary button-large">{{ __('nav.my_recipes') }}</a>
        @else
          <a href="{{ route('register.' . app()->getLocale()) }}" class="button button-primary button-large">{{ __('home.try') }}</a>
        @endauth
      </div>
    </div>

    <div class="usps-section">
      <div class="usp-item usp-zig-zag">
        <div class="usp-content">
          <h3 class="usp-title">{{ __('home.usp_skip_blog_title') }}</h3>
          <p class="usp-text">{{ __('home.usp_skip_blog_text') }}</p>
        </div>
        <div class="usp-visual">
          <img src="{{ Vite::asset('resources/kocina/img/extract-recipe.png') }}" alt="{{ __('home.usp_skip_blog_title') }}" class="usp-image">
        </div>
      </div>

      <div class="usp-item usp-zig-zag usp-reverse">
        <div class="usp-content">
          <h3 class="usp-title">{{ __('home.usp_make_yours_title') }}</h3>
          <p class="usp-text">{{ __('home.usp_make_yours_text') }}</p>
        </div>
        <div class="usp-visual">
          <img src="{{ Vite::asset('resources/kocina/img/edit-recipe.png') }}" alt="{{ __('home.usp_make_yours_title') }}" class="usp-image">
        </div>
      </div>

      <div class="usp-item usp-zig-zag">
        <div class="usp-content">
          <h3 class="usp-title">{{ __('home.usp_kitchen_ready_title') }}</h3>
          <p class="usp-text">{{ __('home.usp_kitchen_ready_text') }}</p>
        </div>
        <div class="usp-visual">
          <img src="{{ Vite::asset('resources/kocina/img/cooking-mode.png') }}" alt="{{ __('home.usp_kitchen_ready_title') }}" class="usp-image">
        </div>
      </div>

      <div class="usp-item usp-zig-zag usp-reverse">
        <div class="usp-content">
          <h3 class="usp-title">{{ __('home.usp_share_title') }}</h3>
          <p class="usp-text">{{ __('home.usp_share_text') }}</p>
        </div>
        <div class="usp-visual">
          <img src="{{ Vite::asset('resources/kocina/img/share-recipe.png') }}" alt="{{ __('home.usp_share_title') }}" class="usp-image">
        </div>
      </div>
    </div>

    <div class="cta-section">
      <h3>{{ __('home.cta_title') }}</h3>
      <p>{{ __('home.cta_text') }}</p>
      @auth
        <a href="{{ route('users.my-recipes.' . app()->getLocale()) }}" class="button button-primary button-large">{{ __('nav.my_recipes') }}</a>
      @else
        <a href="{{ route('register.' . app()->getLocale()) }}" class="button button-primary button-large">{{ __('home.try') }}</a>
      @endauth
    </div>
  </div>

</x-kocina.layout>
