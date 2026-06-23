<x-layout>
    <x-admin.layout>
        <section class="flex flex-col justify-center items-center pt-[63px]">
            <div class="flex w-full pl-[173px] space-x-2">
                <a
                    href="{{ route('tasks.show', $task) }}"
                    class="flex items-center gap-2 h-[24px]"
                   >
                    <img src="{{ asset('images/tasks/back.svg') }}" alt="back icon" class="h-6 w-6">
                        {{ __('auth.back') }}
                </a>
               <h1
                 @class([
                        'mt-[31px] w-[346px] ml-[150px] mb-[16px] text-center text-[32px] font-bold text-[#2F363D]',
                        'h-[37px] leading-[16px]' => app()->getLocale() === 'en',
                        'h-[74px] leading-[38px]' => app()->getLocale() === 'ka',
                 ])
                >
                    {{ __('auth.edit_task') }}
                </h1>

            </div>
            <div class="w-[462px]">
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