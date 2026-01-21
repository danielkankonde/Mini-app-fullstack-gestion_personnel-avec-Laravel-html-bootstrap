<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agent;

class AgentController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $agents = Agent::all();
        return view('agents.index', compact('agents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('agents.add_agent');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
            'matricule' => 'required|unique:agents|max:20',
            'noms' => 'required|max:100',
            'sexe' => 'required|in:M,F',
            'telephone' => 'required|max:20',
        ]);

        Agent::create($request->all());

        return redirect()->route('agents.list')
            ->with('success', 'Agent créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $agent = Agent::find($id);
        return view('agents.detail_agent', compact('agent'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $agent = Agent::find($id);
        return view('agents.edit_agent', compact('agent'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validation des données
        $request->validate([
            'matricule' => 'required|max:20|unique:agents,matricule', // Le matricule doit être unique sauf pour l'agent actuel
            'noms' => 'required|max:100',
            'sexe' => 'required|in:M,F',
            'telephone' => 'required|max:20',
        ]);
        $agent = Agent::find($id);
        // Mise à jour de l'agent
        $agent->update([
            'matricule' => $request->matricule,
            'noms' => $request->noms,
            'sexe' => $request->sexe,
            'telephone' => $request->telephone,
        ]);

        // Redirection avec un message de succès
        return redirect()->route('agents.list')->with('success', 'Agent mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $agent = Agent::find($id);
        $agent->delete();

        return redirect()->route('agents.list')
        ->with('success', 'Agent supprimé avec succès.');
    }
}
