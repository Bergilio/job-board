<!DOCTYPE html> 
<html lang="{{ app()->getLocale() }}"> 
    <head> 
        <meta charset="utf-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1"> 
        
        <!-- Open Graph Metadata --> 
        <meta property="og:title" content="UniCareers" /> 
        <meta property="og:type" content="Job Search" /> 
        
        <!-- CSRF Token --> 
        <meta name="csrf-token" content="{{ csrf_token() }}"> 
        
        <title>@yield('title', config('app.name', 'Laravel'))</title> 
        
        <!-- Bootstrap --> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> 
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css"> 
        
        <!-- Styles --> 
        <!-- <link rel="stylesheet" href="{{ asset('css/milligram.css') }}"> --> 
        <!-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --> 
        @stack('styles') 
        
        <!-- Scripts --> 
         <script src="{{ asset('js/app.js') }}" defer></script> 
         @stack('scripts') 
    </head> 
        
    <body class="d-flex flex-column min-vh-100 bg-light"> 
        <!-- Main content --> 
        <main class="flex-grow-1"> 
            <div class="container"> 
                @yield('content') 
            </div> 
        </main> 
            
        <!-- Bootstrap JS --> 
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> 
            
        @stack('scripts') 
    </body> 
</html>