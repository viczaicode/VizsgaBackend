<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kategoriak extends Model
{

    protected $fillable = ['kat_id','esemeny_nev', 'leiras','ar', 'resztvevok', 'kepUrl'];

    public function receptek() {
        return $this->hasMany(Esemeny::class, 'kat_id');
    }
}
