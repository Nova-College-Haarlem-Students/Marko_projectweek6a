@props(['uurloon'])

@if($uurloon === null)
    in overleg
@else
    € {{ number_format($uurloon / 100, 2, ',', '.') }} per uur
@endif