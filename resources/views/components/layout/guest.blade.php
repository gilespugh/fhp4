@inject('carbon', 'Carbon\Carbon')

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>
            @isset($title)
                {{ $title }}
            @endisset
        </title>
       
        <!-- Fonts -->       
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
        <script src="https://kit.fontawesome.com/a978a3ca7c.js" crossorigin="anonymous"></script>
        <!-- Styles -->
        @vite('resources/css/app.css')
        
    </head>
    <body class="text-green_dark bg-beige_cream mx-8 font-trad_body">
        <main>
            
            @isset($heading)
                {{ $heading }}
            @endisset

            <div class="flex justify-center md:justify-end">
                <a href="#" class="btn bg-khaki border-emerald-500 text-yellow-500 hover:text-yellow-200 font-semibold">Log in</a>
                <a href="#" class="btn bg-khaki border-emerald-500 text-yellow-500  hover:text-yellow-200 font-semibold ml-2">Register</a>
            </div>

            @isset($subheading)
                {{ $subheading }}
            @endisset

            @isset($content)
            {{ $content }}
            @endisset

            

        </main>
        <footer class="flex flex-row justify-center mt-32 mb-8">
            <div class="flex text-sm font-bold">
                <a href="/privacy-policy"  class="hover:text-red-400"><p> Privacy Policy</p></a>
                <p class="mx-10">&copy; {{ $carbon->year }} Giles Pugh - All Rights Reserved</p>
                <a href="/contact" class="hover:text-red-400"><p> Contact</p></a>
            </div>
        </footer>


        {{-- JS files and Not used Sass  --}}
        @vite( 'resources/sass/app.scss','resources/js/dropdown.js')

        {{-- jQuery  --}}
        @vite(['resources/js/app.js'])

        {{-- JS Script --}}
        {{-- <script>
            function toggleDropdown(){
                let dropdown = document.querySelector('#dropdownButton #dropdown');
                dropdown.classlist.toggle('hidden');
            }
        </script> --}}
    </body>
</html>