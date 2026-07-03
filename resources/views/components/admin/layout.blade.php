
    <div class="w-[90rem] h-[64rem] flex flex-row bg-[#FFFFFF] relative z-0">
        <x-admin.sidebar/>
        @if (session('successs'))
           <x-admin.notification :message="session('successs')"/>
        @endif
         <main class="ml-9 w-[72.125rem] h-[39.5625rem]">
            {{$slot}}
         </main>
         <div class="absolute z-1 bottom-10 right-10">
            <x-language-switcher/>
         </div>
    </div>
