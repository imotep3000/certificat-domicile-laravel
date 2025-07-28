@extends('template')

@section('content')
<a href="{{route('quartier.create')}}" class="btn btn-primary">Créer un quartier</a>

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
                    <td>{{$quartier->nomQuertier}}</td>
                    <td><a href="" class="btn btn-info"><i class="fa-regular fa-pen-to-square"></i></a></td>
                    <td><a href="" class="btn btn-danger"><i class="fa-solid fa-trash"></i></a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection