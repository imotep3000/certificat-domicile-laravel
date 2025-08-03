<?php

namespace App\Http\Controllers;

use App\Models\Maison;
use App\Models\Habitant;
use App\Models\Justificatif;
use Illuminate\Http\Request;
use App\Http\Requests\HabitantRequest;

class HabitantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        
        $habitant = new Habitant();
        $habitant->nomHabitant = $request->input('nomHabitant');
        $habitant->prenomHabitant = $request->input('prenomHabitant');
        $habitant->telephone = $request->input('telephone');
        $habitant->date_naissance = $request->input('date_naissance');
        $habitant->lieu_naissance = $request->input('lieu_naissance');
        $habitant->maison_id = $request->input('maison_id');
        $habitant->save();
        $this->registerJustificatif($request, $habitant);

        return redirect()->back(302)->with('success', 'Votre demande de certificat de domicile a été envoyée avec succès.');
    }

    private function registerJustificatif(HabitantRequest $request, $habitant)
    {
        $justificatif = new Justificatif();
        $justificatif->habitant_id = $habitant->id;
        $justificatif->maison_id = $habitant->maison_id;  
        if ($request->hasFile('piece_proprietaire')) {
            $justificatif->piece_proprietaire = $request->file('piece_proprietaire')->store('pieces_proprietaires', 'public');
        } 
        $justificatif->validate = true; 
        $justificatif->save();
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
