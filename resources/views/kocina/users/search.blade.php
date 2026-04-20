@props(['user', 'recipes', 'searchKey'])

<x-kocina.layout>
    <div class="container page">
        <div class="search">
            <x-kocina.search-bar class="search-bar" :search-key="$searchKey" :action="route('users.search.' . app()->getLocale(), $user->public_url)" />

            <h1 class="search-title">{{ __('recipes.search.title') }}</h1>

            <div @class(['search-subtitle', 'no-results' => $recipes->total() === 0])>
                @if ($recipes->total() > 0)
                    @if ($searchKey)
                        @if ($recipes->total() === 1)
                            {{ __('recipes.search.user.subtitle_single', ['query' => $searchKey, 'name' => $user->name]) }}
                        @else
                            {{ __('recipes.search.user.subtitle_multiple', ['count' => $recipes->total(), 'query' => $searchKey, 'name' => $user->name]) }}
                        @endif
                    @else
                        {{ __('recipes.search.user.subtitle_all', ['count' => $recipes->total(), 'name' => $user->name]) }}
                    @endif
                @else
                    {!! __('recipes.search.user.no_results', [
                        'query' => $searchKey,
                        'name' => $user->name,
                        'browse_link' => '<a href="' . route('users.recipes.' . app()->getLocale(), $user->public_url) . '">' . __('recipes.search.browse') . '</a>'
                    ]) !!}
                @endif
            </div>

            @if ($recipes->total() > 0)
                <div class="recipes-grid">
                    @foreach ($recipes->items() as $recipe)
                        <x-kocina.recipe-card :recipe="$recipe" title_tag="h2" />
                    @endforeach
                </div>
            @endif

            @if ($recipes->hasPages())
                <x-kocina.pagination :paginator="$recipes" />
            @endif
        </div>
    </div>
</x-kocina.layout>