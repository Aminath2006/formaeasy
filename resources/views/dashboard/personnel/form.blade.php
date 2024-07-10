<div class="container">
    <div class="row mb-1">
        <div class="col-md-12">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control @error('nom') is-invalid @enderror"
                value="{{ old('nom', $personnel->nom ?? '') }}" name="nom" id="nom"
                placeholder="Nom du personnel">
            @error('nom')
                <div class="my-4">
                    <span class="alert alert-danger">{{ $message }}</span>
                </div>
            @enderror
        </div>
    </div>
    <div class="row mb-1">
        <div class="col-md-12">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control @error('prenom') is-invalid @enderror"
                value="{{ old('prenom', $personnel->prenom ?? '') }}" name="prenom" id="prenom"
                placeholder="Prénom du personnel">
            @error('prenom')
                <div class="my-4">
                    <span class="alert alert-danger">{{ $message }}</span>
                </div>
            @enderror
        </div>
    </div>
    <div class="row mb-1">
        <div class="col-md-12">
            <label for="sexe" class="form-label">Sexe</label>
            <select class="form-control @error('sexe') is-invalid @enderror" name="sexe" id="sexe">
                <option value="" disabled {{ old('sexe', $personnel->sexe ?? '') == '' ? 'selected' : '' }}>Choisir le sexe</option>
                <option value="M" {{ old('sexe', $personnel->sexe ?? '') == 'M' ? 'selected' : '' }}>Masculin</option>
                <option value="F" {{ old('sexe', $personnel->sexe ?? '') == 'F' ? 'selected' : '' }}>Féminin</option>
            </select>
            @error('sexe')
                <div class="my-4">
                    <span class="alert alert-danger">{{ $message }}</span>
                </div>
            @enderror
        </div>
    </div>
    <div class="row mb-1">
        <div class="col-md-12">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $personnel->email ?? '') }}" name="email" id="email"
                placeholder="Email du personnel">
            @error('email')
                <div class="my-4">
                    <span class="alert alert-danger">{{ $message }}</span>
                </div>
            @enderror
        </div>
    </div>
    <div class="row mb-1">
        <div class="col-md-12">
            <label for="phone" class="form-label">Téléphone</label>
            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone', $personnel->phone ?? '') }}" name="phone" id="phone"
                placeholder="Numéro de téléphone du personnel">
            @error('phone')
                <div class="my-4">
                    <span class="alert alert-danger">{{ $message }}</span>
                </div>
            @enderror
        </div>
    </div>
    <div class="row mb-1">
        <div class="col-md-12">
            <label for="adresse" class="form-label">Adresse</label>
            <input class="form-control @error('adresse') is-invalid @enderror"
                name="adresse" id="adresse"
                placeholder="Adresse du personnel" value="{{ old('adresse', $personnel->adresse ?? '') }}">
            @error('adresse')
                <div class="my-4">
                    <span class="alert alert-danger">{{ $message }}</span>
                </div>
            @enderror
        </div>
    </div>

    <div class="d-flex justify-content-center">
        <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
            <i class="fa fa-plus-circle"></i> {{ isset($personnel) ? 'Mettre à jour' : 'Ajouter' }}
        </button>
    </div>
</div>
