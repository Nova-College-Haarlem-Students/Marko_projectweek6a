<x-layout :title="$bedrijf->naam">
    <h1>{{ $bedrijf->naam }}</h1>
    <p><strong>Adres:</strong> {{ $bedrijf->adres }}</p>

    @if($bedrijf->website)
       <p><strong>Website:</strong> <a href="{{ $bedrijf->website }}">{{ $bedrijf->website }}</a></p>
    @endif

    <h2>Vacatures van dit bedrijf</h2>

    @if($bedrijf->vacatures->isEmpty())
        <p>Dit bedrijf heeft nog geen vacatures.</p>
    @else
        <ul>
            @foreach($bedrijf->vacatures as $vacature)
                <li>
                    <a href="{{ route('vacatures.show', $vacature) }}">{{ $vacature->titel }}</a>
                    ({{ $vacature->branche->naam }})
                </li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('bedrijven.index') }}">Terug naar alle bedrijven</a>
</x-layout>
