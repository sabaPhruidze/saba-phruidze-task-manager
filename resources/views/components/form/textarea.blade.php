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
                'class' => 'h-[160px] w-full resize-none rounded-[14px] bg-[#F6F8FA] px-[24px] py-[27px] text-[16px] leading-[16px] text-[#2F363D] outline-none ' . $borderColor,
            ]) }}
        >{{ old($name,$value) }}</textarea>
    </div>

    @error($name)
        <p class="mt-2 text-sm leading-[16px] text-[#E91818]">
            {{ $message }}
        </p>
    @enderror
</div>