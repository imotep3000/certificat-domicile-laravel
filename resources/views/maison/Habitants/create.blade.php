@extends('template')
@section('title', 'Demande de certificat de domicile')
@section('content')
<div class="container w-75 bg-light">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <h2>Soumettre une demande de certificat de domicile</h2>
    <form action="{{ route('habitants.create') }}" method="get">
        @csrf
        <div class="mb-3">
            <label for="numMaison" class="form-label">Numéro de maison</label>
            <div style="display: flex;">
                <input type="search" name="numMaison" id="numMaison" value="{{ old('numMaison') }}" placeholder="Rechercher votre maison ici par son numéro" class="form-control">
                <button class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
    
        </div>
    </form>
    <form action="{{ route('habitants.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($maisons->isNotEmpty())
            <select name="maison_id" id="maison_id" class="form-select">
                @foreach($maisons as $maison)
                    <option value="{{ $maison->id }}">{{ $maison->numMaison }}</option>
                @endforeach
            </select>
        @endif
        <div class="row w-100 my-2">
            <div class="col-6">
                <label for="nomHabitant" class="form-label">Nom</label>
                <input type="text" class="form-control @error('nomHabitant') is-invalid @enderror" id="nomHabitant" name="nomHabitant" required>
                @error('nomHabitant')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="col-6">
                <label for="prenomHabitant" class="form-label">Prénom</label>
                <input type="text" class="form-control @error('prenomHabitant') is-invalid @enderror" id="prenomHabitant" name="prenomHabitant" required>
                @error('prenomHabitant')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row w-100 my-2">
            <div class="col-6">
                <label for="date_naissance" class="form-label">Date de naissance</label>
                <input type="date" class="form-control @error('date_naissance') is-invalid @enderror" id="date_naissance" name="date_naissance" required>
                @error('date_naissance')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="col-6">
                <label for="lieu_naissance" class="form-label">Lieu de naissance</label>
                <input type="text" class="form-control @error('lieu_naissance') is-invalid @enderror" id="lieu_naissance" name="lieu_naissance" required>
                @error('lieu_naissance')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row w-100 my-2">
            <div class="col-4">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="text" class="form-control @error('telephone') is-invalid @enderror" id="telephone" name="telephone">
                @error('telephone')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="col-4">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email">
                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="col-4">
                <label for="duration" class="form-label">Depuis combien de temps ?</label>
                <input type="number" class="form-control @error('duration') is-invalid @enderror" id="duration" name="duration" placeholder="Le nombre d'années" min="1" max="12">
                @error('duration')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>    
        <div class="mb-3">
            <label for="piece_proprietaire" class="form-label">Justificatif de domicile </label>
            <input type="file" name="piece_proprietaire" id="piece_proprietaire" class="form-control @error('piece_proprietaire') is-invalid @enderror">
            @error('piece_proprietaire')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>    
        <button type="submit" class="btn btn-primary text-light">
           Passer au paiement <i class="fa-solid fa-credit-card"></i>
        </button>
    </form>
</div>
@endsection
