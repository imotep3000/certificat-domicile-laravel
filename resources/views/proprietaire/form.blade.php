<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Propriétaire') }}
        </h2>
    </x-slot>
<h2 class="text-center fs-4">@if($proprietaire->exists) Modification du propriétaire @else Création du propriétaire @endif</h2>
<div class="container mt-auto w-50 bg-light rounded shadow">
    <form action="{{ isset($proprietaire) && $proprietaire->exists ? route('proprietaire.update', $proprietaire) : route('proprietaire.store') }}" method="post">
        @csrf
        @if($proprietaire->exists)
            @method('PUT')
        @endif
        <div class="form-group">
            <label for="nomP" class="form-label">Nom du propriétaire</label>
            <input type="text" name="nomP" id="nomP" placeholder="Le nom du propriétaire" class="form-control @error('nomP') is-invalid @enderror" value="{{ old('nomP', $proprietaire->nomP ?? '') }}">
            @error('nomP')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group">
            <label for="prenomP" class="form-label">Prénom du propriétaire</label>
            <input type="text" name="prenomP" id="prenomP" placeholder="Le prénom du propriétaire" class="form-control @error('prenomP') is-invalid @enderror" value="{{ old('prenomP', $proprietaire->prenomP ?? '') }}">
            @error('prenomP')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group">
            <label for="telephone" class="form-label">Téléphone du propriétaire</label>
            <input type="text" name="telephone" id="telephone" placeholder="Le téléphone du propriétaire" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone', $proprietaire->telephone ?? '') }}">
            @error('telephone')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group">
            <label for="date_naissance" class="form-label">Date de naissance du propriétaire</label>
            <input type="date" name="date_naissance" id="date_naissance" class="form-control @error('date_naissance') is-invalid @enderror" value="{{ old('date_naissance', $proprietaire->date_naissance ?? '') }}">
            @error('date_naissance')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group">
            <label for="lieu_naissance" class="form-label">Lieu de naissance du propriétaire</label>
            <input type="text" name="lieu_naissance" id="lieu_naissance" placeholder="Le lieu de naissance du propriétaire" class="form-control @error('lieu_naissance') is-invalid @enderror" value="{{ old('lieu_naissance', $proprietaire->lieu_naissance ?? '') }}">
            @error('lieu_naissance')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        
        <div class="my-2">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>

</x-app-layout>