<x-layout.guest>

  <x-slot name="title">
    Registration
  </x-slot>

  <x-slot name="heading">  {{--Relates to guest.blade.php(layout file) --}}
    @include('partials._header') 
    <div class="text-center ">
        <h1 class="mt-10 text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Register</h1>
        <p class="mb-4 italic">Create an account to enter and use family data</p>
        <div class="mt-2">
            @include('partials._success-message')
            @include('partials._error-message')
        </div>        
    </div>   
  </x-slot>

  <x-slot name="content"> {{--Relates to guest.blade.php(layout file) --}}
  
    <div class="mt-4 grid grid-cols-12 gap-4">
      <div class="col-start-5 col-span-4">

        <form method="POST" action="{{ route('user.store') }}">
          @csrf
          <div class="mb-6">
            <label for="name" class="inline-block text-lg mb-2"> Name </label>
            <input type="text" class="border border-gray-200 rounded p-2 w-full" name="name" value="{{old('name')}}" />

            @error('name')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="mb-6">
            <label for="email" class="inline-block text-lg mb-2">Email</label>
            <input type="email" class="border border-gray-200 rounded p-2 w-full" name="email" value="{{old('email')}}" />

            @error('email')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="mb-6">
            <label for="password" class="inline-block text-lg mb-2">
              Password
            </label>
            <input type="password" class="border border-gray-200 rounded p-2 w-full" name="password"
              value="{{old('password')}}" />

            @error('password')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="mb-6">
            <label for="password2" class="inline-block text-lg mb-2">
              Confirm Password
            </label>
            <input type="password" class="border border-gray-200 rounded p-2 w-full" name="password_confirmation"
              value="{{old('password_confirmation')}}" />

            @error('password_confirmation')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="mb-6">
            <button type="submit" class="bg-laravel text-lg rounded-3xl py-2 px-4 bg-khaki border-2 border-black text-yellow-500  hover:text-yellow-200 font-semibold">
              Sign Up
            </button>
          </div>

          <div class="mt-8">
            <p>
              Already have an account?
              <a href="{{ route('user.login') }}" class="btn bg-khaki border-emerald-500 text-yellow-500 hover:text-yellow-200 font-semibold">Log in</a>
            </p>
          </div>
        </form>
      </div>
    </div>
  </x-slot>
    
</x-layout.guest>