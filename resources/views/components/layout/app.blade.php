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
        
        @vite('resources/css/app.css', 'resources/scss/app.scss','resources/js/app.js','resources/js/add-remove.js')

        <!-- Fonts -->       
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        
    </head>
    <body>
        
        @isset($heading)
        {{ $heading }}
        @endisset

        @isset($content)
        {{ $content }}
        @endisset

    </body>
</html>