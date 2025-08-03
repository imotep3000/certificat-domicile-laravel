<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuartierRequest;
use App\Models\Quartier;
use Illuminate\Http\Request;

class QuartierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Quartier $quartier)
    {
        return view('quartier.index', ['quartiers' => $quartier->all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Quartier $quartier)
    {

        return view('quartier.form', compact('quartier'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(QuartierRequest $request)
    {
        $quartier = new Quartier();
        $quartier->create($request->validated());
        return redirect()->route('quartier.index')->with('success', 'Votre quartier a été créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Quartier $quartier)
    {
        return view('quartier.show', compact('quartier'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quartier $quartier)
    {
        return view('quartier.form', compact('quartier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(QuartierRequest $request, Quartier $quartier)
    {
        $quartier->update($request->validated());
        return redirect()->route('quartier.index')->with('success', 'Votre quartier a été mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quartier $quartier)
    {
        $quartier->delete();
        return redirect()->route('quartier.index')->with('success', 'Votre quartier a été supprimé avec succès');
    }
}
