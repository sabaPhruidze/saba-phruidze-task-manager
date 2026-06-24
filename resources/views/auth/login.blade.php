<x-layout>
    <div class="flex h-[59rem] w-[90rem] flex-row items-center gap-25">
        <img
            src="{{ asset('images/auth/login-cover.png') }}"
            alt="login cover"
            class="h-full w-[43.75rem] rounded rounded-l-lg object-cover"
        >

<div class="relative h-[59rem] w-[29rem]">
    <div class="w-full absolute top-1/2 -translate-y-1/2 ">
        <div class="flex w-full flex-row items-start justify-between">
            <div class="space-y-4">
                <h1 class="{{ app()->getLocale() === 'ka' ? 'leading-8' : 'leading-4' }} text-[2rem] font-bold text-[#2F363D]">
                    {{ __('auth.welcome_back') }}
                </h1>

                <p class="leading-4 text-[#6A737D]">
                    {{ __('auth.enter_details') }}
                </p>
            </div>

            <img
                src="{{ asset('images/auth/smile.svg') }}"
                alt="smile image"
                class="h-12 w-15"
            >
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="mt-14 space-y-6">
            @csrf

            <x-form.input
                name="email"
                type="email"
                placeholder="{{ __('auth.email') }}"
            />

            <x-form.input
                name="password"
                type="password"
                placeholder="{{ __('auth.password_placeholder') }}"
                icon="{{ asset('images/auth/password-eye.svg') }}"
                closed-icon="{{ asset('images/auth/password-eye-closed.svg') }}"
                icon-alt="Password eye icon"
                label="{{ __('auth.password') }}"
            />

            <x-form.button>
                {{ __('auth.log_in') }}
            </x-form.button>
        </form>
    </div>

    <div class="absolute bottom-0 left-0 flex w-full justify-center">
        <x-language-switcher />
    </div>
</div>
    </div>
</x-layout>