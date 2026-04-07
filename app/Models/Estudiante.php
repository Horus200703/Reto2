<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Estudiante extends Model
{
    protected $fillable = ['nombre', 'email'];

    public function cursos(): BelongsToMany
    {
        return $this->belongsToMany(Curso::class);
    }
}