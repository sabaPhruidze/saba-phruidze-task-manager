@props(['tasks'])

@if ($tasks->hasPages())
    <div>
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
               <span>...</span>

           @elseif($page === $currentPage)
               <span>{{$page}}</span>     
           @else
                <a href="{{$tasks->url($page)}}">{{$page}}</a>
           @endif
       @endforeach
    </div>
@endif