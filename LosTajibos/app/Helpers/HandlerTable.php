<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class HandlerTable
{
    public static function GET_HEADERS(string $NAME_TABLE): array
    {
        $columns = DB::select("SHOW COLUMNS FROM {$NAME_TABLE}");
        $headers = array_map(function ($column) {
            return $column->Field;
        }, $columns);
        return [
            array_fill_keys($headers, "")
        ];
    }
}
