<x-layout>
    <x-admin.layout>
        <section class="flex justify-center pt-[91px]">
            <div class="w-[462px]">
                 <a
                    href="{{ route('tasks.show', $task) }}"
                    class="mb-[32px] flex items-center gap-2 text-[14px] font-bold text-[#2F363D]"
                >
                <img src="{{ asset('images/tasks/back.svg') }}" alt="back icon" class="h-4 w-4">
                    {{ __('auth.back') }}
                </a>
                <h1 class="mb-[32px] text-center text-[32px] font-bold leading-[16px] text-[#2F363D] h-[37px]">
                    {{ __('auth.edit_task') }}
                </h1>

                <form method="POST" action="{{ route('tasks.update',$task) }}" class="space-y-[24px]">
                    @csrf
                    @method('PUT')
                    <x-form.input
                        name="task_name_eng"
                        placeholder="{{ __('auth.task_name_eng') }}"
                        value="{{$task->getTranslation('name','en')}}"
                    />

                    <x-form.input
                        name="task_name_geo"
                        placeholder="{{ __('auth.task_name_geo') }}"
                        value="{{$task->getTranslation('name','ka')}}"
                    />

                    <x-form.textArea
                        name="description_eng"
                        placeholder="{{ __('auth.description_eng') }}"
                        value="{{$task->getTranslation('description','en')}}"
                    />

                    <x-form.textArea
                        name="description_geo"
                        placeholder="{{ __('auth.description_geo') }}"
                        value="{{$task->getTranslation('description','ka')}}"
                    />

                    <x-form.input
                        name="due_date"
                        type="date"
                        placeholder="{{ __('auth.due_date') }}"
                        label="{{ __('auth.due_date') }}"
                        value="{{ $task->due_date->format('Y-m-d') }}"
                    />

                    <x-form.button>
                        {{ __('auth.edit_changes') }}
                    </x-form.button>
                </form>
            </div>
        </section>
    </x-admin.layout>
</x-layout>