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

                <!-- Chronologie -->
                <li class="menu-title mt-2" data-key="t-element">Chronologie</li>

                    <!-- Comptabilité liée aux étudiants et autres -->
                @can('point-de-la-journee')
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="bar-chart-2"></i>
                            <span data-key="t-tables">Point de la journée</span>
                        </a>
                        <ul class="sub-menu mm-collapse" aria-expanded="false">
                            @can('point-de-la-journee-scolarite')
                                <li>
                                    <a href="{{ Route('liste-etudiant-journalier') }}"
                                       data-key="t-save-note-etudiant">Scolarité</a>
                                </li>
                            @endcan
                            @can('point-de-la-journee-ressource')
                                <li>
                                    <a href="{{ Route('ressource.create') }}" data-key="t-plannification"> Dépenses </a>
                                </li>
                            @endcan

                        </ul>
                    </li>
                @endcan

                @can('ajouter-formation')
                    <li>
                        <a href="{{route('formations.index')}}">
                            <i data-feather="monitor"></i>
                            <span data-key="t-formations">Formations</span>
                        </a>
                    </li>
                @endcan
                @can('ajouter-module')
                    <!-- Modules au sein des formations -->
                    <li>
                        <a href="{{route('modules.index')}}">
                            <i data-feather="server"></i>
                            <span data-key="t-modules">Modules</span>
                        </a>
                    </li>
                @endcan
                <!-- Comptabilité liée aux étudiants et autres -->
                @can('ajouter-cours')
                <!-- Cours au sein des modules -->
                <li>
                    <a href="{{ Route('cours.index') }}">
                        <i data-feather="award"></i>
                        <span data-key="t-cours">Cours</span>
                    </a>
                </li>
                @endcan

                @can('gestion-scolarite')
                    <!-- Comptabilité liée aux étudiants et autres -->
                    <li>
                        <a href="#" class="has-arrow" >
                            <i data-feather="bar-chart-2"></i>
                            <span data-key="t-tables">Gestion scolarité</span>
                        </a>
                        <ul class="sub-menu mm-collapse" aria-expanded="false">
                            <li><a href="{{ Route('liste-etudiant-scolarite') }}" data-key="t-formule-note">Gestion scolarité</a>
                            </li>
                            <li><a href="{{ Route('detailpaiement.destroy') }}" data-key="t-epreuves">Annuler paiement</a>
                        </ul>
                    </li>
                @endcan

                @can('ajouter-depense')
                <!-- Ressources pour les cours et autres -->
                <li>
                    <a href="#" class="has-arrow">
                        <i data-feather="package"></i>
                        <span data-key="t-tables">Dépenses</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('ressource.create') }}" data-key="t-epreuves">Ajouter une dépense</a></li>
                        <li><a href="{{ Route('ressources.index') }}" data-key="t-formule-note">Liste des dépenses</a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('fichier')
                <!-- Documents tels que fichiers et épreuves -->
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="file-text"></i>
                        <span data-key="t-fichiers">Documents</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        @can('upload-fichier')
                        <li><a href="{{ Route('fichiers.index') }}" data-key="t-formule-note">Soumettre un
                                Fichier</a>
                        </li>
                        <li><a href="{{ Route('epreuves.personnel') }}" data-key="t-epreuves">Soumettre une
                                Épreuve</a>
                            @endcan
                            @can('create-fichier')
                        <li><a href="{{ Route('epreuves.index') }}" data-key="t-epreuves">Épreuve</a></li>
                        @endcan

                    </ul>
                </li>
                @endcan
                @can('ajouter-ue')
                <li>
                    <a href="{{ route('ue.index') }}">
                        <i data-feather="award"></i>
                        <span data-key="t-ue">Unité d'Enseignement</span>
                    </a>
                </li>
                @endcan
                @can('ajouter-etudiant')
                <!-- Etudiants inscrits dans les formations -->
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="user"></i>
                        <span data-key="t-etudiant">Étudiants</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('etudiants.create') }}" data-key="t-save-note-etudiant">Ajouter
                                Étudiants</a>
                        </li>
                        <li><a href="{{ Route('etudiants.index') }}" data-key="t-save-note-etudiant">Liste Étudiants</a>
                        </li>

                    </ul>
                </li>
                @endcan
                @can('voir-presence')
                <!-- Présences des étudiants -->
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="circle"></i>
                        <span data-key="t-icons">Présences</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        @can('admin')
                        <li><a href="{{ Route('voir-list-presence') }}" data-key="t-list-presence">Liste
                                Présence</a></li>
                        @endcan
                        @can('ajouter-presence')
                        <li><a href="{{ Route('presence.index') }}" data-key="t-formule-note">Marquer Présence</a></li>

                        <li><a href="{{ Route('voir-list-presence-personnel') }}"
                                data-key="t-list-presence-personnel">Liste de présence</a></li>
                        @endcan
                    </ul>
                </li>
                @endcan
                @can('ajouter-salle')
                <!-- Salles de classe ou de formation -->
                <li>
                    <a href="{{ Route('salle.index') }}">
                        <i data-feather="briefcase"></i>
                        <span data-key="t-salle">Salles</span>
                    </a>
                </li>
                @endcan

                <!-- Notes des étudiants -->
                {{-- <li> --}}
                    {{-- <a href="javascript: void(0);" class="has-arrow"> --}}
                        {{-- <i data-feather="clipboard"></i> --}}
                        {{-- <span data-key="t-notes">Notes</span></a> --}}
                    {{-- <ul class="sub-menu mm-collapse" aria-expanded="false"> --}}
                        {{-- <li><a href="{{ route('noteetudiant.index') }}" data-key="t-save-note-etudiant">Enregistrer
                                Note --}}
                                {{-- Étudiants</a></li> --}}
                        {{-- <li><a href="{{ route('liste-notes-enseignant') }}" data-key="t-list-note-etudiants">Liste
                                Notes --}}
                                {{-- Enseignants</a></li> --}}
                        {{-- <li><a href="{{ route('liste-notes-etudiant') }}" data-key="t-list-note-etudiants">Liste
                                --}}
                                {{-- Notes</a></li> --}}

                        {{-- </ul> --}}
                    {{-- </li> --}}



                <!-- Notes des étudiants -->
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="clipboard"></i>
                        <span data-key="t-notes">Notes</span></a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        @can('ajouter-note')

                            <li><a href="{{ route('save-noteetudiant-lmd') }}" data-key="t-save-note-etudiant">Enregistrer
                                    Note
                                    Étudiants</a></li>
                            <li><a href="{{ route('liste-notes-enseignant-lmd') }}" data-key="t-list-note-etudiants">Liste
                                    Notes
                                    Enseignants</a></li>
                            <li><a href="{{ route('liste-notes-etudiant-lmd') }}" data-key="t-list-note-etudiants">Liste
                                    Notes</a></li>
                        <li><a href="{{ route('lancer-calcule-moyenne-lmd') }}" data-key="t-list-note-etudiants">Calcule
                                des moyennes</a></li>
                        @endcan
                    </ul>
                </li>

                @can('etudiant')
                    <li><a href="{{ route('afficher-notes-etudiant-lmd-formation-module') }}"
                           data-key="t-list-note-etudiants">  <i data-feather="clipboard"></i> Mes Notes</a></li>
                @endcan

                {{-- @can('comptabiliter')--}}
                {{--
                <!-- Comptabilité liée aux étudiants et autres -->--}}
                {{-- --}}{{-- <li>--}}
                    {{-- <a href="javascript: void(0);" class="has-arrow">--}}
                        {{-- <i data-feather="bar-chart-2"></i>--}}
                        {{-- <span data-key="t-tables">Comptabilité</span>--}}
                        {{-- </a>--}}
                    {{-- <ul class="sub-menu mm-collapse" aria-expanded="false">--}}
                        {{-- <a href="javascript: void(0);" class="has-arrow">--}}
                            {{-- <span data-key="t-tables">Etudiants</span>--}}
                            {{-- </a>--}}
                        {{-- <ul class="sub-menu mm-collapse" aria-expanded="false">--}}
                            {{-- <li><a href="{{ Route('compte.show') }}" data-key="t-save-note-etudiant">Générale--}}
                                    {{-- étudiants</a></li>--}}
                            {{-- <li><a href="{{ Route('compte.current') }}" data-key="t-save-note-etudiant">Journalier
                                </a>--}}
                                {{-- </li>--}}
                            {{-- </ul>--}}
                        {{-- </ul>--}}
                    {{-- </li> --}}
                {{-- <li class="mm-active">--}}
                    {{-- <a href="javascript: void(0);" class="has-arrow" aria-expanded="true">--}}
                        {{-- <i data-feather="bar-chart-2"></i>--}}
                        {{-- <span data-key="t-tables">Comptabilité</span>--}}
                        {{-- </a>--}}
                    {{-- <ul class="sub-menu mm-collapse mm-show" aria-expanded="true" style="">--}}
                        {{-- <li class="">--}}
                            {{-- <a href="javascript: void(0);" class="has-arrow" data-key="t-etudiants" --}} {{--
                                aria-expanded="false">Etudiants</a>--}}
                            {{-- <ul class="sub-menu mm-collapse" aria-expanded="true" style="height: 0px;">--}}
                                {{-- <li><a href="{{ Route('compte.show') }}"
                                        data-key="t-save-note-etudiant">Générale</a></li>--}}
                                {{-- <li><a href="{{ Route('compte.current') }}"
                                        data-key="t-save-note-etudiant">Journalier</a>--}}
                                    {{-- </li>--}}
                                {{-- </ul>--}}
                            {{-- </li>--}}
                        {{-- </ul>--}}
                    {{-- </li>--}}
                {{-- @endcan--}}
                {{-- @can('ajouter-ressource')--}}
                {{--
                <!-- Ressources pour les cours et autres -->--}}
                {{-- <li>--}}
                    {{-- <a href="javascript: void(0);" class="has-arrow">--}}
                        {{-- <i data-feather="package"></i>--}}
                        {{-- <span data-key="t-tables">Ressources</span>--}}
                        {{-- </a>--}}
                    {{-- <ul class="sub-menu mm-collapse" aria-expanded="false">--}}
                        {{-- <li><a href="{{ Route('ressources.index') }}" data-key="t-formule-note">Ajouter une--}}
                                {{-- Ressource</a></li>--}}
                        {{-- <li><a href="{{ Route('ressource.create') }}" data-key="t-plannification">Ressources--}}
                                {{-- Journalières</a></li>--}}
                        {{-- </ul>--}}
                    {{-- </li>--}}
                {{-- @endcan--}}

                @can('emarger')
                <!-- Emargements Des Cours Par Un Proffesseur -->
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="check-square"></i>
                        <span data-key="t-fichiers">Emargement</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('emargements.index') }}" data-key="t-formule-note">Liste
                                Emargements</a>
                        </li>
                        <li><a href="{{ Route('emargements.personnel') }}" data-key="t-formule-note">Mes Emargements</a>
                        </li>
                        <li><a href="{{ Route('emargements.nonPayer') }}" data-key="t-formule-note">Emargements du
                                mois</a></li>
                    </ul>
                </li>
                @endcan

                @can('paiement')
                <!-- Paiements -->
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="dollar-sign"></i>
                        <span data-key="t-icons">Paiements</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('paiements.index') }}" data-key="t-formule-note">Effectuer Un
                                Paiement</a>
                        </li>
                        <li><a href="{{ Route('paiements.comfirmePaiements') }}" data-key="t-formule-note">Paiement
                                En Attente</a></li>
                    </ul>
                </li>
                @endcan

                @can('ajouter-personnel')
                <li>
                    <a href="{{ route('personnels.index') }}">
                        <i data-feather="user"></i>
                        <span data-key="t-personnel">Personnels</span>
                    </a>
                    {{-- <ul class="sub-menu mm-collapse" aria-expanded="false">--}}
                        {{-- <li><a href="{{ Route('certification.index') }}" data-key="t-formule-note">Créer</a></li>
                        --}}
                        {{-- </ul>--}}
                </li>
                @endcan

                @can('voir-emploie-du-temps')
                <!-- Emploi du temps des cours et formations -->
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="square"></i>
                        <span data-key="t-emploi-du-temps">Emploi du Temps</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        @can('modifier-emploie-du-temps')
                        <li><a href="{{ Route('liste-emploie-du-temps') }}" data-key="t-formule-note">Liste emploi
                                du temps</a></li>
                        <li><a href="{{ Route('gestion-emploie-du-temps') }}" data-key="t-formule-note">Ajouter un
                                emploi du temps</a></li>
                        @endcan

                        <li><a href="{{ Route('voir-emploie-du-temps') }}" data-key="t-voir-emploi-du-temps">Voir
                                emploi du temps</a></li>
                        @can('ajouter-note')
                        <li><a href="{{ Route('voir-emploie-du-temps-enseignant') }}" data-key="t-formule-note">Liste
                                emploi du temps enseigant</a></li>
                        @endcan
                    </ul>
                </li>
                @endcan

                @can('reduction')
                <li>
                    <a href="{{route('reductions.index')}}">
                        <i data-feather="monitor"></i>
                        <span data-key="t-formations">Reductions</span>
                    </a>
                </li>
                @endcan

                @can('ajouter-utilisateur')
                <!-- Gestion des utilisateurs -->
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="users"></i>
                        <span data-key="t-utilisateur">Utilisateurs</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li>
                            <a href="javascript: void(0);" class="has-arrow" data-key="t-compte-personnel">Ajouter un
                                utilisateur</a>
                            <ul class="sub-menu mm-collapse" aria-expanded="true">
                                <li><a href="{{ Route('user.create') }}" data-key="t-personnel">Personnel</a></li>
                                <li><a href="{{ Route('user.etudiant.create') }}" data-key="t-etudiant">Etudiant</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="javascript: void(0);" class="has-arrow" data-key="t-compte-personnel">Liste des
                                utilisateurs</a>
                            <ul class="sub-menu mm-collapse" aria-expanded="true">
                                <li><a href="{{ Route('user.list-personnel') }}" data-key="t-personnel">Personnel</a>
                                </li>
                                <li><a href="{{ Route('user.list-etudiant') }}" data-key="t-etudiant">Etudiant</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('certification')
                <!-- Certifications pour les étudiants -->
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="triangle"></i>
                        <span data-key="t-icons">Certifications</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('certification.index') }}" data-key="t-formule-note">Ajouter une
                                certification</a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can('ajouter-plannification')
                <li><a href="{{ Route('plannification.index') }}" data-key="t-plannification">Plannification</a>
                </li>

                @endcan
                <!-- Paramètres de l'application -->
                @can('admin')
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="settings"></i>
                        <span data-key="t-parametre">Paramètres</span>
                    </a>

                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        @can('ajouter-bulletin')
                        <li><a href="{{ route('bulletins.index') }}" data-key="t-list-note-etudiants">Type
                                Bulletin</a></li>
                        <li><a href="{{ Route('notes.index') }}" data-key="t-formule-note">Formule Note</a></li>
                        @endcan


                        @can('critere')
                        <li><a href="{{ route('critere-de-validation-formations.index') }}"
                                data-key="t-list-note-etudiants">Critère de Validation</a></li>
                        @endcan

                        @can('customizer')
                        <li><a href="{{ Route('jours.index') }}" data-key="t-plannification">Jours</a>
                        </li>
                        <li><a href="{{ Route('roles.index') }}" data-key="t-roles">Rôles</a></li>

                        <li><a href="{{ Route('customize.create') }}" data-key="t-customize">Customizer</a></li>

                        @endcan
                    </ul>
                </li>

                @endcan

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->
