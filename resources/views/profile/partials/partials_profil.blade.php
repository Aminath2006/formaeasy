<style>
    .profile-img {
        width: 250px;
        height: 280px;
        border: 5px solid #9d9d9d;
        border-radius: 50%;
        object-fit: cover;
    }
</style>

<div class="col-md-6">
    <div class="container profile-container">
        <div class="card profile-card">
            <div class="card-header">
                <h5>Informations Personnelles</h5>
            </div>
            <div class="row g-0">
                <div class="col-md-6 my-3 d-flex justify-content-center align-items-center">    
                    <img src="@if ($infoUser->photo) {{ asset($user->type === 'Personnel' ? 'storage/enseignants/' . $infoUser->photo : 'storage/etudiants/' . $infoUser->photo) }} @else images/users/avatar-user.png @endif"
                         alt="Profil de {{ $infoUser->nom }}"
                         class="img-fluid profile-img rounded-circle d-block" style="background-color: #f5f5f5">
                </div>
                <div class="col-md-auto mx-2">
                    <div class="card-body">
                        <h5 class="card-title my-5">{{ $infoUser->nom }} {{ $infoUser->prenom }}</h5>

                        <div class="my-5">
                            <strong>Email:</strong> {{ $infoUser->user->email }}
                        </div>

                        <div class="my-5">
                            <strong>Téléphone:</strong> {{ $infoUser->phone }}
                        </div>

                        <div class="my-5">
                            <strong>Adresse:</strong> {{ $infoUser->adresse }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end card -->
</div>
