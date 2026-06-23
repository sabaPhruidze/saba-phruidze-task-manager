@props([
    'name',
    'label',
    'image',
    'deleteLabel' => 'Delete',
])

<div class="w-full">
    <div class="flex h-[124px] w-full items-center justify-between">
        <img
            src="{{ $image }}"
            alt="{{ $name }}"
            class="h-[124px] w-[124px] rounded-[14px] object-cover"
        >
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="file"
            class="hidden"
        >
        <label
            for="{{ $name }}"
            class="flex h-[60px] w-[272px] cursor-pointer items-center gap-2.5 justify-center rounded-[14px] border border-[#499AF9] font-bold text-[#499AF9]"
        >
            <img src="{{asset('images/profile/upload.svg')}}" alt="upload icon" class="w-6 h-6">
            <p class="uppercase">{{ $label }}</p>
        </label>
        <button
            type="button"
            class="h-[60px] w-[155px] font-bold text-[#586069] uppercase"
        >
            {{ $deleteLabel }}
        </button>
    </div>

    @error($name)
        <p class="mt-2 text-sm leading-[16px] text-[#E91818]">
            {{ $message }}
        </p>
    @enderror
</div>