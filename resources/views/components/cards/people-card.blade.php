@props(['person'])

<div>
    <div class="bg-green_light_camo flex flex-row mt-8 mb-4"> 

        <h3 class=" text-yellow-400 text-base sm:text-lg  md:text-xl lg:text-2xl font-bold p-2">Database Entry: {{ $person->first_name }} {{ $person->last_name }}</h3>
        
        <form method="GET" action="{{ route('people.edit', $person->id) }}">
            @csrf
             
            <button class="bg-beige_cream hover:bg-green-400 text-red-600 text-xl font-bold py-2 my-2 mx-6 px-4 rounded-full border border-black ">
                <i class="fa-solid fa-pencil mx-3 pt-2 "></i> Edit
            </button>
        </form>

        <form method="POST" action="{{ route('people.destroy', $person->id) }}">
            @csrf
            @method('delete')
            <button class="bg-beige_cream hover:bg-green-400 text-red-600 text-xl font-bold py-2 my-2 mx-6 px-4 rounded-full border border-black ">
                <i class="fa-solid fa-trash mx-3 pt-2 "></i> Delete
            </button>
        </form>

    </div>
    <table class="table-auto text-center ">
        <tr class="border border-solid border-l-0 border-r-0 border-black text-base font-bold ">
            <th class="px-2">id</th>
            <th class="px-2">Title</th>
            <th class="px-2">First Name</th>
            <th class="px-2">Nickname</th>
            <th class="px-2">Middle Names</th>
            <th class="px-2">Last Name</th>
            <th class="px-2">Maiden/Prev. Name</th>
            <th class="px-2">2nd Prev. Name</th>
        </tr>
        <tr>
            <td>{{ $person->id }}</td>
            <td>{{ $person->title }}</td>
            <td>{{ $person->first_name }}</td>
            <td>{{ $person->nickname }}</td>
            <td>{{ $person->middle_names }}</td>
            <td>{{ $person->last_name }}</td>
            <td>{{ $person->previous_or_maiden_name }}</td>
            <td>{{ $person->previous_name2 }}</td>
        </tr>

        <tr class="h-6">
            <td colspan="8"></td>
        </tr>
        <tr class="border border-solid border-l-0 border-r-0  border-black text-base font-bold mt-8">
            <th class="px-2">Gender</th>
            <th class="px-2">Date of Birth</th>
            <th class="px-2">Place of Birth</th>
            <th class="px-2">Date of Death</th>
            <th class="px-2">Place of Death</th>
            <th class="px-2">Adopted</th>
            <th class="px-2">Father First Name</th>
            <th class="px-2">Father Last Name</th>
        </tr>
        <tr>
            <td>{{ $person->gender }}</td>
            <td>{{ $person->date_of_birth }}</td>
            <td>{{ $person->place_of_birth }}</td>
            <td>{{ $person->date_of_death }}</td>
            <td>{{ $person->place_of_death }}</td>
            <td>{{ $person->adopted }}</td>
            <td>{{ $person->father_first_name }}</td>
            <td>{{ $person->father_last_name }}</td>
        </tr> 
        <tr class="h-6">
            <td colspan="8"></td>
        </tr>
        <tr class="border border-solid border-l-0 border-r-0  border-black text-base font-bold mt-8">
            <th class="px-2">Mother First Name</th>
            <th class="px-2">Mother Last Name</th>
            <th class="px-2">Father id</th>
            <th class="px-2">Mother id</th>
            <th class="px-2">Qualif's & Medals</th>
            <th class="px-2">Country of Domicile</th>
            <th class="px-2">Principal Occupation</th>
            <th class="px-2">Comment</th>
        </tr>
        <tr>
            <td>{{ $person->mother_first_name }}</td>
            <td>{{ $person->mother_last_name }}</td>
            <td>{{ $person->father_id }}</td>
            <td>{{ $person->mother_id }}</td>
            <td>{{ $person->qualifs_medals }}</td>
            <td>{{ $person->country_of_domicile }}</td>
            <td>{{ $person->principal_occupation }}</td>
            <td>{{ $person->comment }}</td>
        </tr>
        <tr class="h-6">
            <td colspan="8"></td>
        </tr>
        <tr class="border border-solid border-l-0 border-r-0  border-black text-base font-bold mt-8">
            <th class="px-2">Sources</th>
            <th class="px-2">Partner Type</th>
            <th class="px-2">Date Married</th>
            <th class="px-2">Place of Marriage</th>
            <th class="px-2">Date of Divorce</th>
            <th class="px-2">Created At</th>
            <th class="px-2">Updated At</th>
            <th class="px-2"> </th>
        </tr>
        <tr>
            <td>{{ $person->sources }}</td>
            <td>{{ $person->partner_type }}</td>
            <td>{{ $person->date_of_marriage }}</td>
            <td>{{ $person->place_of_marriage }}</td>
            <td>{{ $person->date_of_divorce }}</td>
            <td>{{ $person->created_at }}</td>
            <td>{{ $person->updated_at }}</td>
            <td> </td>
        </tr>

    </table>
</div>
