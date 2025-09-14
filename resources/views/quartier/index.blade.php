<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Quartiers') }}
        </h2>
    </x-slot>
    <div class="d-flex justify-content-between my-3 w-50 container">
        <a href="{{route('quartier.create')}}" class="btn btn-primary">Créer un quartier</a>
        <a href="{{route('maisons.create')}}" class="btn btn-primary">Créer une maison</a>
    </div>

    <div class="container mt-auto w-75">
        <h2 class="fs-2 mt-3">Liste des quartiers</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NOM</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quartiers as $quartier)
                    <tr>
                        <td>{{$quartier->id}}</td>
                        <td><a href="{{route('quartier.show', $quartier)}}" class="text-decoration-none">{{$quartier->nomQuertier}}</a></td>
                        <td><a href="{{route('quartier.edit', $quartier)}}" class="btn btn-info"><i class="fa-regular fa-pen-to-square"></i></a></td>
                        <td>
                            <form action="{{route('quartier.destroy', $quartier)}}" method="post" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce quartier ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>