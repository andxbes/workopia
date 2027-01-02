
<x-layout>

    <x-slot name="title">
        All Jobs
    </x-slot>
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


</x-layout>
