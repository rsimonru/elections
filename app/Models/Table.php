<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Devlab\LaravelLogs\Traits\WithExtensions;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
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

        $query = static::select('tables.*')
        ->when($model_id>0, function($query) use ($model_id) {
            return $query->where('tables.id', $model_id);
        })
        ->when(isset($filters['district']) && !empty($filters['district']), function($query) use ($filters) {
            $query->where('tables.district', $filters['district']);
        })
        ->when(isset($filters['section']) && !empty($filters['section']), function($query) use ($filters) {
            $query->where('tables.section', $filters['section']);
        })
        ->when(isset($filters['code']) && !empty($filters['code']), function($query) use ($filters) {
            $query->where('tables.code', $filters['code']);
        })
        ;

        foreach ($sort as $key => $value) {
            $query->orderBy($key, $value);
        }
        //$query->dd();
        return static::getModelData($query, $model_id, $records_in_page, $with);
    }
}
