<x-layout title="Bedrijven overzicht">
    <h1>Bedrijven overzicht</h1>

    @if($bedrijven->isEmpty())
        <p>Geen bedrijven gevonden.</p>
    @else
        @foreach($bedrijven as $bedrijf)
            <div>
                <h2><a href="{{ route('bedrijven.show', $bedrijf) }}">{{ $bedrijf->naam }}</a></h2>
                <p>{{ $bedrijf->adres }}</p>
            </div>
        @endforeach
    @endif
</x-layout>