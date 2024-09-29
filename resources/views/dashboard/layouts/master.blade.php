@php
use App\Models\Customize;
$appName = Customize::all()->last()->appName;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <base href="{{ asset('dashboard') . '/' }}">
    <meta charset="utf-8" />
    <title>Dashboard | {{ $appName }} | @yield('title') </title>
    {{--    @notifyCss --}}
    <link rel="stylesheet" type="text/css" href="css/notify.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- Bootstart icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- App favicon -->
    <link rel="shortcut icon" id="favicon" href="">
    <!-- Inclure les fichiers CSS pour intl-tel-input -->
    {{-- <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.min.css">

    <!-- Inclure les fichiers JavaScript pour intl-tel-input -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
    <!-- Inclure le fichier JavaScript pour la validation des numéros -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script> --}}

    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css" /> --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <link href="libs/dropzone/min/dropzone.min.css" rel="stylesheet" type="text/css" />

    <!-- plugin css -->
    <link href="libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />
    <!-- DataTables -->
    <link href="libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />

    <!-- preloader css -->
    <link rel="stylesheet" href="css/preloader.min.css" type="text/css" />
    <!-- DataTables -->
    <link href="libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />

    <!-- Bootstrap Css -->
    <link href="css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    <link href="css/style.css" id="app-style" rel="stylesheet" type="text/css" />
    <!-- twitter-bootstrap-wizard css -->
    <link rel="stylesheet" href="libs/twitter-bootstrap-wizard/prettify.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.6.1/toastify.css"
        integrity="sha512-VSD3lcSci0foeRFRHWdYX4FaLvec89irh5+QAGc00j5AOdow2r5MFPhoPEYBUQdyarXwbzyJEO7Iko7+PnPuBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="select/virtual-select.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    @yield('style')

</head>

<style>
    .loader-container {
        display: flex;
        justify-content: center;
        align-items: center;
        /* Ajustez la hauteur selon vos besoins */
    }

    .notify {
        z-index: 9999;
    }

    .loader {
        border: 4px solid #ffff;
        /* Couleur et épaisseur de la bordure */
        border-radius: 50%;
        /* Forme du cercle */
        border-top: 4px solid #3498db;
        /* Couleur de la bordure supérieure (animation) */
        width: 40px;
        /* Diamètre du cercle */
        height: 40px;
        /* Diamètre du cercle */
        animation: spin 1s linear infinite;
        /* Animation de rotation */
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
            /* Début de la rotation */
        }

        100% {
            transform: rotate(360deg);
            /* Fin de la rotation (un tour complet) */
        }
    }

    .programme-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px;
        border-bottom: 1px solid #ddd;
    }

    .programme-details {
        flex: 1;
    }

    .programme-cours {
        font-weight: bold;
    }

    .programme-heure,
    .programme-salle {
        margin-left: 10px;
        color: #2b669a;
    }

    .programme-actions {
        margin-left: 10px;
    }

    /* Style pour l'élément sélectionné */
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        /*color: #ffffff !important; !* Couleur du texte de l'élément sélectionné *!*/
        /*background-color: #373c39 !important; !* Couleur de fond de l'élément sélectionné *!*/
        /*;  Ajuste la hauteur du sélecteur */
        height: 100%;
        align-items: center;
        font-family:var(--bs-font-sans-serif);
    }
    .select2-container--default .select2-selection--single, .select2-selection .select2-selection--single{
        /*border: none;*/
        height: 40px;
        font-family:var(--bs-font-sans-serif);
    }

    /* Style pour la liste déroulante (éléments non sélectionnés) */
    .select2-container--default .select2-results__option {
        /*background-color: #373c39; !* Couleur de fond des options *!*/
        /*color: #ffffff; !* Couleur du texte des options *!*/
        /*border: none;*/
        font-family:var(--bs-font-sans-serif);
    }

    /* Style pour le champ de recherche dans la liste déroulante */
    .select2-container--default .select2-search--dropdown .select2-search__field {
        /*background-color: #373c39; !* Couleur de fond du champ de recherche *!*/
        /*color: #ffffff; !* Couleur du texte du champ de recherche *!*/
        font-family:var(--bs-font-sans-serif);

    }

    /*.select2-search { background-color: #373c39; color: #fff;  }*/

    /* Appliquer ce style uniquement sur les écrans de petite taille */
    @media (max-width: 768px) {
        .btn-perso {
            margin-top: 10px !important;
        }
    }

    .card {
        background: #fff !important;

    }

    table thead  {
        background:#5156be ;
        color: #fff !important;
    }


</style>


<body style="background-color: #F7F8FA"  data-sidebar="brand"   data-sidebar-size="xl"    >

    <!-- <body data-layout="horizontal"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">

        @include('dashboard.layouts.header')

        @include('dashboard.layouts.left-sidebar')


        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content ">

            @yield('content')
            @include('notify::components.notify')

            @include('dashboard.layouts.footer')

        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    @include('dashboard.layouts.right-sidebar')

    @yield('js')
    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

    <!-- JAVASCRIPT -->
    <script src="libs/jquery/jquery.min.js"></script>
    <script src="libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="libs/metismenu/metisMenu.min.js"></script>
    <script src="libs/simplebar/simplebar.min.js"></script>
    <script src="libs/node-waves/waves.min.js"></script>
    <script src="libs/feather-icons/feather.min.js"></script>
    <!-- pace js -->
    <script src="libs/pace-js/pace.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>

    <!-- apexcharts -->
    <script src="libs/apexcharts/apexcharts.min.js"></script>

    <!-- Plugins js-->
    <script src="libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
    <script src="libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js"></script>
    <!-- dashboard init -->
    <script src="js/pages/dashboard.init.js"></script>
    <script src="js/app.js"></script>
    <!-- twitter-bootstrap-wizard js -->
    <script src="libs/twitter-bootstrap-wizard/jquery.bootstrap.wizard.min.js"></script>
    <script src="libs/twitter-bootstrap-wizard/prettify.js"></script>
    <!-- Required datatable js -->
    <script src="libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <!-- Buttons examples -->
    <script src="libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
    <script src="libs/jszip/jszip.min.js"></script>
    <script src="libs/pdfmake/build/pdfmake.min.js"></script>
    <script src="libs/pdfmake/build/vfs_fonts.js"></script>
    <script src="libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="libs/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>

    <!-- Responsive examples -->
    <script src="libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>


    <script src="libs/dropzone/min/dropzone.min.js"></script>

    <!-- Datatable init js -->
    <script src="js/pages/datatables.init.js"></script>
    <script src="js/pages/notify-perso.js"></script>
    <!-- form wizard init -->
    <script src="js/pages/form-wizard.init.js"></script>
    <script src="js/pages/table-editable.int.js"></script>
    <script src="libs/table-edits/build/table-edits.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.6.1/toastify.js"
        integrity="sha512-MnKz2SbnWiXJ/e0lSfSzjaz9JjJXQNb2iykcZkEY2WOzgJIWVqJBFIIPidlCjak0iTH2bt2u1fHQ4pvKvBYy6Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="select/virtual-select.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script src="js/logo.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const favicon = document.getElementById('favicon')
            const directoryPath = '/storage/customize/logo/';
            const extensions = ['jpg', 'png', 'svg', 'ico', 'jpeg'];

            function checkImage(src, callback) {
                const img = new Image();
                img.onload = function() {
                    callback(true);
                };
                img.onerror = function() {
                    callback(false);
                };
                img.src = src;
            }

            function setLogoImage(index = 0) {
                if (index >= extensions.length) {
                    console.error('Aucun fichier logo trouvé.');
                    return;
                }

                const src = `${directoryPath}logo.${extensions[index]}`;
                checkImage(src, function(exists) {
                    if (exists) {
                        favicon.href = src
                    } else {
                        setLogoImage(index + 1);
                    }
                });
            }
            setLogoImage();
        });
    </script>
    @notifyJs
    @yield('scripts')
</body>

</html>
