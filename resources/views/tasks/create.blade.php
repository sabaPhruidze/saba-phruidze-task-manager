<x-layout>
    <x-admin.layout>
        <section class="flex justify-center pt-[91px]">
            <div class="w-[462px]">
                <h1 class="mb-[32px] text-center text-[32px] font-bold leading-[16px] text-[#2F363D] h-[37px]">
                    {{ __('auth.create_task') }}
                </h1>

                <form method="POST" action="{{ route('tasks.store') }}" class="space-y-[24px]">
                    @csrf

                    <x-form.input
                        name="task_name_eng"
                        placeholder="{{ __('auth.task_name_eng') }}"
                    />

                    <x-form.input
                        name="task_name_geo"
                        placeholder="{{ __('auth.task_name_geo') }}"
                    />

                    <x-form.textArea
                        name="description_eng"
                        placeholder="{{ __('auth.description_eng') }}"
                    />

                    <x-form.textArea
                        name="description_geo"
                        placeholder="{{ __('auth.description_geo') }}"
                    />

                    <x-form.input
                        name="due_date"
                        type="date"
                        placeholder="{{ __('auth.due_date') }}"
                        label="{{ __('auth.due_date') }}"
                    />

                    <x-form.button>
                        {{ __('auth.create_task') }}
                    </x-form.button>
                </form>
            </div>
        </section>
    </x-admin.layout>
</x-layout>