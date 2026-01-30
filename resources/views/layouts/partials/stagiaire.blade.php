<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <div class="app-brand demo">
        <a href="{{ route('stagiaire.stag.home') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('assets/img/backgrounds/logo.jpg') }}" width="50" alt="">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">CDTIC</span>
        </a>

        <a href="javascript:void(0);"
           class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    @php
        $route = request()->route()->getName();
    @endphp

    <ul class="menu-inner py-1">

        <!-- ================= DASHBOARD ================= -->
        <li class="menu-item {{ str_starts_with($route, 'stagiaire.stag.home') ? 'active' : '' }}">
            <a href="{{ route('stagiaire.stag.home') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Tableau de bord</div>
            </a>
        </li>

        <!-- ================= RAPPORT ================= -->
        <li class="menu-item {{ str_starts_with($route, 'stagiaire.stagiaire-user') ? 'active' : '' }}">
            <a href="{{ route('stagiaire.stagiaire-user.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-file"></i>
                <div>Envoyer le rapport</div>
            </a>
        </li>

        <!-- ================= COMPTE ================= -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Compte</span>
        </li>

        <!-- Déconnexion -->
        <li class="menu-item">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu-link btn btn-link p-0 text-start">
                    <i class="menu-icon tf-icons bx bx-log-out text-danger"></i>
                    <div class="text-danger">Déconnexion</div>
                </button>
            </form>
        </li>

    </ul>
</aside>
<!-- / Menu -->
