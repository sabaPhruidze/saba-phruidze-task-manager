<x-layout>
    <div class="w-[90rem] h-[944px] gap-25 flex flex-row items-center">
    <img 
        src="{{ asset('images/auth/login-cover.png') }}" 
        alt="login cover" 
        class="w-[43.75rem] h-full rounded rounded-l-[50px] object-cover"
    >

    <div class="w-[29rem] h-92">
        <div class="w-full flex flex-row justify-between items-start">
            <div class="space-y-4">
                <h1 class="{{app()->getLocale() === 'ka' ? 'leading-[32px]' : 'leading-[16px]'}} text-[#2F363D] text-[32px] font-bold">{{__('auth.welcome_back')}}</h1>
                <p class="leading-[16px] text-[#6A737D]">{{__('auth.enter_details')}}</p>
            </div>

            <img 
                src="{{ asset('images/auth/smile.svg') }}" 
                alt="smile image" 
                class="w-15 h-12"
            >
        </div>
        <form method="POST" action="{{route('login.store')}}" class="mt-[56px] space-y-[24px]">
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
      <div class="flex justify-center items-end h-full mb-15">
        <x-language-switcher/>
      </div>
    </div>
    </div>
</x-layout>