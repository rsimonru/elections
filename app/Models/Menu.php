<?php

namespace App\Models;

use App\Classes\emtURL;
use Devlab\LaravelLogs\Traits\WithExtensions;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Menu extends Model
{
    use WithExtensions;
    use HasTranslations;

    public $translatable = ['description', 'group_description'];

    public function getLinkAttribute($value) {
        if (trim($value)=='javascript:void(0)'){
            return $value;
        } else {
            return emtURL::signedRoute($value);
        }
    }

    /**
     * Get records
     *
     * @param int $iUsers_id
     * @param int $records_in_page
     * @param array $sort (attribute => 'asc'/'desc')
     * @param int $bFavorites
     * @param int $iTownHalls_id
     * @param int $iLevel
     * @return mixed Collection
     *
     */
    public static function emtGet(
        int $model_id=0,
        int $records_in_page = 0,
        array $sort = [],
        array $filters = [],
        array $with = []
    ) {

        $query = static::select('menus.*')
        ->when($model_id>0, function($query) use ($model_id) {
            return $query->where('menus.id', $model_id);
        })
        ->where('menus.level', '<=', Auth::user()->roles->first()->level)
        ->when(isset($filters['menus_ids']) , function($query) use ($filters) {
            return $query->whereIn('menus.id', $filters['menus_ids']);
        })
        ->when(isset($filters['active']) && $filters['active'], function($query) use ($filters) {
            return $query->where('menus.active', 1);
        })
        ->when(isset($filters['menus_ids']) , function($query) use ($filters) {
            $query2 = static::select('menus.*')
            ->whereIn('menus.id', function($query) use ($filters) {
                $query->select('menus.pmenus_id')
                      ->from('menus')
                      ->whereIn('menus.id', $filters['menus_ids']);
            })
            ->where('menus.level', '<=', Auth::user()->roles->first()->level)
            ->union($query);
            return $query2;
        })
        ;

        if (!isset($filters['menus_ids'])) {
            foreach ($sort as $key => $value) {
                $query->orderBy($key, $value);
            }
        }
        //$query->dd();
        $records = static::getModelData($query, $model_id, $records_in_page, $with);

        if (isset($filters['menus_ids'])) {
            $records->sortBy($sort);
        }
        return $records;
    }

    /**
     * Get menus array for user
     *
     * @param int $iUsers_id
     * @return array Collection
     *
     */
    public static function emtGetUser(
        int $users_id=0,
        int $favorites = 0
    ) {
        $oMenus = static::emtGet(0,-1,
            [
                'menus.order' => 'asc',
                'menus.deep' => 'asc',
                'menus.description' => 'asc',
            ],
            [
                'users_id' => $users_id,
                'favorites' => $favorites,
                'level' => Auth::user()->roles->first()->level,
            ]
        );

        $aMenus = array();
        if ($oMenus->count()>0) {
            foreach ($oMenus as $oMenu) {

                if($oMenu->deep==1){
                    if (isset($aMenus[$oMenu->id]['submenu'])) {
                        $aMenus[$oMenu->id] = array_merge($oMenu->toArray(),$aMenus[$oMenu->id]);
                    } else {
                        $aMenus[$oMenu->id] = $oMenu->toArray();
                        $aMenus[$oMenu->id]['submenu'] = array();
                    }
                }
                if($oMenu->deep==2){
                    if (isset($aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id])) {
                        $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id] = array_merge($oMenu->toArray(),$aMenus[$oMenu->pmenus_id]);
                    } else {
                        $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id] = $oMenu->toArray();
                        $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id]['submenu'] = array();
                    }
                }
                // if($oMenu->deep==3){
                //     $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->pmenus_id]['submenu'][$oMenu->id] = $oMenu->attributes;
                //     $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->pmenus_id]['submenu'][$oMenu->id]['submenu'] = array();
                // }
            }
        }
        $aMenusResult = [];
        foreach ($aMenus as $index => $menu) {
            $aMenusResult[$index] = $menu;
            $aMenusResult[$index]['submenu'] = collect($menu['submenu'])->sortBy('order');
        }
        return collect($aMenusResult)->sortBy('order');
    }

    public function permission()
    {
        return $this->hasOne(Permission::class, 'model_id', 'id')
        ->where('model', 'App\\Models\\Menu');
    }
    /**
     * Users
     */
    public function users()
    {
        $relation = $this->hasManyThrough(ModelHasPermission::class, Permission::class, 'model_id', 'permission_id', 'id', 'id')
        ->where('permissions.model', 'App\\Models\\Menu');
        return($relation);
    }
    /**
     * Roles
     */
    public function roles()
    {
        $relation = $this->hasManyThrough(RoleHasPermission::class, Permission::class, 'model_id', 'permission_id', 'id', 'id')
        ->where('permissions.model', 'App\\Models\\Menu')->with('role');
        return($relation);
    }

}
