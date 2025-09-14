<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Quartier') }}
        </h2>
    </x-slot>
<h2 class="fs-4" style="text-align: center;">@if($quartier->exists) Modification du quartier @else Création du quartier @endif</h2>
<div class="container mt-auto w-50 bg-light rounded shadow">
    <form action="{{ isset($quartier) && $quartier->exists ? route('quartier.update', $quartier) : route('quartier.store') }}" method="post">
        @csrf 
        @if($quartier->exists)
            @method('PUT')
        @endif
        <div class="form-group">
            <label for="nomQuertier" class="form-label">Nom du quartier</label>
            <input type="text" name="nomQuertier" id="nomQuertier" placeholder="Le nom du quartier" class="form-control @error('nomQuertier') is-invalid @enderror" value="{{ old('nomQuertier', $quartier->nomQuertier ?? '') }}">
            @error('nomQuertier')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group">
            <label for="description" class="form-label">Description du quartier</label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $quartier->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror 
        </div>
        <div class="my-2">
            <button class="btn btn-primary">
                @if($quartier->exists) Modifier @else Créer @endif
            </button>
        </div>
    </form>
</div>

</x-app-layout>