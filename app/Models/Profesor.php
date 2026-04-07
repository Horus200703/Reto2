<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profesor extends Model
{
    protected $fillable = ['nombre', 'email'];

    public function cursos(): HasMany
    {
        return $this->hasMany(Curso::class);
    }
}