<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
</head>

<body>
    <h1>{{$title}}</h1>
    <p>{{$description}}</p>

    {{-- @if ( ! empty( $jobs ) ) --}}
    <ul>
        @forelse ( $jobs as $job )
            {{-- @if ( $job == 'Database Admin' )
            @continue;
            @endif --}}
            <li>{{@$loop->index + 1 }} - {{$job}}</li>
        @empty
            <li>No jobs available</li>
        @endforelse
    </ul>
    {{-- @endif --}}
</body>

</html>
