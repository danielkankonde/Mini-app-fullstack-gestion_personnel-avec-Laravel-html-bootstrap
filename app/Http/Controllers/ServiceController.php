<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('services.add_service');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:services|max:20',
            'libelle' => 'required|max:100',
        ]);

        Service::create($request->all());

        return redirect()->route('services.list')
            ->with('success', 'Agent créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $service = Service::find($id);
        return view('services.detail_service', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $service = Service::find($id);
        return view('services.edit_service', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'code' => 'required|unique:services|max:20',
            'libelle' => 'required|max:100',
        ]);
        $service = Service::find($id);
        // Mise à jour de l'agent
        $service->update([
            'code'=> $request->code,
            'libelle'=> $request->libelle,
        ]);

        return redirect()->route('services.list')
            ->with('success', 'Agent créé avec succès.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $service = Service::find($id);
        $service->delete();
        return redirect()->route('services.list')
        ->with('success', 'Service supprimé avec succès.');
    }
}
