<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    {{-- LOGO --}}
    <div class="app-brand demo">
        <a href="{{ route('admin.home.index') }}" class="app-brand-link">
            <span class="app-brand-logo">
                <img src="{{ asset('assets/img/backgrounds/logo.jpg') }}" width="40" alt="Logo">
            </span>
            <span class="app-brand-text fw-bold ms-2">CDTIC</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle ms-auto d-xl-none">
            <i class="bx bx-chevron-left"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        {{-- DASHBOARD --}}
        <li class="menu-item {{ request()->routeIs('admin.home.*') ? 'active' : '' }}">
            <a href="{{ route('admin.home.index') }}" class="menu-link">
                <i class="menu-icon bx bx-home"></i>
                <div>Tableau de bord</div>
            </a>
        </li>

        {{-- OFFRES --}}
        <li class="menu-header text-uppercase">
            <span class="menu-header-text">Offres de stage</span>
        </li>

        <li
            class="menu-item {{ request()->routeIs('admin.niveau.*', 'admin.domaine.*', 'admin.type.*', 'admin.offre.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bx bx-briefcase"></i>
                <div>Gestion des offres</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ request()->routeIs('admin.niveau.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.niveau.index') }}" class="menu-link">
                        <div>Niveaux d’étude</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('admin.domaine.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.domaine.index') }}" class="menu-link">
                        <div>Domaines</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('admin.type.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.type.index') }}" class="menu-link">
                        <div>Types d’offres</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('admin.offre.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.offre.index') }}" class="menu-link">
                        <div>Offres publiées</div>
                    </a>
                </li>
            </ul>
        </li>

        {{-- UTILISATEURS --}}
        <li class="menu-header text-uppercase">
            <span class="menu-header-text">Utilisateurs & rôles</span>
        </li>

        <li
            class="menu-item {{ request()->routeIs('admin.user.*', 'admin.role.*', 'admin.permission.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bx bx-user-circle"></i>
                <div>Gestion utilisateurs</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.user.index') }}" class="menu-link">
                        <div>Utilisateurs</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.role.index') }}" class="menu-link">
                        <div>Rôles</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('admin.permission.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.permission.index') }}" class="menu-link">
                        <div>Permissions</div>
                    </a>
                </li>

            </ul>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.encadreur.*') ? 'active' : '' }}">
            <a href="{{ route('admin.encadreur.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-crown"></i>
                <div data-i18n="Boxicons">Gestion des encadreurs</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.candidature.*') ? 'active' : '' }}">
            <a href="{{ route('admin.candidature.index') }}" class="menu-link">
                <i class="menu-icon bx bx-task"></i>
                <div>Mes candidatures</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase"><span class="menu-header-text">Stage et Stagiaire</span></li>

        <!-- Gestion de stage -->
        <li class="menu-item {{ request()->routeIs('admin.stage.*', 'admin.stagiaire.*') ? 'active open' : '' }}">
            <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-box"></i>
                <div data-i18n="User interface">Stage et stagiaire</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('admin.stage.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.stage.index') }}" class="menu-link">
                        <div data-i18n="Accordion">Gestion des stages</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.stagiaire.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.stagiaire.index') }}" class="menu-link">
                        <div data-i18n="Alerts">Gestion des stagiaires</div>
                    </a>
                </li>
            </ul>
        </li>





        {{-- PROFIL --}}
        <li class="menu-item {{ request()->routeIs('admin.donnee_personnel.update.*') ? 'active' : '' }}">
            <a href="{{ route('admin.donnee_personnel') }}" class="menu-link">
                <i class="menu-icon bx bx-id-card"></i>
                <div>Mon profil</div>
            </a>
        </li>

    </ul>
</aside>
<!-- / Menu -->
