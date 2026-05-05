<div id="navbar" class="navbar" x-data="navbar" x-bind="events" :class="{ 'navbar-search-open' : openSearch }">
    <div class="container navbar-container">
        <div class="navbar-left">
            <a href="{{ Auth::check() ? route('users.my-recipes.' . app()->getLocale()) : route('home') }}" class="navbar-title">{{ config('app.name') }}</a>
            <nav class="navbar-menu-list">
                <x-kocina.nav-list />
            </nav>
        </div>

        <div class="navbar-right">
            <x-language-switcher />
            
            <button
                aria-label="{{ __('nav.expand_menu') }}"
                class="navbar-button navbar-nav-button"
                :class="{'navbar-nav-button-active' : openNav}"
                @click="toggleNav()"
            >
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>

            <div class="navbar-user-button-group">
                @guest
                    <a href="{{ route('login.' . app()->getLocale()) }}" class="button button-primary">{{ __('nav.login') }}</a>
                    <a href="{{ route('register.' . app()->getLocale()) }}" class="button button-primary-outline">{{ __('nav.register') }}</a>
                @endguest

                @auth
                    <a href="{{ route('users.my-recipes.' . app()->getLocale()) }}" class="button button-primary">{{ __('nav.my_recipes') }}</a>

                    <button class="navbar-button navbar-user-button" @click="toggleAddRecipeMenu()">
                        <x-icon.plus width="24" height="24" />
                    </button>

                    <nav
                        class="navbar-dropdown-menu"
                        x-cloak
                        x-show="openAddRecipeMenu"
                        x-trap="openAddRecipeMenu"
                        @click.outside="if(openAddRecipeMenu) toggleAddRecipeMenu()"
                        @keyup.esc="if(openAddRecipeMenu) toggleAddRecipeMenu()"
                        x-transition
                    >
                        <x-kocina.nav-list-add-recipe />
                    </nav>

                    <button class="navbar-button navbar-user-button" @click="toggleUserMenu()">
                        <x-icon.user width="24" height="24" />
                    </button>

                    <nav
                        class="navbar-dropdown-menu"
                        x-cloak
                        x-show="openUserMenu"
                        x-trap="openUserMenu"
                        @click.outside="if(openUserMenu) toggleUserMenu()"
                        @keyup.esc="if(openUserMenu) toggleUserMenu()"
                        x-transition
                    >
                        <x-kocina.nav-list-user />
                    </nav>
                @endauth
            </div>
        </div>
    </div>

    <div
        x-cloak
        x-show="openNav"
        x-bind="offcanvasOverlayTransition"
        @click="toggleNav"
        class="navbar-menu-offcanvas-overlay"
    >
    </div>

    <nav
        x-cloak
        x-show="openNav"
        x-trap.noscroll="openNav"
        x-bind="offcanvasTransition"
        class="navbar-menu-offcanvas"
    >
        <x-kocina.nav-list />

        <div class="navbar-menu-offcanvas-user">
            @guest
                <ul>
                    <li><a href="{{ route('login.' . app()->getLocale()) }}" class="button button-primary">{{ __('nav.login') }}</a></li>
                    <li><a href="{{ route('register.' . app()->getLocale()) }}" class="button button-primary-outline">{{ __('nav.register') }}</a></li>
                </ul>
            @endguest

            @auth
                <a href="{{ route('users.my-recipes.' . app()->getLocale()) }}" class="button button-primary" style="display: inline-block; margin-bottom: 1rem;">{{ __('nav.my_recipes') }}</a>
                <x-kocina.nav-list-add-recipe />
                <x-kocina.nav-list-user />
            @endauth
        </div>

        <button class="navbar-menu-offcanvas-button" @click="toggleNav">
            <span class="sr-only">{{ __('nav.collapse_menu') }}</span>
        </button>
    </nav>
</div>

