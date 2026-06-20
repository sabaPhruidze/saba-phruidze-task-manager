@props([
    'active' => 'en',
])

<div class="flex h-10 gap-[17px] mb-15">
    <button class=" px-4 py-3 text-[14px] {{ $active === 'en' ? 'bg-[#F4F7FB] text-[#2F363D]' : 'text-[#6A737D]' }}">English</button>
    <button class=" px-4 py-3 text-[14px] {{ $active === 'en' ? 'bg-[#F4F7FB] text-[#2F363D]' : 'text-[#6A737D]' }}">ქართული</button>
</div>