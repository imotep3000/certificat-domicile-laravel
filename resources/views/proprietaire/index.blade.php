<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Propriétaire') }}
        </h2>
    </x-slot>
<h2 class="text-center"><a href="{{ route('proprietaire.create') }}" class="btn btn-primary">Ajouter un propriétaire</a></h2>
<div class="container mt-auto w-75">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>NOM</th>
                <th>PRÉNOM</th>
                <th>TÉLÉPHONE</th>
                <th>DATE DE NAISSANCE</th>
                <th>LIEU DE NAISSANCE</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proprietaires as $proprietaire)
                <tr>
                    <td>{{$proprietaire->id}}</td>
                    <td>{{$proprietaire->nomP}}</td>
                    <td>{{$proprietaire->prenomP}}</td>
                    <td>{{$proprietaire->telephone}}</td>
                    <td>{{$proprietaire->date_naissance}}</td>
                    <td>{{$proprietaire->lieu_naissance}}</td>
                    <td><a href="{{route('proprietaire.edit', $proprietaire)}}" class="btn btn-info"><i class="fa-regular fa-pen-to-square"></i></a></td>
                    <td>
                        <form action="{{route('proprietaire.destroy', $proprietaire)}}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>