<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeRequest;
use App\Http\Requests\UpdateEmployerRequest;
use App\Models\Departement;
use App\Models\Employer;
use Exception;
use Illuminate\Http\Request;   

class EmployerController extends Controller
{
   public function index(){
    $employers = Employer::with('departement')->paginate(10);
    return view('employer.index', compact('employers'));
}
    public function create(){
        $departements = Departement ::all();
        return view('employer.create', compact('departements'));
    }
      public function edit(Employer $employer){
        $departements = Departement ::all();
        return view('employer.edit', compact('employer', 'departements'));
    }

// Dans EmployerController.php
public function store(StoreEmployeRequest $request){

    try{
        Employer::create($request->validated());
   return redirect()->route('employer.index')->with('success_message', 'Employé ajouté avec succès.');
    }catch(Exception $e){
        dd($e);
    };
}
public function update(Request $request, Employer $employer)
{
    // Validation
    $validated = $request->validate([
        'departement_id' => 'required|exists:departements,id',
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:employers,email,' . $employer->id,
        'contact' => 'required|string',
        'montant_journalier' => 'required|numeric'
    ]);

    // Mise à jour
    $employer->update($validated);

    // Message de succès personnalisé
    $message = "Les informations de l'employé {$employer->prenom} {$employer->nom} ont été mises à jour avec succès.";

    return redirect()->route('employer.index')->with('success', $message);
}
public function destroy(Employer $employer)
{
    try {
        $employerName = $employer->prenom . ' ' . $employer->nom;
        $employer->delete();
        
        return redirect()->route('employer.index')
            ->with('success', "L'employé {$employerName} a été retiré avec succès.");
            
    } catch (Exception $e) {
        return redirect()->route('employer.index')
            ->with('error', "Erreur lors de la suppression de l'employé.");
    }
}
}


