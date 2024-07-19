{{-- <div class="flex justify-center md:justify-end"> --}}
<ul class="flex justify-center md:justify-end space-x-3 mr-6">
    @auth
    <li>
        <span class="font-bold text-xl">
            Welcome {{ auth()->user()->name }}
        </span>
    </li>
    <li>
        <form class="inline" method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn bg-khaki border-emerald-500 text-yellow-500 hover:text-yellow-200 font-semibold">
              <i class="fa-solid fa-door-closed mr-2"></i> Logout
            </button>
        </form>         
    </li>        
     @else
     <li>
        <a href="{{ route('user.register') }}" class="btn bg-khaki border-emerald-500 text-yellow-500  hover:text-yellow-200 font-semibold mr-2"><i class="fa-solid fa-user-plus mr-1"></i> Register</a>
    </li>
    <li>
        <a href="{{ route('user.login') }}" class="btn bg-khaki border-emerald-500 text-yellow-500 hover:text-yellow-200 font-semibold"><i class="fa-solid fa-arrow-right-to-bracket mr-2"></i>Log in</a> 
    </li>
    @endauth
</ul>             
{{-- </div> --}}