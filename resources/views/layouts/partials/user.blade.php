<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    {{-- LOGO --}}
    <div class="app-brand demo">
        <a href="{{ route('home') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('assets/img/backgrounds/logo.jpg') }}" width="40" height="40" alt="">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">CDTIC</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    @php
        $profile = auth()->user()->profile;
    @endphp

    <ul class="menu-inner py-1">

        {{-- DASHBOARD --}}
        <li class="menu-item {{ request()->routeIs('internaute.home-user.*') ? 'active' : '' }}">
            <a href="{{ route('internaute.home-user.index') }}" class="menu-link">
                <i class="menu-icon bx bx-home"></i>
                <div>Tableau de bord</div>
            </a>
        </li>

        {{-- PROFIL --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Mon Profil</span>
        </li>

        {{-- IDENTITÉ (toujours actif) --}}
        <li class="menu-item {{ request()->routeIs('internaute.profile.*') ? 'active' : '' }}">
            <a href="{{ route('internaute.profile.index') }}" class="menu-link">
                <i class="menu-icon bx bx-id-card"></i>
                <div>Renseignements personnels</div>

                @if ($profile?->identite_complete)
                    <span class="badge badge-center ms-auto bg-label-success">✔</span>
                @else
                    <span class="badge badge-center ms-auto bg-label-danger">!</span>
                @endif
            </a>
        </li>

        {{-- FAMILLE (dépend de identite_complete) --}}
        <li class="menu-item {{ request()->routeIs('internaute.famille.*') ? 'active' : '' }}">
            <a href="{{ $profile?->identite_complete ? route('internaute.famille.index') : 'javascript:void(0)' }}"
                class="menu-link {{ !$profile?->identite_complete ? 'disabled' : '' }}"
                title="Veuillez compléter les renseignements personnels">

                <i class="menu-icon bx bx-group"></i>
                <div>Informations familiales</div>

                @if ($profile?->famille_complete)
                    <span class="badge badge-center ms-auto bg-label-success">✔</span>
                @else
                    <span class="badge badge-center ms-auto bg-label-danger">!</span>
                @endif
            </a>
        </li>

        {{-- CONTACT (dépend de identite_complete + famille_complete) --}}
        <li class="menu-item {{ request()->routeIs('internaute.contacts.*') ? 'active' : '' }}">
            <a href="{{ $profile?->identite_complete && $profile?->famille_complete
                ? route('internaute.contacts.index')
                : 'javascript:void(0)' }}"
                class="menu-link {{ !($profile?->identite_complete && $profile?->famille_complete) ? 'disabled' : '' }}"
                title="Veuillez compléter l'identité et la famille">

                <i class="menu-icon bx bx-phone"></i>
                <div>Détails de contact</div>

                @if ($profile?->contact_complete)
                    <span class="badge badge-center ms-auto bg-label-success">✔</span>
                @else
                    <span class="badge badge-center ms-auto bg-label-danger">!</span>
                @endif
            </a>
        </li>

        {{-- DOCUMENTS --}}
        <li class="menu-item {{ request()->routeIs('internaute.documents.*') ? 'active' : '' }}">
            <a href="{{ route('internaute.documents.index') }}" class="menu-link">
                <i class="menu-icon bx bx-folder"></i>
                <div>Mes documents</div>
            </a>
        </li>

        {{-- STAGES --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Stages</span>
        </li>

        <li class="menu-item {{ request()->routeIs('internaute.candidature.*') ? 'active' : '' }}">
            <a href="{{ route('internaute.candidature.index') }}" class="menu-link">
                <i class="menu-icon bx bx-task"></i>
                <div>Mes candidatures</div>
            </a>
        </li>

        {{-- SUPPORT --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Support</span>
        </li>

        <li class="menu-item {{ request()->routeIs('internaute.donnee_personnel.*') ? 'active' : '' }}">
            <a href="{{ route('internaute.donnee_personnel.indexProfile') }}" class="menu-link">
                <i class="menu-icon bx bx-help-circle"></i>
                <div>Mes informations </div>
            </a>
        </li>

        {{-- LOGOUT --}}
        <li class="menu-item mt-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="menu-link btn w-100  text-danger">
                    <i class="menu-icon bx bx-log-out"></i>
                    Déconnexion
                </button>
            </form>
        </li>

    </ul>

</aside>
