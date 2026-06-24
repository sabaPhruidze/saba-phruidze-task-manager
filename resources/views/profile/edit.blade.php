
<x-layout>
   <x-admin.layout>
    <section class="w-[580px] ml-90">
        <h1 class="text-[#2F363D] text-[2rem] font-bold leading-[16px] mt-[56px] mb-[3rem] text-center w-[462px] uppercase">{{__('auth.profile')}}</h1>
        <form 
         action="{{route('profile.update')}}"
         method="POST"
         enctype="multipart/form-data"
        >
        @csrf
        @method('PUT')

       <div class="w-[462px]">
         <x-form.input
         label="{{__('auth.email')}}"
         name="email"
         type="email"
         :value="$user->email"
         disabled
         class="mb-[4rem]"
        />
        <h2 class="leading-[1rem] text-center text-[#2F363D]">{{__('auth.change_password')}}</h2>
       <div class="space-y-6 mt-[29px] mb-[84px]">
            <x-form.input
            label="{{__('auth.current_password')}}"
            name="current_password"
            type="password"
            />
            <x-form.input
            label="{{__('auth.new_password')}}"
            name="new_password"
            type="password"
            />
            <x-form.input
            label="{{__('auth.retype_new_password')}}"
            name="retype_new_password"
            type="password"
            />
       </div>
       <h2 class="text-[#2F363D] leading-[1rem] text-center">{{ __('auth.change_photos') }}</h2>
       </div>
      <div class="mt-[37px] space-y-[28px] mb-[78px]">
        <!-- if photo is added than it will be displayed ,else default photo will be displayed -->
        <x-form.file
            name="upload_profile"
            label="{{ __('auth.upload_profile') }}"
            image="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('images/profile/profile_upload.png') }}"
            deleteLabel="{{ __('auth.delete') }}"
        />

        <x-form.file
            name="upload_cover"
            label="{{ __('auth.upload_cover') }}"
            image="{{ $user->cover_photo ? asset('storage/' . $user->cover_photo) : asset('images/profile/cover_upload.png') }}"
            deleteLabel="{{ __('auth.delete') }}"
        />
       </div>
        <div class="w-[462px]">
            <x-form.button>
            {{__('auth.change')}}
        </x-form.button>
        </div>
        </form>
    </section>
   </x-admin.layout>
   <div class="h-25 mb-25"></div>
</x-layout>