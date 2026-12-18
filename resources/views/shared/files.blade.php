
@php
    // Définit les valeurs par défaut du composant.
    $name ??= 'pictures';
    $label ??= ucfirst($name);
    $class ??= null;
    $value ??= collect();
    $multiple ??= false;
@endphp

<div @class(['form-group', $class])>

    {{-- Affiche le libellé du champ. --}}
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
    </label>

    {{-- Permet de sélectionner de nouvelles images. --}}
    <input
        type="file"
        id="{{ $name }}"
        name="{{ $name }}{{ $multiple ? '[]' : '' }}"
        class="form-control @error($name) is-invalid @enderror"
        accept="image/jpeg,image/png,image/webp"
        @if($multiple) multiple @endif
    >

    {{-- Affiche les erreurs de validation générales. --}}
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    {{-- Affiche les erreurs concernant chaque image. --}}
    @foreach($errors->get($name . '.*') as $messages)
        @foreach($messages as $message)
            <div class="text-danger small">{{ $message }}</div>
        @endforeach
    @endforeach

    {{-- Affiche les photos déjà enregistrées. --}}
    @if($value->isNotEmpty())
        <div class="row mt-3">

            @foreach($value as $picture)
                <div class="col-md-3 mb-3">

                    {{-- Affiche la photo existante. --}}
                    <img
                        src="{{ asset('storage/' . $picture->path) }}"
                        class="img-thumbnail w-100"
                        style="height: 150px; object-fit: cover;"
                        alt="Photo du bien"
                    >

                    {{-- Permet de sélectionner cette photo pour suppression. --}}
                    <div class="form-check mt-2">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            name="delete_pictures[]"
                            value="{{ $picture->id }}"
                            id="delete_picture_{{ $picture->id }}"
                        >

                        <label
                            class="form-check-label"
                            for="delete_picture_{{ $picture->id }}"
                        >
                            Supprimer cette photo
                        </label>
                    </div>

                </div>
            @endforeach

        </div>
    @endif

</div>
