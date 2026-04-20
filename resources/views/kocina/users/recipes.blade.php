<x-kocina.layout>
  <div class="container recipes-page">
    @if ($recipes->total() > 0)
      <div class="hero hero-plates-mirrored">
        <div class="hero-overlay"></div>
        <h1 class="hero-title">
          @if(app()->getLocale() === 'nl')
            Saved Flavors van {{ $user->name }}
          @else
            Saved Flavors by {{ $user->name }}
          @endif
        </h1>
        <p class="hero-text">
          @if(app()->getLocale() === 'nl')
            Ontdek de heerlijke recepten van {{ $user->name }}
          @else
            Discover the delicious recipes by {{ $user->name }}
          @endif
        </p>
      </div>

      <div class="recipes-grid">
        <h2 class="recipes-title">
          @if(app()->getLocale() === 'nl')
            Recepten van {{ $user->name }}
          @else
            Recipes by {{ $user->name }}
          @endif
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
          @if(app()->getLocale() === 'nl')
            Saved Flavours van {{ $user->name }}
          @else
            Saved Flavours by {{ $user->name }}
          @endif
        </h1>
      </div>

      <p>
        @if(app()->getLocale() === 'nl')
          {{ __('recipes.no_recipes') }}
        @else
          {{ __('recipes.no_recipes') }}
        @endif
      </p>
    @endif
  </div>
</x-kocina.layout>