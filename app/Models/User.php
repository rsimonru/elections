<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
    /**
     * Get users
     *
     * @param int $model_id
     * @param int $iRecordsInPage
     * @param array $aSort (attribute => 'asc'/'desc')
     * @param array $filters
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

        $query = static::select('users.*')
        ->when($model_id>0, function($query) use ($model_id) {
            return $query->where('users.id', $model_id);
        });

        $query = static::dlApplyFilters($query, $filters);

        foreach ($sort as $key => $value) {
            $query->orderBy($key, $value);
        }
        //dd($query->toSql());
        return static::getModelData($query, $model_id, $records_in_page, $with);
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
        $query->when(isset($filters['active']) && ($filters['active'] == 1 || $filters['active'] == 0), function($query) use ($filters) {
            return $query->where('users.active', $filters['active']);
        })
        ->when(isset($filters['user']) && !empty($filters['user']), function($query) use ($filters) {
            return $query->where(function ($query) use ($filters) {
                $query->where('users.email', 'like', '%'.$filters['user'].'%')
                ->orWhere('users.name', 'like', '%'.$filters['user'].'%');
            });
        });
        return $query;
    }
    public function emtGetMenus($favorites = false)
    {
        $permissions = $this->getAllPermissions();
        $permissions = $permissions->where('class', 'model')->where('model', "App\\Models\\Menu");

        $menus_ids = [];
        if (length($permissions) > 0) {
            $menus_ids = array_keys($permissions->keyBy('model_id')->toArray());
        }

        $oMenus = Menu::emtGet(
            0,
            -1,
            [
                ['order', 'asc'],
                ['deep', 'asc'],
                ['description', 'asc'],
            ],
            [
                'menus_ids' => $menus_ids,
                'favorites' => $favorites,
                'level' => $this->level,
                'active' => true,
            ],
            []
        );

        $aMenus = array();
        if ($oMenus->count() > 0) {
            foreach ($oMenus as $oMenu) {

                if ($oMenu->deep == 1) {
                    if (isset($aMenus[$oMenu->id]['submenu'])) {
                        $aMenus[$oMenu->id] = array_merge($oMenu->toArray(), $aMenus[$oMenu->id]);
                    } else {
                        $aMenus[$oMenu->id] = $oMenu->toArray();
                        $aMenus[$oMenu->id]['submenu'] = array();
                    }
                }
                if ($oMenu->deep == 2) {
                    if (isset($aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id])) {
                        $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id] = array_merge($oMenu->toArray(), $aMenus[$oMenu->pmenus_id]);
                    } else {
                        $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id] = $oMenu->toArray();
                        $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id]['submenu'] = array();
                    }
                }
                // if($oMenu->deep==3){
                //     $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->pmenus_id]['submenu'][$oMenu->id] = $oMenu->toArray();
                //     $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->pmenus_id]['submenu'][$oMenu->id]['submenu'] = array();
                // }
            }
        }
        //dd($aMenus);
        $aMenusResult = [];
        foreach ($aMenus as $index => $menu) {
            $aMenusResult[$index] = $menu;
            $aMenusResult[$index]['submenu'] = collect($menu['submenu'])->sortBy('order');
        }
        return collect($aMenusResult)->sortBy('order');
    }
}
