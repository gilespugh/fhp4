<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- <title>{{ config('app.name', 'Family History Project') }}</title> --}}
        <title>
            @isset($title)
                {{ $title }}
            @endisset
        </title>
       
        <!-- Fonts -->       
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        @vite('resources/css/app.css')
        
    </head>
    <body class="text-green_dark bg-beige_cream mx-8 font-trad_body">
        <main>
        
            @isset($heading)
            {{ $heading }}
            @endisset

            <div class="flex justify-center md:justify-end">
                <a href="#" class="btn bg-green_dark border-emerald-500 text-yellow-500 hover:text-yellow-200 font-semibold">Log in</a>
                <a href="#" class="btn bg-green_dark border-emerald-500 text-yellow-500  hover:text-yellow-200 font-semibold ml-2">Sign up</a>
            </div>

            @isset($content)
            {{ $content }}
            @endisset

            

        </main>

        {{-- JS files and Not used Sass  --}}
        @vite( 'resources/sass/app.scss','resources/js/add-remove.js', 'resources/js/dropdown.js')

        {{-- jQuery  --}}
        @vite(['resources/js/app.js'])
    </body>
</html>