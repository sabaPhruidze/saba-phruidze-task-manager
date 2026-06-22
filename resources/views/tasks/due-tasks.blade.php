<x-layout>
   <x-admin.layout>
    <section>
        <div class="flex items-center justify-between mt-[96px]">
            <h1 class="mt-[30px] text-[#2F363D] font-bold text-[32px] leading-[16px] h-[37px]">
                {{__('auth.due_tasks')}}
            </h1>

            <div class="flex items-center gap-3">
                <form method="POST" action="{{route('tasks.destroy-old-tasks')}}">
                    @csrf
                    @method('DELETE')

                     <button type="submit" class="border border-[#499AF9] px-[24px] py-[16px] rounded-[14px] text-[#499AF9] font-bold leading-[16px] cursor-pointer ">
                           {{__('auth.delete_old_tasks')}}
                    </button>
                </form>
               
                <a href="#" class="bg-[#499AF9] px-[24px] py-[12px] rounded-[14px] flex flex-row gap-3">
                   <img src="{{ asset('images/tasks/add_task.svg') }}" alt="add button" class="w-6 h-6">
                   <p class="text-white font-bold ">{{__('auth.add_task')}}</p>
                </a>
            </div>
        </div>

        <div>
            <x-tasks.table 
              :tasks="$tasks" 
              :sort="$sort" 
              :direction="$direction"
              route-name="tasks.due-tasks"
             />
        </div>

        <div>
            <x-tasks.pagination :tasks="$tasks"/>
        </div>
    </section>
</x-admin.layout>
</x-layout>