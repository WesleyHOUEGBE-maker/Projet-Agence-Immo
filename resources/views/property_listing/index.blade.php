
@extends('base')

@section('title', 'Tous nos biens')

@section('content')

    {{-- Section de recherche des biens --}}
    <section class="bg-light py-5 shadow-sm">
        <div class="container">

            <div class="text-center mb-4">
                <h4 class="fw-bold" style="font-family: serif;">
                    <i class="bi bi-search text-primary me-2"></i>
                    Trouvez le bien qui vous correspond
                </h4>

                <p class="text-muted mb-0">
                    Utilisez les caractéristiques ci-dessous pour affiner votre recherche.
                </p>
            </div>

            {{-- Formulaire de recherche avec conservation des filtres --}}
            <form action="{{ route('bien.index') }}" method="GET"
                  class="row g-3 justify-content-center">

                {{-- Budget maximum --}}
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-cash-stack"></i>
                        </span>

                        <input
                            type="number"
                            name="price"
                            id="price"
                            class="form-control"
                            placeholder="Budget max (FCFA)"
                            min="0"
                            value="{{ request('price') }}"
                        >
                    </div>
                </div>

                {{-- Surface minimale --}}
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-aspect-ratio"></i>
                        </span>

                        <input
                            type="number"
                            name="surface"
                            id="surface"
                            class="form-control"
                            placeholder="Surface min (m²)"
                            min="0"
                            value="{{ request('surface') }}"
                        >
                    </div>
                </div>

                {{-- Nombre de pièces --}}
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-door-open"></i>
                        </span>

                        <input
                            type="number"
                            name="rooms"
                            id="rooms"
                            class="form-control"
                            placeholder="Nombre de pièces"
                            min="1"
                            value="{{ request('rooms') }}"
                        >
                    </div>
                </div>

                {{-- Recherche par mot-clé --}}
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-fonts"></i>
                        </span>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            class="form-control"
                            placeholder="Mot-clé"
                            value="{{ request('title') }}"
                        >
                    </div>
                </div>

                {{-- Boutons de recherche et de réinitialisation --}}
                <div class="col-12 d-flex justify-content-center gap-2">

                    <button class="btn btn-primary px-4 shadow-sm" type="submit">
                        <i class="bi bi-search me-1"></i>
                        Rechercher
                    </button>

                    {{-- Supprime tous les filtres en revenant à la liste initiale --}}
                    <a href="{{ route('bien.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Réinitialiser
                    </a>

                </div>
            </form>
        </div>
    </section>

    {{-- Liste des biens immobiliers --}}
    <section class="container my-5">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <h4 class="fw-bold mb-0">
                Nos biens immobiliers
            </h4>

            {{-- Affiche le nombre de résultats trouvés --}}
            <span class="badge bg-primary rounded-pill px-3 py-2">
                {{ $properties->total() }} bien(s) trouvé(s)
            </span>
        </div>

        <div class="row">

            @forelse ($properties as $property)

                {{-- La largeur des cartes s'adapte à la taille de l'écran --}}
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-4">

                    @include('property_listing.card')

                </div>

            @empty

                {{-- Message affiché si aucun bien ne correspond aux filtres --}}
                <div class="col-12 text-center py-5">

                    <i class="bi bi-house-x fs-1 text-muted"></i>

                    <h5 class="mt-3">Aucun bien trouvé</h5>

                    <p class="text-muted">
                        Essayez de modifier vos critères de recherche.
                    </p>

                    <a href="{{ route('bien.index') }}" class="btn btn-outline-primary">
                        Voir tous les biens
                    </a>

                </div>

            @endforelse

        </div>

        {{-- Pagination avec conservation des filtres de recherche --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $properties->withQueryString()->links() }}
        </div>

    </section>

@endsection
