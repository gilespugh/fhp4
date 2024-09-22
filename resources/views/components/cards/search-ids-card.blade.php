
<div class="grid grid-cols-12 gap-4">
    <div class="col-start-4 col-span-6 ">
        <p class="text-center">Please enter below the First Name and Last Name of the first spouse or partner you are seeking to record or edit a relationship between.</p>
    </div>
</div>
<div class="mt-4 grid grid-cols-12 gap-4">
    <div class="col-start-5 col-span-2 ">
        <input type="text" name="first_name_1" class="w-40 h-7 mx-10 px-6 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="First name *" aria-label="First name 1" value="{{old('first_name_1')}}" required>

        @error('first_name_1')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
    <div class="col-start-7 col-span-2 ">
        <input type="text" name="last_name_1" class="w-48 h-7 mx-10 px-6 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Last name *" aria-label="Last name 1" value="{{old('last_name_1')}}" required>

        @error('last_name_1')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
</div>

<div class="grid grid-cols-12 gap-4">
    <div class="col-start-4 col-span-6 ">
        <p class="text-center mt-6">Please enter below the First Name and Last Name of the second spouse or partner you are seeking to record or edit a relationship between. </p>
    </div>
</div>
<div class="mt-4 grid grid-cols-12 gap-4">
    <div class="col-start-5 col-span-2 ">
        <input type="text" name="first_name_2" class="w-40 h-7 mx-10 px-6 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="First name *" aria-label="First name 2" value="{{old('first_name_2')}}" required>

        @error('first_name_2')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
    <div class="col-start-7 col-span-2 ">
        <input type="text" name="last_name_2" class="w-48 h-7 mx-10 px-6 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Last name *" aria-label="Last name 2" value="{{old('last_name_2')}}" required>

        @error('last_name_2')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
</div>
            
<div class="mt-6 flex justify-center">
    <button type="submit" class="w-52 h-16 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Find People</button>
</div>