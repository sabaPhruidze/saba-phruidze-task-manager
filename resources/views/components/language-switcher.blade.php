@props([
    'active' => session('locale', app()->getLocale()),
])

<div class="mb-15 flex h-10 gap-[17px]">
    <a
    href="{{ route('language.update', 'en') }}"
    class="px-4 py-3 text-[14px] {{ $active === 'en' ? 'text-[#2F363D]' : 'text-[#6A737D]' }}"
    >
        English
    </a>

    <a
    href="{{ route('language.update', 'ka') }}"
    class="px-4 py-3 text-[14px] {{ $active === 'ka' ? 'text-[#2F363D]' : 'text-[#6A737D]' }}"
    >
        ქართული
    </a>
</div>