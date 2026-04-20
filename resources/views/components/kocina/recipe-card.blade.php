@props([
  "recipe",
  "title_tag" => "h3",
  "show_author" => false,
])

<div class="recipe-card">
  <a href="{{ route_recipe_show($recipe["public_id"] ?? '', $recipe["slug"], $recipe["locale"] ?? "nl") }}" class="recipe-card-link"{!! isset($recipe["no_index"]) && $recipe["no_index"] ? ' rel="nofollow"' : '' !!}>
    <div class="recipe-card-media">
      @if ($recipe["image"])
        <img
          src="{{ $recipe["image"] }}"
          alt="{{ $recipe["title"] }}"
          class="recipe-card-image"
          width="300"
          height="160"
        />
      @else
        <x-icon.meal class="recipe-card-image-placeholder" />
      @endif
    </div>

    {{-- @formatter:off --}}
    <{{ $title_tag }} class="recipe-card-title" lang="{{ $recipe["locale"] ?? "nl" }}">{{ $recipe["title"] }}</{{ $title_tag }}>
    {{-- @formatter:on --}}

    <div class="recipe-card-meta">
      @if ($show_author && ! empty($recipe["author"]))
        <span>{{ __('recipes.user_suffix', ['author' => $recipe["author"]]) }}</span>
      @endif
    </div>
  </a>

  @auth
    <a href="{{ route('recipes.edit.' . app()->getLocale(), $recipe['id']) }}" class="recipe-card-edit">
      <x-icon.pen />
    </a>
  @endauth
</div>
