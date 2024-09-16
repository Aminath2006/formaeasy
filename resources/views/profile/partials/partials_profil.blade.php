<!-- Section Actions -->
<div class="col-lg-6">
    <div class="card profile-card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Informations Personnelles</h5>
        </div>
        <div class="row g-0 p-3">
            <div class="col-md-6 text-center my-3">
                <img src="@if ($infoUser->photo) {{ asset($user->type === 'Personnel' ? 'storage/enseignants/' . $infoUser->photo : 'storage/etudiants/' . $infoUser->photo) }} @else images/users/avatar-user.png @endif" alt="Profil de {{ $infoUser->nom }}" class="img-fluid profile-img rounded-circle d-block mx-auto">
            </div>
            <div class="col-md-6">
                <div class="card-body">
                    <h5 class="card-title">{{ $infoUser->nom }} {{ $infoUser->prenom }}</h5>
                    <p class="text-muted"><strong>Email :</strong> {{ $infoUser->user->email }}</p>
                    <p class="text-muted"><strong>Téléphone :</strong> {{ $infoUser->phone }} {{ $infoUser->telephone }}
                    </p>
                    @canany(['ajouter-presence', 'admin', 'ajouter-plannification', 'ajouter-utilisateur',
                    'ajouter-depense'])
                    <p class="text-muted"><strong>Adresse :</strong> {{ $infoUser->adresse }}</p>
                    @endcanany
                </div>
            </div>
        </div>
    </div>
</div>
