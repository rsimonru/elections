<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Devlab\LaravelLogs\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Model;

class PoliticParty extends Model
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

        $query = static::select('politic_parties.*')
        ->when($model_id>0, function($query) use ($model_id) {
            return $query->where('politic_parties.id', $model_id);
        })
        ->when(isset($filters['description']) && !empty($filters['code']), function($query) use ($filters) {
            $query->where('politic_parties.description', 'like', '%'.$filters['description'].'%');
        })
        ;

        foreach ($sort as $key => $value) {
            $query->orderBy($key, $value);
        }
        //$query->dd();
        return static::getModelData($query, $model_id, $records_in_page, $with);
    }

    public function elections()
    {
        return $this->belongsToMany(Election::class, ElectionsPoliticParty::class, 'party_id', 'election_id');
    }
}
