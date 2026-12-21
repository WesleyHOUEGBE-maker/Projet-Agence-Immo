@extends('base')

@section('title', $property->title)

@section('content')

<div class="container mt-4 mb-5">

    <div class="row g-5">

        <div class="col-lg-8">

            {{-- Titre du bien immobilier. --}}
            <h1 class="fw-bold mb-3">{{ $property->title }}</h1>

            {{-- Récupère les images associées au bien. --}}
            @php
                $pictures = $property->pictures;
            @endphp

            {{-- Galerie photos du bien. --}}
            <div class="property-gallery mb-4">

                @if ($pictures->isNotEmpty())

                    {{-- Carrousel Bootstrap lorsque des photos existent. --}}
                    <div id="propertyCarousel" class="carousel slide carousel-fade"
                         data-bs-ride="carousel"
                         data-bs-interval="4000">

                        {{-- Indicateurs du carrousel. --}}
                        @if ($pictures->count() > 1)
                            <div class="carousel-indicators">
                                @foreach ($pictures as $picture)
                                    <button
                                        type="button"
                                        data-bs-target="#propertyCarousel"
                                        data-bs-slide-to="{{ $loop->index }}"
                                        class="{{ $loop->first ? 'active' : '' }}"
                                        @if ($loop->first) aria-current="true" @endif
                                        aria-label="Image {{ $loop->iteration }}">
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        {{-- Images du carrousel. --}}
                        <div class="carousel-inner rounded-4 shadow">

                            @foreach ($pictures as $picture)
                                @php
                                    $picturePath = $picture->path ?? null;
                                    $isExternalUrl = $picturePath && \Illuminate\Support\Str::startsWith($picturePath, ['http://', 'https://']);
                                    $pictureSrc = $isExternalUrl
                                        ? $picturePath
                                        : ($picturePath ? asset('storage/' . ltrim($picturePath, '/')) : null);
                                @endphp

                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">

                                    @if ($pictureSrc)
                                        <img
                                            src="{{ $pictureSrc }}"
                                            class="d-block w-100 property-carousel-image"
                                            alt="{{ $property->title }} - Photo {{ $loop->iteration }}"
                                            onerror="this.closest('.carousel-item').innerHTML = `<div class='property-no-image rounded-4 shadow-sm d-flex flex-column align-items-center justify-content-center'><i class='bi bi-house-door-fill display-1 text-secondary'></i><h5 class='text-secondary mt-3'>Image indisponible</h5></div>`;"
                                        >
                                    @else
                                        <div class="property-no-image rounded-4 shadow-sm d-flex flex-column align-items-center justify-content-center">
                                            <i class="bi bi-house-door-fill display-1 text-secondary"></i>
                                            <h5 class="text-secondary mt-3">Image indisponible</h5>
                                        </div>
                                    @endif

                                    {{-- Numéro de la photo. --}}
                                    <div class="carousel-caption d-none d-md-block">
                                        <span class="badge bg-dark bg-opacity-75 px-3 py-2">
                                            Photo {{ $loop->iteration }} / {{ $pictures->count() }}
                                        </span>
                                    </div>

                                </div>
                            @endforeach

                        </div>

                        {{-- Boutons précédent et suivant, utiles avec plusieurs images. --}}
                        @if ($pictures->count() > 1)

                            <button class="carousel-control-prev" type="button"
                                    data-bs-target="#propertyCarousel"
                                    data-bs-slide="prev">

                                <span class="carousel-control-prev-icon"
                                      aria-hidden="true"></span>

                                <span class="visually-hidden">Précédent</span>
                            </button>

                            <button class="carousel-control-next" type="button"
                                    data-bs-target="#propertyCarousel"
                                    data-bs-slide="next">

                                <span class="carousel-control-next-icon"
                                      aria-hidden="true"></span>

                                <span class="visually-hidden">Suivant</span>
                            </button>

                        @endif

                    </div>

                @else

                    {{-- Affichage lorsqu'aucune photo n'est disponible. --}}
                    <div class="property-no-image rounded-4 shadow-sm d-flex flex-column
                                align-items-center justify-content-center">

                        <i class="bi bi-house-door-fill display-1 text-secondary"></i>

                        <h5 class="text-secondary mt-3">
                            Aucune image disponible
                        </h5>

                    </div>

                @endif

            </div>

            {{-- Description du bien. --}}
            <div class="p-4 bg-light rounded shadow-sm border">

                <h4 class="fw-bold border-bottom pb-2 text-primary">
                    <i class="bi bi-chat-left-text-fill"></i>
                    Description
                </h4>

                <p class="mt-3 fs-5" style="line-height: 1.8;">
                    {!! nl2br(e($property->description)) !!}
                </p>

            </div>

            {{-- Caractéristiques et spécificités. --}}
            <div class="row mt-4 g-4">

                <div class="col-md-6">

                    <h4 class="fw-bold">
                        <i class="bi bi-list-check text-primary"></i>
                        Caractéristiques
                    </h4>

                    <table class="table table-hover mt-3 align-middle">

                        <tr>
                            <td><i class="bi bi-aspect-ratio"></i> Surface habitable</td>
                            <td class="fw-bold text-end">{{ $property->surface }} m<sup>2</sup></td>
                        </tr>

                        <tr>
                            <td><i class="bi bi-door-open"></i> Pièces</td>
                            <td class="fw-bold text-end">{{ $property->rooms }}</td>
                        </tr>

                        <tr>
                            <td><i class="bi bi-lamp"></i> Chambres</td>
                            <td class="fw-bold text-end">{{ $property->bedrooms }}</td>
                        </tr>

                        <tr>
                            <td><i class="bi bi-layers"></i> Étage</td>
                            <td class="fw-bold text-end">
                                {{ $property->floor ?: 'Rez-de-chaussée' }}
                            </td>
                        </tr>

                        <tr>
                            <td><i class="bi bi-geo-alt"></i> Ville</td>
                            <td class="fw-bold text-end">{{ $property->city }}</td>
                        </tr>

                    </table>

                </div>

                <div class="col-md-6">

                    <h4 class="fw-bold">
                        <i class="bi bi-plus-circle-fill text-primary"></i>
                        Spécificités
                    </h4>

                    <div class="d-flex flex-wrap gap-2 mt-3">

                        @forelse ($property->options as $option)

                            <span class="badge bg-white text-dark border shadow-sm p-2 px-3">
                                <i class="bi bi-check-lg text-success"></i>
                                {{ $option->name }}
                            </span>

                        @empty

                            <span class="text-muted small fst-italic">
                                Aucune option spécifique
                            </span>

                        @endforelse

                    </div>

                </div>

            </div>

        </div>

        {{-- Colonne de contact et prix. --}}
        <div class="col-lg-4">

            <div class="card shadow border-primary sticky-top" style="top: 20px;">

                <div class="card-header bg-primary text-white text-center py-3">

                    <h3 class="fw-bold mb-0">
                        <i class="bi bi-tag-fill"></i>
                        {{ number_format($property->price, 0, ',', ' ') }} FCFA
                    </h3>

                </div>

                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-envelope-at"></i>
                        Intéressé par ce bien ?
                    </h5>

                    @include('shared.flash')

                    <form action="{{ route('contact', $property) }}"
                          method="POST"
                          class="vstack gap-3">

                        @csrf

                        @include('shared.input', [
                            'label' => 'Nom complet',
                            'placeholder' => 'Votre nom',
                            'name' => 'full_name'
                        ])

                        @include('shared.input', [
                            'label' => 'Téléphone',
                            'placeholder' => 'Votre numéro de téléphone',
                            'name' => 'phone'
                        ])

                        @include('shared.input', [
                            'label' => 'Email',
                            'placeholder' => 'Votre email',
                            'name' => 'email',
                            'type' => 'email'
                        ])

                        @include('shared.input', [
                            'label' => 'Message',
                            'placeholder' => 'Votre message',
                            'name' => 'message',
                            'type' => 'textarea'
                        ])

                        <button class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                            <i class="bi bi-send-fill"></i>
                            Envoyer ma demande
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- Styles du carrousel. --}}
<style>
    /* Définit la taille de la galerie. */
    .property-gallery {
        overflow: hidden;
        border-radius: 16px;
    }

    /* Donne une hauteur harmonieuse aux images. */
    .property-carousel-image {
        width: 100%;
        height: 450px;
        object-fit: cover;
    }

    /* Améliore la visibilité des boutons du carrousel. */
    .property-gallery .carousel-control-prev,
    .property-gallery .carousel-control-next {
        width: 10%;
    }

    /* Personnalise l'arrière-plan lorsque le bien n'a pas de photo. */
    .property-no-image {
        min-height: 350px;
        background: linear-gradient(135deg, #f1f3f5, #dee2e6);
    }

    /* Adapte la hauteur des images aux petits écrans. */
    @media (max-width: 768px) {
        .property-carousel-image {
            height: 280px;
        }

        .property-no-image {
            min-height: 250px;
        }
    }

    /* Réduit encore la hauteur sur les très petits écrans. */
    @media (max-width: 480px) {
        .property-carousel-image {
            height: 220px;
        }
    }
</style>

@endsection
