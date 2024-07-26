<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" data-key="t-menu">Menu</li>

                <li>
                    <a href="/">
                        <i data-feather="home"></i>
                        <span data-key="t-dashboard">Dashboard</span>
                    </a>
                </li>

                <li class="menu-title mt-2" data-key="t-element">Elements</li>

                <li>
                    <a href="/modules" class="">
                        <i data-feather="server"></i>
                        <span data-key="t-modules">Modules</span>
                    </a>
                </li>

                <li>
                    <a href="/formations">
                        <i data-feather="monitor"></i>
                        <span data-key="t-formations">Formations</span>
                    </a>
                </li>


                <li>
                    <a href="/cours" class="">
                        <i data-feather="award"></i>
                        <span data-key="t-cours">Cours</span>
                    </a>
                </li>

                 <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="user"></i>
                        <span data-key="t-etudiant">Etudiants</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('etudiants.index') }}" data-key="t-save-note-etudiant">Liste Etudiants</a>
                        </li>
                        <li><a href="{{ Route('etudiant.show', ['etudiant'=>1]) }}" data-key="t-list-note-etudiants">Voir
                                un Etudiant</a>
                        <li><a href="{{ Route('etudiant.notes', ['etudiant'=>1]) }}" data-key="t-list-note-etudiants">Note
                                Etudiant</a>

                        </li>
                    </ul>
                </li>
                <li>
                    <a href="{{ Route('salle.index') }}">
                        <i data-feather="briefcase"></i>
                        <span data-key="t-salle">Salles</span>
                    </a>
                </li>


                <li>
                    <a href="{{ route('personnels.index') }}">
                        <i data-feather="user"></i>
                        <span data-key="t-personnel">Personnels</span>é
                    </a>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="clipboard"></i>
                        <span data-key="t-notes">Notes</span></a>
                        <ul class="sub-menu mm-collapse" aria-expanded="false">
                            <li><a href="{{ route('noteetudiant.index') }}" data-key="t-save-note-etudiant">Enregistrer note étudiants</a></li>
                            <li><a href="{{ route('liste-notes-enseignant') }}" data-key="t-list-note-etudiants">Liste notes enseignants</a></li>
                            <li><a href="{{ route('liste-notes-etudiant')}}" data-key="t-list-note-etudiants">Liste notes </a></li>
                        </ul>
                </li>


                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="user"></i>
                        <span data-key="t-tables">Comptabilité</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('compte.show') }}" data-key="t-save-note-etudiant">Etudiants</a>
                        </li>

                        <li><a href="{{ Route('compte.current') }}" data-key="t-save-note-etudiant">Point Journalier</a>
                        </li>


                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="">
                        <i data-feather="package"></i>
                        <span data-key="t-tables">Ressources</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('ressources.index') }}" data-key="t-formule-note">Ajouer une ressource </a></li>
                        <li><a href="{{ Route('ressource.create') }}" data-key="t-plannification">Ressources journaliers</a>
                         </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="file-text"></i>
                        <span data-key="t-fichiers">Documents</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('fichiers.index') }}" data-key="t-formule-note">Soumettre un fichier  </a></li>
                         </li>
                         <li><a href="{{ Route('epreuves.index') }}" data-key="t-epreuves">Epreuve  </a></li>
                         </li>
                         <li><a href="{{ Route('epreuves.edit') }}" data-key="t-epreuves">Soumettre une epreuve  </a></li>
                         </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="circle"></i>
                        <span data-key="t-icons">Présences</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('presence.index') }}" data-key="t-formule-note">Marquer présence</a></li>
                        <li><a href="{{ Route('voir-list-presence') }}" data-key="t-plannification">Liste présence</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="triangle"></i>
                        <span data-key="t-icons">Certifications</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('certification.index') }}" data-key="t-formule-note">Creer</a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="square"></i>
                        <span data-key="t-emploi-du-temps">Emploi du temps</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('gestion-emploie-du-temps') }}" data-key="t-formule-note">Liste emploi du temps</a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="users"></i>
                        <span data-key="t-utilisateur">Utilisateurs</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="false">
                        <li><a href="{{ Route('user.create') }}" data-key="t-compte-personnel">Compte personnel</a>
                            <li><a href="{{ Route('user.etudiant.create') }}" data-key="t-ajout-etudiant">Compte étudiant</a>
                         </li>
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
                        <li><a href="{{ route('bulletins.index')}}" data-key="t-list-note-etudiants"> Type bulletin </a></li>
                        <li><a href="{{ route('critere-de-validation-formations.index')}}" data-key="t-list-note-etudiants">Critere de validation </a></li>
                        <li><a href="{{ Route('customize.create') }}" data-key="t-customize">Customizer</a>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->
