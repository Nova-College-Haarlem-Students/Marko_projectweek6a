<x-layout :title="'Bewerken: ' . $vacature->titel">
    <h1>Vacature bewerken: {{ $vacature->titel }}</h1>

    <form action="{{ route('vacatures.update', $vacature) }}" method="POST">
        @csrf
        @method('PUT')

        @include('vacatures.form')

        <button type="submit">Opslaan</button>
        <a href="{{ route('vacatures.show', $vacature) }}">Annuleren</a>
    </form>
</x-layout>
