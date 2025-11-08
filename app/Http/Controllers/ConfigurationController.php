<?php

namespace App\Http\Controllers;

use App\Models\Configuration;
use App\Http\Requests\StoreConfigRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ConfigurationController extends Controller
{
   public function index()
{
    // Utilise paginate au lieu de all()
    $configurations = Configuration::paginate(10); // 10 par page
    return view('config.index', compact('configurations'));
}


    public function create()
    {
        return view('config.create');
    }

public function store(StoreConfigRequest $request)
{
  
   Configuration::create($request->validated());
return redirect()->route('configurations.index')->with('success', 'Configuration enregistrée avec succès');

}
public function destroy($id)
{
    $config = Configuration::findOrFail($id);
    $config->delete();
    return redirect()->route('configurations.index')->with('success', 'Configuration supprimée avec succès.');
}
}

