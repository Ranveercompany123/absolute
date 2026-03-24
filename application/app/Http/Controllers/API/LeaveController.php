<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class LeaveController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('Asia/Singapore');
    }

    // leave list

    public function leave_list(Request $request)
    {
        $user_id = Auth::user()->id;

        $xin_leave_applications = DB::table('xin_leave_applications')
            ->where('xin_leave_applications.employee_id', $user_id)
            ->leftJoin('xin_leave_type', 'xin_leave_applications.leave_type_id', '=', 'xin_leave_type.leave_type_id')
            ->select('xin_leave_applications.*', 'xin_leave_type.type_name')
            ->orderBy('xin_leave_applications.created_at', 'desc')
            ->get();

        if (!$xin_leave_applications->isEmpty()) {
            foreach ($xin_leave_applications as $item) {
                if ($item->from_date == $item->to_date) {
                    $item->leave_full_date = date('D, d M Y', strtotime($item->from_date));
                } else {
                    $item->leave_full_date = date('D, d M Y', strtotime($item->from_date)).' - '.date('D, d M Y', strtotime($item->to_date));
                }

                if ($item->status == 1) {
                    $item->status = 'Pending';
                } elseif ($item->status == 2) {
                    $item->status = 'Approved';
                } elseif ($item->status == 3) {
                    $item->status = 'Cancelled';
                }

                $item->leave_attachment_file_path = $item->leave_attachment ? asset('/hrms/uploads/leave/'.$item->leave_attachment) : '';
            }

            return response()->json([
                'status' => true,
                'message' => 'Leave List',
                'data' => $xin_leave_applications,
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Leave Not Found',
                'data' => [],
            ]);
        }
    }

    // leave type

    // public function leave_type()
    // {
    //     $user_id = Auth::user()->id;

    //     $result = DB::table('xin_employee_year_leave')
    //         ->join('xin_leave_type', 'xin_employee_year_leave.leave_type_id', '=', 'xin_leave_type.leave_type_id')
    //         ->where('xin_employee_year_leave.employee_id', $user_id)
    //         ->select('xin_leave_type.leave_type_id', 'xin_leave_type.type_name', 'xin_employee_year_leave.balance_leave')
    //         ->get();

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Leave Type List',
    //         'data' => $result,
    //     ]);
    // }

    public function leave_validation($employee_id, $start_date, $end_date)
    {
        $shift = DB::table('xin_employees')
            ->join('xin_office_shift', 'xin_employees.office_shift_id', '=', 'xin_office_shift.office_shift_id')
            ->select('xin_office_shift.*', 'xin_office_shift.office_shift_id')
            ->where('xin_employees.user_id', $employee_id)
            ->first();
        $start = Carbon::parse($start_date);
        $end = Carbon::parse($end_date);

        $daysMap = [
            'Monday' => 'monday_in_time',
            'Tuesday' => 'tuesday_in_time',
            'Wednesday' => 'wednesday_in_time',
            'Thursday' => 'thursday_in_time',
            'Friday' => 'friday_in_time',
            'Saturday' => 'saturday_in_time',
            'Sunday' => 'sunday_in_time',
        ];

        $no_of_days = [];

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $dayName = $date->format('l');

            if (!empty($shift->{$daysMap[$dayName]})) {
                $no_of_days[] = $date->format('Y-m-d');
            }
        }

        return count($no_of_days);
    }

    public function leave_type()
    {
        $employeeId = Auth::user()->id;

        $user = DB::table('xin_employees')->where('user_id', $employeeId)->first();

        $officeShift = DB::table('xin_office_shift')
            ->where('office_shift_id', $user->office_shift_id)
            ->first();

        $query = DB::table('xin_employee_year_leave as l')
            ->join('xin_leave_type as t', 'l.leave_type_id', '=', 't.leave_type_id')
            ->select(
                'l.id',
                'l.leave_type_id',
                'l.employee_id',
                'l.leave_year',
                'l.no_of_leaves',
                'l.balance_leave_check',
                'l.balance_leave',
                't.type_name',
                'l.is_encashable',
                'l.is_prorated'
            )
            ->where('l.leave_year', date('Y'))
            ->where('l.employee_id', $employeeId);

        $leaveTypes = $query->get();
        $data = [];

        foreach ($leaveTypes as $leaveType) {
            /* ----------------------------------
             * TAKEN LEAVES
             * ---------------------------------- */
            $appliedLeaves = DB::table('xin_leave_applications')
                ->where('employee_id', $employeeId)
                ->where('leave_type_id', $leaveType->leave_type_id)
                ->whereYear(DB::raw('STR_TO_DATE(from_date,"%d-%m-%Y")'), date('Y'))
                ->get();

            $leavesTaken = 0;

            foreach ($appliedLeaves as $leave) {
                $start = Carbon::createFromFormat('d-m-Y', $leave->from_date);
                $end = Carbon::createFromFormat('d-m-Y', $leave->to_date);

                $period = CarbonPeriod::create($start, $end);

                $leaveDays = 0;

                foreach ($period as $date) {
                    $day = strtolower($date->format('l'));

                    if (!empty($officeShift->{$day.'_in_time'})) {
                        ++$leaveDays;
                    }
                }

                // Half day logic
                if ($leave->is_half_day == 1) {
                    $leavesTaken += ($leaveDays / 2);
                } else {
                    $leavesTaken += $leaveDays;
                }
            }

            /* ----------------------------------
             * LEAVE POLICY
             * ---------------------------------- */
            $currentYear = DB::table('xin_employee_year_leave')
                ->where('employee_id', $employeeId)
                ->where('leave_type_id', $leaveType->leave_type_id)
                ->where('leave_year', date('Y'))
                ->first();

            $previousYear = DB::table('xin_employee_year_leave')
                ->where('employee_id', $employeeId)
                ->where('leave_type_id', $leaveType->leave_type_id)
                ->where('leave_year', date('Y') - 1)
                ->first();

            $settings = DB::table('xin_system_setting')->where('setting_id', 1)->first();

            $typeName = $leaveType->type_name;

            /* ----------------------------------
             * PRORATED LOGIC
             * ---------------------------------- */
            if ($settings->module_prorated_leave == 'yes' && $leaveType->is_prorated == 'Yes') {
                $joiningDate = Carbon::parse($user->date_of_joining);
                $today = Carbon::today();

                $yearStart = Carbon::create(date('Y'), 1, 1);

                $startDate = $joiningDate->greaterThan($yearStart)
                    ? $joiningDate
                    : $yearStart;

                $workedDays = $startDate->diffInDays($today) + 1;

                $daysInYear = $today->isLeapYear() ? 366 : 365;

                $yearlyLeave = $currentYear->no_of_leaves ?? 0;

                // ✅ CI same logic
                $earnedLeave = ceil(($yearlyLeave / $daysInYear) * $workedDays);

                $carry = $previousYear->remain_leave ?? 0;

                // ✅ NO subtraction here (IMPORTANT)
                $remaining = $earnedLeave + $carry;
            } else {
                // ✅ non-prorated me hi minus hota hai
                $total = $currentYear->balance_leave_check ?? 0;

                $remaining = $total - $leavesTaken;
            }
            /* ----------------------------------
             * SAFETY CHECK
             * ---------------------------------- */
            $maxAllowed = ($currentYear->balance_leave ?? 0)
                + ($previousYear->remain_leave ?? 0);

            if ($remaining > $maxAllowed) {
                $remaining = $currentYear->balance_leave ?? 0;
            }

            if ($remaining > 0) {
                $data[] = [
                    'leave_type_id' => $leaveType->leave_type_id,
                    'type_name' => $typeName,
                    'remaining' => round($remaining, 2),
                    'balance_leave' => round($remaining, 2),
                ];
            }
        }

        return $data;
    }

    public function getLeaveTypesWithBalance($employeeId, $type_id = null)
    {
        $user = DB::table('xin_employees')->where('user_id', $employeeId)->first();

        $officeShift = DB::table('xin_office_shift')
            ->where('office_shift_id', $user->office_shift_id)
            ->first();

        $query = DB::table('xin_employee_year_leave as l')
            ->join('xin_leave_type as t', 'l.leave_type_id', '=', 't.leave_type_id')
            ->select(
                'l.id',
                'l.leave_type_id',
                'l.employee_id',
                'l.leave_year',
                'l.no_of_leaves',
                'l.balance_leave_check',
                'l.balance_leave',
                't.type_name',
                'l.is_encashable',
                'l.is_prorated'
            )
            ->where('l.leave_year', date('Y'))
            ->where('l.employee_id', $employeeId);

        if (!empty($type_id)) {
            $query->where('l.leave_type_id', $type_id);
        }
        $leaveTypes = $query->get();
        $data = [];

        foreach ($leaveTypes as $leaveType) {
            /* ----------------------------------
             * TAKEN LEAVES
             * ---------------------------------- */
            $appliedLeaves = DB::table('xin_leave_applications')
                ->where('employee_id', $employeeId)
                ->where('leave_type_id', $leaveType->leave_type_id)
                ->whereYear(DB::raw('STR_TO_DATE(from_date,"%d-%m-%Y")'), date('Y'))
                ->get();

            $leavesTaken = 0;

            foreach ($appliedLeaves as $leave) {
                $start = Carbon::createFromFormat('d-m-Y', $leave->from_date);
                $end = Carbon::createFromFormat('d-m-Y', $leave->to_date);

                $period = CarbonPeriod::create($start, $end);

                $leaveDays = 0;

                foreach ($period as $date) {
                    $day = strtolower($date->format('l'));

                    if (!empty($officeShift->{$day.'_in_time'})) {
                        ++$leaveDays;
                    }
                }

                // Half day logic
                if ($leave->is_half_day == 1) {
                    $leavesTaken += ($leaveDays / 2);
                } else {
                    $leavesTaken += $leaveDays;
                }
            }

            /* ----------------------------------
             * LEAVE POLICY
             * ---------------------------------- */
            $currentYear = DB::table('xin_employee_year_leave')
                ->where('employee_id', $employeeId)
                ->where('leave_type_id', $leaveType->leave_type_id)
                ->where('leave_year', date('Y'))
                ->first();

            $previousYear = DB::table('xin_employee_year_leave')
                ->where('employee_id', $employeeId)
                ->where('leave_type_id', $leaveType->leave_type_id)
                ->where('leave_year', date('Y') - 1)
                ->first();

            $settings = DB::table('xin_system_setting')->where('setting_id', 1)->first();

            $typeName = $leaveType->type_name;

            /* ----------------------------------
             * PRORATED LOGIC
             * ---------------------------------- */
            if ($settings->module_prorated_leave == 'yes' && $leaveType->is_prorated == 'Yes') {
                $joiningDate = Carbon::parse($user->date_of_joining);
                $today = Carbon::today();

                $yearStart = Carbon::create(date('Y'), 1, 1);

                $startDate = $joiningDate->greaterThan($yearStart)
                    ? $joiningDate
                    : $yearStart;

                $workedDays = $startDate->diffInDays($today) + 1;

                $daysInYear = $today->isLeapYear() ? 366 : 365;

                $yearlyLeave = $currentYear->no_of_leaves ?? 0;

                // ✅ CI same logic
                $earnedLeave = ceil(($yearlyLeave / $daysInYear) * $workedDays);

                $carry = $previousYear->remain_leave ?? 0;

                // ✅ NO subtraction here (IMPORTANT)
                $remaining = $earnedLeave + $carry;
            } else {
                // ✅ non-prorated me hi minus hota hai
                $total = $currentYear->balance_leave_check ?? 0;

                $remaining = $total - $leavesTaken;
            }
            /* ----------------------------------
             * SAFETY CHECK
             * ---------------------------------- */
            $maxAllowed = ($currentYear->balance_leave ?? 0)
                + ($previousYear->remain_leave ?? 0);

            if ($remaining > $maxAllowed) {
                $remaining = $currentYear->balance_leave ?? 0;
            }

            if ($remaining > 0) {
                $data[] = [
                    'leave_type_id' => $leaveType->leave_type_id,
                    'type_name' => $typeName,
                    'remaining' => round($remaining, 2),
                ];
            }
        }

        return $data;
    }
    // apply leave

    public function apply_leave(Request $request)
    {
        $user_id = Auth::user()->id;

        try {
            $validator = Validator::make(
                $request->all(),
                [
                    'leave_type_id' => 'required|exists:xin_leave_type,leave_type_id',
                    'leave_reason' => 'nullable',
                    'start_date' => 'required|date',
                    'am_pm' => 'required_with:half_day_leave|in:am,pm',

                    'end_date' => 'required|date',
                    'half_day_leave' => 'nullable',
                    'remarks' => 'nullable',
                    'leave_attachment' => 'nullable',
                ],
                [],
                [
                    'leave_type_id' => 'Leave Type',
                    'leave_reason' => 'Leave Reason',
                    'start_date' => 'Start Date',
                    'end_date' => 'End date',
                    'am_pm' => 'am / pm please select',
                    'half_day_leave' => 'Half day leave',
                    'remarks' => 'Remarks',
                    'leave_attachment' => 'Leave Attachment',
                ]
            );

            if ($validator->fails()) {
                $error = $validator->errors()->all();

                foreach ($error as $item) {
                    return response()->json(['status' => false, 'message' => $item]);
                }
            } else {
                if ($request->hasFile('leave_attachment')) {
                    $leave_attachment = $request->file('leave_attachment');
                    $ext = $leave_attachment->extension();
                    $leave_attachment_file = 'leave_'.rand(100000000, 99999999999).date('YmdHis').'.'.$ext;
                    $leave_attachment->move('hrms/uploads/leave', $leave_attachment_file);
                } else {
                    $leave_attachment_file = '';
                }
                $datetime1 = Carbon::parse($request->start_date);
                $datetime2 = Carbon::parse($request->end_date);
                $today = Carbon::today();
                $start = Carbon::parse($request->start_date);
                $end = Carbon::parse($request->end_date);
                $xin_employees = DB::table('xin_employees')->where('user_id', $user_id)->first();
                $dob_month = date('m', strtotime($xin_employees->date_of_birth ?? date('d-m-Y'))); // birth month
                $leave_month = date('m', strtotime($request->start_date)); // applied leave month

                if ($datetime1->year != $datetime2->year) {
                    return response()->json([
                        'status' => false,

                        'message' => "Can't apply between dates of two calendar years ({$datetime1->year})",
                    ]);
                }
                /* ❌ 2. Past date not allowed */
                if ($datetime1->lt($today)) {
                    return response()->json([
                        'status' => false,
                        'message' => 'You cannot apply leave for past dates',
                    ]);
                }

                if ($end->lt($start)) {
                    return response()->json([
                        'status' => false,
                        'message' => 'End date cannot be earlier than start date',
                    ]);
                }
                if ($request->leave_type_id == 31) {
                    if ($leave_month != $dob_month) {
                        return response()->json([
                            'status' => false,
                            'message' => 'You cannot apply for leave in a different month',
                        ]);
                    }
                }
                $leave_day = $this->leave_validation($user_id, $request->start_date, $request->end_date);
                $remaining_data = $this->getLeaveTypesWithBalance($user_id, $request->leave_type_id);

                if ($request->half_day_leave == 1 && $leave_day > 1) {
                    return response()->json([
                        'status' => false,
                        'message' => 'You cannot apply for leave in a different month',
                    ]);
                }
                if ($request->leave_type_id == 32 && $leave_day > 3) {
                    return response()->json([
                        'status' => false,
                        'message' => "You You can't apply for more than 3 days",
                    ]);
                }
                if ($request->leave_type_id == 33 && $leave_day > 2) {
                    return response()->json([
                        'status' => false,
                        'message' => "You You can't apply for more than 2 days",
                    ]);
                }
                // leave attachment end

                $remaining = 0;
                if ($remaining_data) {
                    $remaining = $remaining_data[0]['remaining'];
                }
                if ($leave_day > $remaining) {
                    return response()->json([
                        'status' => false,
                        'message' => "You can't apply more than {$remaining} days",
                    ]);
                }

                $insert_data = [
                    'company_id' => $xin_employees->company_id ?? '',
                    'employee_id' => $user_id,
                    'department_id' => $xin_employees->department_id ?? '',
                    'leave_type_id' => $request->leave_type_id,
                    'from_date' => date('d-m-Y', strtotime($request->start_date)),
                    'to_date' => date('d-m-Y', strtotime($request->end_date)),
                    'applied_on' => date('d-m-Y H:i:s'),
                    'am_pm' => $request->am_pm ?? '',
                    'reason' => $request->leave_reason ?? '',
                    'remarks' => $request->remarks ?? '',
                    'status' => 1,
                    'is_half_day' => $request->half_day_leave ?? 0,
                    'leave_attachment' => $leave_attachment_file,
                    'created_at' => Carbon::now(),
                ];

                $result = DB::table('xin_leave_applications')->insert($insert_data);

                if ($result) {
                    return response()->json([
                        'status' => true,
                        'message' => 'Leave Applied Successfully',
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Failed',
                    ]);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function edit_leave(Request $request)
    {
        $user_id = Auth::user()->id;

        try {
            $validator = Validator::make(
                $request->all(),
                [
                    'leave_id' => 'required',
                ],
                [],
                [
                    'leave_id' => 'Leave id',
                ]
            );

            if ($validator->fails()) {
                $error = $validator->errors()->all();

                foreach ($error as $item) {
                    return response()->json(['status' => false, 'message' => $item]);
                }
            } else {
                $result = DB::table('xin_leave_applications')->where('employee_id', $user_id)->where('leave_id', $request->leave_id)->first();
                if ($result) {
                    if ($result->leave_attachment) {
                        $result->leave_attachment = asset('/hrms/uploads/leave/'.$result->leave_attachment);
                    }

                    return response()->json([
                        'status' => true,
                        'message' => 'Leave Get Successfully',
                        'data' => $result,
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'No Data Found',
                    ]);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function view_leave(Request $request)
    {
        $user_id = Auth::user()->id;

        try {
            $validator = Validator::make(
                $request->all(),
                [
                    'leave_id' => 'required',
                ],
                [],
                [
                    'leave_id' => 'Leave id',
                ]
            );

            if ($validator->fails()) {
                $error = $validator->errors()->all();

                foreach ($error as $item) {
                    return response()->json(['status' => false, 'message' => $item]);
                }
            } else {
                $result = DB::table('xin_leave_applications as la')
                    ->join('xin_employee_year_leave as eyl', 'eyl.leave_type_id', '=', 'la.leave_type_id')
                    ->join('xin_leave_type as lt', 'lt.leave_type_id', '=', 'la.leave_type_id')
                    ->where('la.employee_id', $user_id)
                    ->where('la.leave_id', $request->leave_id)
                    ->where('eyl.employee_id', $user_id)
                    ->first();
                if ($result) {
                    if ($result->leave_attachment) {
                        $result->leave_attachment = asset('/hrms/uploads/leave/'.$result->leave_attachment);
                    }

                    return response()->json([
                        'status' => true,
                        'message' => 'Get View Details Successfully',
                        'data' => $result,
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'No Data Found',
                    ]);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function update_leave(Request $request)
    {
        $user_id = Auth::user()->id;

        try {
            $validator = Validator::make(
                $request->all(),
                [
                    'leave_id' => 'required',
                    'am_pm' => 'required_with:half_day_leave|in:am,pm',
                ],
                [],
                [
                    'leave_id' => 'Leave id',
                    'am_pm' => 'am / pm please select',
                ]
            );

            if ($validator->fails()) {
                $error = $validator->errors()->all();

                foreach ($error as $item) {
                    return response()->json(['status' => false, 'message' => $item]);
                }
            } else {
                if ($request->hasFile('leave_attachment')) {
                    $leave_attachment = $request->file('leave_attachment');
                    $ext = $leave_attachment->extension();
                    $leave_attachment_file = 'leave_'.rand(100000000, 99999999999).date('YmdHis').'.'.$ext;
                    $leave_attachment->move('hrms/uploads/leave', $leave_attachment_file);
                } else {
                    $leave_attachment_file = '';
                }
                $datetime1 = Carbon::parse($request->start_date);
                $datetime2 = Carbon::parse($request->end_date);
                $today = Carbon::today();
                $start = Carbon::parse($request->start_date);
                $end = Carbon::parse($request->end_date);
                $xin_employees = DB::table('xin_employees')->where('user_id', $user_id)->first();
                $dob_month = date('m', strtotime($xin_employees->date_of_birth ?? date('d-m-Y'))); // birth month
                $leave_month = date('m', strtotime($request->start_date)); // applied leave month

                if ($datetime1->year != $datetime2->year) {
                    return response()->json([
                        'status' => false,

                        'message' => "Can't apply between dates of two calendar years ({$datetime1->year})",
                    ]);
                }
                /* ❌ 2. Past date not allowed */
                if ($datetime1->lt($today)) {
                    return response()->json([
                        'status' => false,
                        'message' => 'You cannot apply leave for past dates',
                    ]);
                }

                if ($end->lt($start)) {
                    return response()->json([
                        'status' => false,
                        'message' => 'End date cannot be earlier than start date',
                    ]);
                }
                if ($request->leave_type_id == 31) {
                    if ($leave_month != $dob_month) {
                        return response()->json([
                            'status' => false,
                            'message' => 'You cannot apply for leave in a different month',
                        ]);
                    }
                }
                $leave_day = $this->leave_validation($user_id, $request->start_date, $request->end_date);
                $remaining_data = $this->getLeaveTypesWithBalance($user_id, $request->leave_type_id);

                if ($request->half_day_leave == 1 && $leave_day > 1) {
                    return response()->json([
                        'status' => false,
                        'message' => 'You cannot apply for leave in a different month',
                    ]);
                }
                if ($request->leave_type_id == 32 && $leave_day > 3) {
                    return response()->json([
                        'status' => false,
                        'message' => "You You can't apply for more than 3 days",
                    ]);
                }
                if ($request->leave_type_id == 33 && $leave_day > 2) {
                    return response()->json([
                        'status' => false,
                        'message' => "You You can't apply for more than 2 days",
                    ]);
                }
                // leave attachment end

                $remaining = 0;
                if ($remaining_data) {
                    $remaining = $remaining_data[0]['remaining'];
                }
                if ($leave_day > $remaining) {
                    return response()->json([
                        'status' => false,
                        'message' => "You can't apply more than {$remaining} days",
                    ]);
                }
                $insert_data = [
                    'employee_id' => $user_id,
                    'leave_type_id' => $request->leave_type_id,
                    'from_date' => date('d-m-Y', strtotime($request->start_date)),
                    'to_date' => date('d-m-Y', strtotime($request->end_date)),
                    'applied_on' => date('d-m-Y H:i:s'),
                    'reason' => $request->leave_reason ?? '',
                    'am_pm' => $request->am_pm ?? '',
                    'remarks' => $request->remarks ?? '',
                    'status' => 1,
                    'is_half_day' => $request->half_day_leave ?? 0,
                    'created_at' => Carbon::now(),
                ];
                if ($leave_attachment_file) {
                    $insert_data['leave_attachment'] = $leave_attachment_file;
                }
                $result = DB::table('xin_leave_applications')->where('employee_id', $user_id)->where('leave_id', $request->leave_id)->update($insert_data);
                if ($result) {
                    return response()->json([
                        'status' => true,
                        'message' => 'Leave Updated Successfully',
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Try Again',
                    ]);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function delete_leave(Request $request)
    {
        $user_id = Auth::user()->id;

        try {
            $validator = Validator::make(
                $request->all(),
                [
                    'leave_id' => 'required',
                ],
                [],
                [
                    'leave_id' => 'Leave id',
                ]
            );

            if ($validator->fails()) {
                $error = $validator->errors()->all();

                foreach ($error as $item) {
                    return response()->json(['status' => false, 'message' => $item]);
                }
            } else {
                $result = DB::table('xin_leave_applications')->where('employee_id', $user_id)->where('leave_id', $request->leave_id)->delete();
                if ($result) {
                    return response()->json([
                        'status' => true,
                        'message' => 'Leave Deleted Successfully',
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Try Again',
                    ]);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }
}
