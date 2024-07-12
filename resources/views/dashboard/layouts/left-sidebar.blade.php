<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" data-key="t-menu">Menu</li>

                <li>
                    <a href="{{ route('dashboard') }}">
                        <i data-feather="home"></i>
                        <span data-key="t-dashboard">Dashboard</span>
                    </a>
                </li>

                <li class="menu-title mt-2" data-key="t-components">Elements</li>

                <li>
                    <a href="/modules" class="">
                        <i data-feather="server"></i>
                        <span data-key="t-ui-elements">Modules</span>
                    </a>
                </li>

                <li>
                    <a href="/formations">
                        <i data-feather="monitor"></i>
                        <span data-key="t-components">Formations</span>
                    </a>
                </li>



                <li>
                    <a href="/cours" class="">
                        <i data-feather="award"></i>
                        <span data-key="t-ui-elements">Cours</span>
                    </a>
                </li>

                <li>
                    <a href="{{ Route('etudiants.index') }}">
                        <i data-feather="user"></i>
                        <span data-key="t-authentication">Etudiants</span>
                    </a>
                </li>

                <li>
                    <a href="{{ Route('salle.index') }}">
                        <i data-feather="briefcase"></i>
                        <span data-key="">Salles</span>
                    </a>
                </li>


                <li>
                    <a href="/enseignants" class=" ">
                        <i data-feather="user"></i>
                        <span data-key="t-tables">Enseignants</span>
                    </a>
                </li>

                <li>
                    <a href="javascript: void(0);">
                        <i data-feather="clipboard"></i>
                        <span data-key="t-tables">Notes</span></a>
                </li>

                <li>
                    <a href="javascript: void(0);" class="">
                        <i data-feather="pie-chart"></i>
                        <span data-key="t-charts">Comptabilité</span>
                    </a>
                </li>

                <li>
                    <a href="{{ Route('ressources.index') }}" class="">
                        <i data-feather="package"></i>
                        <span data-key="t-tables">Ressources</span>
                    </a>
                </li>

                <li>
                    <a href="javascript: void(0);" class="">
                        <i data-feather="circle"></i>
                        <span data-key="t-icons">Présences</span>
                    </a>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="settings"></i>
                        <span data-key="t-parametre">Gestion emploie du temps</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('gestion-emploie-du-temps') }}" data-key="t-formule-note">Liste</a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="settings"></i>
                        <span data-key="t-parametre">Paramètres</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('notes.index') }}" data-key="t-formule-note">Formule Note</a></li>
                        <li><a href="{{ Route('plannification.index') }}" data-key="t-plannification">Plannification</a>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->
