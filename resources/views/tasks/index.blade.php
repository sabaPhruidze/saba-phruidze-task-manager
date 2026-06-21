<x-layout>
   <x-admin.layout>
    <section>
        <div class="flex items-center justify-between mt-[96px]">
            <h1 class="mt-[30px] text-[#2F363D] font-bold text-[32px] leading-[16px]">
                Your Tasks
            </h1>

            <div class="flex items-center gap-3">
                <button type="button" class="border border-[#499AF9] px-[24px] py-[16px] rounded-[14px] text-[#499AF9] font-bold leading-[16px] cursor-pointer">
                    Delete Old Tasks
                </button>

                <a href="#" class="bg-[#499AF9] px-[24px] py-[12px] rounded-[14px] text-white font-bold">
                    Add Task
                </a>
            </div>
        </div>

        <div>
            {{-- table component  --}}
        </div>

        <div>
            {{-- Pagination component --}}
        </div>
    </section>
</x-admin.layout>
</x-layout>