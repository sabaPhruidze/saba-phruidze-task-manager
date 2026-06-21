
    <div class="w-[1440px] h-[1024px] flex flex-row bg-[#FFFFFF] relative z-0">
        <x-admin.sidebar/>
         <main class="ml-9 w-[1154px] h-[633px]">
            {{$slot}}
         </main>
         <div class="absolute z-1 bottom-10 right-10">
            <x-language-switcher/>
         </div>
    </div>
