<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class Select extends Model
{

    public static function get_day($d) {
        $aDays = [
            1 => ['es' => 'Lunes', 'en' => 'Monday'],
            2 => ['es' => 'Martes', 'en' => 'Tuesday'],
            3 => ['es' => 'Miércoles', 'en' => 'Wednesday'],
            4 => ['es' => 'Jueves', 'en' => 'Thursday'],
            5 => ['es' => 'Viernes', 'en' => 'Friday'],
            6 => ['es' => 'Sábado', 'en' => 'Saturday'],
            7 => ['es' => 'Domingo', 'en' => 'Sunday'],
        ];
        return ['value' => $d, "option" => $aDays[$d][app()->getLocale()]];
    }

    /**
     * Get select.
     *
     * @param string $vcSelect
     * @param string $vcParameter1
     * @param string $vcParameter2
     * @param string $vcParameter3
     * @param string $vcParameter4
     * @return mixed Colletion
     *
     */
    public static function emtGet(
        string $vcSelect,
        $vcParameter1 = '',
        $vcParameter2 = '',
        $vcParameter3 = '',
        $vcParameter4 = ''
    ) {

        $oSelect = null;

        switch ($vcSelect) {
            case "elections":
                $oSelect = Election::select('elections.id as value', 'elections.name as option')
                    ->when(!empty($vcParameter1), function ($query) use ($vcParameter1) {
                        $query->where('active', $vcParameter1);
                    })
                    ->orderBy('elections.name', 'asc')
                    ->get()->toArray();
                break;
            case "months":
                $oSelect = [
                    ["value" => 1, "option" => "Enero"], ["value" => 2, "option" => "Febrero"], ["value" => 3, "option" => "Marzo"],
                    ["value" => 4, "option" => "Abril"], ["value" => 5, "option" => "Mayo"], ["value" => 6, "option" => "Junio"],
                    ["value" => 7, "option" => "Julio"], ["value" => 8, "option" => "Agosto"], ["value" => 9, "option" => "Septiembre"],
                    ["value" => 10, "option" => "Octubre"], ["value" => 11, "option" => "Noviembre"], ["value" => 12, "option" => "Diciembre"]
                ];
                break;
            case "roles":
                $oSelect = Role::select('id as value', 'description->'.app()->getLocale().' as option')
                    ->when(!empty($vcParameter1), function ($query) use ($vcParameter1) {
                        $query->where('level', '<=', $vcParameter1);
                    })
                    ->orderBy('level', 'asc')
                    ->get()->toArray();
                break;
            case "tables":
                $oSelect = Table::select('tables.id as value', 'tables.name as option')
                    ->when(!empty($vcParameter1), function ($query) use ($vcParameter1) {
                        $query->whereNotIn('tables.id', $vcParameter1);
                    })
                    ->orderBy('tables.name', 'asc')
                    ->get()->toArray();
                break;
            case "users":
                $oSelect = User::select('users.id as value', 'users.name as option')
                    ->when(!empty($vcParameter1), function ($query) use ($vcParameter1) {
                        $query->whereNotIn('users.id', $vcParameter1);
                    })
                    ->where('users.active', 1)
                    ->orderBy('users.name', 'asc')
                    ->get()->toArray();
                break;
            case "users_active":
                $oSelect = [
                    ["value" => 0, "option" => "No activos"],
                    ["value" => 1, "option" => "Activos"]
                ];
                break;
            case "vote_options":
                $oSelect = [
                    ["value" => 1, "option" => "SI"],
                    ["value" => 0, "option" => "NO"]
                ];
                break;
            case "weekdays":
                $a = array(1, 2, 3, 4, 5, 6, 7);
                $oSelect = array_map("static::get_day", $a);
                break;
            case "years":
                $iYear = date("Y");
                $iPre = $iYear - (($vcParameter1 != '') ? $vcParameter1 : 5);
                $iPos = $iYear + (($vcParameter2 != '') ? $vcParameter2 : 5);

                for ($i = $iPre; $i <= $iPos; $i++) {
                    $oSelect[] = ["value" => $i, "option" => $i];
                }
                break;
        }

        return $oSelect;
    }
}
