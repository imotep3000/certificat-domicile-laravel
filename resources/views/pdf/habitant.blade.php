<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Certificat de domicile</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #000; padding: 8px; }
        
    </style>
</head>
<body>
    <div class="container" style="width: 100%; margin-bottom: 20px;">
        <div class="d-flex justify-content-start" style="width: 49%; float: left;">
            <p><strong>REGION : </strong>Dakar</p>
            <p><strong>Ville : </strong> Dakar</p>
            <p><strong>Quartier :</strong> {{ $habitant->maison->quartier->nomQuertier ?? 'N/A' }}</p>
        </div>
        <div class="d-flex justify-content-end" style="width: 49%; float: right; text-align: right;">
            <p><strong><i>REPUBLIQUE DU SENEGAL</i></strong></p>
            <p><small><strong><i>Un Peuple, Un But, Une Foi</i></small></strong></p>
            <p><strong><i>MINISTERE DE L'INTERIEUR</i></strong></p>
            <p><strong><i>DEPARTEMENT DE LA SANTE</i></strong></p>
            <p><strong>-----------------------------</strong></p>
        </div>
    </div>
    <br>
    <h2 class="mt-auto my-4 justify-content-center"><strong>Certificat de Domicile</strong></h2>
    <p><strong>Nom :</strong> {{ $habitant->nomHabitant }}</p>
    <p><strong>Prénom :</strong> {{ $habitant->prenomHabitant }}</p>
    <p><strong>Date de naissance :</strong> {{ $habitant->date_naissance }}</p>
    <p><strong>Lieu de naissance :</strong> {{ $habitant->lieu_naissance }}</p>
    <p><strong>Maison :</strong> {{ $habitant->maison->numMaison ?? 'N/A' }}</p>
    <p><strong>Date de validation :</strong> {{ now()->format('d/m/Y') }}</p>
    <p><strong>Durée de résidence :</strong> {{ $habitant->duration }} ans</p>
    <p class="d-flex justify-content-end" style="width: 49%; float: right; text-align: right;">
        Dakar, le {{ now()->format('d/m/Y') }}<br>
        <span style="margin-left: auto;">Signature et cachet du maire</span>
    </p>
</body>
</html>
