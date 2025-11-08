<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'departement_id'=> 'required|integer',
        'nom'=>'required|string',
        'prenom'=>'required|string',
        'email'=>'required|unique',
        'contact'=>'required',
        'montant_journalier'=>'required',
        ];
    }
    public function message(){
        return[
            'email.required'=> 'le mail est requis',
            'contact.required'=>'le numero de telephone est requis',
            'nom.required'=> 'le nom est requis',
            'prenom.required'=> 'le prenom est requis',
        ];
    }
    // public function store(Request $request){
    // $validated = $request->validate([
    //     'departement_id' => 'required|exists:departements,id',
    //     'nom' => 'required|string|max:255',
    //     'prenom' => 'required|string|max:255',
    //     'email' => 'required|email|unique:employers,email',
    //     'contact' => 'nullable|string|max:255',
    //     'montant_journalier' => 'nullable|numeric',
    // ]); 
}
