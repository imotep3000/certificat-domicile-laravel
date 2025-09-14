<?php

namespace App\Http\Controllers;

use App\Models\Maison;
use App\Mail\Certificat;
use App\Models\Habitant;
use App\Models\Justificatif;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\HabitantRequest;

class HabitantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $habitants = Habitant::with(['maison', 'justificatifs'])->orderBy('created_at', 'desc')->whereHas('justificatifs', function($query) {
            $query->where('validate', 0);
        })->get(); 

        return view('maison.Habitants.index', compact('habitants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $maisons = collect();
        if(request()->filled('numMaison')) {
            $maisons = Maison::where('numMaison', 'like', '%' . request()->input('numMaison') . '%')
            ->orderBy('numMaison')
            ->get();
            if($maisons->isEmpty()){
                // Redirection à la page précédente avec un message d'erreur
                return redirect()->back(302)->with('error', 'Numéro de maison introuvable');
            }
        }

        
        return view('maison.Habitants.create', compact('maisons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HabitantRequest $request)
    {
        $data = $request->validated();

        if($request->hasFile('piece_proprietaire')) {
            $data['piece_proprietaire'] = $request->file('piece_proprietaire')->store('pieces_proprietaires', 'public');
        } 
        session(['habitant' => $data]);   
        return redirect()->route('cinetpay.paiement');
    }

    private function registerJustificatif(HabitantRequest $request, $habitant)
    {
        $justificatif = new Justificatif();
        $justificatif->habitant_id = $habitant->id;
        $justificatif->maison_id = $habitant->maison_id;  
        //$justificatif->associate($habitant->maison);
        if ($request->hasFile('piece_proprietaire')) {
            $justificatif->piece_proprietaire = $request->file('piece_proprietaire')->store('pieces_proprietaires', 'public');
        } 
        $justificatif->validate = 0; 
        $justificatif->save();
    }

     public function retourPaiement(Request $request)
    {
        $habitantData = session('habitant');
        if (!$habitantData) {
            return redirect()->route('habitants.create')->with('error', 'Aucun habitant trouvé. Veuillez créer un habitant avant de procéder au paiement.');
        }
        $status_paiement = 'SUCCESS';
       
        if($status_paiement == 'SUCCESS') {
            // Enregistrer les détails du paiement dans la base de données
            $habitant = new Habitant();
            $habitant->nomHabitant = $habitantData->nomHabitant;
            $habitant->prenomHabitant = $habitantData->prenomHabitant;
            $habitant->date_naissance = $habitantData->date_naissance;
            $habitant->lieu_naissance = $habitantData->lieu_naissance;
            $habitant->maison_id = $habitantData->maison_id; //
            $habitant->email = $habitantData->email;
            $habitant->telephone = $habitantData->telephone;
            $habitant->duration = $habitantData->duration;
            if ($habitant->save()) {
                $this->registerJustificatif($request, $habitant);
                session()->forget('habitant'); 
                return redirect()->route('paiement.success')->with('success', 'Paiement effectué avec succès.');
            }
        } else {
            return redirect()->route('paiement.error')->with('error', 'Le paiement a échoué. Veuillez réessayer.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Habitant $habitant)
    {
        
        $justificatif = Justificatif::where('habitant_id', $habitant->id)->first();
        if ($justificatif) {
            $justificatif->validate = 1; // Marquer le justificatif comme valid
            $justificatif->save();  
           
            if(!$habitant->certificat_envoye) {
                // Envoi de l'email avec le justificatif
                $data = [
                    'habitant' => $habitant,
                    'justificatif' => $justificatif,
                ];
                Mail::send(new Certificat($data));
                $habitant->certificat_envoye = true; // Marquer l'habitant comme ayant reçu le certificat
                $habitant->save();
            }
            
        }
        return redirect()->back(302)->with('success', 'Le justificatif a été validé avec succès.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
