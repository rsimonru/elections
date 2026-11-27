<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Devlab\LaravelLogs\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Model;

class Voter extends Model
{
    use HasFactory;
    use WithExtensions;

    protected $casts = [
        'vote_date' => 'datetime',
    ];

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

        $query = static::select('voters.*')
        ->leftJoin('tables as t', 't.id', 'voters.table_id')
        ->when($model_id>0, function($query) use ($model_id) {
            return $query->where('voters.id', $model_id);
        });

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
            count(*) as voters,
            sum(if(vote=1, 1, 0)) as votes
        ')
        ->leftJoin('tables as t', 't.id', 'voters.table_id');

        $oQuery = static::dlApplyFilters($oQuery, $aFilters);
        return $oQuery->get()->first();
    }
    public static function emtGetTablesSummary(
        ?array $aFilters = [],
    ) {
        $oQuery = static::selectRaw('
            t.name as `table`,
            count(*) as voters,
            sum(if(voters.vote=1, 1, 0)) as votes,
            sum(if(voters.vote_municipality=1, 1, 0)) as votes_municipality,
            sum(if(voters.vote_comunity=1, 1, 0)) as votes_comunity
        ')
        ->leftJoin('tables as t', 't.id', 'voters.table_id');

        $oQuery = static::dlApplyFilters($oQuery, $aFilters);
        $oQuery->groupBy('voters.table_id');
        $oQuery->orderBy('table', 'asc');

        return $oQuery->get();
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
            $query->where('voters.table_id', $filters['table_id']);
        })
        ->when(isset($filters['election_id']) && !empty($filters['election_id']), function($query) use ($filters) {
            $query->where('voters.election_id', $filters['election_id']);
        })
        ->when(isset($filters['table_ids']) && !empty($filters['table_ids']), function($query) use ($filters) {
            $query->whereIn('voters.table_id', $filters['table_ids']);
        })
        ->when(isset($filters['district']) && !empty($filters['district']), function($query) use ($filters) {
            $query->where('t.district', $filters['district']);
        })
        ->when(isset($filters['section']) && !empty($filters['section']), function($query) use ($filters) {
            $query->where('t.section', $filters['section']);
        })
        ->when(isset($filters['vote_options']) && !empty($filters['vote_options']), function($query) use ($filters) {
            $query->whereIn('voters.vote', $filters['vote_options']);
        })
        ->when(isset($filters['order']) && !empty($filters['order']), function($query) use ($filters) {
            $query->where('voters.order', $filters['order']);
        })
        ->when(isset($filters['search']) && !empty($filters['search']), function($query) use ($filters) {
            return $query->where(function ($query) use ($filters) {
                $query->where('voters.name', 'like', '%'.$filters['search'].'%')
                ->orWhere('voters.address', 'like', '%'.$filters['search'].'%');
            });
        })
        ->when(isset($filters['search_voting']) && !empty($filters['search_voting']), function($query) use ($filters) {
            if (is_numeric($filters['search_voting'])) {
                return $query->where('voters.order', $filters['search_voting']);
            } else {
                return $query->where('voters.name', 'like', '%'.$filters['search_voting'].'%');
            }
        });
        return $query;
    }
    public function table()
    {
        return $this->hasOne(Table::class, 'id', 'table_id');
    }
}
