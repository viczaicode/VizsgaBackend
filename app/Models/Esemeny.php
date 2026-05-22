<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class esemenyek extends Model
{
    public function Kategoria() {
        return $this->belongsTo(Kategoria::class, 'kat_id');
    }
}
