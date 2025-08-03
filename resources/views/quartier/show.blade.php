@extends('template')

@section('content')
    <div class="w-75 container mt-auto">
        <h3>{{ $quartier->nomQuertier }}</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Numéro de la maison</th>
                    <th>Propriétaire</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quartier->maisons as $maison)
                    <tr>
                        <td>{{ $maison->numMaison }}</td>
                        <td>{{ $maison->proprietaire ? $maison->proprietaire->nomP . ' ' . $maison->proprietaire->prenomP : 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection