<x-mail::message>
# Certificat de Domicile

Bonjour, {{ $data['habitant']->nomHabitant }} {{ $data['habitant']->prenomHabitant }},  
merci de recevoir votre certificat de domicile.

<x-mail::button url="{{ route('habitants.download', $data['habitant']->id) }}">
Télécharger le certificat
</x-mail::button>

Merci,<br>
{{ config('app.name') }}
</x-mail::message>
