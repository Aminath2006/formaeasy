@extends('dashboard.layouts.master')

@section('content')
    @section('title', 'personnels')
    <style>
        /* Style pour positionner les résultats sous l'input */
        #filter-results {
            position: absolute;

            z-index: 1000;
            background-color: white;
            border: 1px solid #ccc;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: none; /* Initialement caché */
        }


        #filter-results ul li:hover {
            background-color: #f1f1f1;
        }
    </style>
    <div class="page-content">
        <div class="container-fluid">

            @if (session('success') || session('error'))
                <div
                    class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show"
                    role="alert">
                    <i class="mdi mdi-check-all me-2"></i>
                    {{ session('success') ?? session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Personnels</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Personnels</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter un personnel</h4>
                        </div>
                        <form id="enseignantForm" class="needs-validation" novalidate
                              action="{{ route('personnels.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="row mb-1">
                                        <div class="col-md-12">

                                        @error('nom')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                </div>


                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               value="{{ old('email') }}" name="email" id="email"
                                               placeholder="Email de l'personnel">
                                        @error('email')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                </div>


                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                        <i class="fa fa-plus-circle"></i> Ajouter
                                    </button>
                                </div>
                            </div> <!-- end container -->
                    </div>
                    </form>


                </div>

            </div>
            <div class="row">

            </div> <!-- end row -->

        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
     <div id="personnel-filter-container" style="position: relative;">
        <label for="filter-input">Filter personnel:</label>
        <input type="text" id="filter-input" placeholder="Enter name">

        <div id="filter-results">
            <ul id="filtered-list"></ul>
        </div>
    </div>
@endsection

@section('scripts')

    <script>
        // Simulated data (replace with your actual data)
        var personnelData = [
            { id: 1, name: "John Doe" },
            { id: 2, name: "Jane Smith" },
            { id: 3, name: "Bob Johnson" },
            { id: 4, name: "Alice Brown" }
            // Add more personnel as needed
        ];

        // Function to filter personnel based on input
        function filterPersonnel(input) {
            return personnelData.filter(function(personnel) {
                return personnel.name.toLowerCase().includes(input.toLowerCase());
            });
        }

        // Function to update filtered results
        function updateFilteredResults(results) {
            var filteredList = document.getElementById("filtered-list");
            filteredList.innerHTML = ''; // Clear previous results

            results.forEach(function(personnel) {
                var listItem = document.createElement("li");
                listItem.textContent = personnel.name;
                listItem.addEventListener("click", function() {
                    document.getElementById("filter-input").value = personnel.name;
                    hideFilterResults();
                });
                filteredList.appendChild(listItem);
            });

            // Afficher les résultats filtrés
            var filterResults = document.getElementById("filter-results");
            if (results.length > 0) {
                filterResults.style.display = "block";
            } else {
                filterResults.style.display = "none";
            }
        }

        // Function to hide filter results
        function hideFilterResults() {
            document.getElementById("filter-results").style.display = "none";
        }

        // Event listener for input changes
        document.getElementById("filter-input").addEventListener("input", function() {
            var input = this.value;
            var filteredPersonnel = filterPersonnel(input);
            updateFilteredResults(filteredPersonnel);
        });

        // Event listener to hide filter results when clicking outside
        document.addEventListener("click", function(e) {
            if (!document.getElementById("personnel-filter-container").contains(e.target)) {
                hideFilterResults();
            }
        });
    </script>

@endsection

