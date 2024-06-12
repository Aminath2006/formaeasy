 <!-- ========== Left Sidebar Start ========== -->
 <div class="vertical-menu">

     <div data-simplebar class="h-100">

         <!--- Sidemenu -->
         <div id="sidebar-menu">
             <!-- Left Menu Start -->
             <ul class="metismenu list-unstyled" id="side-menu">
                 <li class="menu-title" data-key="t-menu">Menu</li>

                 <li>
                     <a href="index.html">
                         <i data-feather="home"></i>
                         <span data-key="t-dashboard">Dashboard</span>
                     </a>
                 </li>

                 <li class="menu-title mt-2" data-key="t-components">Elements</li>

                 <li>
                     <a href="/modules" class="">
                         <i data-feather="file-text"></i>
                         <span data-key="t-ui-elements">Modules</span>
                     </a>
                 </li>

                 <li>
                     <a href="/formations">
                         <i data-feather="book"></i>
                         <span data-key="t-components">Formations</span>
                     </a>
                 </li>



                 <li>
                     <a href="/cours" class="">
                         <i data-feather="file"></i>
                         <span data-key="t-ui-elements">Cours</span>
                     </a>
                 </li>

                 <li>
                     <a href="{{route('etudiant.index')}}">
                         <i data-feather="users"></i>
                         <span class="badge rounded-pill bg-soft-danger text-danger float-end">7</span>
                         <span data-key="t-forms">Etudiant</span>
                     </a>
                 </li>

{{--                 <li>--}}
{{--                     <a href="{{route('enseignants')}}" class=" ">--}}
{{--                         <i data-feather="user"></i>--}}
{{--                         <span data-key="t-tables">Enseignants</span>--}}
{{--                     </a>--}}
{{--                 </li>--}}

                 <li>
                     <a href="javascript: void(0);" class=" ">
                         <i data-feather="sliders"></i>
                         <span data-key="t-tables">Notes</span>
                     </a>
                 </li>

                 <li>
                     <a href="javascript: void(0);" class="">
                         <i data-feather="pie-chart"></i>
                         <span data-key="t-charts">Comptabilité</span>
                     </a>
                 </li>

                 <li>
                     <a href="javascript: void(0);" class="">
                         <i data-feather="cpu"></i>
                         <span data-key="t-icons">Présences</span>
                     </a>
                 </li>

             </ul>

         </div>
         <!-- Sidebar -->
     </div>
 </div>
 <!-- Left Sidebar End -->
