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
    <body>
        
        @isset($heading)
        {{ $heading }}
        @endisset

        @isset($content)
        {{ $content }}
        @endisset

        {{-- JS files and Not used Sass  --}}
        @vite( 'resources/sass/app.scss','resources/js/add-remove.js')
        {{-- jQuery  --}}
        @vite(['resources/js/app.js'])
    </body>
</html>