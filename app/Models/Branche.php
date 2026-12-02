<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branche extends Model
{
    protected $fillable = ['naam', 'uitleg'];

    public function vacatures()
    {
        return $this->hasMany(Vacature::class);
    }
}