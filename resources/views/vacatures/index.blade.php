<x-layout title="Vacatures overzicht">
    <h1>Vacatures overzicht</h1>

    <form method="GET" action="{{ route('vacatures.index') }}">
        <input type="text" name="zoek" placeholder="Zoek op titel..." value="{{ request('zoek') }}">
        <button type="submit">Zoeken</button>
    </form>

    @if($vacatures->isEmpty())
        <p>Geen vacatures gevonden.</p>
    @else
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Titel</th>
                    <th>Bedrijf</th>
                    <th>Branche</th>
                    <th>Uurloon</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vacatures as $vacature)
                    <tr>
                        <td><a href="{{ route('vacatures.show', $vacature) }}">{{ $vacature->titel }}</a></td>
                        <td>{{ $vacature->bedrijf->naam ?? 'Onbekend' }}</td>
                        <td>{{ $vacature->branche->naam ?? 'Onbekend' }}</td>
                        <td><x-uurloon :uurloon="$vacature->uurloon" /></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</x-layout>