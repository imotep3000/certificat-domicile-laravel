<?php

namespace App\Http\Controllers;

use App\Models\Habitant;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MailController extends Controller
{
    public function downloads($id)
    {
        $habitant = Habitant::findOrFail($id);
        $justificatif = $habitant->justificatifs()->where('validate', 1)->first();

        if (!$justificatif) {
            return redirect()->back()->with('error', 'Aucun justificatif validé trouvé pour ce habitant.');
        }
        if(!$habitant->certificat_envoye) {
            abort(403, 'Téléchargé non autorisé ');
        }
        $habitant->certificat_envoye = false;
        $habitant->save(); // Marquer l'habitant comme ayant reçu le certificat

        $pdf = Pdf::loadView('pdf.habitant', compact('habitant'));
        return $pdf->download('certificat-domicile-' . $habitant->id . '.pdf');
    }
}
