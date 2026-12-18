
@extends('admin.admin')

@section('title', 'Tableau de bord')

@section('content')

    {{-- En-tête du tableau de bord. --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold mb-1">Tableau de bord</h2>
            <p class="text-muted mb-0">
                Bienvenue dans votre espace d'administration.
            </p>
        </div>

        {{-- Accès rapide à l'ajout d'un bien. --}}
        <a href="{{ route('admin.property.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Ajouter un bien
        </a>

    </div>


    {{-- CARTES STATISTIQUES. --}}
    <div class="row g-4 mb-4">

        {{-- Nombre total de biens. --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-2">Total des biens</p>
                        <h3 class="fw-bold mb-0">{{ $totalProperties }}</h3>
                    </div>

                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-buildings fs-3"></i>
                    </div>

                </div>
            </div>
        </div>

        {{-- Nombre de biens disponibles. --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-2">Biens disponibles</p>
                        <h3 class="fw-bold text-success mb-0">{{ $availableProperties }}</h3>
                    </div>

                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-house-check fs-3"></i>
                    </div>

                </div>
            </div>
        </div>

        {{-- Nombre de biens vendus. --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-2">Biens vendus</p>
                        <h3 class="fw-bold text-danger mb-0">{{ $soldProperties }}</h3>
                    </div>

                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="bi bi-house-check-fill fs-3"></i>
                    </div>

                </div>
            </div>
        </div>

        {{-- Nombre total d'options. --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-2">Options disponibles</p>
                        <h3 class="fw-bold mb-0">{{ $totalOptions }}</h3>
                    </div>

                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-list-check fs-3"></i>
                    </div>

                </div>
            </div>
        </div>

    </div>


    {{-- DERNIERS BIENS AJOUTÉS. --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-clock-history text-primary me-2"></i>
                Derniers biens ajoutés
            </h5>

            <a href="{{ route('admin.property.index') }}" class="btn btn-sm btn-outline-primary">
                Voir tous les biens
            </a>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Bien immobilier</th>
                            <th>Ville</th>
                            <th>Prix</th>
                            <th>Statut</th>
                            <th>Date d'ajout</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($latestProperties as $property)

                            <tr>

                                {{-- Image et titre du bien. --}}
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">

                                        @php
                                            // Récupère la première image du bien.
                                            $picture = $property->pictures->first();
                                        @endphp

                                        @if ($picture)
                                            <img
                                                src="{{ asset('storage/' . $picture->path) }}"
                                                alt="{{ $property->title }}"
                                                width="50"
                                                height="45"
                                                class="rounded"
                                                style="object-fit: cover;"
                                            >
                                        @else
                                            {{-- Image de remplacement si aucune photo n'existe. --}}
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="width: 50px; height: 45px;">
                                                <i class="bi bi-house text-secondary fs-4"></i>
                                            </div>
                                        @endif

                                        <span class="fw-semibold">
                                            {{ $property->title }}
                                        </span>

                                    </div>
                                </td>

                                {{-- Ville du bien. --}}
                                <td>{{ $property->city }}</td>

                                {{-- Prix du bien. --}}
                                <td class="fw-semibold text-primary">
                                    {{ number_format($property->price, 0, ',', ' ') }} FCFA
                                </td>

                                {{-- Statut du bien. --}}
                                <td>
                                    @if ($property->sold)
                                        <span class="badge bg-danger">Vendu</span>
                                    @else
                                        <span class="badge bg-success">Disponible</span>
                                    @endif
                                </td>

                                {{-- Date d'ajout. --}}
                                <td>
                                    {{ $property->created_at?->format('d/m/Y') }}
                                </td>

                                {{-- Accès à la modification du bien. --}}
                                <td>
                                    <a href="{{ route('admin.property.edit', $property) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Aucun bien immobilier enregistré.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- RACCOURCIS ADMINISTRATIFS. --}}
    <div class="row g-3 mt-3">

        <div class="col-md-6">

            <a href="{{ route('admin.property.create') }}"
               class="card border-0 shadow-sm text-decoration-none text-dark">

                <div class="card-body d-flex align-items-center gap-3">

                    <i class="bi bi-plus-square text-primary fs-2"></i>

                    <div>
                        <h6 class="fw-bold mb-1">Ajouter un bien</h6>
                        <p class="text-muted small mb-0">
                            Enregistrer un nouveau bien immobilier.
                        </p>
                    </div>

                </div>
            </a>

        </div>

        <div class="col-md-6">

            <a href="{{ route('admin.option.index') }}"
               class="card border-0 shadow-sm text-decoration-none text-dark">

                <div class="card-body d-flex align-items-center gap-3">

                    <i class="bi bi-gear text-warning fs-2"></i>

                    <div>
                        <h6 class="fw-bold mb-1">Gérer les options</h6>
                        <p class="text-muted small mb-0">
                            Administrer les caractéristiques des biens.
                        </p>
                    </div>

                </div>
            </a>

        </div>

    </div>

@endsection
