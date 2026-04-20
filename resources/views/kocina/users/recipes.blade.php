<x-kocina.layout>
  <div class="container recipes-page">
    @if ($recipes->total() > 0)
      <div class="hero hero-plates-mirrored">
        <div class="hero-overlay"></div>
        <h1 class="hero-title">
          {{ __('recipes.user.hero_title', ['name' => $user->name]) }}
        </h1>
        <p class="hero-text">
          {{ __('recipes.user.hero_text', ['name' => $user->name]) }}
        </p>
      </div>

      <div class="recipes-grid">
        <h2 class="recipes-title">
          {{ __('recipes.user.recipes_title', ['name' => $user->name]) }}
        </h2>

        <x-kocina.search-bar class="recipes-search" />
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
      <div class="hero hero-plates-mirrored">
        <div class="hero-overlay"></div>
        <h1 class="hero-title">
          {{ __('recipes.user.no_recipes_hero_title', ['name' => $user->name]) }}
        </h1>
      </div>

      <p>
        {{ __('recipes.no_recipes') }}
      </p>
    @endif
  </div>
</x-kocina.layout>