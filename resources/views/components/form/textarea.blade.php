@props([
    'name',
    'placeholder' => '',
    'value' => '',
])

@php
   $borderColor = $errors->has($name)
        ? 'border border-[#E91818]'
        : 'focus:border focus:border-[#499AF9]';
@endphp

<div class="w-full">
    <div>
        <textarea
            id="{{ $name }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
             {{ $attributes->merge([
                'class' => 'h-40 w-full resize-none rounded-lg bg-[#F6F8FA] px-6 py-6.75 text-[1rem] leading-[1rem] text-[#2F363D] outline-none ' . $borderColor,
            ]) }}
        >{{ old($name,$value) }}</textarea>
    </div>

    @error($name)
        <p class="mt-2 text-sm leading-[1rem] text-[#E91818]">
            {{ $message }}
        </p>
    @enderror
</div>