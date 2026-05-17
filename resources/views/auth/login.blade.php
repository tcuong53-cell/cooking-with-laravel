<x-kocina.layout-clean :title="__('auth.login.title')">
    <div class="grid grid-cols-1 md:grid-cols-2">
        <div class="p-8 md:p-12 lg:p-16 flex items-center justify-center">
            <div class="w-full sm:w-3/4 max-w-md">
                <div class="text-center mb-8">
                    <a class="text-3xl text-[#eb4a36] font-title tracking-tight no-underline" href="{{ route('home', ['locale' => app()->getLocale()]) }}">
                        {{ config('app.name') }}
                    </a>
                </div>
                <div class="text-center mb-10">
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900">{{ __('auth.login.title') }}</h1>
                </div>

                <x-validation-errors class="mb-6" />
 
                 @if ($status)
                     <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm text-center">
                         {{ $status }}
                     </div>
                 @endif

                <form class="space-y-6" method="POST" action="{{ url()->current() }}">
                    @csrf
                    @honeypot
                    <div>
                        <label class="block text-sm text-center font-medium text-gray-700 mb-2" for="email">
                            {{ __('auth.email') }}
                        </label>
                        <input
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="w-full px-4 py-3 rounded-full border border-gray-300 focus:ring-2 focus:ring-[#eb4a36] focus:border-[#eb4a36] text-center transition-all"
                            type="email"
                            required
                            autofocus
                            autocomplete="username"
                        />
                    </div>
                    <div>
                        <label class="block text-sm text-center font-medium text-gray-700 mb-2" for="password">
                            {{ __('auth.password') }}
                        </label>
                        <input
                            id="password"
                            name="password"
                            class="w-full px-4 py-3 rounded-full border border-gray-300 focus:ring-2 focus:ring-[#eb4a36] focus:border-[#eb4a36] text-center transition-all"
                            type="password"
                            required
                            autocomplete="current-password"
                        />
                    </div>

                    <div class="flex items-center justify-center">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            class="h-4 w-4 text-[#eb4a36] focus:ring-3 border-gray-300 rounded"
                            {{ old('remember') ? 'checked' : '' }}
                        />
                        <label for="remember" class="ml-2 block text-sm text-center font-medium text-gray-700">
                            {{ __('auth.remember_me') }}
                        </label>
                    </div>

                    <div class="text-sm text-center">
                        <a href="{{ route('password.request.' . app()->getLocale()) }}" class="font-medium text-[#eb4a36] hover:underline">
                            {{ __('auth.login.forgot_password') }}
                        </a>
                    </div>

                    <div>
                        <button
                            type="submit"
                            class="w-full bg-[#eb4a36] text-white py-4 px-8 rounded-full font-bold hover:bg-[#e9351f] hover:scale-110 active:scale-100 transition-all duration-300 disabled:opacity-50 focus:outline-none focus:outline-2 focus:outline-offset-4 focus:outline-[#eb4a36]"
                        >
                            {{ __('auth.login.title') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="hidden md:flex p-8 lg:p-12 items-center justify-center text-white">
            <div
                class="bg-cover bg-no-repeat bg-center bg-black/40 bg-blend-overlay rounded-3xl w-full h-full max-h-[700px] flex items-center justify-center overflow-hidden"
                style="background-image: url('{{ Vite::asset('resources/kocina/img/joseph-gonzalez-zcUgjyqEwe8-unsplash.avif') }}');"
            >
                <div class="p-8 md:p-12 text-center">
                    <h2 class="text-4xl text-white font-bold mb-6 tracking-tight">{{ __('auth.welcome') }}</h2>
                    <p class="text-lg mb-10 text-gray-100 max-w-sm mx-auto">{{ __('auth.register_text') }}</p>
                    <div>
                        <a
                            href="{{ route('register.' . app()->getLocale()) }}"
                            class="inline-block bg-[#eb4a36] text-white py-4 px-12 rounded-full font-bold hover:bg-[#e9351f] no-underline hover:text-white hover:scale-110 active:scale-100 transition-all duration-300 focus:outline-none focus:outline-2 focus:outline-offset-4 focus:outline-[#eb4a36]"
                        >
                            {{ __('auth.register') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-kocina.layout-clean>