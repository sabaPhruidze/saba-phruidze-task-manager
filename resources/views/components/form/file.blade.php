@props([
    'name',
    'label',
    'image',
    'deleteLabel' => 'Delete',
    'deleteImg',
])

<div 
 class="w-full"
 x-data="{prevImage:null}"
 >
    <div class="flex h-31 w-full items-center justify-between">
        <img
            x-bind:src="prevImage || @js($image)"
            src="{{ $image }}"
            alt="{{ $name }}"
            class="h-31 w-31 rounded-lg object-cover"
        >
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="file"
            class="hidden"
            accept="image/*"
            x-on:change="
                const img = $event.target.files[0];
                if(img){
                    prevImage = URL.createObjectURL(img);
                }
                    "
        >
        <label
            for="{{ $name }}"
            class="flex h-15 w-[17rem] cursor-pointer items-center gap-2.5 justify-center rounded-lg border border-[#499AF9] font-bold text-[#499AF9]"
        >
            <img src="{{asset('images/profile/upload.svg')}}" alt="upload icon" class="w-6 h-6">
            <p class="uppercase">{{ $label }}</p>
        </label>
        <button
            type="submit"
            class="h-15 w-38.75 font-bold text-[#586069] uppercase cursor-pointer"
            name="delete_image"
            value="{{ $deleteImg }}"
        >
            {{ $deleteLabel }}
        </button>
    </div>

    @error($name)
        <p class="mt-2 text-sm leading-[1rem] text-[#E91818]">
            {{ $message }}
        </p>
    @enderror
</div>