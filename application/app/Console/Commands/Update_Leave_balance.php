<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Update_Leave_balance extends Command
{
    // Command name
    protected $signature = 'my:update_Leave_balance';

    // Command description
    protected $description = 'This is a test cron job';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Your logic here

        date_default_timezone_set('Asia/Kolkata');

        // Security check
        

        // Get all employees
        $employees = DB::table('xin_employees')->get();

        foreach ($employees as $em) {
            // get_leave_table_data_item equivalent
            $leaveData = DB::table('xin_leave_table_line_item')->where('main_id', $em->leave_assing)->get();

            foreach ($leaveData as $da) {
                $resultLeave = $this->getEmployeeLeaveById_leave_id($da->leave_type, Carbon::now()->subMonth()->format('Y'), $em->user_id);
                $crried_leave = 0;
                if (!empty($resultLeave->remain_leave)) {
                    $crried_leave = $resultLeave->remain_leave;
                }
                
                $dateOfJoining = Carbon::parse($em->date_of_joining);
                $currentDate = Carbon::now();
                $intervalYears = $dateOfJoining->diffInYears($currentDate);

                $joiningYearLeaves = (int) $intervalYears * (int) $da->anual_encrement;
                $entitledLeaves = (int) $joiningYearLeaves + (int) $da->entitlement;

                $finalLeaves = ($entitledLeaves <= $da->m_leave_limit) ? $entitledLeaves : $da->m_leave_limit;

                $updateData = [
                    'leave_type_id' => $da->leave_type,
                    'employee_id' => $em->user_id,
                    'leave_year' => now()->year,
                    'no_of_leaves' => $finalLeaves,
                    'balance_leave' => $finalLeaves,
                    'updates_year' => now()->year,
                    'carried_leave' => ($crried_leave >= $da->carried_forward) ? $da->carried_forward : $crried_leave,
                    'remain_leave' => $finalLeaves,
                    'balance_leave_check' => $finalLeaves,
                    'is_encashable' => $da->is_encashable,
                    'is_prorated' => $da->is_prorated,
                ];

                $this->updateEmployeeLeave($updateData);
            }

            // Birthday Leave
            if ($em->date_of_birth) {
                $this->getEmployeeLeaveById_leave_id_delete_birthday(31, $em->user_id);

                $birthdayLeave = [
                    'leave_type_id' => 31,
                    'employee_id' => $em->user_id,
                    'leave_year' => now()->year,
                    'no_of_leaves' => 1,
                    'balance_leave' => 1,
                    'carried_leave' => 0,
                    'remain_leave' => 1,
                    'balance_leave_check' => 1,
                ];

                DB::table('xin_employee_year_leave')->insert($birthdayLeave);
            }
        }
        Log::info('Attendance Updated:');
    }

    public function getEmployeeLeaveById_leave_id(int $id, int $year, int $employee_id)
    {
        return DB::table('xin_employee_year_leave as l')
            ->select(
                'l.id',
                'l.leave_type_id',
                'l.employee_id',
                'l.leave_year',
                'l.no_of_leaves',
                't.type_name',
                'l.balance_leave',
                'l.*'
            )
            ->join('xin_leave_type as t', 'l.leave_type_id', '=', 't.leave_type_id')
            ->where('l.leave_type_id', $id)
            ->where('l.leave_year', $year)
            ->where('l.employee_id', $employee_id)
            ->first();
    }

    public function updateEmployeeLeave(array $data)
    {
        $query = DB::table('xin_employee_year_leave')
        ->where('employee_id', $data['employee_id'])
        ->where('leave_type_id', $data['leave_type_id']);

        // check record exist or not
        $exists = $query->exists();

        if ($exists) {
            // 🔥 DELETE old record
            $query->delete();

            // 🔥 INSERT new record
        }

        return DB::table('xin_employee_year_leave')->insert([
            'employee_id' => $data['employee_id'],
            'leave_type_id' => $data['leave_type_id'],
            'leave_year' => $data['leave_year'],
            'no_of_leaves' => $data['no_of_leaves'],
            'balance_leave' => $data['balance_leave'],
            'balance_leave_check' => $data['balance_leave_check'],
            'carried_leave' => $data['carried_leave'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function getEmployeeLeaveById_leave_id_delete_birthday($type_id, int $id)
    {
        return DB::table('xin_employee_year_leave')
            ->where('employee_id', $id)
            ->where('leave_type_id', $type_id)
            ->delete();
    }
}
