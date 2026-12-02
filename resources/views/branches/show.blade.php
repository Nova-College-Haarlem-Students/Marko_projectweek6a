<x-layout :title="$branche->naam">
    <h1>{{ $branche->naam }}</h1>
    <p>{{ $branche->uitleg }}</p>

    <h2>Vacatures in deze branche</h2>

    @if($branche->vacatures->isEmpty())
        <p>Er zijn nog geen vacatures in deze branche.</p>
    @else
        <ul>
            @foreach($branche->vacatures as $vacature)
                <li>
                    <a href="{{ route('vacatures.show', $vacature) }}">{{ $vacature->titel }}</a>
                    bij {{ $vacature->bedrijf->naam }}
                </li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('branches.index') }}">Terug naar alle branches</a>
</x-layout>