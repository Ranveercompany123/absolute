<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AttendanceUpdate extends Command
{
    protected $signature = 'my:attendance_update';
    protected $description = 'Update attendance, leaves and overtime';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        date_default_timezone_set('Asia/Kolkata');

        $employees = DB::table('xin_employees')->get();
        $today = Carbon::today();
        $todayFormatted = $today->format('d-m-Y'); // ✅ हमेशा Y-m-d format में

        $dayName = strtolower($today->format('l'));

        foreach ($employees as $em) {
            if ($em->employee_type != 2) {
                continue;
            }
            // Attendance check
            $check = DB::table('xin_attendance_time')
                ->where('employee_id', $em->user_id)
                ->whereDate('attendance_date', $todayFormatted)
                ->get();

            // Holiday check
            $holiday = DB::table('xin_holidays')
            ->where(function ($query) use ($todayFormatted) {
                $query->whereRaw('? between start_date and end_date', [$todayFormatted])
                ->orWhereDate('start_date', $todayFormatted)
                ->orWhereDate('end_date', $todayFormatted);
            })
                ->first();

            // Absent Leave
            if ($check->isEmpty() && $this->check_working_day($em->office_shift_id, $em->company_id, $dayName) && empty($holiday)) {
                $exists = DB::table('xin_leave_applications')
                    ->where('employee_id', $em->user_id)
                    ->whereDate('from_date', $todayFormatted)
                    ->where('leave_type_id', 26)
                    ->exists();

                if (!$exists) {
                    DB::table('xin_leave_applications')->insert([
                        'employee_id' => $em->user_id,
                        'company_id' => $em->company_id,
                        'leave_type_id' => 26,
                        'from_date' => $todayFormatted,
                        'to_date' => $todayFormatted,
                        'applied_on' => Carbon::now()->format('Y-m-d H:i:s'),
                        'reason' => 'Absent',
                        'remarks' => '',
                        'leave_attachment' => '',
                        'status' => 1,
                        'is_notify' => 1,
                        'is_half_day' => 0,
                        'created_at' => now(),
                    ]);
                }
            }

            // Total hours worked
            $total_seconds = DB::table('xin_attendance_time')
                ->where('employee_id', $em->user_id)
                ->whereDate('attendance_date', $todayFormatted)
                ->sum(DB::raw('TIME_TO_SEC(total_work)'));

            $total_work = gmdate('H:i', (int) $total_seconds);

            // Overtime check
            $expected_ot_hours = $this->check_working_day_hour_ot($em->office_shift_id, $em->company_id, $dayName);
            if (!$check->isEmpty() && $expected_ot_hours && self::compareTime($total_work, $expected_ot_hours)) {
                $attendance = DB::table('xin_attendance_time')
                    ->where('employee_id', $em->user_id)
                    ->whereDate('attendance_date', $todayFormatted)
                    ->first();

                if ($attendance) {
                    $clock_in = $attendance->clock_in ? Carbon::parse($attendance->clock_in)->format('h:i a') : null;
                    $clock_out = $attendance->clock_out ? Carbon::parse($attendance->clock_out)->format('h:i a') : null;

                    $exists = DB::table('xin_employee_overtime')
                        ->where('employee_id', $em->user_id)
                        ->whereDate('overtime_date', $todayFormatted)
                        ->exists();

                    if (!$exists) {
                        DB::table('xin_employee_overtime')->insert([
                            'company_id' => $em->company_id,
                            'employee_id' => $em->user_id,
                            'overtime_date' => $todayFormatted,
                            'in_time' => $clock_in,
                            'out_time' => $clock_out,
                            'total_hours' => $this->subtractTime($expected_ot_hours, $total_work),
                            'status' => 1,
                        ]);
                    }
                }
            }
        }
        Log::info('Leave Updated:');
    }

    private function check_working_day($office_id, $company_id, $day)
    {
        $column = $day.'_in_time';

        $result = DB::table('xin_office_shift')
            ->where('office_shift_id', $office_id)
            ->where('company_id', $company_id)
            ->select($column)
            ->first();

        return !empty($result) && $result->$column ? true : false;
    }

    private function check_working_day_hour($office_id, $company_id, $day)
    {
        $result = DB::table('xin_office_shift')
            ->select("{$day}_in_time as in_time", "{$day}_out_time as out_time")
            ->where('office_shift_id', $office_id)
            ->where('company_id', $company_id)
            ->first();

        if ($result && $result->in_time && $result->out_time) {
            $inTime = \DateTime::createFromFormat('H:i', $result->in_time);
            $outTime = \DateTime::createFromFormat('H:i', $result->out_time);

            if ($inTime && $outTime) {
                $interval = $inTime->diff($outTime);
                $totalMinutes = ($interval->h * 60) + $interval->i;

                return sprintf('%02d:%02d', floor($totalMinutes / 60), $totalMinutes % 60);
            }
        }

        return false;
    }

    private function check_working_day_hour_ot($office_id, $company_id, $day)
    {
        $result = DB::table('xin_office_shift')
            ->select("{$day}_in_time as in_time", "{$day}_out_time as out_time")
            ->where('office_shift_id', $office_id)
            ->where('company_id', $company_id)
            ->first();

        if ($result && $result->in_time && $result->out_time) {
            $inTime = \DateTime::createFromFormat('H:i', $result->in_time);
            $outTime = \DateTime::createFromFormat('H:i', $result->out_time);

            if ($inTime && $outTime) {
                $interval = $inTime->diff($outTime);
                $totalMinutes = ($interval->h * 60) + $interval->i;
                $totalMinutes = max(0, $totalMinutes - 60); // lunch break

                return sprintf('%02d:%02d', floor($totalMinutes / 60), $totalMinutes % 60);
            }
        }

        return false;
    }

    public static function compareTime($val1, $val2)
    {
        $t1 = \DateTime::createFromFormat('H:i', $val1);
        $t2 = \DateTime::createFromFormat('H:i', $val2);

        if ($t1 && $t2) {
            return $t1 > $t2;
        }

        return false;
    }

    private function subtractTime($expected, $actual)
    {
        if (!$expected || !$actual) {
            return '00:00';
        }

        $expectedDt = \DateTime::createFromFormat('H:i', $expected);
        $actualDt = \DateTime::createFromFormat('H:i', $actual);

        if ($expectedDt && $actualDt) {
            $interval = $expectedDt->diff($actualDt);

            return $interval->format('%H:%I');
        }

        return '00:00';
    }
}
