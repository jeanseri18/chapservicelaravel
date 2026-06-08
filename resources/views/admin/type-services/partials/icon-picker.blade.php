@php
    $icons = config('type_service_icons', []);
    $iconModel = $selectedIcon ?? '';
    $isUrlStored = is_string($iconModel) && preg_match('#^https?://#i', $iconModel);
    $customUrlVal = old('icon_custom_url', $isUrlStored ? $iconModel : '');
    $choiceVal = old('icon_choice');
    if ($choiceVal === null) {
        $choiceVal = $isUrlStored ? '' : (string) $iconModel;
    }
    $keysMetier = [
        'location_vehicules','livraison','demenagement','remorquage','taxi_vtc','transport_marchandises',
        'entretien','nettoyage','menuiserie','electricite','plomberie','chauffage','climatisation','peinture',
        'ferronnerie','vitrerie','btp','mecanique','depannage','pressing','jardinage','decoration','coiffure',
        'couture','piscine','location_materiels_ceremonie','organisation_ceremonie','son_lumiere','photographie',
        'traiteur','restauration','hebergement','spa','informatique','communication_digitale','formation',
        'cours_particuliers','comptabilite','juridique','immobilier','reparation_electronique','securite',
        'sante_domicile','coach_sportif','garde_enfants','animaux',
    ];
    $iconsMetier = [];
    foreach ($keysMetier as $k) {
        if (isset($icons[$k])) {
            $iconsMetier[$k] = $icons[$k];
        }
    }
    $iconsSymboles = array_diff_key($icons, $iconsMetier);
@endphp

<div class="form-group-modern chap-field-full" id="typeServiceIconPicker">
    <label class="form-label-modern d-block mb-2">
        Icône (affichage dans l’app)
        <span class="text-muted fw-normal small">— pictogramme ou image (URL)</span>
    </label>

    <div class="mb-3 p-3 border rounded-3 bg-white">
        <label for="icon_custom_url" class="form-label fw-semibold small mb-1">Image personnalisée (optionnel)</label>
        <input type="url"
               name="icon_custom_url"
               id="icon_custom_url"
               value="{{ $customUrlVal }}"
               class="form-control form-control-sm @error('icon_custom_url') is-invalid @enderror"
               placeholder="https://exemple.com/mon-icone.png"
               autocomplete="off">
        @error('icon_custom_url')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
        <small class="text-muted">Si renseignée, cette image remplace le pictogramme choisi ci‑dessous (prioritaire).</small>
    </div>

    <div class="mb-2">
        <input type="search"
               class="form-control form-control-sm type-service-icon-search"
               id="typeServiceIconSearch"
               placeholder="Rechercher une icône (nom ou clé)…"
               autocomplete="off">
    </div>

    <p class="small fw-semibold text-muted mb-2">Métiers &amp; services</p>
    <div class="type-service-icon-grid border rounded-3 p-3 bg-light mb-4" data-icon-section="metier">
        <label class="type-service-icon-option type-service-icon-option--neutral {{ $customUrlVal === '' && ($choiceVal === '' || $choiceVal === null) ? 'is-selected' : '' }}"
               data-search="neutre générique aucune">
            <input type="radio" name="icon_choice" value="" class="visually-hidden js-icon-choice"
                   @checked($customUrlVal === '' && ($choiceVal === '' || $choiceVal === null))>
            <span class="type-service-icon-preview text-muted"><i class="fas fa-ban fa-lg"></i></span>
            <span class="type-service-icon-label">Neutre</span>
            <small class="text-muted">Icône générique dans l’app</small>
        </label>
        @foreach($iconsMetier as $key => $meta)
            <label class="type-service-icon-option js-icon-tile {{ $customUrlVal === '' && (string) $choiceVal === (string) $key ? 'is-selected' : '' }}"
                   data-search="{{ Str::lower(($meta['label'] ?? '').' '.$key) }}">
                <input type="radio" name="icon_choice" value="{{ $key }}" class="visually-hidden js-icon-choice"
                       @checked($customUrlVal === '' && (string) $choiceVal === (string) $key)>
                <span class="type-service-icon-preview"><i class="fas {{ $meta['fa'] ?? 'fa-circle' }} fa-lg type-service-icon-fa"></i></span>
                <span class="type-service-icon-label">{{ $meta['label'] ?? $key }}</span>
                <small class="text-muted text-truncate w-100 d-block" title="{{ $key }}">{{ $key }}</small>
            </label>
        @endforeach
    </div>

    <p class="small fw-semibold text-muted mb-2">Bibliothèque générale ({{ count($iconsSymboles) }} pictogrammes)</p>
    <div class="type-service-icon-grid border rounded-3 p-3 bg-light" data-icon-section="symboles">
        @foreach($iconsSymboles as $key => $meta)
            <label class="type-service-icon-option js-icon-tile {{ $customUrlVal === '' && (string) $choiceVal === (string) $key ? 'is-selected' : '' }}"
                   data-search="{{ Str::lower(($meta['label'] ?? '').' '.$key) }}">
                <input type="radio" name="icon_choice" value="{{ $key }}" class="visually-hidden js-icon-choice"
                       @checked($customUrlVal === '' && (string) $choiceVal === (string) $key)>
                <span class="type-service-icon-preview"><i class="fas {{ $meta['fa'] ?? 'fa-circle' }} fa-lg type-service-icon-fa"></i></span>
                <span class="type-service-icon-label">{{ $meta['label'] ?? $key }}</span>
                <small class="text-muted text-truncate w-100 d-block" title="{{ $key }}">{{ $key }}</small>
            </label>
        @endforeach
    </div>

    @error('icon_choice')
        <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
    @enderror
</div>

<style>
    .type-service-icon-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(132px, 1fr));
        gap: 10px;
        max-height: 360px;
        overflow-y: auto;
    }
    .type-service-icon-option {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 6px;
        padding: 12px 8px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        background: #fff;
        cursor: pointer;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .type-service-icon-option:hover {
        border-color: rgba(242, 69, 1, 0.45);
    }
    .type-service-icon-option.is-selected {
        border-color: var(--orange, #F24501);
        box-shadow: 0 0 0 2px rgba(242, 69, 1, 0.15);
    }
    .type-service-icon-option.type-service-icon-hidden {
        display: none !important;
    }
    .type-service-icon-preview {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eceef1;
    }
    .type-service-icon-fa {
        color: var(--orange, #F24501);
    }
    .type-service-icon-option.is-selected .type-service-icon-preview {
        background: rgba(242, 69, 1, 0.12);
    }
    .type-service-icon-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--ink, #14121a);
        line-height: 1.2;
    }
</style>
<script>
(function () {
    var root = document.getElementById('typeServiceIconPicker');
    if (!root) return;
    var urlInput = document.getElementById('icon_custom_url');
    var searchInput = document.getElementById('typeServiceIconSearch');
    var tiles = root.querySelectorAll('.js-icon-tile');
    var neutral = root.querySelector('.type-service-icon-option--neutral');
    var radios = root.querySelectorAll('.js-icon-choice');

    function clearUrl() {
        if (urlInput) urlInput.value = '';
    }

    function selectNeutral() {
        if (neutral) {
            var r = neutral.querySelector('input[type="radio"]');
            if (r) r.checked = true;
            root.querySelectorAll('.type-service-icon-option').forEach(function (el) { el.classList.remove('is-selected'); });
            neutral.classList.add('is-selected');
        }
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            clearUrl();
            root.querySelectorAll('.type-service-icon-option').forEach(function (el) { el.classList.remove('is-selected'); });
            var lab = radio.closest('.type-service-icon-option');
            if (lab) lab.classList.add('is-selected');
        });
    });

    if (urlInput) {
        urlInput.addEventListener('input', function () {
            if (this.value.trim().length > 0) {
                radios.forEach(function (r) { r.checked = false; });
                var nr = neutral && neutral.querySelector('input[type="radio"]');
                if (nr) nr.checked = true;
                root.querySelectorAll('.type-service-icon-option').forEach(function (el) { el.classList.remove('is-selected'); });
                if (neutral) neutral.classList.add('is-selected');
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            var q = this.value.trim().toLowerCase();
            tiles.forEach(function (tile) {
                var hay = (tile.getAttribute('data-search') || '').toLowerCase();
                if (!q || hay.indexOf(q) !== -1) {
                    tile.classList.remove('type-service-icon-hidden');
                } else {
                    tile.classList.add('type-service-icon-hidden');
                }
            });
        });
    }
})();
</script>
