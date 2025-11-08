<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    use HasFactory;
protected $fillable = [
    'departement_id', 'nom', 'prenom', 'email', 'contact', 'montant_journalier'
];
/**
 * Get the user that owns the Employer
 *
 * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
 */
public function departement() 
{
    return $this->belongsTo(Departement::class);
}
}
