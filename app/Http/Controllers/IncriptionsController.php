<?php

namespace App\Http\Controllers;

use App\Models\FormationModel;
use App\Models\IncriptionModel;
use Illuminate\Http\Request;

class IncriptionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inscriptions = IncriptionModel::all();
        return view("inscriptions.index", compact("inscriptions"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $formations = FormationModel::all();
        return view("inscriptions.create", compact("formations"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $inscription = new IncriptionModel();
        $inscription->nom_apprenant = $request->input("nom_apprenant");
        $inscription->email = $request->input("email");
        $inscription->date_inscription = $request->input("date_inscription");
        $inscription->formation_id = $request->input("formation_id");
        $inscription->save();

        return redirect()->route("inscriptions.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $inscription = IncriptionModel::findOrFail($id);
        return view("inscriptions.show", compact("inscription"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $inscription = IncriptionModel::findOrFail($id);
        $formations = FormationModel::all();
        return view("inscriptions.edit", compact("inscription", "formations"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $inscription = IncriptionModel::findOrFail($id);
        $inscription->nom_apprenant = $request->input("nom_apprenant");
        $inscription->email = $request->input("email");
        $inscription->date_inscription = $request->input("date_inscription");
        $inscription->formation_id = $request->input("formation_id");
        $inscription->save();

        return redirect()->route("inscriptions.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        IncriptionModel::destroy($id);
        return redirect()->route('inscriptions.index');
    }
}
