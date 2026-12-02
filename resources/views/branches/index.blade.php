<x-layout title="Branches overzicht">
    <h1>Branches overzicht</h1>

    @if($branches->isEmpty())
        <p>Geen branches gevonden.</p>
    @else
        @foreach($branches as $branche)
            <div>
                <h2><a href="{{ route('branches.show', $branche) }}">{{ $branche->naam }}</a></h2>
                <p>{{ $branche->uitleg }}</p>
            </div>
        @endforeach
    @endif
</x-layout>
