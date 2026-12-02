<x-layout title="Nieuwe vacature">
    <h1>Nieuwe vacature toevoegen</h1>

    <form action="{{ route('vacatures.store') }}" method="POST">
        @csrf

        @include('vacatures.form', ['vacature' => null])

        <button type="submit">Opslaan</button>
        <a href="{{ route('vacatures.index') }}">Annuleren</a>
    </form>
</x-layout>
