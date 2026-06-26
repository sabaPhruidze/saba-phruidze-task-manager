@props([
 'type' =>'submit'
])

<button type="{{$type}}" class="w-full h-17.5 bg-[#499AF9] flex justify-center items-center rounded-[14px] text-[#FFFFFF] font-bold leading-[16px] cursor-pointer">
    {{$slot}}
</button>