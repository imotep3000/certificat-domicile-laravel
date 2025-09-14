<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Maison') }}
        </h2>
    </x-slot>
<h2 class="fs-4" style="text-align: center;">@if($maison->exists) Modification de la maison @else Création de la maison @endif</h2>
<div class="container mt-auto w-50 bg-light rounded shadow">
    <form action="{{ isset($maison) && $maison->exists ? route('maisons.update', $maison) : route('maisons.store') }}" method="post">
        @csrf
        @if($maison->exists)
            @method('PUT')
        @endif
        <div class="form-group">
            <label for="numMaison" class="form-label">Numéro de la maison</label>
            <input type="text" name="numMaison" id="numMaison" placeholder="Le numéro de la maison" class="form-control @error('numMaison') is-invalid @enderror" value="{{ old('numMaison', $maison->numMaison ?? '') }}">
            @error('numMaison')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group">
            <label for="quartier_id" class="form-label">Quartier</label>
            <select name="quartier_id" id="quartier_id" class="form-control @error('quartier_id') is-invalid @enderror">
                <option value="">Sélectionnez un quartier</option>
                @foreach($quartiers as $quartier)
                    <option value="{{ $quartier->id }}" {{ (old('quartier_id', $maison->quartier_id ?? '') == $quartier->id) ? 'selected' : '' }}>{{ $quartier->nomQuertier }}</option>
                @endforeach
            </select>
            @error('quartier_id')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group">
            <label for="proprietaire_id" class="form-label">Propriétaire</label>
            <select name="proprietaire_id" id="proprietaire_id" class="form-control @error('proprietaire_id') is-invalid @enderror">
                <option value="">Sélectionnez un propriétaire</option>
                @foreach($proprietaires as $proprietaire)
                    <option value="{{ $proprietaire->id }}" {{ (old('proprietaire_id', $maison->proprietaire_id ?? '') == $proprietaire->id) ? 'selected' : '' }}>{{ $proprietaire->nomP }} {{ $proprietaire->prenomP }}</option>
                @endforeach
            </select>
            @error('proprietaire_id')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group">
            <label for="description" class="form-label">Description de la maison</label>
            <textarea name="description" id="description" placeholder="La description de la maison" class="form-control @error('description') is-invalid @enderror">{{ old('description', $maison->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        
        <div class="my-2">
            <button class="btn btn-primary w-100">@if($maison->exists) Modifier @else Créer @endif</button>
        </div>
    </form>

</x-app-layout>