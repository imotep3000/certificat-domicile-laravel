<?php

namespace App\Http\Controllers;

use App\Models\Quartier;
use App\Models\Proprietaire;
use App\Http\Controllers\Controller;
use App\Http\Requests\MaisonRequest;
use App\Models\Maison;

class MaisonController extends Controller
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
    public function create(Maison $maison)
    {
        return view('maison.form', [
            'quartiers' => Quartier::all(),
            'proprietaires' => Proprietaire::all(),
            'maison' => $maison
        ]);
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(MaisonRequest $request)
    {
        $maison = new Maison($request->validated());
        $maison->quartier()->associate($request->validated()['quartier_id']);
        $maison->proprietaire()->associate($request->validated()['proprietaire_id']);
        $maison->save();

        return redirect()->route('quartier.index')->with('success', 'Maison créée avec succès');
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
    public function edit(Maison $maison)
    {
        return view('maison.form', [
            'quartiers' => Quartier::all(),
            'proprietaires' => Proprietaire::all(),
            'maison' => $maison
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MaisonRequest $request, Maison $maison)
    {
        $maison->fill($request->validated());
        $maison->quartier()->associate($request->validated()['quartier_id']);
        $maison->proprietaire()->associate($request->validated()['proprietaire_id']);
        $maison->save();

        return redirect()->route('maisons.index')->with('success', 'Maison modifiée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Maison $maison)
    {
        $maison->delete();
        return redirect()->route('maisons.index')->with('success', 'Maison supprimée avec succès');
    }
    
}
