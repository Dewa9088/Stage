<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>CDTIC-STAGE</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('docs/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('docs/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/backgrounds/logo.jpg') }}" />
    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('docs/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('docs/css/style.css') }}" rel="stylesheet">
</head>

<body>

    <!-- Topbar Start -->
    <div class="container-fluid topbar-top bg-primary">
        <div class="container">
            <div class="d-flex justify-content-between topbar py-2">
                <div class="d-flex align-items-center flex-shrink-0 topbar-info">
                    <a href="#" class="me-4 text-secondary"><i
                            class="fas fa-map-marker-alt me-2 text-dark"></i>Siège social: Université de Ngaoundéré</a>
                    <a href="#" class="me-4 text-secondary"><i class="fas fa-phone-alt me-2 text-dark"></i>+237
                        222 25 42 50 </a>
                    <a href="#" class="text-secondary"><i
                            class="fas fa-envelope me-2 text-dark"></i>cdtic@gmail.com</a>
                </div>
                <div class="text-end pe-4 me-4 border-end border-dark search-btn">
                    <div class="search-form">
                        <form method="post" action="index.html">
                            <div class="form-group">
                                <div class="d-flex">
                                    <input type="search" class="form-control border-0 rounded-pill" name="search-input"
                                        value="" placeholder="Search Here" required="" />
                                    <button type="submit" value="Search Now!" class="btn"><i
                                            class="fa fa-search text-dark"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-center topbar-icon">
                    <a href="#" class="me-4"><i class="fab fa-facebook-f text-dark"></i></a>
                    <a href="#" class="me-4"><i class="fab fa-twitter text-dark"></i></a>
                    <a href="#" class="me-4"><i class="fab fa-instagram text-dark"></i></a>
                    <a href="#" class=""><i class="fab fa-linkedin-in text-dark"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid bg-dark">
        <div class="container">
            <nav class="navbar navbar-dark navbar-expand-lg py-lg-0">
                <a href="{{ route('home') }}" class="navbar-brand">
                    <h1 class="text-primary mb-0 display-5">CDTIC <span class="text-white">STAGE </span><img
                            src="{{ asset('assets/img/backgrounds/logo.jpg') }}" class="rounded-circle" width="50"
                            alt=""></h1>
                </a>
                <button class="navbar-toggler bg-primary" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-dark"></span>
                </button>
                <div class="collapse navbar-collapse me-n3" id="navbarCollapse">
                    <div class="navbar-nav ms-auto">
                        <a href="{{ route('home') }}" class="nav-item nav-link ">Accueil</a>
                        <a href="#offre" class="nav-item nav-link">A propos du CDTIC</a>
                        <a href="#service" class="nav-item nav-link">Services</a>
                        <a href="{{ route('offres.list') }}" class="nav-item nav-link">Offres de stage</a>
                        <a href="{{ route('contact') }}" class="nav-item nav-link">Contact</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5">
        <div class="container text-center py-5">
            <h3 class="display-2 text-white mb-4 animated slideInDown">Bienvenue sur la plateforme de stage CDTIC</h3>
            <hp class="text-white fs-6 text-center fw-bold animated ">Découvre des nouvelles opportunités de stage!</hp>

            @guest
                <div class="card-footer">
                    <a href="{{ route('register') }}" class="btn btn-primary">Creer un compte</a>
                </div>
            @endguest
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Services Start -->
    <div id="service" class="container-fluid services mb-5">
        <div class="container text-center py-5">
            <div class="text-center mb-5 wow fadeInUp" data-wow-delay=".3s">
                <h5 class="mb-2 px-3 py-1 text-dark rounded-pill d-inline-block border border-primary"> Services</h5>
                <h6 class="display-6">Les différents services offerts par CDTIC</h6>
            </div>
            <div class="row g-5">
                <div class="col-xxl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay=".3s">
                    <div class="bg-light rounded p-5 services-item">
                        <div class="d-flex" style="align-items: center; justify-content: center;">
                            <div class="mb-4 rounded-circle">
                                <img src="{{ asset('docs/img/webcode.png') }}" class=" " width="100"
                                    alt="">
                            </div>
                        </div>
                        <h4>Développement Web</h4>
                        <p class="fs-6 text-center fw-bold">Le service de développement web du CDTIC est dédié à la
                            création de sites web et
                            d'applications mobiles.</p>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay=".5s">
                    <div class="bg-light rounded p-5 services-item">
                        <div class="d-flex" style="align-items: center; justify-content: center;">
                            <div class="mb-4 rounded-circle ">
                                <img src="{{ asset('docs/img/log.png') }}" class=" text-primary" width="100"
                                    alt="">
                            </div>
                        </div>
                        <h4 class="text-center">Maintenance</h4>
                        <p class="text-center fs-7 fw-bold">Le service de maintenance du CDTIC offre des services de
                            dépannage, de réparation et de
                            maintenance pour les équipements informatiques et les réseaux.</p>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay=".7s">
                    <div class="bg-light rounded p-5 services-item">
                        <div class="d-flex" style="align-items: center; justify-content: center;">
                            <div class="mb-4 rounded-circle ">
                                <img src="{{ asset('docs/img/logort.png') }}" class=" text-primary" width="100"
                                    alt="">
                            </div>
                        </div>
                        <h4 class="text-center">Réseau</h4>
                        <p class="text-center fs-7 fw-bold">Le service de réseau du CDTIC est spécialisé dans la
                            conception, la mise en place et la
                            maintenance de réseaux informatiques pour les entreprises et les organisations.</p>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay=".9s">
                    <div class="bg-light rounded p-5 services-item">
                        <div class="d-flex" style="align-items: center; justify-content: center;">
                            <div class="mb-4 rounded-circle ">
                                <img src="{{ asset('docs/img/logorsi.png') }}" class=" text-primary" width="100"
                                    alt="">
                            </div>
                        </div>
                        <h4 class="text-center">Sécurité Informatique</h4>
                        <p class="text-center fs-5">Le service de réseau du CDTIC est spécialisé dans la conception, la
                            mise en place et la
                            maintenance de réseaux informatiques.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->

    <!-- About Start -->
    <div id="offre" class="container-fluid py-5">
        <div class="container py-5">
            <div class="text-center mb-5 wow fadeInUp" data-wow-delay=".3s">
                <h5 class="mb-2 px-3 py-1 text-dark rounded-pill d-inline-block border border-primary"> Offres</h5>
                <h6 class="display-6">A propos des offres de stage</h6>
            </div>
            <div class="row g-5">
                <div class="col-lg-7 col-md-12 wow fadeInUp" data-wow-delay=".3s">
                    <div class="about-img">
                        <div class="rotate-left bg-dark"></div>
                        <div class="rotate-right bg-dark"></div>
                        <img src="{{ asset('assets/img/backgrounds/tof_cdtic.jpeg') }}" class="img-fluid h-100 w-100"
                            alt="img">
                        <div class="bg-white experiences ">
                            <h6 class="display-6">Cdtic</h6>
                            <h6 class="fw-bold">Université de Ngaoundéré</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-12 wow fadeInUp" data-wow-delay=".6s">
                    <div class="about-item overflow-hidden">
                        <div class="card mt-2 p-3">
                            <p class="fs-5 bx-world" style="text-align: justify;">
                                Le CDTIC, ou Centre de Développement des Technologies de l'Information et de la
                                Communication, est
                                une organisation dédiée à la recherche et au développement de technologies innovantes
                                dans le
                                domaine de l'informatique et des communications. Grâce à des équipes d'experts en
                                informatique,
                                en électronique et en télécommunications, le CDTIC travaille sur des projets visant à
                                améliorer
                                les technologies existantes et à en créer de nouvelles.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="card mt-2 gap-2 p-2">
                    <p class="fs-5" style="text-align: justify;">
                        Le Centre de Développement des Technologies de l'Information et de la Communication est un lieu
                        d'échange et de collaboration pour les chercheurs, les ingénieurs et les entreprises du secteur
                        de l'informatique et des communications. Il offre des services de conseil et d'assistance
                        technique pour aider les établissements de l'Université de Ngaoundéré.

                        Le CDTIC est également un centre de formation pour les professionnels de l'informatique et des
                        communications. Il propose des programmes de formation professionnelle et de certification
                        pour aider les personnes à se perfectionner dans leur domaine et à améliorer leurs compétences.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Call To Action Start -->
    <div class="container-fluid py-5 call-to-action wow fadeInUp" data-wow-delay=".3s" style="margin: 6rem 0;">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <img src="{{ asset('assets/img/backgrounds/logo.jpg') }}"
                        class="img-fluid w-100 rounded-circle p-2" alt="">
                </div>
                <div class="col-lg-6 my-auto">
                    <div class="text-start mt-2">
                        <h4 class="pb-2 text-white">Cliquez sur le bouton Souscrire pour vous abonner et recevoir les
                            notifications des dernières opportunités</h4>
                    </div>
                    <form method="post" action="index.html">
                        <div class="form-group">
                            <div class="d-flex call-btn">
                                <input type="search"
                                    class="form-control py-3 px-4 w-100 border-0 rounded-0 rounded-end rounded-pill"
                                    name="search-input" value="" placeholder="Entrez votre adresse email"
                                    required="Please enter a valid email" />
                                <button type="email" value="Search Now!"
                                    class="btn btn-primary border-0 rounded-pill rounded rounded-start px-5">Souscrire</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Call To Action End -->

    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="text-center mb-5 wow fadeInUp" data-wow-delay=".3s">
                <h5 class="mb-2 px-3 py-1 text-dark rounded-pill d-inline-block border border-primary">Personnels</h5>
                <h1 class="display-5 w-50 mx-auto">Les membres du CDTIC</h1>
            </div>
            <div class="row g-5">
                <div class="col-xxl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay=".3s">
                    <div class="rounded team-item">
                        <img src="{{ asset('assets/img/backgrounds/dayant.jpg') }}"
                            class="img-fluid w-100 rounded-top border border-bottom-0" alt="">
                        <div class="team-content bg-primary text-dark text-center py-3">
                            <span class="fs-4 fw-bold">DAYANG Paul</span>
                            <p class="text-muted mb-0">Chef de centre CDTIC</p>
                        </div>
                        <div class="team-icon d-flex flex-column ">
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-facebook-f"></i></a>
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-instagram"></i></a>
                            <a href="#" class="btn btn-primary border-0"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay=".5s">
                    <div class="rounded team-item">
                        <img src="{{ asset('assets/img/backgrounds/mr Hasana.png') }}"
                            class="img-fluid w-100 rounded-top border border-bottom-0" alt="">
                        <div class="team-content bg-primary text-dark text-center py-3">
                            <span class="fs-4 fw-bold">Hassana Daouda </span>
                            <p class="text-muted mb-0">Designation</p>
                        </div>
                        <div class="team-icon d-flex flex-column ">
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-facebook-f"></i></a>
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-instagram"></i></a>
                            <a href="#" class="btn btn-primary border-0"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay=".7s">
                    <div class="rounded team-item">
                        <img src="{{ asset('assets/img/backgrounds/yanick.png') }}"
                            class="img-fluid w-100 rounded-top border border-bottom-0" alt="">
                        <div class="team-content bg-primary text-dark text-center py-3">
                            <span class="fs-4 fw-bold">Sokdou Yanick</span>
                            <p class="text-muted mb-0">Designation</p>
                        </div>
                        <div class="team-icon d-flex flex-column ">
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-facebook-f"></i></a>
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-instagram"></i></a>
                            <a href="#" class="btn btn-primary border-0"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-6 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay=".9s">
                    <div class="rounded team-item">
                        <img src="{{ asset('assets/img/backgrounds/tof.jpg') }}"
                            class="img-fluid w-100 rounded-top border border-bottom-0" alt="">
                        <div class="team-content bg-primary text-dark text-center py-3">
                            <span class="fs-4 fw-bold">Full Name</span>
                            <p class="text-muted mb-0">Designation</p>
                        </div>
                        <div class="team-icon d-flex flex-column ">
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-facebook-f"></i></a>
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-primary border-0 mb-2"><i
                                    class="fab fa-instagram"></i></a>
                            <a href="#" class="btn btn-primary border-0"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->



    <!-- Footer Start -->
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay=".3s">
        <div class="container py-5">
            <div class="row g-4 footer-inner">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-primary fw-bold mb-4">CDTIC Stage .</h4>
                        <p>Nostrud exertation ullamco labor nisi aliquip ex ea commodo consequat duis aute irure dolor
                            in reprehenderit in voluptate velit esse cillum dolore.</p>
                        <p class="mb-0 mt-4"><a class="" href="#">CDTIC </a> &copy; 2024 tous droits
                            réservés.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-primary fw-bold mb-4">Nos menus</h4>
                        <div class="d-flex flex-column align-items-start">
                            <a class="btn btn-link ps-0" href=""><i class="fa fa-check me-2"></i>Accueil</a>
                            <a class="btn btn-link ps-0" href=""><i class="fa fa-check me-2"></i>A propos du
                                CDTIC </a>
                            <a class="btn btn-link ps-0" href=""><i class="fa fa-check me-2"></i> Services</a>
                            <a class="btn btn-link ps-0" href=""><i class="fa fa-check me-2"></i>Offres de
                                stage</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-primary fw-bold mb-4">Services du CDTIC</h4>
                        <div class="d-flex flex-column align-items-start">
                            <a class="btn btn-link ps-0" href=""><i
                                    class="fa fa-check me-2"></i>Développement</a>
                            <a class="btn btn-link ps-0" href=""><i
                                    class="fa fa-check me-2"></i>Maintenance</a>
                            <a class="btn btn-link ps-0" href=""><i class="fa fa-check me-2"></i>Réseau et
                                télécoms</a>
                            <a class="btn btn-link ps-0" href=""><i class="fa fa-check me-2"></i>Réseau et
                                sécurité informatique</a>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-primary fw-bold mb-4">Contact et Adresse</h4>
                        <a href="" class="btn btn-link w-100 text-start ps-0 pb-3 border-bottom rounded-0"><i
                                class="fa fa-map-marker-alt me-3"></i>Siège social: Université de Ngaoundéré</a>
                        <a href="" class="btn btn-link w-100 text-start ps-0 py-3 border-bottom rounded-0"><i
                                class="fa fa-phone-alt me-3"></i>+237 222 25 42 50</a>
                        <a href="" class="btn btn-link w-100 text-start ps-0 py-3 border-bottom rounded-0"><i
                                class="fa fa-envelope me-3"></i>cdtic@gmail.com</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->



    <!-- Copyright Start -->
    <div class="container-fluid copyright bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                    <a href="#" class="text-primary mb-0 display-6">CDTIC <span class="text-white">STAGE
                        </span>
                        <img src="{{ asset('assets/img/backgrounds/logo.jpg') }}" class="rounded-circle"
                            width="40" height="40" alt=""></a>
                </div>
                <div class="col-md-4 copyright-btn text-center text-md-start mb-3 mb-md-0 shrink-0">
                    <a class="btn btn-primary rounded-circle me-3 copyright-icon" href=""><i
                            class="fab fa-twitter"></i></a>
                    <a class="btn btn-primary rounded-circle me-3 copyright-icon" href=""><i
                            class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-primary rounded-circle me-3 copyright-icon" href=""><i
                            class="fab fa-youtube"></i></a>
                    <a class="btn btn-primary rounded-circle me-3 copyright-icon" href=""><i
                            class="fab fa-linkedin-in"></i></a>
                </div>
                <div class="col-md-4 my-auto text-center text-md-end text-white">
                    <a class="border-bottom" href="#">Conditions d'utilisation</a><br> <a class="border-bottom"
                        href="#">Politique de confidentialité</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary rounded-circle border-3 back-to-top"><i class="fa fa-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('docs/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('docs/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('docs/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('docs/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('docs/js/main.js') }}"></script>
</body>

</html>
