<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    // clock-out
    public function clock_in(Request $request)
    {
        date_default_timezone_set('Asia/Singapore');
        $user_id = Auth::id();

        $attendance_date = date('d-m-Y');
        $curtime = date('d-m-Y H:i:s');

        // अगर request में clock_in है तो वही, वरना current time
        $clock_in = $request->clock_in
            ? date('d-m-Y H:i:s', strtotime($request->clock_in))
            : $curtime;

        $clock_in_ip_address = $request->clock_in_ip_address ?? $request->ip();
        $clock_in_latitude = $request->clock_in_latitude ?? '';
        $clock_in_longitude = $request->clock_in_longitude ?? '';
        $clock_in_address = $request->clock_in_address ?? '';

        // पिछला attendance record चेक करो
        $last_record = DB::table('xin_attendance_time')
            ->where('employee_id', $user_id)
            ->orderByDesc('time_attendance_id')
            ->first();

        $total_rest = '';
        if ($last_record && $last_record->clock_out) {
            // पिछले Clock-Out से अब तक का अंतर निकालो (rest time)
            $cout = new \DateTime($last_record->clock_out);
            $cin = new \DateTime($curtime);

            $interval = $cin->diff($cout);
            $hours_in = $interval->format('%h');
            $minutes_in = $interval->format('%i');
            $total_rest = $hours_in.':'.$minutes_in;
        }

        // Insert नया clock-in
        $insert = [
            'employee_id' => $user_id,
            'attendance_date' => $attendance_date,
            'clock_in' => $clock_in,
            'clock_in_ip_address' => $clock_in_ip_address,
            'clock_in_latitude' => $clock_in_latitude,
            'clock_in_longitude' => $clock_in_longitude,
            'clock_in_address' => $clock_in_address,
            'time_late' => $clock_in,
            'early_leaving' => $clock_in,
            'overtime' => $clock_in,
            'total_rest' => $total_rest,
            'attendance_status' => 'Present',
            'clock_in_out' => 1,
        ];

        $time_attendance_id = DB::table('xin_attendance_time')->insertGetId($insert);

        if ($time_attendance_id) {
            $attendance_data = DB::table('xin_attendance_time')
                ->where('time_attendance_id', $time_attendance_id)
                ->first();

            $attendance_data->clock_in_time = date('h:i a', strtotime($attendance_data->clock_in));

            return response()->json([
                'status' => true,
                'message' => 'Clock-in Successful',
                'data' => $attendance_data,
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Failed to Clock In',
        ]);
    }

    // clock-out
    // isitata
    public function clock_out(Request $request)
    {
        // return $request->all();

        $user_id = Auth::user()->id;

        $time_attendance_id = $request->time_attendance_id;
        $attendance_date = date('d-m-Y');
        $clock_out = date('d-m-Y H:i:s', strtotime($request->clock_out)) ?? date('d-m-Y H:i:s');
        $clock_out_ip_address = $request->clock_out_ip_address ?? $request->ip();
        $clock_out_latitude = $request->clock_out_latitude ?? '';
        $clock_out_longitude = $request->clock_out_longitude ?? '';
        $clock_out_address = $request->clock_out_address ?? '';

        $xin_attendance_time = DB::table('xin_attendance_time')
            ->where('time_attendance_id', $time_attendance_id)
            ->first();

        if ($xin_attendance_time) {
            if ($xin_attendance_time->clock_in_out == 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'You have to Clock-In first',
                ]);
            } else {
                $attendance_data = DB::table('xin_attendance_time')
                    ->where('time_attendance_id', $time_attendance_id)
                    ->first();
                $user = DB::table('xin_employees')->where('user_id', $user_id)->first();
                $office_shift = DB::table('xin_office_shift')
                    ->where('office_shift_id', $user->office_shift_id)
                    ->limit(1)
                    ->get();
                $din_in = strtolower(date('l', strtotime($attendance_date))).'_in_time';
                $din_out = strtolower(date('l', strtotime($attendance_date))).'_out_time';

                $attendance_data->clock_in_time = date('h:i a', strtotime($attendance_data->clock_in));
                $attendance_data->clock_out_time = date('h:i a', strtotime($clock_out));

                // Full datetime ka difference lo
                $start = new \DateTime($attendance_data->clock_in);
                $end = new \DateTime($clock_out);

                $interval = $end->diff($start);

                // exit;
                // Total hours nikalne ka sahi tarika
                $totalHours = ($interval->days * 24) + $interval->h;
                $totalMinutes = $interval->i;
                $attendance_data->total_work = $totalHours.':'.str_pad($totalMinutes, 2, '0', STR_PAD_LEFT);

                $total_hours = $totalHours.':'.str_pad($totalMinutes, 2, '0', STR_PAD_LEFT);

                $update = [
                    'clock_out' => $clock_out,
                    'clock_out_ip_address' => $clock_out_ip_address,
                    'clock_out_latitude' => $clock_out_latitude,
                    'clock_out_longitude' => $clock_out_longitude,
                    'clock_out_address' => $clock_out_address,
                    'clock_in_out' => 0,
                    'attendance_status' => 'Present',
                    'early_leaving' => $start,
                    'overtime' => $start,
                    'total_work' => $total_hours,
                ];

                $result = DB::table('xin_attendance_time')
                    ->where('time_attendance_id', $time_attendance_id)
                    ->update($update);

                if ($result) {
                    // $attendance_data->total_work = $total_hours;
                    if ($office_shift) {
                        $day_in_value = $office_shift[0]->{$din_in};
                        $day_out_value = $office_shift[0]->{$din_out};
                        $total_day_value = ((float) $day_out_value - (float) $day_in_value) - 1;
                        if (((float) $total_hours - (float) $total_day_value) > 0) {
                            $data_overtime = [
                                'company_id' => $user->company_id,
                                'employee_id' => $user_id,
                                'overtime_date' => $attendance_date,
                                'in_time' => $attendance_data->clock_in,
                                'out_time' => $attendance_data->clock_out,
                                'total_hours' => $total_hours,
                                'status' => 1,
                            ];
                            DB::table('xin_employee_overtime')->insertGetId($data_overtime);
                        }
                    }

                    return response()->json([
                        'status' => true,
                        'message' => 'Clock-out Successfull',
                        'data' => $attendance_data,
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Failed',
                    ]);
                }
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => 'You have to Clock-In first',
            ]);
        }
    }

    // check clock in out status

    public function check_clock_in_out_status(Request $request)
    {
        // return $request->all();

        $user_id = Auth::user()->id;

        $attendance_date = date('d-m-Y');

        $xin_attendance_time = DB::table('xin_attendance_time')
            ->where('employee_id', $user_id)
            ->where('attendance_date', $attendance_date)
            ->orderBy('time_attendance_id', 'desc')
            ->first();

        if ($xin_attendance_time) {
            if ($xin_attendance_time->clock_in_out == 1) {
                $is_clock_in = 1;

                $time_attendance_id = $xin_attendance_time->time_attendance_id ?? '';
            } else {
                $is_clock_in = 0;
            }
        } else {
            $is_clock_in = 0;
        }

        return response()->json([
            'status' => true,
            'message' => 'Success',
            'is_clock_in' => $is_clock_in,
            'time_attendance_id' => $time_attendance_id ?? '',
        ]);
    }

    // monthly attendance

    public function monthly_attendance(Request $request)
    {
        // return $request->all();

        $user_id = Auth::user()->id;

        $year = $request->year;

        $xin_employees = DB::table('xin_employees')->where('user_id', $user_id)->first();

        $result = [];

        for ($m = 1; $m <= 12; ++$m) {
            $month = str_pad($m, 2, 0, STR_PAD_LEFT);

            $daysInMonth = cal_days_in_month(0, $month, $year);

            $pcount = 0;
            $acount = 0;
            $lcount = 0;

            for ($i = 1; $i <= $daysInMonth; ++$i) {
                $i = str_pad($i, 2, 0, STR_PAD_LEFT);

                // get date
                $attendance_date = $i.'-'.$month.'-'.$year;
                $get_day = strtotime($attendance_date);
                $day = date('l', $get_day);
                $office_shift_id = $xin_employees->office_shift_id;
                $attendance_status = '';

                // get holiday
                $h_date_chck = DB::table('xin_holidays')
                    ->where(function ($query) use ($attendance_date) {
                        $query->where(function ($query1) use ($attendance_date) {
                            $query1->where('start_date', '<=', $attendance_date);
                            $query1->where('end_date', '>=', $attendance_date);
                        })
                            ->orWhere(function ($query2) use ($attendance_date) {
                                $query2->where('start_date', $attendance_date)
                                    ->orWhere('end_date', $attendance_date);
                            });
                    })
                    ->limit(1)
                    ->get();

                $holiday_arr = [];

                if (count($h_date_chck) == 1) {
                    $h_date = DB::table('xin_holidays')
                        ->where(function ($query) use ($attendance_date) {
                            $query->where(function ($query1) use ($attendance_date) {
                                $query1->where('start_date', '<=', $attendance_date);
                                $query1->where('end_date', '>=', $attendance_date);
                            })
                                ->orWhere(function ($query2) use ($attendance_date) {
                                    $query2->where('start_date', $attendance_date)
                                        ->orWhere('end_date', $attendance_date);
                                });
                        })
                        ->limit(1)
                        ->get();

                    $begin = new \DateTime($h_date[0]->start_date);
                    $end = new \DateTime($h_date[0]->end_date);
                    $end = $end->modify('+1 day');

                    $interval = new \DateInterval('P1D');
                    $daterange = new \DatePeriod($begin, $interval, $end);

                    foreach ($daterange as $date) {
                        $holiday_arr[] = $date->format('d-m-Y');
                    }
                } else {
                    $holiday_arr[] = '99-99-99';
                }

                // get leave/employee
                $leave_date_chck = DB::table('xin_leave_applications')
                    ->where(function ($query) use ($attendance_date) {
                        $query->where('from_date', '<=', $attendance_date);
                        $query->where('to_date', '>=', $attendance_date);
                    })
                    ->where('employee_id', $user_id)
                    ->limit(1)
                    ->get();

                $leave_arr = [];

                if (count($leave_date_chck) == 1) {
                    $leave_date = DB::table('xin_leave_applications')
                        ->where(function ($query) use ($attendance_date) {
                            $query->where('from_date', '<=', $attendance_date);
                            $query->where('to_date', '>=', $attendance_date);
                        })
                        ->where('employee_id', $user_id)
                        ->limit(1)
                        ->get();

                    $begin1 = new \DateTime($leave_date[0]->from_date);
                    $end1 = new \DateTime($leave_date[0]->to_date);
                    $end1 = $end1->modify('+1 day');

                    $interval1 = new \DateInterval('P1D');
                    $daterange1 = new \DatePeriod($begin1, $interval1, $end1);

                    foreach ($daterange1 as $date1) {
                        $leave_arr[] = $date1->format('d-m-Y');
                    }
                } else {
                    $leave_arr[] = '99-99-99';
                }

                $office_shift = DB::table('xin_office_shift')
                    ->where('office_shift_id', $office_shift_id)
                    ->limit(1)
                    ->get();

                $check = DB::table('xin_attendance_time')
                    ->where('employee_id', $user_id)
                    ->where('attendance_date', $attendance_date)
                    ->limit(1)
                    ->get();

                if (count($check) > 0) {
                    $status = 'P';
                    ++$pcount;
                } else {
                    // get holiday events

                    if ($office_shift[0]->monday_in_time == '' && $day == 'Monday') {
                        $status = 'H';
                        $pcount += 0;
                    } elseif ($office_shift[0]->tuesday_in_time == '' && $day == 'Tuesday') {
                        $status = 'H';
                        $pcount += 0;
                    } elseif ($office_shift[0]->wednesday_in_time == '' && $day == 'Wednesday') {
                        $status = 'H';
                        $pcount += 0;
                    } elseif ($office_shift[0]->thursday_in_time == '' && $day == 'Thursday') {
                        $status = 'H';
                        $pcount += 0;
                    } elseif ($office_shift[0]->friday_in_time == '' && $day == 'Friday') {
                        $status = 'H';
                        $pcount += 0;
                    } elseif ($office_shift[0]->saturday_in_time == '' && $day == 'Saturday') {
                        $status = 'H';
                        $pcount += 0;
                    } elseif ($office_shift[0]->sunday_in_time == '' && $day == 'Sunday') {
                        $status = 'H';
                        $pcount += 0;
                    } elseif (in_array($attendance_date, $holiday_arr)) { // holiday
                        $status = 'H';
                        $pcount += 0;
                    } elseif (in_array($attendance_date, $leave_arr)) { // on leave
                        $status = 'L';
                        $pcount += 0;
                        ++$lcount;
                    } elseif (count($check) > 0) {
                        // $pcount += 1;
                    } else {
                        $status = 'A';
                        $pcount += 0;

                        $iattendance_date = strtotime($attendance_date);
                        $icurrent_date = strtotime(date('Y-m-d'));
                        if ($iattendance_date <= $icurrent_date) {
                            ++$acount;
                        } else {
                            $acount += 0;
                        }
                    }
                }
            }

            $attendance_data = [
                'leave_count' => $lcount,
                'present_count' => $pcount,
                'total_working_days' => $lcount + $pcount + $acount,
            ];

            $month_name = date('F', strtotime($attendance_date));

            $result[$month_name] = [
                'year' => $year,
                'month_name' => $month_name,
                'month' => $month,
                'attendance_data' => $attendance_data,
            ];
        }

        return response()->json([
            'status' => true,
            'message' => 'Monthly Attendance List',
            'data' => $result,
        ]);
    }

    // daily attendance

    public function daily_attendance(Request $request)
    {
        $user_id = Auth::user()->id;

        $year = (int) $request->year;
        $month = (int) $request->month;

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        $result = [];

        for ($d = 1; $d <= $daysInMonth; ++$d) {
            $day = str_pad($d, 2, '0', STR_PAD_LEFT);
            $monthFormatted = str_pad($month, 2, '0', STR_PAD_LEFT);

            $attendance_date = $day.'-'.$monthFormatted.'-'.$year;
            //  print_r($attendance_date);die;
            // fetch only if attendance exists
            $row = DB::table('xin_attendance_time')
                ->where('employee_id', $user_id)
                ->where('attendance_date', $attendance_date)
                ->select(
                    DB::raw('MIN(clock_in) as clock_in'),
                    DB::raw('MAX(clock_out) as clock_out')
                )
                ->first();

            // skip if no attendance
            if (!$row || (!$row->clock_in && !$row->clock_out)) {
                continue;
            }

            $result[] = [
                'day' => $day,
                'day_name' => date('D', strtotime($attendance_date)),
                'attendance_date' => $attendance_date,
                'clock_in' => $row->clock_in,
                'clock_out' => $row->clock_out,
                'clock_in_time' => $row->clock_in ? date('h:i a', strtotime($row->clock_in)) : '',
                'clock_out_time' => $row->clock_out ? date('h:i a', strtotime($row->clock_out)) : '',
            ];
        }

        $month_name = date('F', strtotime("01-$month-$year"));

        return response()->json([
            'status' => true,
            'message' => 'Daily Attendance List',
            'data' => [
                'year' => $year,
                'month' => $month,
                'month_name' => $month_name,
                'attendance_data' => $result,
            ],
        ]);
    }

    // check in timesheet details

    public function check_in_timesheet_details(Request $request)
    {
        // return $request->all();

        $user_id = Auth::user()->id;

        $attendance_date = date('d-m-Y', strtotime($request->attendance_date));

        $xin_attendance_time = DB::table('xin_attendance_time')
            ->where('employee_id', $user_id)
            ->where('attendance_date', $attendance_date)
            ->select('time_attendance_id', 'employee_id', 'attendance_date', 'clock_in')
            ->orderBy('clock_in', 'asc')
            ->get();

        foreach ($xin_attendance_time as $item) {
            $item->check_in_time = $item->clock_in ? date('h:i a', strtotime($item->clock_in)) : '';
        }

        $data = [
            'attendance_date' => date('d M, Y', strtotime($attendance_date)),
            'timesheet_details' => $xin_attendance_time,
        ];

        return response()->json([
            'status' => true,
            'messgae' => 'Check-In Timesheet',
            'data' => $data,
        ]);
    }

    // check out timesheet details

    public function check_out_timesheet_details(Request $request)
    {
        // return $request->all();

        $user_id = Auth::user()->id;

        $attendance_date = date('d-m-Y', strtotime($request->attendance_date));

        $xin_attendance_time = DB::table('xin_attendance_time')
            ->where('employee_id', $user_id)
            ->where('attendance_date', $attendance_date)
            ->select('time_attendance_id', 'employee_id', 'attendance_date', 'clock_out')
            ->orderBy('clock_out', 'asc')
            ->get();

        foreach ($xin_attendance_time as $item) {
            $item->check_out_time = $item->clock_out ? date('h:i a', strtotime($item->clock_out)) : '';
        }

        $data = [
            'attendance_date' => date('d M, Y', strtotime($attendance_date)),
            'timesheet_details' => $xin_attendance_time,
        ];

        return response()->json([
            'status' => true,
            'messgae' => 'Check-Out Timesheet',
            'data' => $data,
        ]);
    }

    // clock in from start task
    public static function start_task_clock_in($request_array)
    {
        date_default_timezone_set('Asia/Singapore');
        $user_id = Auth::id();

        $attendance_date = $request_array->attendance_date_m ?? date('d-m-Y');
        $curtime = date('d-m-Y H:i:s');

        $clock_in_time = $request_array->clock_in_m;
        $clock_in = Carbon::parse($attendance_date.' '.$clock_in_time);

        $clock_in_latitude = $request_array->latitude ?? '';
        $clock_in_longitude = $request_array->longitude ?? '';

        foreach ($request_array->employee_id_m as $emp_item) {
            // पिछला attendance record चेक करो
            $last_record = DB::table('xin_attendance_time')
                ->where('employee_id', $emp_item)
                ->orderByDesc('time_attendance_id')
                ->first();

            $total_rest = '';
            if ($last_record && $last_record->clock_out) {
                // पिछले Clock-Out से अब तक का अंतर निकालो (rest time)
                $cout = new \DateTime($last_record->clock_out);
                $cin = new \DateTime($curtime);

                $interval = $cin->diff($cout);
                $hours_in = $interval->format('%h');
                $minutes_in = $interval->format('%i');
                $total_rest = $hours_in.':'.$minutes_in;
            }

            // Insert नया clock-in
            $insert = [
                'employee_id' => $emp_item,
                'attendance_date' => $attendance_date,
                'clock_in' => $clock_in,
                'clock_in_latitude' => $clock_in_latitude,
                'clock_in_longitude' => $clock_in_longitude,
                'time_late' => $clock_in,
                'early_leaving' => $clock_in,
                'overtime' => $clock_in,
                'total_rest' => null,
                'attendance_status' => 'Present',
                'clock_in_out' => 1,
                'job_order_id' => $request_array->job_order_id,
                'sales_order_id' => $request_array->sales_order_id,
                'schedule_date' => $request_array->schedule_date,
            ];

            DB::table('xin_attendance_time')->insert($insert);
        }

        return true;
    }

    // clock out from end task
    public static function end_task_clock_out($request_array)
    {
        // return $request->all();

        $user_id = Auth::user()->id;

        $attendance_date = $request_array->attendance_date_m ?? date('d-m-Y');

        $clock_out_time = $request_array->clock_out_m;
        $clock_out = Carbon::parse($attendance_date.' '.$clock_out_time);

        $clock_out_latitude = $request_array->latitude ?? '';
        $clock_out_longitude = $request_array->longitude ?? '';

        $schedule_date = $request_array->schedule_date;
        $sales_order_id = $request_array->sales_order_id;

        foreach ($request_array->employee_id_m as $emp_item) {
            $xin_attendance_time = DB::table('xin_attendance_time')
                                        ->where('schedule_date', $schedule_date)
                                        ->where('sales_order_id', $sales_order_id)
                                        ->where('employee_id', $emp_item)
                                        ->first();

            if ($xin_attendance_time) {
                if ($xin_attendance_time->clock_in_out == 0) {
                    return false;
                } else {
                    $attendance_data = DB::table('xin_attendance_time')
                        ->where('time_attendance_id', $xin_attendance_time->time_attendance_id)
                        ->first();

                    $user = DB::table('xin_employees')->where('user_id', $emp_item)->first();
                    $office_shift = DB::table('xin_office_shift')
                        ->where('office_shift_id', $user->office_shift_id)
                        ->limit(1)
                        ->get();
                    $din_in = strtolower(date('l', strtotime($attendance_date))).'_in_time';
                    $din_out = strtolower(date('l', strtotime($attendance_date))).'_out_time';

                    $attendance_data->clock_in_time = date('h:i a', strtotime($attendance_data->clock_in));
                    $attendance_data->clock_out_time = date('h:i a', strtotime($clock_out));

                    // Full datetime ka difference lo
                    $start = new \DateTime($attendance_data->clock_in);
                    $end = new \DateTime($clock_out);

                    $interval = $end->diff($start);

                    // exit;
                    // Total hours nikalne ka sahi tarika
                    $totalHours = ($interval->days * 24) + $interval->h;
                    $totalMinutes = $interval->i;
                    $attendance_data->total_work = $totalHours.':'.str_pad($totalMinutes, 2, '0', STR_PAD_LEFT);

                    $total_hours = $totalHours.':'.str_pad($totalMinutes, 2, '0', STR_PAD_LEFT);

                    $update = [
                        'clock_out' => $clock_out,
                        'clock_out_latitude' => $clock_out_latitude,
                        'clock_out_longitude' => $clock_out_longitude,
                        'clock_in_out' => 0,
                        'attendance_status' => 'Present',
                        'early_leaving' => $start,
                        'overtime' => $start,
                        'total_work' => $total_hours,
                        'job_order_id' => $request_array->job_order_id,
                        'sales_order_id' => $request_array->sales_order_id,
                        'schedule_date' => $request_array->schedule_date,
                    ];

                    $result = DB::table('xin_attendance_time')
                        ->where('time_attendance_id', $xin_attendance_time->time_attendance_id)
                        ->update($update);

                    if ($result) {
                        // $attendance_data->total_work = $total_hours;
                        if ($office_shift) {
                            $day_in_value = $office_shift[0]->{$din_in};
                            $day_out_value = $office_shift[0]->{$din_out};
                            $total_day_value = ((float) $day_out_value - (float) $day_in_value) - 1;
                            if (((float) $total_hours - (float) $total_day_value) > 0) {
                                $data_overtime = [
                                    'company_id' => $user->company_id,
                                    'employee_id' => $emp_item,
                                    'overtime_date' => $attendance_date,
                                    'in_time' => $attendance_data->clock_in,
                                    'out_time' => $clock_out,
                                    'total_hours' => $total_hours,
                                    'status' => 1,
                                    'job_order_id' => $request_array->job_order_id,
                                    'sales_order_id' => $request_array->sales_order_id,
                                    'schedule_date' => $request_array->schedule_date,
                                ];
                                DB::table('xin_employee_overtime')->insert($data_overtime);
                            }
                        }
                    }
                }
            }
        }

        return true;
    }
}
