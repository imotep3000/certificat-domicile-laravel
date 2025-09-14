<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Quartier') }}
        </h2>
    </x-slot>

    <div class="w-75 container mt-auto">
        <h3 class="fs-4" style="text-align: center;"><b>{{ $quartier->nomQuertier }}</b></h3>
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
</x-app-layout>