@extends( 'layout' )
@section( 'content' )

    @section( 'title' )
        All Jobs
    @endsection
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

@endsection
