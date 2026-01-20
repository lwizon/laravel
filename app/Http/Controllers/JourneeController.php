<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JourneeController extends Controller
{
    private $journees = [
        ['id' => '1', 'date' => '2025-09-20', 'lieu' => 'Paris', 'asso' => 'GLPMR'],
        ['id' => '2', 'date' => '2025-09-21', 'lieu' => 'Lyon', 'asso' => 'GLPMR'],
        ['id' => '3', 'date' => '2025-09-22', 'lieu' => 'Marseille', 'asso' => 'GLPMR'],
    ];

    public function index()
    {
        $journees = $this->journees;
        return view('associations.index', compact('journees'));
    }

    public function create()
    {
        return view('journees.create');
    }

    public function store(Request $request)
    {
        // Ici on simule l'ajout
        return redirect()->route('journees.index')->with('success', 'Journée ajoutée (simulation)');
    }

    public function edit($id)
    {
        $journee = collect($this->journees)->firstWhere('id', $id);
        return view('journees.edit', compact('journee'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('journees.index')->with('success', 'Journée modifiée (simulation)');
    }

    public function destroy($id)
    {
        return redirect()->route('journees.index')->with('success', 'Journée supprimée (simulation)');
    }
}
