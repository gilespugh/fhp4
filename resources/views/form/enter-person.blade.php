<x-layout.guest>
    <x-slot name="title">  
        Person Entry
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1>Entry of a Person</h1>
        </div>   
    </x-slot>

    <x-slot name="content">
            <form action="upload.php" method="post" enctype="multipart/form-data"> 
            {{-- Adjust file name, see inter alia https://www.w3schools.com/php/php_file_upload.asp --}}
                <div class="content container mt-4">
                <h2>Enter a family member </h2>
                <p>Fields marked with * are required</p>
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

                <h2 class="mt-4">Add a spouse or partner</h2> 
                <div class="row">
                    <div class="col">
                        <div class="accordion" id="accordionExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                    Spouse/partner #1
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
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
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Spouse/partner #2
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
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
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Spouse/partner #3

                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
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
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    Spouse/partner #4
    
                                </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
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
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 

                {{-- Children --}}
                <h2 class="mt-4">Add a child</h2>   
                <div class="row">
                    <div class="col">
                        <div class="accordion" id="accordionExample">
                            <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSix">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                Child #1
                                </button>
                            </h2>                            
                            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#accordionExample">
                                <div class="accordion-body">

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
                                </div>
                            </div>
                            </div>

                            <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSeven">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                    Child #2
                                </button>
                            </h2>
                            <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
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
                                </div>
                            </div>
                            </div>
                            <div class="accordion-item">
                            <h2 class="accordion-header" id="headingEight">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                    Child #3
                                </button>
                            </h2>
                            <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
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
                                </div>
                            </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingNine">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                                Child #4
                            </button>
                            </h2>
                            <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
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
                            </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTen">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
                                Child #5
                            </button>
                            </h2>
                            <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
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
                            </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingEleven">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                                Child #6
                            </button>
                            </h2>
                            <div id="collapseEleven" class="accordion-collapse collapse" aria-labelledby="headingEleven" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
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
                            </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwelve">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwelve" aria-expanded="false" aria-controls="collapseTwelve">
                                Child #7
                            </button>
                            </h2>
                            <div id="collapseTwelve" class="accordion-collapse collapse" aria-labelledby="headingTwelve" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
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
                            </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThirteen">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThirteen" aria-expanded="false" aria-controls="collapseThirteen">
                                Child #8
                            </button>
                            </h2>
                            <div id="collapseThirteen" class="accordion-collapse collapse" aria-labelledby="headingThirteen" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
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
                            </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFourteen">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFourteen" aria-expanded="false" aria-controls="collapseFourteen">
                                Child #9
                            </button>
                            </h2>
                            <div id="collapseFourteen" class="accordion-collapse collapse" aria-labelledby="headingFourteen" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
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
                            </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFifteen">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFifteen" aria-expanded="false" aria-controls="collapseFifteen">
                                Child #10
                            </button>
                            </h2>
                            <div id="collapseFifteen" class="accordion-collapse collapse" aria-labelledby="headingFifteen" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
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
                            </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSixteen">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSixteen" aria-expanded="false" aria-controls="collapseSixteen">
                                Child #11
                            </button>
                            </h2>
                            <div id="collapseSixteen" class="accordion-collapse collapse" aria-labelledby="headingSixteen" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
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
                            </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSeventeen">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeventeen" aria-expanded="false" aria-controls="collapseSeventeen">
                                Child #12
                            </button>
                            </h2>
                            <div id="collapseSeventeen" class="accordion-collapse collapse" aria-labelledby="headingSeventeen" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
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
                            </div>
                            </div>
                        </div>
                        </div>
                </div>

                <div class="row">
                    <div class="col m-3">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>

            </div>
        </form>

        
    </x-slot>   
</x-layout.guest>
