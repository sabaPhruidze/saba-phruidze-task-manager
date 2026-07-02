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

<div class="mt-1.5 w-full">
    <table class="w-full table-fixed border-collapse">
        <thead>
            <tr class="h-20 border-b border-[#E5E7EB] text-left text-3.5 text-black">
                <th class="align-middle text-4.5 leading-[1rem] font-normal">{{__('auth.tasks_name')}}</th>
                <th class="align-middle text-4.5 leading-[1rem] font-normal">{{__('auth.description')}}</th>
                <th class="align-middle text-4.5 leading-[1rem] font-normal">
                    <a 
                      class="flex gap-2.5 font-normal"
                      href="{{$createdAtHref}}"  
                    >
                        <p>{{__('auth.created_at')}}</p>
                        <img src="{{asset('images/tasks/asc_desc.svg')}}" alt="asc desc icon" class="w-2.5 h-5">
                    </a>
                </th>
                <th class="align-middle text-4.5 leading-[1rem]">
                     <a class="flex gap-2.5 font-normal" href="{{$dueDateHref}}">
                        <p>{{__('auth.due_date')}}</p>
                        <img src="{{asset('images/tasks/asc_desc.svg')}}" alt="asc desc icon" class="w-2.5 h-5">
                     </a>
                </th>
                <th class="align-middle text-[4.5] leading-[1rem] font-normal">{{__('auth.actions')}}</th>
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
                        <form 
                          method="POST" 
                          action="{{ route('tasks.destroy', $task) }}"
                          x-data="{isDeleting:false}"
                          x-on:submit="
                           if(isDeleting){
                            $event.preventDefault();
                            return;
                            }
                            isDeleting = true;
                          "
                          >
                            @csrf
                            @method('DELETE')

                            <button 
                             type="submit" 
                             class="cursor-pointer underline disabled:cursor-not-allowed disabled:opacity-40"
                             x-bind:disabled="isDeleting"
                            >
                                {{__('auth.delete')}}
                            </button>
                        </form>
                        <a   href="{{route('tasks.edit',$task)}}">{{__('auth.edit')}}</a>
                        <a href="{{route('tasks.show',$task)}}">{{__('auth.show')}}</a>
                    </div>
                </td>
             </tr>
            @empty
                <tr>
                     <td colspan="5" class="h-70 text-center align-middle text-4.5 text-[#6A737D]">
                        {{__('auth.not_tasks')}}
                    </td>
                </tr>
            @endforelse
        </tbody>
       
       
    </table>
</div>