@props(['tasks','sort','direction','routeName' =>'tasks.index'])

@php
    $createdAtDirections = $sort === 'created_at' && $direction === 'asc' ? 'desc' : 'asc';
    $dueDateDirections = $sort === 'due_date' && $direction === 'asc' ? 'desc' : 'asc';
    
    $createdAtHref = route($routeName,[
      'sort' => 'created_at',
      'direction' => $createdAtDirections
    ]);
    $dueDateHref = route($routeName,[
      'sort' => 'due_date',
      'direction' => $dueDateDirections
    ]);
@endphp

<div class="mt-[6px] w-full">
    <table class="w-full table-fixed border-collapse">
        <thead>
            <tr class="h-20 border-b border-[#E5E7EB] text-left text-[14px] text-black">
                <th class="align-middle text-[18px] leading-[16px] font-normal">Task name</th>
                <th class="align-middle text-[18px] leading-[16px] font-normal">Description</th>
                <th class="align-middle text-[18px] leading-[16px] font-normal">
                    <a 
                      class="flex gap-2.5 font-normal"
                      href="{{$createdAtHref}}"  
                    >
                        <p>Created at</p>
                        <img src="{{asset('images/tasks/asc_desc.svg')}}" alt="asc desc icon" class="w-2.5 h-5">
                    </a>
                </th>
                <th class="align-middle text-[18px] leading-[16px]">
                     <a class="flex gap-2.5 font-normal" href="{{$dueDateHref}}">
                        <p>Due Date</p>
                        <img src="{{asset('images/tasks/asc_desc.svg')}}" alt="asc desc icon" class="w-2.5 h-5">
                     </a>
                </th>
                <th class="align-middle text-[18px] leading-[16px] font-normal">Actions</th>
            </tr>
        </thead>
        
        <tbody>
            @forelse ($tasks as $task)
             <tr class="text-[#6A737D]">
                <td class="truncate p-6">
                    {{$task->name}}
                </td>

                <td class="truncate p-6">
                    {{$task->description}}
                </td>

                <td class="p-6">
                    {{$task->created_at->format('d/m/Y')}}
                </td>

                <td class="p-6 pr-4 {{ $task->due_date->isPast() ? 'text-red-500' : '' }}">
                    {{$task->due_date->format('d/m/Y')}}
                </td>

                <td class="py-6">
                    <div class="flex items-center gap-6 text-[#2F363D] underline">
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="cursor-pointer underline">
                                Delete
                            </button>
                        </form>
                        <a href="#">Edit</a>
                        <a href="{{route('tasks.show',$task)}}">Show</a>
                    </div>
                </td>
             </tr>
            @empty
                <tr>
                     <td colspan="5" class="h-[280px] text-center align-middle text-[18px] text-[#6A737D]">
                        There is no tasks added yet
                    </td>
                </tr>
            @endforelse
        </tbody>
       
       
    </table>
</div>