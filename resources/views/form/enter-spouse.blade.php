<x-layout.guest>

    <x-slot name="title">  
        Enter A Spouse or Partner
    </x-slot>


    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Entry of a Spouse</h1>
        </div>   
    </x-slot>

    
    <x-slot name="content">

    <h2 class="mt-4">Add a spouse or partner</h2> 
        <form class="row g-3">
            <div class="row">
                <div class="col">
                    <input type="text" class="form-control" placeholder="First name *" aria-label="First name " required>
                </div>
                <div class="col">
                    <input type="text" class="form-control" placeholder="Last name *" aria-label="Last name *" required>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                <input type="text" class="form-control" placeholder="Middle names" aria-label="Middle names">
                </div>
                <div class="col-6 pt-2">
                    <input type="radio" id="adopted" name="adopted" value="">
                    <label class="px-2"   for="adopted">Click button if adopted by parents</label><br>
                </div>                       
            </div>
            <div class="row">
                <div class="col">
                <input type="text" class="form-control" placeholder="Previous or maiden name" aria-label="Previous or maiden name">
                </div>
                <div class="col">
                <input type="text" class="form-control" placeholder="Second previous name" aria-label="Second previous name">
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                <input type="text" class="form-control" placeholder="Nickname e.g. Bob, Liz" aria-label="Nickname">
                </div>
                <div class="col-6 pt-2">
                    <label for="gender" class="px-2">Gender:</label>
                        <select id="gender">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                </div>                       
            </div>
            <div class="row">
                <div class="col-6">
                    <div class="row">
                        <div class="col-8 ">
                            <label class="px-2" for="d_o_b" >Date of Birth <sup>*</sup> <i>(if only year known use 1st Jan)</i></label>
                        </div>
                        <div class="col-4 ">
                            <input type="date" class="form-control" id="d_o_b"  aria-describedby="Date of Birth">
                        </div>
                    </div>                       
                </div>
                <div class="col ">
                <input type="text" class="form-control" placeholder="Place of Birth" aria-describedby="Place of Birth">
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <div class="row">
                        <div class="col-8 ">
                            <label class="px-2" for="d_o_d" >Date of Death <i>(if only year known use 1st Jan)</i></label>
                        </div>
                        <div class="col-4 ">
                            <input type="date" class="form-control" id="d_o_d"  aria-describedby="Date of Death">
                        </div>
                    </div>    
                </div>
                <div class="col">
                <input type="text" class="form-control" placeholder="Place of Death" aria-label="Place of Death">
                </div>
            </div>
            <div class="row">
                <div class="col">
                <input type="text" class="form-control" placeholder="Father first name" aria-label="Father first name">
                </div>
                <div class="col">
                <input type="text" class="form-control" placeholder="Father last name" aria-label="Father last name">
                </div>
            </div>
            <div class="row">
                <div class="col">
                <input type="text" class="form-control" placeholder="Mother first name" aria-label="Mother first name">
                </div>
                <div class="col">
                <input type="text" class="form-control" placeholder="Mother last name" aria-label="Mother last name">
                </div>
            </div>
            <div class="row">
                <div class="col"> {{-- Textarea needs investigating --}}
                    <input type="textarea" class="form-control" placeholder="Comment or additional information"  rows="20"  aria-label="Comment">
                </div>
            </div>

        {{-- Uploads --}}
            <div class="ms-5">
                <div class="mainupload row pt-3">
                    <div class="col-3">
                        <label class="bg-primary text-light px-3" for="fileToUpload">Upload a document: </label>
                    </div>
                    <div class="col-4">
                        <input type="file"  name="fileToUpload" id="fileToUpload">
                    </div>
                    <div class="col-3">
                        <button type="button" class="btn btn-success btn-doc-add"> Add another document</button>
                    </div>
                    <div class="col-2">
                    </div>
                </div>

                <div class="clone row pt-2" style="display: none">                         
                    <div class="duplicate">
                        <div class="row py-2">
                            <div class="col-3" >
                                <label class="bg-primary text-light px-3" for="fileToUpload">Upload a document: </label>
                            </div>
                            <div class="col-4">    
                                <input type="file" name="fileToUpload" id="fileToUpload">
                            </div>
                            <div class="col-3">
                                <button type="button" class="btn btn-danger btn-doc-remove "> Remove </button>                        
                            </div>
                            <div class="col-2">
                            </div>
                        </div>
                    </div>                   
                </div>
            </div>

            <div class="ms-5">
                <div class="imageupload row pt-3">
                    <div class="col-3">
                        <label class="bg-primary text-light px-3" for="uploadImage">Upload an image: </label>
                    </div>
                    <div class="col-4">
                        <input type="file"  name="uploadImage" id="uploadImage">
                    </div>
                    <div class="col-3">
                        <button type="button" class="btn btn-success btn-image-add"> Add another image</button>
                    </div>
                    <div class="col-2">
                    </div>
                </div>
                
                <div class="imageclone pt-2" style="display: none">
                    <div class="image_duplicate">
                        <div class="row py-2">                        
                            <div class="col-3 ">
                                <label class="bg-primary text-light px-3" for="uploadImage">Upload an image: </label>
                            </div>
                            <div class="col-4">
                                <input type="file" name="uploadImage" id="uploadImage">
                            </div>
                            <div class="col-3">
                                <button type="button" class="btn btn-danger btn-image-remove"> Remove </button>
                            </div>
                            <div class="col-2">
                            </div>
                        </div>
                    </div>                   
                </div>
            </div>
        </form>
    </x-slot>

</x-layout.guest>