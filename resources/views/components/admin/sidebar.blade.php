    <aside @class([
        'h-full  bg-[#F6F8FA] rounded-3.5 flex flex-col items-center justify-between pt-6 pb-8.75 rounded-xl',
        'w-41.5' => app()->getLocale() === 'en',
        'w-55' => app()->getLocale() === 'ka',
    ])>
        <div class="flex flex-col items-center">
            <img
             src="{{auth()->user()->profileImageUrl()}}" 
             alt="profile image"
             class="w-16 h-16 rounded-full object-cover"
            >
            <div class="mt-27.5 space-y-6.75">
                <div class="flex items-center flex-row w-full h-[2rem] space-x-2">
                    <img class="w-8 h-8" src="{{ asset('images/tasks/my_task.png') }}" alt="my task icon">
                    <a class="text-[#2F363D] text-4.5" href="{{ route('tasks.index') }}">{{ __('auth.my_tasks') }}</a>
                </div>
                <div class="flex items-center flex-row w-full h-[2rem] space-x-2">
                    <img class="w-8 h-8" src="{{ asset('images/tasks/due_task.png') }}" alt="due task icon">
                    <a class="text-[#2F363D] text-4.5"
                        href="{{ route('tasks.due-tasks') }}">{{ __('auth.due_tasks') }}</a>
                </div>
                <div class="flex items-center flex-row w-full h-[2rem] space-x-2">
                    <img class="w-8 h-8" src="{{ asset('images/tasks/profile.png') }}" alt="Profile icon">
                    <a class="text-[#2F363D] text-4.5" href="{{ route('profile.edit') }}">{{ __('auth.profile') }}</a>
                </div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            @method('DELETE')

            <button type="submit"
                class="flex items-center justify-center flex-row w-full h-[2rem] space-x-2 cursor-pointer">
                <img class="w-8 h-8" src="{{ asset('images/tasks/logout.png') }}" alt="my task icon">
                <p class="text-[#2F363D] text-4.5">{{ __('auth.log_out') }}</p>
            </button>
        </form>
    </aside>
