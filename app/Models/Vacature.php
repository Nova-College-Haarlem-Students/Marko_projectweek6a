<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacature extends Model
{
    protected $fillable = [
        'titel',
        'beschrijving',
        'uren_per_week',
        'minimumleeftijd',
        'uurloon',
        'branche_id',
        'bedrijf_id',
    ];

    public function branche()
    {
        return $this->belongsTo(Branche::class);
    }

    public function bedrijf()
    {
        return $this->belongsTo(Bedrijf::class);
    }
}
