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
                <h5>Informations Personelles</h5>
            </div>
            <div class="row g-0">
                <div class="col-md-6 my-3 d-flex justify-content-center align-items-center">
                    <img src="@if ($infopersonnel->photo) {{ asset('storage/enseignants/' . $infopersonnel->photo) }} @else images/users/avatar-user.png @endif "
                        alt="Profil de {{ $infopersonnel->nom }}"
                        class="img-fluid profile-img rounded-circle d-block profile-img"  style="background-color: #f5f5f5">
                </div>
                <div class="col-md-auto mx-2">
                    <div class="card-body">
                        <h5 class="card-title my-5">{{ $infopersonnel->nom }} {{ $infopersonnel->prenom }}</h5>

                        <div class="my-5">
                            <strong>Email:</strong> {{ $infopersonnel->user->email }}
                        </div>

                        <div class="my-5">
                            <strong>Telephone:</strong> {{ $infopersonnel->phone }}
                        </div>

                        <div class="my-5">
                            <strong>Adresse:</strong> {{ $infopersonnel->adresse }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end card -->
</div>
