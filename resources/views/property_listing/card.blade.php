<div class="card property-card border-0 shadow-sm h-100 overflow-hidden">

    {{-- Récupère la première image du bien immobilier. --}}
    @php
        $picture = $property->pictures->first();
        $picturePath = $picture?->path;
        $isExternalUrl = $picturePath && \Illuminate\Support\Str::startsWith($picturePath, ['http://', 'https://']);
        $pictureSrc = $isExternalUrl
            ? $picturePath
            : ($picturePath ? asset('storage/' . ltrim($picturePath, '/')) : null);
    @endphp

    {{-- Conteneur de l'image. --}}
    <div class="property-image-container position-relative">

        @if ($pictureSrc)
            {{-- Affiche la première image du bien (Cloudinary ou locale). --}}
            <img
                src="{{ $pictureSrc }}"
                class="property-image w-100"
                alt="{{ $property->title }}"
                onerror="this.closest('.property-image-container').innerHTML = `<div class='property-placeholder d-flex align-items-center justify-content-center'><i class='bi bi-house-door fs-1 text-secondary'></i></div>`;"
            >
        @else
            {{-- Affiche une image de remplacement si aucune photo n'existe. --}}
            <div class="property-placeholder d-flex align-items-center justify-content-center">
                <i class="bi bi-house-door fs-1 text-secondary"></i>
            </div>
        @endif

        {{-- Badge indiquant si le bien est vendu ou disponible. --}}
        <span class="badge position-absolute top-0 end-0 m-3
            {{ $property->sold ? 'bg-danger' : 'bg-success' }}">
            {{ $property->sold ? 'Vendu' : 'Disponible' }}
        </span>

        {{-- Affiche un léger voile sur l'image. --}}
        <div class="property-image-overlay"></div>

    </div>

    {{-- Informations du bien. --}}
    <div class="card-body p-4">

        {{-- Titre du bien. --}}
        <h5 class="card-title fw-bold mb-2">
            <a
                href="{{ route('bien.show', ['slug' => $property->getSlug(), 'property' => $property]) }}"
                class="text-decoration-none text-dark stretched-link"
            >
                {{ $property->title }}
            </a>
        </h5>

        {{-- Localisation. --}}
        <p class="text-secondary small mb-3">
            <i class="bi bi-geo-alt-fill text-primary"></i>
            {{ $property->city }} ({{ $property->postal_code }})
        </p>

        {{-- Surface du bien. --}}
        <div class="d-flex align-items-center text-secondary mb-3">
            <i class="bi bi-rulers text-primary me-2"></i>
            {{ $property->surface }} m<sup>2</sup>
        </div>

        {{-- Prix du bien. --}}
        <div class="text-primary fw-bold fs-4">
            {{ number_format($property->price, thousands_separator: '.') }}
            <span class="fs-6">FCFA</span>
        </div>

    </div>
</div>

<style>
    /* Définit l'apparence générale de la carte. */
    .property-card {
        border-radius: 16px;
        transition: transform .3s ease, box-shadow .3s ease;
        background: #fff;
    }

    /* Anime la carte au passage de la souris. */
    .property-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, .15) !important;
    }

    /* Définit la zone de l'image. */
    .property-image-container {
        height: 230px;
        overflow: hidden;
        background: #f1f3f5;
    }

    /* Ajuste l'image à la zone disponible. */
    .property-image {
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease, opacity .4s ease;
        opacity: .92;
    }

    /* Agrandit légèrement l'image au survol. */
    .property-card:hover .property-image {
        transform: scale(1.08);
        opacity: 1;
    }

    /* Crée un léger voile sur l'image. */
    .property-image-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,.15), transparent 55%);
        pointer-events: none;
    }

    /* Apparence de remplacement lorsqu'il n'y a pas de photo. */
    .property-placeholder {
        height: 100%;
        background: linear-gradient(135deg, #e9ecef, #dee2e6);
    }
</style>
