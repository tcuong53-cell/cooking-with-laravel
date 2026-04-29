<x-kocina.layout>
  <div class="container recipes-page">
    @if ($recipes->total() > 0)
      <div class="hero hero-plates-mirrored">
        <div class="hero-overlay"></div>
        <h1 class="hero-title">{{ __('recipes.index.hero_title') }}</h1>
        <p class="hero-text">
          {{ __('recipes.index.hero_text') }}
        </p>
        <div class="hero-import">
          <form action="{{ route('import.create.' . app()->getLocale()) }}" method="GET" class="hero-import-form">
            <input type="url" name="url" placeholder="{{ __('recipes.index.hero_import_placeholder') }}" required class="hero-import-input">
            <button type="submit" class="button button-primary hero-import-btn">{{ __('recipes.index.hero_import_btn') }}</button>
          </form>
        </div>
      </div>

      <div class="usps-section">
        <div class="usp-item usp-zig-zag">
          <div class="usp-content">
            <h3 class="usp-title">{{ __('recipes.index.usp_skip_blog_title') }}</h3>
            <p class="usp-text">{{ __('recipes.index.usp_skip_blog_text') }}</p>
          </div>
          <div class="usp-visual" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 100)">
            <div class="usp-mockup-messy" :class="scrolled ? 'opacity-0' : 'opacity-100'">
                <div class="mockup-header"></div>
                <div class="mockup-ad"></div>
                <div class="mockup-text-lines">
                    <div class="line"></div>
                    <div class="line"></div>
                    <div class="line"></div>
                </div>
            </div>
            <div class="usp-mockup-clean" :class="scrolled ? 'opacity-100' : 'opacity-0'">
                <div class="mockup-clean-title"></div>
                <div class="mockup-clean-ingredients">
                    <div class="line-short"></div>
                    <div class="line-short"></div>
                </div>
            </div>
          </div>
        </div>

        <div class="usp-item usp-zig-zag usp-reverse">
          <div class="usp-content">
            <h3 class="usp-title">{{ __('recipes.index.usp_make_yours_title') }}</h3>
            <p class="usp-text">{{ __('recipes.index.usp_make_yours_text') }}</p>
          </div>
          <div class="usp-visual">
            <div class="usp-icon-wrapper">
              <i class="fa-solid fa-pen-to-square"></i>
            </div>
          </div>
        </div>

        <div class="usp-item usp-zig-zag">
          <div class="usp-content">
            <h3 class="usp-title">{{ __('recipes.index.usp_kitchen_ready_title') }}</h3>
            <p class="usp-text">{{ __('recipes.index.usp_kitchen_ready_text') }}</p>
          </div>
          <div class="usp-visual">
            <div class="usp-icon-wrapper">
              <i class="fa-solid fa-mobile-screen"></i>
            </div>
          </div>
        </div>

        <div class="usp-item usp-zig-zag usp-reverse">
          <div class="usp-content">
            <h3 class="usp-title">{{ __('recipes.index.usp_share_title') }}</h3>
            <p class="usp-text">{{ __('recipes.index.usp_share_text') }}</p>
          </div>
          <div class="usp-visual">
            <div class="usp-icon-wrapper">
              <i class="fa-solid fa-users"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="recipes-grid">
        <h2 class="recipes-title">{{ __('recipes.index.title') }}</h2>

        <x-kocina.search-bar class="recipes-search" />
      </div>

      <div class="recipes-grid">
        @foreach ($recipes->items() as $recipe)
          <x-kocina.recipe-card :recipe="$recipe" :show_author="true" />
        @endforeach
      </div>

      @if ($recipes->hasPages())
        <x-kocina.pagination :paginator="$recipes" />
      @endif
    @else
      <p>{{ __('recipes.no_recipes') }}</p>

      @auth
        <a href="{{ route('recipes.create.' . app()->getLocale()) }}" class="button button-primary">{{ __('recipes.add_first') }}</a>
      @endauth
    @endif
  </div>
</x-kocina.layout>
