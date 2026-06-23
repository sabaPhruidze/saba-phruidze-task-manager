    <aside 
     @class([
                        'h-full  bg-[#F6F8FA] rounded-[14px] flex flex-col items-center justify-between pt-6 pb-[35px]',
                        'w-[166px]' => app()->getLocale() === 'en',
                        'w-[220px]' => app()->getLocale() === 'ka',
            ])
    >        
     <div class="flex flex-col items-center">
         <img  src="{{ asset('images/auth/login-cover.png') }}"  alt="profile image" class="w-[64px] h-[64px] rounded-full">
        <div class="mt-[110px] space-y-[27px]">
            <div class="flex items-center flex-row w-full h-[32px] space-x-2">
                <img class="w-8 h-8" src="{{ asset('images/tasks/my_task.png') }}" alt="my task icon">
                <a class="text-[#2F363D] text-[18px]" href="{{ route('tasks.index') }}">{{ __('auth.my_tasks') }}</a>
            </div>
            <div class="flex items-center flex-row w-full h-[32px] space-x-2">
                <img class="w-8 h-8" src="{{ asset('images/tasks/due_task.png') }}" alt="due task icon">
                <a class="text-[#2F363D] text-[18px]" href="{{ route('tasks.due-tasks') }}">{{__('auth.due_tasks')}}</a>
            </div>
            <div class="flex items-center flex-row w-full h-[32px] space-x-2">
                <img class="w-8 h-8" src="{{ asset('images/tasks/profile.png') }}" alt="Profile icon">
                <a class="text-[#2F363D] text-[18px]" href="{{route('profile.edit')}}">{{__('auth.profile')}}</a>
            </div>
        </div>
       </div>
        <form method="POST" action="{{ route('logout') }}" >
       @csrf
       @method('DELETE') 

           <button type="submit" class="flex items-center justify-center flex-row w-full h-[32px] space-x-2 cursor-pointer"> 
             <img class="w-8 h-8" src="{{ asset('images/tasks/logout.png') }}" alt="my task icon">
             <p class="text-[#2F363D] text-[18px]">{{__('auth.log_out')}}</p>
           </button>
        </form>
    </aside>