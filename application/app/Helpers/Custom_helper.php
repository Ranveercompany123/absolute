<?php

use Illuminate\Support\Facades\DB;


    function check_working_day($office_id, $company_id, $day)
    {
        $column = $day . '_in_time';

        $result = DB::table('xin_office_shift')
            ->where('office_shift_id', $office_id)
            ->where('company_id', $company_id)
            ->select($column)
            ->first();

        return !empty($result) && $result->$column ? true : false;
    }

