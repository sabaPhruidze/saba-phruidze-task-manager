<x-layout>
    <x-admin.layout>
        <section class="flex flex-col justify-center items-center pt-15.75">
            <div class="flex w-full pl-43.25 space-x-2">
                <a
                    href="{{ route('tasks.show', $task) }}"
                    class="flex items-center gap-2 h-6"
                   >
                    <img src="{{ asset('images/tasks/back.svg') }}" alt="back icon" class="h-6 w-6">
                        {{ __('auth.back') }}
                </a>
               <h1
                 @class([
                        'mt-7.75 w-[21.625rem] ml-[9.375rem] mb-[1rem] text-center text-[2rem] font-bold text-[#2F363D]',
                        'h-9.25 leading-[1rem]' => app()->getLocale() === 'en',
                        'h-18.5 leading-9.5' => app()->getLocale() === 'ka',
                 ])
                >
                    {{ __('auth.edit_task') }}
                </h1>

            </div>
            <div class="w-[28.875rem]">
                <form method="POST" action="{{ route('tasks.update',$task) }}" class="space-y-[1.5rem]">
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