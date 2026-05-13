<x-kocina.layout-clean :title="__('auth.confirm_password_title')">
    <div class="grid grid-cols-1">
        <div class="p-8 md:p-12 lg:p-16 flex items-center justify-center">
            <div class="w-full sm:w-3/4 max-w-md">
                <div class="text-center mb-8">
                    <a class="text-3xl text-[#eb4a36] font-title tracking-tight no-underline" href="{{ route('home', ['locale' => app()->getLocale()]) }}">
                        {{ config('app.name') }}
                    </a>
                </div>
                <div class="text-center mb-10">
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900">{{ __('auth.confirm_password_title') }}</h1>
                </div>

                <div class="mb-6 text-sm text-center text-gray-600">
                    {{ __('auth.confirm_password_description') }}
                </div>

                <x-validation-errors class="mb-6" />
 
                 @if ($status)
                     <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm text-center">
                         {{ $status }}
                     </div>
                 @endif

                <form class="space-y-6" method="POST" action="{{ url()->current() }}">
                    @csrf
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
                            autofocus
                        />
                    </div>

                    <div>
                        <button
                            type="submit"
                            class="w-full bg-[#eb4a36] text-white py-4 px-8 rounded-full font-bold hover:bg-[#e9351f] hover:scale-110 active:scale-100 transition-all duration-300 disabled:opacity-50 focus:outline-none focus:outline-2 focus:outline-offset-4 focus:outline-[#eb4a36]"
                        >
                            {{ __('auth.confirm_password_button') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-kocina.layout-clean>
