@props(['message'])

<div 
  x-data="{show:true}"
  x-show="show"
  x-init="setTimeout(() => show = false,3500)"
  x-transition.opacity
  class="w-[336px] h-[106px] border-b-1 border-b-[#4ABF4E] flex items-center gap-3 pl-7 absolute z-0 right-5 top-0"
  
  >
        <img src="{{asset('images/auth/smile.png')}}" alt="smile symbol" class="w-9 h-9">
        <p class="text-[#2F363D]">
            {{$message}}
        </p>
</div>