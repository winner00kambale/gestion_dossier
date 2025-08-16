<nav id="sidebar" class="sidebar-wrapper">

    <!-- Sidebar profile starts -->
    <div class="sidebar-profile">
        <img src="{{ asset('assets/images/login-bg.jpg') }}" class="profile-user mb-3" alt="Admin Dashboard">
        <div class="text-center">
            <h6 class="profile-name m-0 text-nowrap text-truncate">
                Gestion dossiers
            </h6>
        </div>
    </div>
    <!-- Sidebar profile ends -->
    <div class="sidebarMenuScroll">
        <!-- Sidebar menu starts -->
        <ul class="sidebar-menu">
            <li class="active current-page">
                <a href="{{ route('dashBoard.index') }}">
                    <i class="bi bi-pie-chart"></i>
                    <span class="menu-text">Acceuil</span>
                </a>
            </li>
            <li>
                <a href="{{ route('omp.index') }}">
                    <i class="bi bi-person-plus-fill"></i>
                    <span class="menu-text">Officiers</span>
                </a>
            </li>
            <li>
                <a href="{{ route('prevenu.index') }}">
                    <i class="fs-3 bi bi-people-fill"></i>
                    <span class="menu-text">Prevenus</span>
                </a>
            </li>
            <li>
                <a href="{{ route('attribution.index') }}">
                    <i class="fs-3 bi bi-layers"></i>
                    <span class="menu-text">Attribution</span>
                </a>
            </li>
            <li class="treeview">
                <a href="#!">
                    <i class="fs-3 bi bi-stickies"></i>
                    <span class="menu-text">Dossiers</span>
                </a>
                <ul class="treeview-menu">
                    <li>
                        <a href="{{ route('res.index') }}">Registre Entrée Dossier</a>
                    </li>
                    <li>
                        <a href="{{ route('rmps.index') }}">Registre Minist. Publ.</a>
                    </li>
                    <li>
                        <a href="{{ route('ris.index', ['id'=>1]) }}">Registre d’inscription</a>
                    </li>
                    <li>
                        <a href="{{ route('rds.index') }}">Registre de détention</a>
                    </li>
                    <li>
                        <a href="{{ route('ross.index') }}">Registre obj saisis</a>
                    </li>
                </ul>
            </li>
            <li class="treeview">
                <a href="#!">
                    <i class="bi bi-window-sidebar"></i>
                    <span class="menu-text">Classement</span>
                </a>
                <ul class="treeview-menu">
                    <li>
                        <a href="{{ route('niveau.index') }}">Etageres</a>
                    </li>
                    <li>
                        <a href="{{ route('classement.index') }}">Classements</a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="{{ route('rapport.index') }}">
                    <i class="fs-3 bi bi-bookmarks-fill"></i>
                    <span class="menu-text">Rapports</span>
                </a>
            </li>
            <li class="treeview">
                <a href="#!">
                    <i class="bi bi-gear"></i>
                    <span class="menu-text">Paramèttre</span>
                </a>
                <ul class="treeview-menu">
                    <li>
                        <a href="{{ route('user.index') }}">Utilisateurs</a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="{{ route('logout') }}">
                    <i class="fs-3 bi bi-arrow-left-circle"></i>
                    <span class="menu-text">Déconnexion</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
