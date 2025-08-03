@extends('template')

@section('content')
<a href="{{route('quartier.create')}}" class="btn btn-primary">Créer un quartier</a>
<a href="{{route('maisons.create')}}" class="btn btn-primary">Créer une maison</a>

<div class="container mt-auto w-50"></div>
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
@endsection