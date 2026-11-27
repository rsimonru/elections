<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Devlab\LaravelLogs\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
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

        $query = static::select('votes.*')
        ->when($model_id>0, function($query) use ($model_id) {
            return $query->where('votes.id', $model_id);
        })
        ;

        $query = static::dlApplyFilters($query, $filters);

        foreach ($sort as $key => $value) {
            $query->orderBy($key, $value);
        }
        //$query->dd();
        return static::getModelData($query, $model_id, $records_in_page, $with);
    }

    public static function emtGetSummary(
        ?array $aFilters = [],
    ) {
        $oQuery = static::selectRaw('
            t.name as `table`,
            p.id as party_id,
            p.description as party,
            p.logo,
            count(*) as votes
        ')
        ->leftJoin('politic_parties as p', 'p.id', 'votes.party_id')
        ->leftJoin('tables as t', 't.id', 'votes.table_id');

        $oQuery = static::dlApplyFilters($oQuery, $aFilters);

        if (isset($aFilters['table_id'])) {
            $oQuery->groupBy('party_id');
            $oQuery->orderBy('p.order', 'asc');
            return $oQuery->get()->keyBy('party_id');
        } else {
            $oQuery->groupBy('table_id', 'party_id');
            $oQuery->orderBy('t.name', 'asc')->orderBy('p.order', 'asc');
            return $oQuery->get();
        }
    }
    public static function emtGetVotesSummary(
        ?array $aFilters = [],
    ) {
        $oQuery = static::selectRaw('
            p.id as party_id,
            p.description as party,
            p.logo,
            count(*) as votes
        ')
        ->leftJoin('politic_parties as p', 'p.id', 'votes.party_id');

        $oQuery = static::dlApplyFilters($oQuery, $aFilters);

        $oQuery->groupBy('party_id');
        $oQuery->orderBy('votes', 'asc');

        return $oQuery->get()->keyBy('party_id');
    }

    /**
     * Apply filters.
     *
     * @param $query
     * @param array $filters
     * @return mixed Query
     *
     */
    public static function dlApplyFilters(
        $query,
        ?array $filters = []
    ) {
        $query->when(isset($filters['table_id']) && !empty($filters['table_id']), function($query) use ($filters) {
            $query->where('votes.table_id', $filters['table_id']);
        })
        ->when(isset($filters['election_id']) && !empty($filters['election_id']), function($query) use ($filters) {
            $query->where('votes.election_id', $filters['election_id']);
        })
        ->when(isset($filters['party_id']) && !empty($filters['party_id']), function($query) use ($filters) {
            $query->where('votes.party_id', $filters['party_id']);
        })
        ->when(isset($filters['table_ids']) && !empty($filters['table_ids']), function($query) use ($filters) {
            $query->whereIn('votes.table_id', $filters['table_ids']);
        })
        ->when(isset($filters['municipality']) && !empty($filters['municipality']), function($query) use ($filters) {
            $query->where('votes.vote_municipality', 1);
        })
        ->when(isset($filters['comunity']) && !empty($filters['comunity']), function($query) use ($filters) {
            $query->where('votes.vote_comunity', 1);
        })
        ->when(isset($filters['nation']) && !empty($filters['nation']), function($query) use ($filters) {
            $query->where('votes.vote_nation', 1);
        })
        ->when(isset($filters['european']) && !empty($filters['european']), function($query) use ($filters) {
            $query->where('votes.vote_european', 1);
        });
        return $query;
    }

    public function politic_party()
    {
        return $this->hasOne(PoliticParty::class, 'party_id');
    }
    public function election()
    {
        return $this->hasOne(Election::class, 'election_id');
    }
}
