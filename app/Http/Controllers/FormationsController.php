<?php

namespace App\Http\Controllers;

use App\Models\FormationModel;
use Illuminate\Http\Request;

class FormationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("formations.index", [
            "formations" => FormationModel::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("formations.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $formation = new FormationModel();
        $formation->titre = $request->input("titre");
        $formation->description = $request->input("description");
        $formation->duree = $request->input("duree");
        $formation->save();
        return redirect()->route("formations.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $formation = FormationModel::findOrFail($id);
        return view("formations.show", [
            "formation" => $formation
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $formation = FormationModel::findOrFail($id);
        return view("formations.edit", compact('formation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $formation = FormationModel::findOrFail($id);
        $formation->titre = $request->input("titre");
        $formation->description = $request->input("description");
        $formation->duree = $request->input("duree");
        $formation->save();

        return redirect()->route("formations.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        FormationModel::destroy($id);

        return redirect()->route("formations.index");
    }
}
