<?php

namespace App\Http\Controllers;

use App\Http\Requests\saveDepartementRequest;
use App\Models\Departement;
use Exception;
use Illuminate\Http\Request;

class DepartementController extends Controller
{
    public function index(){
        $departements = Departement::paginate(10);
        return view('departements.index', compact('departements'));
    }
    public function create(){
        return view('departements.create');
    }
      public function edit(Departement $departement){
        return view('departements.edit', compact('departement'));
    }


    //Interraction avec BD

    public function store( Departement $departement, saveDepartementRequest $request){
        //Enregistrer un  nouveau departement 
        try{


        $departement->name = $request->name;
        $departement->save();
        return redirect()->route('departement.index')->with('success_message', 'Departement enregistre');
        }catch(Exception $e){
            dd($e);
        }
    }
public function update(saveDepartementRequest $request, Departement $departement){
    try{
        $departement->name = $request->name;
        $departement->save();
        return redirect()->route('departement.index')->with('success_message', 'Departement mis à jour');
    }catch(Exception $e){
        dd($e);
    }
}
    public function delete(Departement $departement){
    try{
        $departement->delete();
        return redirect()->route('departement.index')->with('success_message', 'Departement supprimé');
    }catch(Exception $e){
        dd($e);
    }
    }
}
