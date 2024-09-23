<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" data-key="t-menu">Menu</li>
                @canany(['ajouter-presence', 'admin', 'ajouter-plannification', 'ajouter-utilisateur',
                'ajouter-depense',])
                    <li>
                        <a href="
{{--                     @if (Auth::user()->roles()->where('role_id', 4)->exists())--}}
{{--                    {{ route('dashboard.indexEnseignant') }}--}}
{{--                    @else--}}
{{--                    {{ route('dashboard') }}--}}
{{--                    @endif--}}
                    ">
                            <i data-feather="home"></i>
                            <span data-key="t-dashboard">Dashboard</span>
                        </a>
                    </li>
                    <!-- Chronologie -->
                    <li class="menu-title mt-2" data-key="t-element">Chronologie</li>
                @endcanany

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
                                    <a href="{{ Route('liste-etudiant-journalier') }}" data-key="t-save-note-etudiant">Scolarité</a>
                                </li>
                            @endcan
                            @can('point-de-la-journeee-depense')
                                <li>
                                    <a href="{{ Route('get-point-depense-journalier') }}" data-key="t-plannification">
                                        Dépenses
                                    </a>
                                </li>
                            @endcan

                        </ul>
                    </li>
                @endcan
                @can('ajouter-presence')
                    <li>
                        <a href="{{ route('mes.cours') }}" data-key="t-cours">
                            <i data-feather="award"></i> <span data-key="t-mes-cours">Mes cours</span></a>
                    </li>
                @endcan
                @can('etudiant')
                    <li>
                        <a href="{{ route('mes.modules') }}" data-key="t-modules">
                            <i data-feather="server"></i> <span data-key="t-mes-modules">Mes modules</span></a>
                    </li>
                @endcan
                @can('ajouter-formation')
                    <li>
                        <a href="{{ route('formations.index') }}">
                            <i data-feather="monitor"></i>
                            <span data-key="t-formations">Formations</span>
                        </a>
                    </li>
                @endcan
                @can('ajouter-module')
                    <!-- Modules au sein des formations -->
                    <li>
                        <a href="{{ route('modules.index') }}">
                            <i data-feather="server"></i>
                            <span data-key="t-modules">Modules</span>
                        </a>
                    </li>
                @endcan
                <!-- Comptabilité liée aux étudiants et autres -->
                @can('ajouter-cours')
                    <!-- Cours au sein des modules -->
                    <li>

                    </li>
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="award"></i>
                            <span data-key="t-cours">Cours</span>
                        </a>
                        <ul class="sub-menu mm-collapse" aria-expanded="false">
                            <li>
                                <a href="{{ Route('cours.index') }}">
                                    <span data-key="t-cours">Ajouter un cours</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('cours.personnel') }}">
                                    <span data-key="t-associe-cours-personnel">Associer un cours à un personnel </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcan

                @can('gestion-scolarite')
                    <!-- Comptabilité liée aux étudiants et autres -->
                    <li>
                        <a href="#" class="has-arrow">
                            <i data-feather="bar-chart-2"></i>
                            <span data-key="t-tables">Gestion scolarité</span>
                        </a>
                        <ul class="sub-menu mm-collapse" aria-expanded="false">
                            <li><a href="{{ Route('liste-etudiant-scolarite') }}" data-key="t-formule-note">Gestion
                                    scolarité</a>
                            </li>
                            <li><a href="{{ Route('detailpaiement.destroy') }}" data-key="t-epreuves">Annuler
                                    paiement</a>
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
                            <li><a href="{{ Route('ressource.create') }}" data-key="t-epreuves">Ajouter une dépense</a>
                            </li>
                            <li><a href="{{ Route('ressources.index') }}" data-key="t-formule-note">Liste des
                                    dépenses</a>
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
                            @endcan
                            @can('upload-epreuve')
                                <li><a href="{{ Route('epreuves.personnel') }}" data-key="t-epreuves">Soumettre une
                                        Épreuve</a>
                            @endcan
                            @can('create-epreuve')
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
                            <li><a href="{{ Route('etudiants.index') }}" data-key="t-save-note-etudiant">Liste
                                    Étudiants</a>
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
                            @can('voir-list-presence-all')
                                <li><a href="{{ Route('voir-list-presence') }}" data-key="t-list-presence">Liste de
                                        Présence</a></li>
                            @endcan
                            @can('ajouter-presence')
                                <li><a href="{{ Route('presence.index') }}" data-key="t-formule-note">Marquer
                                        Présence</a></li>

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
                @can('note')
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="clipboard"></i>
                            <span data-key="t-notes">Notes</span></a>
                        <ul class="sub-menu mm-collapse" aria-expanded="false">
                            @can('gestion-note-enseignant')
                                <li><a href="{{ route('save-noteetudiant-lmd') }}" data-key="t-save-note-etudiant">Enregistrer
                                        Note
                                        Étudiants</a></li>
                                <li><a href="{{ route('liste-notes-enseignant-lmd') }}"
                                       data-key="t-list-note-etudiants">Liste
                                        Notes
                                        Enseignants</a></li>
                            @endcan
                            @can('gestion-note')
                                <li><a href="{{ route('liste-notes-etudiant-lmd') }}" data-key="t-list-note-etudiants">Liste
                                        Notes</a></li>
                                <li><a href="{{ route('lancer-calcule-moyenne-lmd') }}"
                                       data-key="t-list-note-etudiants">Calcule
                                        des moyennes</a></li>
                            @endcan

                        </ul>
                    </li>
                @endcan


                @can('etudiant')
                    <li><a href="{{ route('afficher-notes-etudiant-lmd-formation-module') }}"
                           data-key="t-list-note-etudiants"> <i data-feather="clipboard"></i> Mes Notes</a></li>
                @endcan
                @can('emarger')
                    <!-- Emargements Des Cours Par Un Proffesseur -->
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="check-square"></i>
                            <span data-key="t-fichiers">Emargement</span>
                        </a>

                        <ul class="sub-menu mm-collapse" aria-expanded="false">
                            @can('liste-emargement')
                                <li><a href="{{ Route('emargements.index') }}" data-key="t-formule-note">Liste
                                        Emargements</a>
                                </li>
                            @endcan
                            @can('mes-emargements')
                                <li><a href="{{ Route('emargements.personnel') }}" data-key="t-formule-note">Mes
                                        Emargements</a>
                                </li>
                            @endcan
                            @can('emargement-du-mois')
                                <li><a href="{{ Route('emargements.nonPayer') }}" data-key="t-formule-note">Emargements
                                        du
                                        mois</a></li>
                            @endcan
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
                            @can('ajouter-paiement')
                            <li><a href="{{ Route('paiements.index') }}" data-key="t-formule-note">Effectuer un
                                    paiement</a>
                            </li>
                            @endcan
                                @can('paiement-en-attente')
                            <li><a href="{{ Route('liste-paiements-en-attente') }}" data-key="t-formule-note">Paiement
                                    en attente</a></li>
                                @endcan
                                @can('liste-paiement')
                                    <li><a href="{{ Route('liste-paiements') }}" data-key="t-formule-note">
                                            Liste des paiements
                                            </a></li>
                                @endcan
                        </ul>
                    </li>
                @endcan

                @can('ajouter-personnel')
                    <li>
                        <a href="{{ route('personnels.index') }}">
                            <i data-feather="user"></i>
                            <span data-key="t-personnel">Personnels</span>
                        </a>
                    </li>
                @endcan

                @can('etudiant')
                <li><a href="{{ route('mes-comptabilite', Auth::user()->etudiant_id) }}"
                        data-key="t-list-note-etudiants"> <i data-feather="package"></i> <span data-key="t-scolarite"> Scolarité </span></a></li>
                @endcan

                @can('emploi-du-temps')
                    <!-- Emploi du temps des cours et formations -->
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="square"></i>
                            <span data-key="t-emploi-du-temps">Emploi du Temps</span>
                        </a>
                        <ul class="sub-menu mm-collapse" aria-expanded="false">
                            @can('liste-emploie-du-temps-all')
                                <li><a href="{{ Route('liste-emploie-du-temps') }}" data-key="t-formule-note">Liste
                                        emploi
                                        du temps</a></li>
                            @endcan
                            @can('ajouter-emploie-du-temps')
                                <li><a href="{{ Route('gestion-emploie-du-temps') }}" data-key="t-formule-note">Ajouter
                                        un
                                        emploi du temps</a></li>
                            @endcan

                            @can('liste-emploie-du-temps-etudiant')
                                <li><a href="{{ Route('voir-emploie-du-temps') }}" data-key="t-voir-emploi-du-temps">Mon
                                        emploi du temps</a></li>
                            @endcan
                            @can('liste-emploie-du-temps-enseignant')
                                <li><a href="{{ Route('voir-emploie-du-temps-enseignant') }}" data-key="t-formule-note">Mon emploi du temps</a></li>
                            @endcan
                        </ul>
                    </li>
                @endcan


                @can('reduction')
                    <li>
                        <a href="{{ route('reductions.index') }}">
                            <i data-feather="monitor"></i>
                            <span data-key="t-formations">Reductions</span>
                        </a>
                    </li>
                @endcan

                @can('utilisateur')
                    <!-- Gestion des utilisateurs -->
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="users"></i>
                            <span data-key="t-utilisateur">Utilisateurs</span>
                        </a>
                        <ul class="sub-menu mm-collapse" aria-expanded="false">
                            @can('ajouter-utilisateur')
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow" data-key="t-compte-personnel">Ajouter
                                        un
                                        utilisateur</a>
                                    <ul class="sub-menu mm-collapse" aria-expanded="true">
                                        @can('ajouter-utilisateur-personnel')
                                            <li><a href="{{ Route('user.create') }}"
                                                   data-key="t-personnel">Personnel</a></li>
                                        @endcan
                                        @can('ajouter-utilisateur-etudiant')
                                            <li><a href="{{ Route('user.etudiant.create') }}" data-key="t-etudiant">Etudiant</a>
                                            </li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @can('liste-utilisateur')
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow" data-key="t-compte-personnel">Liste
                                        des
                                        utilisateurs</a>
                                    <ul class="sub-menu mm-collapse" aria-expanded="true">
                                        @can('liste-utilisateur-personnel')
                                            <li><a href="{{ Route('user.list-personnel') }}" data-key="t-personnel">Personnel</a>
                                            </li>
                                        @endcan
                                        @can('liste-utilisateur-etudiant')
                                            <li><a href="{{ Route('user.list-etudiant') }}" data-key="t-etudiant">Etudiant</a>
                                            </li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcan
                @can('certification')
                    <!-- Certifications pour les étudiants -->
                    <li>
                        <a href="{{ Route('certification.index') }}">
                            <i data-feather="triangle"></i>
                            <span data-key="t-icons">Générer une
                            certification</span>
                        </a>
                    </li>
                @endcan

                @can('ajouter-plannification')
                    <li><a href="{{ Route('plannification.index') }}" data-key="t-plannification">
                            <i data-feather="calendar"></i>
                            <span data-key="t-icons"> Plannification</span></a>
                    </li>
                @endcan

                <!-- Paramètres de l'application -->
                @can('parametres')
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="settings"></i>
                            <span data-key="t-parametre">Paramètres</span>
                        </a>

                        <ul class="sub-menu mm-collapse" aria-expanded="false">
                            @can('ajouter-bulletin')
                                <li><a href="{{ route('bulletins.index') }}" data-key="t-list-note-etudiants">Type
                                        Bulletin</a></li>
                            @endcan

                            @can('formule')
                                <li><a href="{{ Route('notes.index') }}" data-key="t-formule-note">Formule Note</a></li>
                            @endcan


                            @can('critere')
                                <li><a href="{{ route('critere-de-validation-formations.index') }}"
                                       data-key="t-list-note-etudiants">Critère de Validation</a></li>
                            @endcan

                            @can('gestion-role')
                                <li><a href="{{ Route('roles.index') }}" data-key="t-roles">Rôles</a></li>
                            @endcan

                            @can('customizer')
                                <li>
                                    <a href="{{ Route('jours.index') }}" data-key="t-plan">Jours</a>
                                </li>
                                <li>
                                    <a href="{{ Route('customize.create') }}" data-key="t-customize">Customizer</a>
                                </li>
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
