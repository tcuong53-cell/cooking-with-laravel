<p>Hi {{ auth()->user()->name }}!</p>

<ul {{ $attributes }}>
    <x-kocina.nav-list-item
        label="{{ __('nav.edit_profile') }}"
        :route="route('users.profile.edit.' . app()->getLocale())"
    />
    <x-kocina.nav-list-item
        label="{{ __('nav.settings') }}"
        :route="route('users.settings.edit.' . app()->getLocale())"
    />
    <x-kocina.nav-list-item
        label="{{ __('nav.change_password') }}"
        :route="route('users.password.edit.' . app()->getLocale())"
    />
    <li>
        <form method="post" action="{{ route("logout." . app()->getLocale()) }}">
            @csrf
            <button type="submit">{{ __("nav.logout") }}</button>
        </form>
    </li>

    @if (auth()->user()->is_admin)
        <hr />
        <x-kocina.nav-list-item
            label="{{ __('nav.manage_users') }}"
            :route="route('users.index.' . app()->getLocale())"
        />
        <x-kocina.nav-list-item
            label="{{ __('nav.manage_waitinglist') }}"
            :route="route('admin.waitinglist.index.' . app()->getLocale())"
        />
        <x-kocina.nav-list-item
            label="{{ __('nav.manage_recipes') }}"
            :route="route('admin.recipes.index.' . app()->getLocale())"
        />
    @endif
</ul>
