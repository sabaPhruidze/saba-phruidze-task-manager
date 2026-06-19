@props([
 'label'=> null,
 'name',
 'type' =>'text',
 'placeholder' => '',
 'icon' => null,
 'iconAlt' => '',
])

@php
    $inputPadding = $label ? 'pt-[38.5px] pb-[15.5px]' : 'py-[27px]';
    $borderColor = $errors->has($name) ? 'border border-[#E91818]' : 'focus:border focus:border-[#499AF9]';
@endphp

<div class="w-full">
     <div class="relative">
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
            placeholder="{{ $placeholder }}"
            value="{{ old($name) }}"
          {{ $attributes->merge([
    'class' => 'h-[78px] w-full rounded-[14px] bg-[#F6F8FA] px-[24px] ' . $inputPadding . ' text-sm text-[#2F363D] outline-none ' . $borderColor,
]) }}
        >

        @if ($icon)
            <img
                src="{{ $icon }}"
                alt="{{ $iconAlt }}"
                class="pointer-events-none absolute right-6 top-1/2 h-5 w-5 -translate-y-1/2"
            >
        @endif
    </div>

    @error($name)
        <p class="mt-2 text-sm text-[#E91818] leading-[16px]">
            {{ $message }}
        </p>
    @enderror
</div>