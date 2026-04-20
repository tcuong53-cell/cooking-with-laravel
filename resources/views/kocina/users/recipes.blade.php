<x-kocina.layout>
  <div class="container recipes-page">
      <div class="hero hero-plates-mirrored">
        <div class="hero-overlay"></div>
        <h1 class="hero-title">
          @if ($recipes->total() > 0)
            {{ __('recipes.user.hero_title', ['name' => $user->name]) }}
          @else
            {{ __('recipes.user.no_recipes_hero_title', ['name' => $user->name]) }}
          @endif
        </h1>
        @if ($recipes->total() > 0)
          <p class="hero-text">
            {{ __('recipes.user.hero_text', ['name' => $user->name]) }}
          </p>
        @endif
      </div>
    @if ($recipes->total() > 0)
      <div class="recipes-grid">
        <h2 class="recipes-title">
          {{ __('recipes.user.recipes_title', ['name' => $user->name]) }}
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
    @endif
  </div>
</x-kocina.layout>