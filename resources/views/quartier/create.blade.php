@extends('template')

@section('content')
<h2>Création du quartier</h2>
<div class="container mt-auto w-50 bg-light rounded shadow">
    <form action="{{route('quartier.store')}}" method="post">
        @csrf 
        <div class="form-group">
            <label for="nomQuertier" class="form-label">Nom du quartier</label>
            <input type="text" name="nomQuertier" id="nomQuertier" placeholder="Le nom du quartier" class="form-control">
        </div>
        <div class="form-group">
            <label for="description" class="form-label">Description du quartier</label>
            <textarea name="description" id="description" class="form-control"></textarea>
        </div>
        <div class="my-2">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>

@endsection