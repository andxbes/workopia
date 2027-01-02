<!DOCTYPE html>
<html lang="{{ str_replace( '_', '-', app()->getLocale() ) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield( 'title', 'Workopia | Find and list jobs' )</title>

    @fonts

    <!-- Styles / Scripts -->
    @if ( file_exists( public_path( 'build/manifest.json' ) ) || file_exists( public_path( 'hot' ) ) )
        @vite( [ 'resources/css/app.css', 'resources/js/app.js' ] )
    @endif


    @include( 'partials/metrics' )
</head>

<body class="bg-gray-100">

    <x-header/>

    <main class="container mx-auto p-4 mt-4">
        @yield( 'content' )
    </main>
</body>

</html>
