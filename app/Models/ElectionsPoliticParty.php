<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectionsPoliticParty extends Model
{
    use HasFactory;

    public function politic_party()
    {
        return $this->hasOne(PoliticParty::class, 'id', 'party_id');
    }
}
