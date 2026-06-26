@props(['tasks'])

 <!-- discovered that logic (which does not render visual) must be written inside php with ordinary if/else while writing html using blade on if else -->
@if ($tasks->hasPages())
    <div class="mt-9.5 w-full h-9 flex justify-center gap-[6px] items-center">
      @php
       $currentPage = $tasks->currentPage();
       $lastPage = $tasks->lastPage();
        if ($lastPage <= 7) {
            $pages = range(1, $lastPage);
        } else {
            $pages = [1, 2, 3, '...', $lastPage - 2, $lastPage - 1, $lastPage];
        }
      @endphp

       @foreach ($pages as $page)
           @if ($page === '...')
               <span class="w-9 h-9  py-2.5 px-3.5 text-[#6A737D]">...</span>

           @elseif($page === $currentPage)
               <span class="w-9 h-9  py-2.5 px-3.5 bg-[#499AF914] text-[#499AF9] rounded-[8px]">{{$page}}</span>     
           @else
            <a href="{{$tasks->url($page)}}" class="w-9 h-9  py-2.5 px-3.5 text-[#6A737D]">{{$page}}</a>
           @endif
       @endforeach
    </div>
@endif