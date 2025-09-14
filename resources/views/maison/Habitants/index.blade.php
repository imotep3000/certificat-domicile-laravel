<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Habitants') }}
        </h2>
    </x-slot>
<div class="container w-75 bg-light my-4 rounded shadow p-3">
    <h2 class="text-center fs-4">Liste des demandes de certificat de domicile</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date de naissance</th>
                <th>Lieu de naissance</th>
                <th>Maison</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($habitants as $habitant)
                <tr>
                    <td>{{ $habitant->id }}</td>
                    <td>{{ $habitant->nomHabitant }}</td>
                    <td>{{ $habitant->prenomHabitant }}</td>
                    <td>{{ $habitant->date_naissance }}</td>
                    <td>{{ $habitant->lieu_naissance }}</td>
                    <td>{{ $habitant->maison->numMaison ?? 'N/A' }}</td>
                    <td><button title="Voir le justificatif" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $habitant->id }}" class="btn btn-info">Voir</button></td>
                    <td>
                        <form action="{{ route('habitants.update', $habitant->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <button type="submit" title="Valider le justificatif" class="btn btn-success" onclick="return confirm('Voulez-vous vraiment valider ce justificatif ?')">
                                <i class="fa-solid fa-check"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <div class="modal" tabindex="-1" id="exampleModal{{ $habitant->id }}">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Justificatif</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if($habitant->justificatifs)
                                <img src="{{ asset('storage/' . $habitant->justificatifs->first()->piece_proprietaire) }}" alt="" class="img-thumbnail">
                            @else
                                <p>Aucun justificatif disponible.</p>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary">Save changes</button>
                        </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>