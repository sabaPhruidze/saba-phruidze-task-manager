<x-layout>
    <x-admin.layout>
        <section class="mt-[96px] ml-11">
           <div class="w-full flex justify-between">
                <h1 class="text-[32px] font-bold text-[#2F363D] mt-6 w-[700px]">
                        {{ $task->name }}
                </h1>
                <button 
                    type="button" 
                    class="border border-[#499AF9] px-[24px] py-[12px] h-[48px] rounded-[14px] text-[#499AF9] font-bold leading-[16px] cursor-pointer flex items-center gap-3"
                >
                    <img src="{{ asset('images/tasks/edit_task.svg') }}" alt="edit task icon" class="w-6 h-6">
                    <p>EDIT TASK</p>
                </button>
           </div>
            <div class="mt-[74px] w-[950px]">
                <h2 class="text-[#6A737D]">Description</h2>
                <p class="mt-[15px] text-[18px] text-[#2F363D]">
                    {{ $task->description }}
                </p>

                <div class="mt-[42px] flex gap-[72px]">
                    <div class="space-y-[15px]">
                        <p class="text-[#6A737D]">Created data</p>
                        <p class="text-[18px] text-[#2F363D]">
                            {{ $task->created_at->format('d/m/Y') }} 
                        </p>
                   </div>
                   <div class="space-y-[15px]">
                        <p class="text-[#6A737D]"> Due Date</p>
                        <p class="text-[18px] text-[#2F363D]">
                           {{ $task->due_date->format('d/m/Y') }}
                        </p>
                   </div>
                </div>
            </div>
        </section>
    </x-admin.layout>
</x-layout>