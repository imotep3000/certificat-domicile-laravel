<?php

namespace App\Http\Controllers;

use App\Models\Proprietaire;
use App\Http\Requests\ProprietaireRequest;

class ProprietaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Proprietaire $proprietaire)
    {
        $proprietaires = Proprietaire::all();
        return view('proprietaire.index', compact('proprietaires'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Proprietaire $proprietaire)
    {
        // If $proprietaire is null, it means we are creating a new one
        return view('proprietaire.form', compact('proprietaire'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProprietaireRequest $request)
    {
        Proprietaire::create($request->validated());
        return redirect()->route('proprietaire.index')->with('success', 'Le propriétaire a été créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Proprietaire $proprietaire)
    {
        return view('proprietaire.show', compact('proprietaire'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proprietaire $proprietaire)
    {
        return view('proprietaire.form', compact('proprietaire'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProprietaireRequest $request, Proprietaire $proprietaire)
    {
        $proprietaire->update($request->validated());
        return redirect()->route('proprietaire.index')->with('success', 'Le propriétaire a été mis à jour avec succès');
    }

   

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proprietaire $proprietaire)
    {
        $proprietaire->delete();
        return redirect()->route('proprietaire.index')->with('success', 'Le propriétaire a été supprimé avec succès');
    }
}
