<?php

namespace App\Http\Controllers;

use App\Models\Domaine;
use App\Models\Association;
use Illuminate\Http\Request;

class AssociationController extends Controller
{
    public function index()
    {
    $associations = Association::with('domaine')
                                ->get(); 
    $domaines = Domaine::withCount('associations') 
                        ->with('associations') 
                        ->get();
    return view('associations.index', compact('associations', 'domaines'));
        
    }
public function destroy($id)
{
    $association = Association::findOrFail($id);

    $association->delete();

    return redirect()
        ->route('associations.index')
        ->with('success', 'Association supprimée avec succès.');
}


    
    public function create()
{
    $domaines = Domaine::all();
    return view('associations.create', compact('domaines'));
}


    public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'ville' => 'required|string|max:255',
        'mail' => 'required|email',
        'tel' => 'required|string|regex:/^\+?[0-9 ]{9,20}$/',
        'domaine_id' => 'required|exists:domaines,id'
    ]);

    Association::create($request->all());

    return redirect()->route('associations.index')
                     ->with('success', 'Association ajoutée avec succès.');


}


    public function edit($id)
{
    $association = Association::findOrFail($id);
    $domaines = Domaine::all();

    return view('associations.edit', compact('association', 'domaines'));
}


public function update(Request $request, $id)
{
    $association = Association::findOrFail($id);

    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'ville' => 'required|string|max:255',
        'mail' => 'required|email',
        'tel' => 'required|string|regex:/^\+?[0-9 ]{9,20}$/',
        'domaine_id' => 'required|exists:domaines,id',
    ]);

    $association->update($validated);

    return redirect()
        ->route('associations.index')
        ->with('success', 'Association modifiée avec succès.');
}





}


