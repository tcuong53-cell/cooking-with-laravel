<x-kocina.layout-clean :title="__('auth.verify_email_title')">
    <div class="grid grid-cols-1">
        <div class="p-8 md:p-12 lg:p-16 flex items-center justify-center">
            <div class="w-full sm:w-3/4 max-w-md">
                <div class="text-center mb-8">
                    <a class="text-3xl text-[#eb4a36] font-title tracking-tight no-underline" href="{{ route('home', ['locale' => app()->getLocale()]) }}">
                        {{ config('app.name') }}
                    </a>
                </div>
                <div class="text-center mb-10">
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900">{{ __('auth.verify_email_title') }}</h1>
                </div>

                <div class="mb-6 text-sm text-center text-gray-600">
                    {{ __('auth.verify_email_description') }}
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm text-center font-medium">
                        {{ __('auth.verification_link_sent') }}
                    </div>
                @endif

                <div class="mt-8 flex flex-col space-y-4 items-center">
                    <form method="POST" action="{{ route('verification.send.' . app()->getLocale()) }}" class="w-full">
                        @csrf
                        <button
                            type="submit"
                            class="w-full bg-[#eb4a36] text-white py-4 px-8 rounded-full font-bold hover:bg-[#e9351f] hover:scale-110 active:scale-100 transition-all duration-300 disabled:opacity-50 focus:outline-none focus:outline-2 focus:outline-offset-4 focus:outline-[#eb4a36]"
                        >
                            {{ __('auth.resend_verification_email') }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout.' . app()->getLocale()) }}" class="w-full">
                        @csrf
                        <button
                            type="submit"
                            class="w-full bg-white text-gray-700 border border-gray-300 py-4 px-8 rounded-full font-bold hover:bg-gray-50 transition-all duration-300 focus:outline-none"
                        >
                            {{ __('auth.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-kocina.layout-clean>
