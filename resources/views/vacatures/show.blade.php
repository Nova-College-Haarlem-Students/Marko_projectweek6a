<x-layout :title="$vacature->titel">
    <h1>{{ $vacature->titel }}</h1>

    <p>{{ $vacature->beschrijving }}</p>
    <p><strong>Bedrijf:</strong> <a href="{{ route('bedrijven.show', $vacature->bedrijf) }}">{{ $vacature->bedrijf->naam }}</a></p>
    <p><strong>Branche:</strong> <a href="{{ route('branches.show', $vacature->branche) }}">{{ $vacature->branche->naam }}</a></p>
    <p><strong>Uren per week:</strong> {{ $vacature->uren_per_week }}</p>
    <p><strong>Minimumleeftijd:</strong> {{ $vacature->minimumleeftijd }} jaar</p>
    <p><strong>Uurloon:</strong> <x-uurloon :uurloon="$vacature->uurloon" /></p>

    <a href="{{ route('vacatures.edit', $vacature) }}">Bewerken</a>

    <form action="{{ route('vacatures.destroy', $vacature) }}"
          method="POST"
          onsubmit="return confirm('Weet je zeker dat je deze vacature wilt verwijderen?')">
        @csrf
        @method('DELETE')
        <button type="submit">Verwijderen</button>
    </form>

    <a href="{{ route('vacatures.index') }}">Terug naar alle vacatures</a>
</x-layout>