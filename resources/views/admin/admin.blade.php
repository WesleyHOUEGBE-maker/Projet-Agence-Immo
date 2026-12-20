
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    {{-- Adaptation de la page aux écrans mobiles. --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Administration</title>

    {{-- Feuille de style Bootstrap 5. --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">

    {{-- Icônes Bootstrap. --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Styles de Tom Select. --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/css/tom-select.bootstrap5.css"
          rel="stylesheet">

    <style>
        /* Couleur générale de la page. */
        body {
            background-color: #f4f6fa;
        }

        /* Dimensions de la barre latérale. */
        .admin-sidebar {
            min-height: 100vh;
            background-color: #172337;
        }

        /* Style du nom de l'agence. */
        .sidebar-brand {
            color: white;
            font-size: 1.4rem;
            font-weight: bold;
            text-decoration: none;
        }

        /* Style des liens de navigation. */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin-bottom: 8px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s;
        }

        /* Effet au survol et sur la page active. */
        .sidebar-link:hover,
        .sidebar-link.active {
            color: white;
            background-color: #2563eb;
        }

        /* Barre supérieure. */
        .admin-navbar {
            background-color: white;
            border-bottom: 1px solid #e5e7eb;
        }

        /* Zone principale. */
        .admin-content {
            min-height: calc(100vh - 65px);
        }
    </style>

</head>

<body>

    <div class="container-fluid">

        <div class="row">

            {{-- SIDEBAR : navigation administrative. --}}
            <aside class="col-lg-2 admin-sidebar p-3 d-none d-lg-block">

                <div class="mb-5 mt-2 text-center">

                    <a href="{{ route('dashboard') }}" class="sidebar-brand">
                        <i class="bi bi-buildings me-2"></i>
                        WESLEYIMMO
                    </a>

                    <div class="text-secondary small mt-2">
                        Administration
                    </div>

                </div>

                <div class="text-uppercase text-secondary small mb-3">
                    Menu principal
                </div>

                {{-- Lien vers le tableau de bord. --}}
                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <i class="bi bi-speedometer2"></i>
                    Tableau de bord

                </a>

                {{-- Lien vers la gestion des biens. --}}
                <a href="{{ route('admin.property.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.property.*') ? 'active' : '' }}">

                    <i class="bi bi-houses"></i>
                    Gérer les biens

                </a>

                {{-- Lien vers la gestion des options. --}}
                <a href="{{ route('admin.option.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.option.*') ? 'active' : '' }}">

                    <i class="bi bi-list-check"></i>
                    Gérer les options

                </a>

                <hr class="border-secondary mt-4">

                {{-- Retour vers le site public. --}}
                <a href="{{ route('home') }}" class="sidebar-link">

                    <i class="bi bi-globe"></i>
                    Voir le site

                </a>

            </aside>


            {{-- ZONE PRINCIPALE. --}}
            <div class="col-lg-10 px-0">

                {{-- NAVBAR SUPÉRIEURE. --}}
                <nav class="navbar admin-navbar px-3 px-md-4 py-3">

                    <div class="container-fluid">

                        <span class="navbar-brand fw-semibold">
                            @yield('title', 'Tableau de bord')
                        </span>

                        <div class="d-flex align-items-center gap-3">

                            {{-- Affiche le nom de l'administrateur connecté. --}}
                            <span class="text-muted small d-none d-sm-inline">
                                <i class="bi bi-person-circle me-1"></i>
                                {{ auth()->user()->name }}
                            </span>

                            {{-- Formulaire de déconnexion. --}}
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-box-arrow-right me-1"></i>
                                    Déconnexion
                                </button>
                            </form>

                        </div>

                    </div>

                </nav>


                {{-- CONTENU DES DIFFÉRENTES PAGES ADMIN. --}}
                <main class="admin-content p-3 p-md-4">

                    {{-- Messages de succès et d'erreur. --}}
                    @include('shared.flash')

                    {{-- Contenu propre à chaque page. --}}
                    @yield('content')

                </main>

            </div>

        </div>

    </div>


    {{-- JavaScript Bootstrap. --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

    {{-- JavaScript de Tom Select. --}}
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/js/tom-select.complete.min.js"></script>

    <script>
        // Active Tom Select uniquement sur les listes multiples.
        document.querySelectorAll('select[multiple]').forEach((element) => {

            new TomSelect(element, {
                plugins: {
                    remove_button: {
                        title: 'Supprimer'
                    }
                }
            });

        });
    </script>

</body>
</html>
