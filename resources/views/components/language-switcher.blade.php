@props([
    'active' => session('locale', app()->getLocale()),
])

<div class="flex h-10 gap-4.25">
    <a
    href="{{ route('language.update', 'en') }}"
    class="px-4 py-3 text-3.5 {{ $active === 'en' ? 'text-[#2F363D]' : 'text-[#6A737D]' }}"
    >
        English
    </a>

    <a
    href="{{ route('language.update', 'ka') }}"
    class="px-4 py-3 text-3.5 {{ $active === 'ka' ? 'text-[#2F363D]' : 'text-[#6A737D]' }}"
    >
        ქართული
    </a>
</div>