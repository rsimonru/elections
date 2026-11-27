<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Devlab\LaravelLogs\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    use HasFactory;
    use WithExtensions;

    /**
     * Get records
     *
     * @param int $model_id
     * @param int $records_in_page
     * @param array $sort (attribute => 'asc'/'desc')
     * @param array $filters
     * @return mixed Collection
     *
     */
    public static function emtGet(
        int $model_id = 0,
        int $records_in_page = 0,
        array $sort = [],
        array $filters = [],
        array $with = []
    ) {

        $query = static::select('elections.*')
        ->when($model_id>0, function($query) use ($model_id) {
            return $query->where('elections.id', $model_id);
        })
        ->when(isset($filters['name']) && !empty($filters['name']), function($query) use ($filters) {
            $query->where('elections.name', 'like', '%'.$filters['name'].'%');
        })
        ;

        foreach ($sort as $key => $value) {
            $query->orderBy($key, $value);
        }
        //$query->dd();
        return static::getModelData($query, $model_id, $records_in_page, $with);
    }

    public function politic_parties()
    {
        return $this->belongsToMany(PoliticParty::class, ElectionsPoliticParty::class, 'election_id', 'party_id');
    }
    public function elections_politic_parties()
    {
        return $this->hasMany(ElectionsPoliticParty::class, 'election_id', 'id');
    }
}
