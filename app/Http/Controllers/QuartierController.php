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
    public function index()
    {
        return view('quartier.index', ['quartiers' => Quartier::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('quartier.create');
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
