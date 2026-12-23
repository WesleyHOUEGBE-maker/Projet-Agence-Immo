<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css
">   
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

     
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
   <style>
    footer a {
    transition: all 0.3s ease;
}

footer a:hover {
    color: #36C5F0 !important;
    padding-left: 5px;
}
   </style>
    <title>@yield('title') | Agence Wesley-Immo</title>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
  <div class="container-fluid">
    <a class="navbar-brand" href="\">Agence</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">

            <a class="nav-link" href="{{route('bien.index')}}">Biens</a>

        </ul>

  </div>
</nav>
  
          @include('shared.flash')
          

        @yield('content')

      

    

    

        <!-- PIED DE PAGE -->

        <footer class="text-white mt-5" style="background: #101D35;">

    <div class="container py-5">

        <div class="row g-4">

            <!-- PRESENTATION -->
            <div class="col-lg-4 col-md-6">

                <h3 class="fw-bold mb-3">
                    <i class="bi bi-houses-fill text-info"></i>
                    Wesley<span class="text-info">Immo</span>
                </h3>

                <p class="text-white-50 pe-lg-4">
                    Votre partenaire immobilier de confiance.
                    Nous vous accompagnons dans la recherche
                    et l'acquisition de biens immobiliers adaptés
                    à vos besoins.
                </p>

                <div class="d-flex gap-3 mt-4">

                    <a href="https://www.facebook.com/profile.php?id=61579782570806" class="text-info fs-4">
                        <i class="bi bi-facebook"></i>
                    </a>

                    <a href="#" class="text-info fs-4">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="https://www.linkedin.com/in/wesley-s%C3%A8noumatin-houegbe-285207458/" class="text-info fs-4">
                        <i class="bi bi-linkedin"></i>
                    </a>

                    <a href="https://wa.me/2290150364067" class="text-info fs-4">
                        <i class="bi bi-whatsapp"></i>
                    </a>

                </div>

            </div>


            <!-- CONTACT -->
            <div class="col-lg-4 col-md-6">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-headset text-info"></i>
                    Nous contacter
                </h5>

                <ul class="list-unstyled text-white-50">

                    <li class="mb-3">
                        <i class="bi bi-geo-alt-fill text-info me-2"></i>
                        Parakou, Bénin
                    </li>

                    <li class="mb-3">
                        <i class="bi bi-telephone-fill text-info me-2"></i>
                        <a href="tel:+2290150364067"
                           class="text-white-50 text-decoration-none">
                            +229 01 50 36 40 67
                        </a>
                    </li>

                    <li class="mb-3">
                        <i class="bi bi-envelope-fill text-info me-2"></i>
                        <a href="mailto:wesleysenoumatin@.gmail.com"
                           class="text-white-50 text-decoration-none">
                            wesleysenoumatin@.gmail.com
                        </a>
                    </li>

                    <li class="mb-3">
                        <i class="bi bi-github text-info me-2"></i>
                        <a href="https://github.com/WesleyHOUEGBE-maker"
                           target="_blank"
                           class="text-white-50 text-decoration-none">
                            Notre GitHub
                        </a>
                    </li>

                </ul>

            </div>


            <!-- NAVIGATION -->
            <div class="col-lg-4 col-md-12">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-compass text-info"></i>
                    Navigation
                </h5>

                <ul class="list-unstyled">

                    <li class="mb-3">
                        <a href="{{route('home')}}"
                           class="text-white-50 text-decoration-none">
                            <i class="bi bi-chevron-right text-info"></i>
                            Accueil
                        </a>
                    </li>

                    <li class="mb-3">
                        <a href="{{route('bien.index')}}"
                           class="text-white-50 text-decoration-none">
                            <i class="bi bi-chevron-right text-info"></i>
                            Nos biens immobiliers
                        </a>
                    </li>

                    <li class="mb-3">
                        <a href="#"
                           class="text-white-50 text-decoration-none">
                            <i class="bi bi-chevron-right text-info"></i>
                            À propos de nous
                        </a>
                    </li>

                    <li class="mb-3">
                        <a href="#"
                           class="text-white-50 text-decoration-none">
                            <i class="bi bi-chevron-right text-info"></i>
                            Contact
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </div>


    <!-- COPYRIGHT -->
    <div class="border-top border-secondary">

        <div class="container py-3">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <p class="mb-0 text-white-50 small">
                    © {{ date('Y') }} WESLEY IMMO.
                    Tous droits réservés.
                </p>

                <p class="mb-0 text-white-50 small">
                    Réalisé avec <i class="bi bi-heart-fill text-danger"></i>
                    au Bénin.
                </p>

            </div>

        </div>

    </div>

</footer>

    
</body>
</html>