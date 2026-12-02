{{-- Gedeelde formuliervelden voor create en edit (zo heb je geen dubbele code) --}}
{{-- $vacature is null bij create, en de bestaande vacature bij edit --}}

<div class="mb-3">
    <label for="titel">Titel</label>
    <input type="text" id="titel" name="titel"
           value="{{ old('titel', $vacature?->titel) }}">
    @error('titel')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="beschrijving">Beschrijving</label>
    <textarea id="beschrijving" name="beschrijving" rows="4">{{ old('beschrijving', $vacature?->beschrijving) }}</textarea>
    @error('beschrijving')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="uren_per_week">Uren per week</label>
    <input type="number" id="uren_per_week" name="uren_per_week"
           value="{{ old('uren_per_week', $vacature?->uren_per_week) }}">
    @error('uren_per_week')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="minimumleeftijd">Minimumleeftijd (13 t/m 21)</label>
    <input type="number" id="minimumleeftijd" name="minimumleeftijd"
           value="{{ old('minimumleeftijd', $vacature?->minimumleeftijd) }}">
    @error('minimumleeftijd')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="uurloon">Uurloon in euro's (leeg laten = in overleg)</label>
    <input type="number" id="uurloon" name="uurloon" step="0.01" min="0"
           value="{{ old('uurloon', $vacature?->uurloon !== null ? $vacature->uurloon / 100 : '') }}">
    @error('uurloon')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="branche_id">Branche</label>
    <select id="branche_id" name="branche_id">
        <option value="">-- Kies een branche --</option>
        @foreach($branches as $branche)
            <option value="{{ $branche->id }}"
                    {{ old('branche_id', $vacature?->branche_id) == $branche->id ? 'selected' : '' }}>
                {{ $branche->naam }}
            </option>
        @endforeach
    </select>
    @error('branche_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="bedrijf_id">Bedrijf</label>
    <select id="bedrijf_id" name="bedrijf_id">
        <option value="">-- Kies een bedrijf --</option>
        @foreach($bedrijven as $bedrijf)
            <option value="{{ $bedrijf->id }}"
                    {{ old('bedrijf_id', $vacature?->bedrijf_id) == $bedrijf->id ? 'selected' : '' }}>
                {{ $bedrijf->naam }}
            </option>
        @endforeach
    </select>
    @error('bedrijf_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>