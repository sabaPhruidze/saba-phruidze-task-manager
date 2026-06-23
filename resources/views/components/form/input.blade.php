@props([
 'label'=> null,
 'name',
 'type' =>'text',
 'placeholder' => '',
 'icon' => null,
 'iconAlt' => '',
 'closedIcon' => null,
 'value' => '',
])

@php
    $inputPadding = $label ? 'pt-[38.5px] pb-[15.5px]' : 'py-[27px]';
    $borderColor = $errors->has($name) ? 'border border-[#E91818]' : 'focus:border focus:border-[#499AF9]';
    $isPassword = $type ==='password';
     $closedIconSource = $closedIcon ?? asset('images/auth/password-eye-closed.svg');
@endphp

<div class="w-full">
     <div 
       class="relative"
       @if ($isPassword && $icon)
           x-data="{showPassword:false}"
       @endif
      >
    @if ($label)
            <label
                for="{{ $name }}"
                class="absolute left-[24px] top-[15.5px] text-[12px] leading-[16px] text-[#2F363D]"
            >
                {{ $label }}
            </label>
        @endif

   
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
             @if ($isPassword && $icon)
              x-bind:type="showPassword ? 'text' : 'password'"
             @endif
            placeholder="{{ $placeholder }}"
            value="{{ old($name,$value) }}"
          {{ $attributes->merge([
    'class' => 'h-[78px] w-full rounded-[14px] bg-[#F6F8FA] px-[24px] ' . $inputPadding . ' text-sm text-[#2F363D] outline-none ' . $borderColor,
]) }}
        >

        @if ($icon && $isPassword)
            <button
                type="button"
                x-on:click="showPassword = ! showPassword"
                class="absolute right-6 top-1/2 h-5 w-5 -translate-y-1/2 cursor-pointer"
                aria-label="Toggle password visibility"
            >
                <img
                    src="{{ $icon }}"
                    alt="{{ $iconAlt }}"
                     x-bind:src="showPassword ? '{{ $closedIconSource }}' : '{{ $icon }}'"
                    class="h-5 w-5"
                >
            </button>
        @elseif ($icon)
                <img
                    src="{{ $icon }}"
                    alt="{{ $iconAlt }}"
                    class="pointer-events-none absolute right-6 top-1/2 h-5 w-5 -translate-y-1/2 cursor-pointer"
                >
        @endif
    </div>

    @error($name)
        <p class="mt-2 text-sm text-[#E91818] leading-[16px]">
            {{ $message }}
        </p>
    @enderror
</div>