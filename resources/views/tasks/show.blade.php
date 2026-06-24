<x-layout>
    <x-admin.layout>
        <section class="mt-24 ml-11">
           <div class="w-full flex justify-between">
                <h1 class="text-[2rem] font-bold text-[#2F363D] mt-6 w-[43.75rem]">
                        {{ $task->getTranslation('name',app()->getLocale()) }}
                </h1>
                <a
                    href="{{route('tasks.edit',$task)}}"
                    type="button" 
                    class="border border-[#499AF9] px-[1.5rem] py-3.5 h-12 rounded-lg text-[#499AF9] font-bold leading-[1rem] cursor-pointer flex items-center gap-3"
                >
                    <img src="{{ asset('images/tasks/edit_task.svg') }}" alt="edit task icon" class="w-6 h-6">
                    <p>{{__('auth.edit_task')}}</p>
                </a>
           </div>
            <div class="mt-18.5 w-[59.375rem]">
                <h2 class="text-[#6A737D]">{{__('auth.description')}}</h2>
                <p class="mt-[1rem] text-4.5 text-[#2F363D]">
                    {{ $task->getTranslation('description',app()->getLocale()) }}
                </p>

                <div class="mt-10.5 flex gap-18">
                    <div class="space-y-[1rem]">
                        <p class="text-[#6A737D]">{{__('auth.created_date')}}</p>
                        <p class="text-4.5 text-[#2F363D]">
                            {{ $task->created_at->format('d/m/Y') }} 
                        </p>
                   </div>
                   <div class="space-y-[1rem]">
                        <p class="text-[#6A737D]"> {{ __('auth.due_date') }}</p>
                        <p class="text-4.5 text-[#2F363D]">
                           {{ $task->due_date->format('d/m/Y') }}
                        </p>
                   </div>
                </div>
            </div>
        </section>
    </x-admin.layout>
</x-layout>