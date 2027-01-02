<!DOCTYPE html>
<html lang="{{ str_replace( '_', '-', app()->getLocale() ) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{$title ?? 'Workopia | Find and list jobs'}}</title>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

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
        {!!$slot!!}
    </main>
</body>

</html>
