

        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-5 col-span-2 ">
                <input type="text" name="first_name" class="w-40 h-7 mx-10 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="First name *" aria-label="First name" value="{{old('first_name')}}" required>

                @error('first_name')
                    <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
            <div class="col-start-7 col-span-2 ">
                <input type="text" name="last_name" class="w-40 h-7 mx-10 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Last name" aria-label="Last name" value="{{old('last_name')}}" required>

                @error('last_name')
                    <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="mt-6 flex justify-center">
            <button type="submit" class="w-52 h-16 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Find Person</button>
        </div>