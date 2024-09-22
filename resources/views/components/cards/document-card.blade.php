@props(['document'])

<div class="mt-4 grid grid-cols-12 gap-4">
    <div class="col-start-5 col-span-4 ms-16" id="document-container">
        <label class="pl-3" for="doc_title">Title of the document: </label>    
        <input class="w-96 ml-3 px-2"  rows="2"  name="doc_title" id="doc_title" value="{{ old('doc_title') }}">

        @error('doc_title')
            <p class="text-red-500 text-xs mt-1" >{{$message}}</p>
        @enderror
    </div>

    <div class="col-start-5 col-span-4 ms-16" id="document-container">
        <label class="pl-3" for="uploaded_file">Upload a document: </label>
        <input type="file" name="uploaded_file" id="uploaded_file" value="{{ old('uploaded_file') }}"  >

        @error('uploaded_file')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>

    <div class="col-start-5 col-span-4 ms-16" id="document-container">
        <label class="pl-3" for="doc_source">Source of the document: </label>    
        <textarea class="w-96 ml-3 px-2"  rows="2"  name="doc_source" id="doc_source">{{ old('doc_source') }}</textarea>

        @error('doc_source')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
    
    {{-- <div class="col-start-7 col-span-5 mt-12">
        <a href="javascript:;" id="add-new-document" class="add-new-document"> <button type="button" class=" px-6 bg-khaki border-2 border-black text-yellow-500 hover:text-yellow-200 font-semibold text-sm rounded-full "> Add Another Document</button></a>
    </div>             --}}

    <div class="col-start-7 col-span-5 mt-12">
        <button type="submit" name="" class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline" >Submit</button>
    </div>
</div>