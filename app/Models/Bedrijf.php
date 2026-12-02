<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bedrijf extends Model
{
    // Laravel zou zelf 'bedrijfs' kiezen, daarom zetten we de tabelnaam vast
    protected $table = 'bedrijven';

    protected $fillable = ['naam', 'adres', 'website'];

    public function vacatures()
    {
        return $this->hasMany(Vacature::class);
    }
}
