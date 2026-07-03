@props(['message'])

<div>
    <div>
        <img src="{{asset('images/auth/smile.png')}}" alt="smile symbol" class="w-10 h-10">
        <p>
            {{$message}}
        </p>
    </div>
</div>