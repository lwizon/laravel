<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Association extends Model
{
    use HasFactory;

    /**
     * Champs autorisés en écriture (mass assignment)
     */
    protected $fillable = [
        'nom',
        'ville',
        'mail',
        'tel',
        'domaine_id',
    ];

    /**
     * Relation : une association appartient à un domaine
     */
    public function domaine()
    {
        return $this->belongsTo(Domaine::class);
    }
}
