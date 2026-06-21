<x-layout>
    <h1>home page</h1>



<form method="POST" action="{{ route('logout') }}">

    @csrf

    @method('DELETE')

    <button type="submit">
        Logout
    </button>
</form> 
</x-layout>