<x-kocina.layout>
  @php
      $name = auth()->check() && auth()->id() === $user->id ? __('recipes.user.me') : $user->name;
  @endphp
  <div class="container recipes-page">
      <div class="hero hero-plates-mirrored">
        <div class="hero-overlay"></div>
        <h1 class="hero-title">
          @if ($recipes->total() > 0)
            {{ __('recipes.user.hero_title', ['name' => $name]) }}
          @else
            {{ __('recipes.user.no_recipes_hero_title', ['name' => $name]) }}
          @endif
        </h1>
        @if ($recipes->total() > 0)
          <p class="hero-text">
            {{ __('recipes.user.hero_text', ['name' => $name]) }}
          </p>
        @endif
      </div>
    @if ($recipes->total() > 0)
      <div class="recipes-grid">
        <h2 class="recipes-title">
          {{ __('recipes.user.recipes_title', ['name' => $name]) }}
        </h2>

        <x-kocina.search-bar class="recipes-search" :action="route('users.search.' . app()->getLocale(), $user->public_url)" />
      </div>

      <div class="recipes-grid">
        @foreach ($recipes->items() as $recipe)
          <x-kocina.recipe-card :recipe="$recipe" />
        @endforeach
      </div>

      @if ($recipes->hasPages())
        <x-kocina.pagination :paginator="$recipes" />
      @endif
    @else
      <p>
        {{ __('recipes.no_recipes') }}
      </p>

      @auth
      <a href="{{ route('recipes.create.' . app()->getLocale()) }}" class="button button-primary">{{ __('recipes.add_first') }}</a>
      @endauth
    @endif
  </div>
</x-kocina.layout>