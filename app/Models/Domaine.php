<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Domaine extends Model
{
    protected $fillable = ['nom'];

    public function associations()
    {
        return $this->hasMany(Association::class);
    }
}


