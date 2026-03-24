<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
function initialize_elfinder($value = '')
{
    $CI = &get_instance();
    $CI->load->helper('path');
    $opts = [
        // 'debug' => true,
        'roots' => [
            [
                'driver' => 'LocalFileSystem',
                'path' => './uploads/files_manager/',
                'URL' => site_url('uploads/files_manager').'/',
                // more elFinder options here
            ],
        ],
    ];

    return $opts;
}
if (!function_exists('calculate_processed_allowance')) {
    function calculate_processed_allowance(
        $amount,
        $system,
        $month_date_join,
        $pay_date,
        $no_of_working_days,
        $no_of_days_worked,
        $is_additional
    ) {
        // Half Monthly Logic
        if ($system[0]->is_half_monthly == 1 && $system[0]->half_deduct_month == 2) {
            $amount = $amount / 2;
        }

        // Join Date Proration (only for Ordinary Wage)
        if (!$is_additional && $month_date_join == $pay_date) {
            if ($no_of_working_days > 0) {
                $amount = round(($amount / $no_of_working_days) * $no_of_days_worked, 2);
            } else {
                $amount = 0;
            }
        }

        return $amount;
    }
}

if (!function_exists('merge_fixed_dynamic_allowances')) {
    function merge_fixed_dynamic_allowances(
        $salary_allowances,
        $recurring_allowances,
        $check_id,
        $dynamic_values
    ) {
        $map = [];

        // Normalize helper
        $normalize = function ($str) {
            return preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', strtolower(trim($str))));
        };
        // $all_key = preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', $all->allowance_name));
        // $form_key = 'chk_allowance_name_'.$all_key.'_'.$aid;

        // --------------------------
        // 1️⃣ FIXED ALLOWANCES
        // --------------------------
        if ($salary_allowances) {
            foreach ($salary_allowances as $sa) {
                $aid = isset($sa->allowance_id) ? $sa->allowance_id : (isset($sa->id) ? $sa->id : null);

                if ($aid !== null) {
                    $key = 'id_'.$aid;
                } else {
                    $name = isset($sa->allowance_name) ? $sa->allowance_name : 'unknown';
                    $key = 'name_'.$normalize($name);
                }

                $map[$key] = [
                    'amount' => (float) $sa->allowance_amount,
                    'is_additional' => !empty($sa->salary_month),
                    'sdl' => (int) ($sa->sdl ?? 0),
                    'shg' => (int) ($sa->shg ?? 0),
                    'source' => 'fixed',
                ];
            }
        }

        // --------------------------
        // 2️⃣ DYNAMIC ALLOWANCES
        // --------------------------
        foreach ($recurring_allowances as $all) {
            $all_key = $normalize($all->allowance_name);
            $aid = $all->allowance_id;

            $mainKey = 'id_'.$aid;
            $all_key = preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', $all->allowance_name));

            // Form Input Name
            $form_key = 'chk_allowance_name_'.$all_key.'_'.$aid;

            // If checkbox not selected → skip
            if (!in_array($form_key, $check_id)) {
                continue;
            }

            // Fetch dynamic value
            $amt = isset($dynamic_values[$form_key]) && $dynamic_values[$form_key] !== ''
                ? (float) $dynamic_values[$form_key]
                : 0;

            // Empty input → skip this allowance completely
            if ($amt <= 0) {
                continue;
            }

            // If fixed exists → override
            if (isset($map[$mainKey])) {
                $map[$mainKey]['amount'] = $amt;
                $map[$mainKey]['is_additional'] = ($all->pd_type == 2 || $all->pd_type == 3);
                $map[$mainKey]['sdl'] = (int) ($all->sdl ?? $map[$mainKey]['sdl']);
                $map[$mainKey]['shg'] = (int) ($all->shg ?? $map[$mainKey]['shg']);
                $map[$mainKey]['source'] = 'dynamic_override';
            } else {
                // New dynamic allowance
                $map[$mainKey] = [
                    'amount' => $amt,
                    'is_additional' => ($all->pd_type == 2 || $all->pd_type == 3),
                    'sdl' => (int) ($all->sdl ?? 0),
                    'shg' => (int) ($all->shg ?? 0),
                    'source' => 'dynamic',
                ];
            }
        }

        // Final unified list
        return array_values($map);
    }
}

if (!function_exists('calculate_final_allowances')) {
    function calculate_final_allowances(
        $all_allowances,
        $system,
        $month_date_join,
        $pay_date,
        $no_of_working_days,
        $no_of_days_worked
    ) {
        $result = [
            'total_allowance' => 0,
            'ordinary_wage' => 0,
            'additional_wage' => 0,
            'sdl_total' => 0,
            'shg_total' => 0,
        ];

        foreach ($all_allowances as $a) {
            $amt = calculate_processed_allowance(
                $a['amount'],
                $system,
                $month_date_join,
                $pay_date,
                $no_of_working_days,
                $no_of_days_worked,
                $a['is_additional']
            );

            // OW / AW
            if ($a['is_additional']) {
                $result['additional_wage'] += $amt;
            } else {
                $result['ordinary_wage'] += $amt;
            }

            // SDL / SHG
            if ($a['sdl']) {
                $result['sdl_total'] += $amt;
            }
            if ($a['shg']) {
                $result['shg_total'] += $amt;
            }

            // Total Allowance
            $result['total_allowance'] += $amt;
        }

        return $result;
    }
}

if (!function_exists('get_other_payment_status')) {
    function get_other_payment_status($id, $pay_date, $title)
    {
        $CI = &get_instance();
        // Convert pay_date (MM-YYYY) to correct format (e.g., Y-m-d)
        $dateObj = DateTime::createFromFormat('m-Y', $pay_date);
        if ($dateObj) {
            $date = $dateObj->format('Y-m-01');
        } else {
            $date = date('Y-m-01');
        }

        $CI->db->select('*');
        $CI->db->from('xin_salary_payslip_other_payments as de_t');

        $CI->db->where('de_t.employee_id', $id);
        $CI->db->where('de_t.payments_title', $title);
        $CI->db->where('de_t.salary_month', $pay_date);

        $result = $CI->db->get();

        if ($result->num_rows() > 0) {
            return 'checked disabled';
        } else {
            return false;
        }
    }
}
if (!function_exists('get_other_payment_amount')) {
    function get_other_payment_amount($id, $pay_date, $allowance_name)
    {
        $CI = &get_instance();

        // Convert pay_date (MM-YYYY) → month start & end
        $dateObj = DateTime::createFromFormat('m-Y', $pay_date);

        if ($dateObj) {
            $from_date = $dateObj->format('01-m-Y'); // 01-01-2026
            $to_date = $dateObj->format('t-m-Y');  // 31-01-2026
        } else {
            $from_date = date('01-m-Y');
            $to_date = date('t-m-Y');
        }

        $CI->db->select('dt.other_payments_id, dt.payments_title, dt.payments_amount, dt.date');
        $CI->db->from('xin_salary_other_payments as dt');
        $CI->db->where('dt.employee_id', $id);
        $CI->db->where('dt.payments_title', $allowance_name);

        // 🔥 Correct date comparison for dd-mm-Y
        $CI->db->where("STR_TO_DATE(dt.date, '%d-%m-%Y') >=", "STR_TO_DATE('$from_date', '%d-%m-%Y')", false);
        $CI->db->where("STR_TO_DATE(dt.date, '%d-%m-%Y') <=", "STR_TO_DATE('$to_date', '%d-%m-%Y')", false);

        $result = $CI->db->get();

        if ($result->num_rows() > 0) {
            return $result->row()->payments_amount;
        } else {
            return 0;
        }
    }
}
if (!function_exists('get_other_payment_amount_cpf')) {
    function get_other_payment_amount_cpf($id, $pay_date, $allowance_name)
    {
        $CI = &get_instance();

        // Convert pay_date (MM-YYYY) → month start & end
        $dateObj = DateTime::createFromFormat('m-Y', $pay_date);

        if ($dateObj) {
            $from_date = $dateObj->format('01-m-Y'); // 01-01-2026
            $to_date = $dateObj->format('t-m-Y');  // 31-01-2026
        } else {
            $from_date = date('01-m-Y');
            $to_date = date('t-m-Y');
        }

        $CI->db->select('dt.other_payments_id, dt.payments_title, dt.payments_amount, dt.date, dt.cpf_applicable,dt.ad_hoc_allowance');
        $CI->db->from('xin_salary_other_payments as dt');
        $CI->db->where('dt.employee_id', $id);
        $CI->db->where('dt.payments_title', $allowance_name);

        // 🔥 Correct date comparison for dd-mm-Y
        $CI->db->where("STR_TO_DATE(dt.date, '%d-%m-%Y') >=", "STR_TO_DATE('$from_date', '%d-%m-%Y')", false);
        $CI->db->where("STR_TO_DATE(dt.date, '%d-%m-%Y') <=", "STR_TO_DATE('$to_date', '%d-%m-%Y')", false);

        $result = $CI->db->get();

        if ($result->num_rows() > 0) {
            if ($result->row()->cpf_applicable == 1) {
                return $result->row();
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }
}

if (!function_exists('check_working_day_for_payslip')) {
    function check_working_day_for_payslip($date, $id)
    {
        $CI = &get_instance();
        $user_data = $CI->Employees_model->get_employees_by_employee_id($id)->row();
        $shift = $CI->db
            ->where('office_shift_id', $user_data->office_shift_id)
            ->get('xin_office_shift')
            ->row_array();

        // अगर shift data नहीं मिला
        if (!$shift) {
            return 0;
        }

        // दिन का नाम निकालना (monday_in_time, sunday_in_time ...)
        $day = strtolower(date('l', strtotime($date))).'_in_time';

        // चेक करें कि उस दिन की in_time null या empty है या नहीं
        if (empty($shift[$day])) {
            // मतलब non-working day या weekly off
            return 0;
        } else {
            // मतलब working day
            return 1;
        }
    }
}
if (!function_exists('check_holiday')) {
    function check_holiday($date, $id)
    {
        $CI = &get_instance();
        $user_data = $CI->Employees_model->get_employees_by_employee_id($id)->row();

        $holiday = $CI->db
            ->where('company_id', $user_data->company_id)
            ->where('start_date <=', $date)
            ->where('end_date >=', $date)
            ->get('xin_holidays')
            ->row_array();

        if ($holiday) {
            return 1; // छुट्टी है
        } else {
            return 0; // छुट्टी नहीं है
        }
    }
}

if (!function_exists('get_hour_menute_data')) {
    function get_hour_menute_data($time)
    {
        if (empty($time) || $time == '0' || $time == '' || $time == 'H') {
            return '0h 0m';
        }

        try {
            $in_time = new DateTime($time);
            $hours = $in_time->format('H'); // Use 'H' for 24-hour format
            $minutes = $in_time->format('i');

            return $hours.'h '.$minutes.'m';
        } catch (Exception $e) {
            return '0h 0m';
        }
    }
}
if (!function_exists('get_off_leave_xyz')) {
    function get_off_leave_xyz($leave_id, $user_id, $year)
    {
        $CI = &get_instance();

        // Secure query using bindings to prevent SQL injection
        $sql = 'SELECT balance_leave 
                FROM xin_employee_year_leave 
                WHERE leave_type_id = ? 
                AND employee_id = ? 
                AND leave_year = ?';

        $query = $CI->db->query($sql, [$leave_id, $user_id, $year]);
        $result = $query->row();

        if ($result) {
            return $result->balance_leave;
        } else {
            return 0;
        }
    }
}
if (!function_exists('get_leave_day')) {
    function get_leave_day($from, $to_date, $office_shift_id)
    {
        $CI = &get_instance();

        $office_shift = $CI->Timesheet_model->read_office_shift_information($office_shift_id);

        $leaves_taken = 0;
        $start_date = new DateTime($from);
        $end_date = new DateTime($to_date);
        $end_date->modify('+1 day');
        $interval = new DateInterval('P1D');
        $period = new DatePeriod($start_date, $interval, $end_date);
        $leave_period = [];
        foreach ($period as $d) {
            $p_day = $d->format('l');
            if ($p_day == 'Monday') {
                if ($office_shift[0]->monday_in_time != '') {
                    $leave_period[] = $d->format('Y-m-d');
                }
            } elseif ($p_day == 'Tuesday') {
                if ($office_shift[0]->tuesday_in_time != '') {
                    $leave_period[] = $d->format('Y-m-d');
                }
            } elseif ($p_day == 'Wednesday') {
                if ($office_shift[0]->wednesday_in_time != '') {
                    $leave_period[] = $d->format('Y-m-d');
                }
            } elseif ($p_day == 'Thursday') {
                if ($office_shift[0]->thursday_in_time != '') {
                    $leave_period[] = $d->format('Y-m-d');
                }
            } elseif ($p_day == 'Friday') {
                if ($office_shift[0]->friday_in_time != '') {
                    $leave_period[] = $d->format('Y-m-d');
                }
            } elseif ($p_day == 'Saturday') {
                if ($office_shift[0]->saturday_in_time != '') {
                    $leave_period[] = $d->format('Y-m-d');
                }
            } elseif ($p_day == 'Sunday') {
                if ($office_shift[0]->sunday_in_time != '') {
                    $leave_period[] = $d->format('Y-m-d');
                }
            }
        }

        if (count($leave_period) > 0) {
            if ($l->is_half_day == 0) {
                $leaves_taken += count($leave_period);
            } else {
                $leaves_taken += count($leave_period) / 2;
            }
        }
    }
}
if (!function_exists('get_employee_leave_category')) {
    function get_employee_leave_category($id_nums, $employee_id)
    {
        $CI = &get_instance();
        if ($id_nums > 0 && isset($id_nums)) {
            $sql = "select e.leave_categories,e.user_id,l.leave_type_id,l.type_name,l.days_per_year from xin_employees as e, xin_leave_type as l where l.leave_type_id IN ($id_nums) and e.user_id = $employee_id";
        } else {
            $sql = "select e.leave_categories,e.user_id,l.leave_type_id,l.type_name,l.days_per_year from xin_employees as e, xin_leave_type as l where  e.user_id = $employee_id";
        }
        $query = $CI->db->query($sql);

        $result = $query->result();

        return $result;
    }
}

if (!function_exists('get_Work_Pass_holders')) {
    function get_Work_Pass_holders($id)
    {
        $CI = &get_instance();
        $sql = "select * from xin_sub_departments where department_id = $id";
        $query = $CI->db->query($sql);
        $result = $query->result();

        return $result;
    }
}
if (!function_exists('get_Singapore_PRs')) {
    function get_Singapore_PRs($id)
    {
        $CI = &get_instance();
        $sql = "select * from xin_sub_departments where department_id = $id";
        $query = $CI->db->query($sql);
        $result = $query->result();

        return $result;
    }
}
if (!function_exists('get_Singapore_Citizens')) {
    function get_Singapore_Citizens($company_id, $immigration_id)
    {
        $CI = &get_instance();

        $sql = 'SELECT COUNT(*) as total 
		        FROM xin_employees e
		        LEFT JOIN xin_employee_immigration_status i 
		            ON e.user_id = i.employee_id
		        WHERE e.company_id = ?
		          AND i.immigration_id =?';

        $query = $CI->db->query($sql, [$company_id, $immigration_id]);
        $result = $query->row();

        return $result->total;
    }
}
if (!function_exists('get_attandance_titme')) {
    function get_attandance_titme($in_time, $out_time)
    {
        $CI = &get_instance();

        $in_time = new DateTime($in_time);
        $out_time = new DateTime($out_time);

        $interval = $in_time->diff($out_time);
        $total_hours = number_format(($interval->days * 24) + $interval->h + ($interval->i / 60) + ($interval->s / 3600), 2, '.', '');

        return $total_hours;
    }
}

if (!function_exists('get_deduction')) {
    function get_deduction(int $id, $date, $title)
    {
        $CI = &get_instance();

        $CI->db->select('SUM(dt_data.amount) as deductin_amount');
        $CI->db->from('xin_deduction_type as de_t');
        $CI->db->join('xin_salary_deductions as dt_data', 'dt_data.deduction_type_id = de_t.deduction_type_id');
        $CI->db->where('dt_data.employee_id', $id);
        $CI->db->where('de_t.deduction_type', $title);

        // Format date if needed and use safe date comparison
        if ($date) {
            $CI->db->where("'$date' BETWEEN dt_data.from_date AND dt_data.to_date");
        }

        $result = $CI->db->get();

        if ($result->num_rows() > 0) {
            return $result->row()->deductin_amount ?: 0;
        } else {
            return 0;
        }
    }
}
// contribution helper
if (!function_exists('get_contribution')) {
    function get_contribution($r, $g_shg, $total_net_salary, $contribution_id)
    {
        $CI = &get_instance();
        $shg_fund_deduction_amount = 0;

        // Other Fund Contributions
        $employee_contributions = $CI->Contribution_fund_model->getEmployeeSelfHelpContributions($r->user_id);

        if ($employee_contributions && $g_shg > 0 && $employee_contributions->contribution_id == $contribution_id) {
            $gross_s = $g_shg;
            $contribution_id = $employee_contributions->contribution_id;
            $contribution_amount = $CI->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
            $contribution_type = $CI->Contribution_fund_model->getContributionFundsById($contribution_id);
            $shg_fund_name = $contribution_type[0]->contribution;
            $shg_fund_deduction_amount += $contribution_amount;
            $total_net_salary = $total_net_salary - $shg_fund_deduction_amount;

            return $shg_fund_deduction_amount;
        }
        $ashg_fund_deduction_amount = 0;

        $employee_ashg_contributions = $CI->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($r->user_id);
        if ($employee_ashg_contributions && $g_shg > 0 && $employee_ashg_contributions->contribution_id == $contribution_id) {
            $gross_s = $g_shg;
            $contribution_id = $employee_ashg_contributions->contribution_id;
            $contribution_amount = $CI->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
            $contribution_type = $CI->Contribution_fund_model->getContributionFundsById($contribution_id);
            $ashg_fund_name = $contribution_type[0]->contribution;

            $ashg_fund_deduction_amount += $contribution_amount;
            $total_net_salary = $total_net_salary - $ashg_fund_deduction_amount;

            return $ashg_fund_deduction_amount;
        }

        // return $shg_fund_deduction_amount + $ashg_fund_deduction_amount;
    }
}
// geting overtime type helper

if (!function_exists('get_employee_overtime_type')) {
    function get_employee_overtime_type(int $id, int $type, int $rate)
    {
        $CI = &get_instance();
        // prefix day for comparisons

        $CI->db->select('*');
        $CI->db->from('xin_employee_overtime_rate as ot');
        $CI->db->where('ot.employee_id', $id);
        $CI->db->where('ot.overtime_type', $type);
        // $CI->db->where('ot.overtime_rate', $rate);

        $result = $CI->db->get();
        if ($result->num_rows() > 0) {
            switch ($result->row()->overtime_type) {
                case 1:
                    return 'Working Day';
                case 2:
                    return 'Non-Working Day';
                case 3:
                    return 'Holiday Working';
                default:
                    return '';
            }
        } else {
            return '';
        }
    }
}
// geting overtime rate  type helper

if (!function_exists('get_employee_overtime_rate_type')) {
    function get_employee_overtime_rate_type(int $id, int $type, int $rate)
    {
        $CI = &get_instance();
        // prefix day for comparisons

        $CI->db->select('*');
        $CI->db->from('xin_employee_overtime_rate as ot');
        $CI->db->where('ot.employee_id', $id);
        $CI->db->where('ot.overtime_type', $type);
        // $CI->db->where('ot.overtime_rate', $rate);

        $result = $CI->db->get();
        if ($result->num_rows() > 0) {
            return ($result->row()->overtime_rate_type == 1) ? 'Percentage (x times basic pay)' : 'Amount';
        } else {
            return '';
        }
    }
}
// geting overtime rate  type helper
if (!function_exists('get_employee_overtime_pay_rate_type')) {
    function get_employee_overtime_pay_rate_type(int $id, int $type, int $rate)
    {
        $CI = &get_instance();
        // prefix day for comparisons

        $CI->db->select('*');
        $CI->db->from('xin_employee_overtime_rate as ot');
        $CI->db->where('ot.employee_id', $id);
        $CI->db->where('ot.overtime_type', $type);
        // $CI->db->where('ot.overtime_rate', $rate);

        $result = $CI->db->get();
        if ($result->num_rows() > 0) {
            return $result->row()->overtime_rate;
        } else {
            return '';
        }
    }
}
if (!function_exists('get_employee_overtime_pay_amount_type')) {
    function get_employee_overtime_pay_amount_type(int $id, int $type, int $rate)
    {
        $CI = &get_instance();
        // prefix day for comparisons

        $CI->db->select('*');
        $CI->db->from('xin_employee_overtime_rate as ot');
        $CI->db->where('ot.employee_id', $id);
        $CI->db->where('ot.overtime_type', $type);
        // $CI->db->where('ot.overtime_rate', $rate);

        $result = $CI->db->get();
        if ($result->num_rows() > 0) {
            return $result->row()->overtime_pay_rate;
        } else {
            return '';
        }
    }
}
if (!function_exists('get_employee_monthly_commission')) {
    function get_employee_monthly_commission(int $id, string $month_year, $commission_name)
    {
        $CI = &get_instance();
        // prefix day for comparisons
        $month_year = '01-'.$month_year;
        $CI->db->select('sc.salary_commissions_id, sc.commission_date, sc.commission_type, sc.commission_amount, dt.pd_type, dt.cpf, dt.tax, dt.sdl, dt.shg');
        $CI->db->from('xin_salary_commissions as sc');
        $CI->db->join('xin_payment_deduction_types as dt', 'sc.commission_type = dt.id');
        $CI->db->where('sc.employee_id', $id);
        $CI->db->where('dt.payment_deduction_name', $commission_name);
        $CI->db->where('(MONTH(STR_TO_DATE(sc.commission_date, "%d-%m-%Y")) = MONTH(STR_TO_DATE(\''.$month_year.'\', "%d-%m-%Y")) AND YEAR(STR_TO_DATE(sc.commission_date, "%d-%m-%Y")) = YEAR(STR_TO_DATE(\''.$month_year.'\', "%d-%m-%Y")))', null, false);
        $result = $CI->db->get();
        if ($result->num_rows() > 0) {
            return $result->row()->commission_amount;
        } else {
            return '';
        }
    }
}
if (!function_exists('get_allowance_amount')) {
    function get_allowance_amount($id, $pay_date, $allowance_name)
    {
        $CI = &get_instance();
        // $month_year = $month_year . '-01';
        $month_year = '01-'.$pay_date;
        $CI->db->select('sa.allowance_id, sa.allowance_title, sa.allowance_amount, sa.salary_month, dt.id, dt.cpf, dt.tax, dt.sdl, dt.shg');
        $CI->db->from('xin_salary_allowances as sa');
        $CI->db->join('xin_payment_deduction_types as dt', 'sa.payment_type_id = dt.id');
        $CI->db->where('sa.employee_id', $id);
        $CI->db->where('sa.allowance_title', $allowance_name);
        $CI->db->where('(sa.salary_month = \''.$month_year.'\' OR sa.salary_month IS NULL)', null, false);
        $result = $CI->db->get();
        if ($result->num_rows() > 0) {
            return $result->row()->allowance_amount;
        } else {
            return '';
        }
    }
}
if (!function_exists('get_allowance_amount_after_payment')) {
    function get_allowance_amount_after_payment($id, $pay_date, $allowance_name)
    {
        $CI = &get_instance();

        // pay_date format: mm-YYYY (example: 12-2025)
        $start_date = date('01-m-Y', strtotime('01-'.$pay_date));
        $end_date = date('t-m-Y', strtotime($start_date));

        $CI->db->select('sa.allowance_amount');
        $CI->db->from('xin_salary_payslip_allowances as sa');
        $CI->db->where('sa.employee_id', $id);
        $CI->db->where('sa.allowance_title', $allowance_name);
        $CI->db->where('sa.salary_month >=', $start_date);
        $CI->db->where('sa.salary_month <=', $end_date);

        $result = $CI->db->get();

        return ($result->num_rows() > 0)
            ? $result->row()->allowance_amount
            : 0;
    }
}
if (!function_exists('get_other_amount_after_payment')) {
    function get_other_amount_after_payment($id, $pay_date, $payments_title)
    {
        $CI = &get_instance();

        // pay_date format: mm-YYYY (example: 12-2025)
        $start_date = date('01-m-Y', strtotime('01-'.$pay_date));
        $end_date = date('t-m-Y', strtotime($start_date));

        $CI->db->select('sa.payments_amount');
        $CI->db->from('xin_salary_payslip_other_payments as sa');
        $CI->db->where('sa.employee_id', $id);
        $CI->db->where('sa.payments_title', $payments_title);
        $CI->db->where('sa.salary_month >=', $start_date);
        $CI->db->where('sa.salary_month <=', $end_date);

        $result = $CI->db->get();

        return ($result->num_rows() > 0)
            ? $result->row()->payments_amount
            : 0;
    }
}
if (!function_exists('get_contribution_amount_after_payment')) {
    function get_contribution_amount_after_payment($id, $contribution_id)
    {
        $CI = &get_instance();

        // pay_date format: mm-YYYY (example: 12-2025)

        $CI->db->select('sa.contribution_amount');
        $CI->db->from('xin_contribution_payslip as sa');
        $CI->db->where('sa.payslip_id', $id);
        $CI->db->where('sa.contribution_id', $contribution_id);

        $result = $CI->db->get();

        return ($result->num_rows() > 0)
            ? $result->row()->contribution_amount
            : 0;
    }
}
if (!function_exists('get_deduction_amount_after_payment')) {
    function get_deduction_amount_after_payment($id, $pay_date, $name)
    {
        $CI = &get_instance();

        // pay_date format: mm-YYYY (example: 12-2025)

        $CI->db->select('sa.amount');
        $CI->db->from('xin_salary_deduction as sa');
        $CI->db->where('sa.employee_id', $id);
        $CI->db->where('sa.salary_month', $pay_date);
        $CI->db->where('sa.name', $name);

        $result = $CI->db->get();

        return ($result->num_rows() > 0)
            ? $result->row()->amount
            : 0;
    }
}

if (!function_exists('get_sub_departments')) {
    function get_sub_departments($id)
    {
        $CI = &get_instance();
        $sql = "select * from xin_sub_departments where department_id = $id";
        $query = $CI->db->query($sql);
        $result = $query->result();

        return $result;
    }
}
if (!function_exists('get_sub_departments_multiple')) {
    function get_sub_departments_multiple($ids)
    {
        $CI = &get_instance();

        // safety check
        if (empty($ids)) {
            return [];
        }

        // agar string "1,2,3" aaye
        if (!is_array($ids)) {
            $ids = explode(',', $ids);
        }

        $CI->db->where_in('department_id', $ids);
        $query = $CI->db->get('xin_sub_departments');

        return $query->result();
    }
}

if (!function_exists('get_report_employee_name')) {
    function get_report_employee_name($FullName)
    {
        static $employee_name_cache = [];

        $FullName = trim($FullName);

        if ($FullName === '') {
            return 0;
        }

        $cacheKey = md5(strtolower($FullName));
        if (isset($employee_name_cache[$cacheKey])) {
            return $employee_name_cache[$cacheKey];
        }

        $CI = &get_instance();

        // Split full name into words
        $parts = preg_split('/\s+/', $FullName);

        if (count($parts) == 1) {
            // Only first name provided
            $sql = 'SELECT user_id FROM xin_employees WHERE first_name LIKE ? OR last_name LIKE ? LIMIT 1';
            $query = $CI->db->query($sql, ['%'.$parts[0].'%', '%'.$parts[0].'%']);
        } else {
            // First and last name both provided
            $first = $parts[0];
            $last = $parts[count($parts) - 1];

            $sql = 'SELECT user_id FROM xin_employees WHERE first_name LIKE ? AND last_name LIKE ? LIMIT 1';
            $query = $CI->db->query($sql, ['%'.$first.'%', '%'.$last.'%']);
        }

        $result = $query->row();
        $user_id = $result ? (int) $result->user_id : 0;

        // Cache
        $employee_name_cache[$cacheKey] = $user_id;

        return $user_id;
    }
}

if (!function_exists('get_company_id')) {
    /**
     * Get company ID by company name (with per-request caching).
     *
     * @param string $company_name
     *
     * @return int company_id or 0 if not found
     */
    function get_company_id($company_name)
    {
        static $company_cache = []; // cache current request में रहेगा

        $company_name = trim($company_name);

        // खाली value पर direct return
        if ($company_name === '') {
            return 0;
        }

        // cache key बनाना (case-insensitive match के लिए lowercase + md5)
        $cacheKey = md5(strtolower($company_name));

        // अगर पहले से cache में है तो वही return करो
        if (isset($company_cache[$cacheKey])) {
            return $company_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // SQL injection-safe parameter binding
        $sql = 'SELECT company_id 
                FROM xin_companies 
                WHERE name LIKE ? 
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$company_name.'%']);
        $result = $query->row();

        // company_id या 0 assign करो
        $company_id = $result ? (int) $result->company_id : 0;

        // cache में save कर दो
        $company_cache[$cacheKey] = $company_id;

        return $company_id;
    }
}
if (!function_exists('get_religion_id')) {
    /**
     * Get ethnicity_type_id (religion ID) by religion name
     * Cached per request for performance.
     *
     * @param string $Religies
     *
     * @return int ethnicity_type_id or 0 if not found
     */
    function get_religion_id($Religies)
    {
        static $religion_cache = []; // cache for current request

        $Religies = trim($Religies);

        // अगर value खाली है, तो direct return
        if ($Religies === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($Religies));

        // पहले से cache में है तो वही लौटाओ
        if (isset($religion_cache[$cacheKey])) {
            return $religion_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT ethnicity_type_id 
                FROM xin_ethnicity_type 
                WHERE type LIKE ? 
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$Religies.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $ethnicity_type_id = $result ? (int) $result->ethnicity_type_id : 0;

        // Cache में save करो
        $religion_cache[$cacheKey] = $ethnicity_type_id;

        return $ethnicity_type_id;
    }
}

if (!function_exists('get_festive_type')) {
    /**
     * Get festive type ID by festive type name
     * Cached per request for performance.
     *
     * @return int festive_type_id or 0 if not found
     */
    function get_festive_type($festive_name)
    {
        if ($festive_name === '') {
            return '';
        }
        if (strtolower($festive_name) == 'daily') {
            return 1;
        } else {
            return 2;
        }
    }
}
if (!function_exists('get_country_id')) {
    /**
     * Get country ID by country name
     * Cached per request for performance.
     *
     * @return int country_id or 0 if not found
     */
    function get_country_id($country_name)
    {
        static $country_cache = []; // cache for current request

        $country_name = trim($country_name);

        // अगर value खाली है, तो direct return
        if ($country_name === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($country_name));

        // पहले से cache में है तो वही लौटाओ
        if (isset($country_cache[$cacheKey])) {
            return $country_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT country_id 
                FROM xin_countries 
                WHERE country_name LIKE ? 
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$country_name.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $country_id = $result ? (int) $result->country_id : 0;

        // Cache में save करो
        $country_cache[$cacheKey] = $country_id;

        return $country_id;
    }
}
if (!function_exists('get_race_id')) {
    /**
     * Get race ID by race name
     * Cached per request for performance.
     *
     * @return int country_id or 0 if not found
     */
    function get_race_id($race_name)
    {
        static $race_cache = []; // cache for current request

        $race_name = trim($race_name);

        // अगर value खाली है, तो direct return
        if ($race_name === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($race_name));

        // पहले से cache में है तो वही लौटाओ
        if (isset($race_cache[$cacheKey])) {
            return $race_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT id 
                FROM xin_table_race_type_info 
                WHERE race_type LIKE ? 
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$race_name.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $race_id = $result ? (int) $result->id : 0;

        // Cache में save करो
        $race_cache[$cacheKey] = $race_id;

        return $race_id;
    }
}
if (!function_exists('get_festive_type')) {
    /**
     * Get festive type ID by festive type name
     * Cached per request for performance.
     *
     * @return int country_id or 0 if not found
     */
    function get_festive_type($festive_name)
    {
        static $festive_cache = []; // cache for current request

        $festive_name = trim($festive_name);

        // अगर value खाली है, तो direct return
        if ($festive_name === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($festive_name));

        // पहले से cache में है तो वही लौटाओ
        if (isset($festive_cache[$cacheKey])) {
            return $festive_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT id 
                FROM xin_table_festive_type_info 
                WHERE festive_type LIKE ? 
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$festive_name.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $festive_id = $result ? (int) $result->id : 0;

        // Cache में save करो
        $festive_cache[$cacheKey] = $festive_id;

        return $festive_id;
    }
}

if (!function_exists('get_leave_policy_id')) {
    /**
     * Get leave policy ID by leave policy name
     * Cached per request for performance.
     *
     * @param string $leave_policy_name
     *
     * @return int leave_policy_id or 0 if not found
     */
    function get_leave_policy_id($leave_policy_name)
    {
        static $leave_policy_cache = []; // cache for current request

        $leave_policy_name = trim($leave_policy_name);

        // अगर value खाली है, तो direct return
        if ($leave_policy_name === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($leave_policy_name));

        // पहले से cache में है तो वही लौटाओ
        if (isset($leave_policy_cache[$cacheKey])) {
            return $leave_policy_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT id
                FROM xin_table_leave_table
                WHERE title LIKE ?
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$leave_policy_name.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $leave_policy_id = $result ? (int) $result->id : 0;

        // Cache में save करो
        $leave_policy_cache[$cacheKey] = $leave_policy_id;

        return $leave_policy_id;
    }
}

if (!function_exists('get_contribution_name_by_id')) {
    function get_contribution_name_by_id($contribution_id)
    {
        static $contributionMap = null;

        if (!$contribution_id) {
            return '';
        }

        // Load once per request
        if ($contributionMap === null) {
            $CI = &get_instance();
            $rows = $CI->Contribution_fund_model->getContributionFunds();

            $contributionMap = [];
            foreach ($rows as $row) {
                $contributionMap[$row->id] = $row->contribution;
            }
        }

        return $contributionMap[$contribution_id] ?? '';
    }
}
if (!function_exists('get_contribution_amount')) {
    function get_contribution_amount($contribution_id, $gross_salary)
    {
        $CI = &get_instance();
        $contribution_amount = $CI->Contribution_fund_model->getContributionRate($gross_salary, $contribution_id);

        return $contribution_amount;
    }
}
if (!function_exists('get_contribution_status')) {
    function get_contribution_status($contribution_id, $gross_salary)
    {
        $CI = &get_instance();
        $contribution_amount = $CI->Contribution_fund_model->getContributionRate($gross_salary, $contribution_id);

        return $contribution_amount;
    }
}
// get deduction detaild by deduction id this is aw or ow helper
// get deduction details by deduction id (AW / OW helper)
if (!function_exists('get_deduction_details_by_id')) {
    function get_deduction_details_by_id($deduction_id, $pay_month, $employee_id)
    {
        $CI = &get_instance();

        // Convert 12-2025 → 2025-12-31
        $pay_date = date('Y-m-t', strtotime('01-'.$pay_month));

        $sql = 'SELECT *
                FROM xin_salary_deductions
                WHERE deduction_type_id = ?
                AND employee_id = ?
                AND from_date <= ?
                AND (to_date >= ? OR to_date IS NULL)
                LIMIT 1';

        $query = $CI->db->query($sql, [
            $deduction_id,
            $employee_id,
            $pay_date,
            $pay_date,
        ]);
        $result = $query->row();
        if (!empty($result) && $result->type_id == 1) {
            return 1;
        } else {
            return 0;
        }
    }
}
// get daya of leave
if (!function_exists('get_leave_days')) {
    function get_leave_days($employee_id, $year, $leave_id, $office_id)
    {
        $CI = &get_instance();
        $leave_record = $CI->Reports_model->get_employee_leaves($employee_id, $year, $leave_id);

        $no_of_days_count = 0;
        foreach ($leave_record->result() as $r) {
            $datetime1 = new DateTime($r->from_date);
            $datetime2 = new DateTime($r->to_date);
            $datetime2->modify('+1 day');
            $office_shift = $CI->Timesheet_model->read_office_shift_information($office_id);
            $interval = new DateInterval('P1D');
            $period = new DatePeriod($datetime1, $interval, $datetime2);
            // add new logic by debasis
            if ($r->is_half_day == 1) {
                $no_of_days_count += 0.5;
                continue; // half day leave के लिए बाकी logic skip करो
            }

            $no_of_days = [];
            foreach ($period as $d) {
                $p_day = $d->format('l');
                if ($p_day == 'Monday') {
                    if ($office_shift[0]->monday_in_time != '') {
                        $no_of_days[] = $d->format('Y-m-d');
                    }
                } elseif ($p_day == 'Tuesday') {
                    if ($office_shift[0]->tuesday_in_time != '') {
                        $no_of_days[] = $d->format('Y-m-d');
                    }
                } elseif ($p_day == 'Wednesday') {
                    if ($office_shift[0]->wednesday_in_time != '') {
                        $no_of_days[] = $d->format('Y-m-d');
                    }
                } elseif ($p_day == 'Thursday') {
                    if ($office_shift[0]->thursday_in_time != '') {
                        $no_of_days[] = $d->format('Y-m-d');
                    }
                } elseif ($p_day == 'Friday') {
                    if ($office_shift[0]->friday_in_time != '') {
                        $no_of_days[] = $d->format('Y-m-d');
                    }
                } elseif ($p_day == 'Saturday') {
                    if ($office_shift[0]->saturday_in_time != '') {
                        $no_of_days[] = $d->format('Y-m-d');
                    }
                } elseif ($p_day == 'Sunday') {
                    if ($office_shift[0]->sunday_in_time != '') {
                        $no_of_days[] = $d->format('Y-m-d');
                    }
                }
            }

            $no_of_days_count += count($no_of_days);
        }

        return $no_of_days_count;
    }
}
// get deduction amount by deduction amount
if (!function_exists('get_deduction_amount')) {
    function get_deduction_amount($deduction_id, $pay_month, $employee_id)
    {
        $CI = &get_instance();

        // Convert 12-2025 → month end in dd-mm-Y
        $dateObj = DateTime::createFromFormat('m-Y', $pay_month);
        if ($dateObj) {
            $pay_date = $dateObj->format('t-m-Y');   // 31-12-2025
        } else {
            $pay_date = date('t-m-Y');
        }

        $sql = "
            SELECT *
            FROM xin_salary_deductions
            WHERE deduction_type_id = ?
              AND employee_id = ?
              AND STR_TO_DATE(from_date, '%d-%m-%Y') <= STR_TO_DATE(?, '%d-%m-%Y')
              AND (
                    STR_TO_DATE(to_date, '%d-%m-%Y') >= STR_TO_DATE(?, '%d-%m-%Y')
                    OR to_date IS NULL
                  )
            LIMIT 1
        ";

        $query = $CI->db->query($sql, [
            $deduction_id,
            $employee_id,
            $pay_date,
            $pay_date,
        ]);

        $result = $query->row();

        if (!empty($result)) {
            return $result->amount;
        } else {
            return 0;
        }
    }
}
if (!function_exists('get_claim_amount')) {
    function get_claim_amount($claim_id, $pay_month, $employee_id)
    {
        $CI = &get_instance();

        // Convert 12-2025 → month start and month end in dd-mm-Y
        $dateObj = DateTime::createFromFormat('m-Y', $pay_month);
        if ($dateObj) {
            $month_start = $dateObj->format('01-m-Y');   // 01-12-2025
            $month_end = $dateObj->format('t-m-Y');     // 31-12-2025
        } else {
            $month_start = date('01-m-Y');
            $month_end = date('t-m-Y');
        }

        $sql = "
            SELECT *
            FROM xin_employee_claim
            WHERE claim_type_id = ?
              AND employee_id = ?
              AND status = ?
              AND STR_TO_DATE(date, '%d-%m-%Y') >= STR_TO_DATE(?, '%d-%m-%Y')
              AND STR_TO_DATE(date, '%d-%m-%Y') <= STR_TO_DATE(?, '%d-%m-%Y')
            LIMIT 1
        ";

        $query = $CI->db->query($sql, [
            $claim_id,
            $employee_id,
            1, // status = 1 (approved)
            $month_start,
            $month_end,
        ]);

        $result = $query->row();

        if (!empty($result)) {
            return $result->amount;
        } else {
            return 0;
        }
    }
}
if (!function_exists('get_comission_amount')) {
    function get_comission_amount($pay_month, $employee_id)
    {
        $CI = &get_instance();

        // 12-2025 → 2025-12-31
        $pay_date = date('Y-m-t', strtotime('01-'.$pay_month));

        $sql = 'SELECT *
                FROM xin_salary_commissions
                WHERE employee_id = ?
                AND commission_date <= ?
                ORDER BY commission_date DESC
                LIMIT 1';

        $query = $CI->db->query($sql, [
            $employee_id,
            $pay_date,
        ]);

        $result = $query->row();

        if (!empty($result) && (int) $result->commission_type === 9) {
            return $result;   // ya $result->commission_amount
        }

        return 0;
    }
}
if (!function_exists('get_share_option_amount')) {
    function get_share_option_amount($pay_month, $employee_id)
    {
        $CI = &get_instance();

        // 12-2025 → 2025-12-31
        $pay_date = date('Y-m-t', strtotime('01-'.$pay_month));

        $sql = 'SELECT *
                FROM xin_employee_share_options
                WHERE employee_id = ?
                AND date_of_grant <= ?
                ORDER BY date_of_grant DESC
                LIMIT 1';

        $query = $CI->db->query($sql, [
            $employee_id,
            $pay_date,
        ]);

        $result = $query->row();

        if (!empty($result) && (int) $result->so_scheme === 1) {
            return $result;   // ya $result->commission_amount
        }

        return 0;
    }
}

if (!function_exists('get_contract_id')) {
    /**
     * Get contract ID by contract name
     * Cached per request for performance.
     *
     * @param string $contract_name
     *
     * @return int contract_id or 0 if not found
     */
    function get_contract_id($contract_name)
    {
        static $contract_cache = []; // cache for current request

        $contract_name = trim($contract_name);

        // अगर value खाली है, तो direct return
        if ($contract_name === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($contract_name));

        // पहले से cache में है तो वही लौटाओ
        if (isset($contract_cache[$cacheKey])) {
            return $contract_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT contract_type_id
                FROM xin_contract_type
                WHERE name LIKE ?
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$contract_name.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $contract_id = $result ? (int) $result->contract_type_id : 0;

        // Cache में save करो
        $contract_cache[$cacheKey] = $contract_id;

        return $contract_id;
    }
}

if (!function_exists('get_share_option_id')) {
    /**
     * Get share option ID by share option name
     * Cached per request for performance.
     *
     * @param string $share_option_name
     *
     * @return int share_option_id or 0 if not found
     */
    function get_share_option_id($share_option_name)
    {
        static $share_option_cache = []; // cache for current request

        $share_option_name = trim($share_option_name);

        // अगर value खाली है, तो direct return
        if ($share_option_name === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($share_option_name));

        // पहले से cache में है तो वही लौटाओ
        if (isset($share_option_cache[$cacheKey])) {
            return $share_option_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT id
                FROM xin_share_option_scheme
                WHERE scheme_shortname LIKE ?
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$share_option_name.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $share_option_id = $result ? (int) $result->id : 0;

        // Cache में save करो
        $share_option_cache[$cacheKey] = $share_option_id;

        return $share_option_id;
    }
}

if (!function_exists('get_share_company_id')) {
    /**
     * Get share option ID by share option name
     * Cached per request for performance.
     *
     * @return int share_option_id or 0 if not found
     */
    function get_share_company_id($company_name)
    {
        static $share_company_cache = []; // cache for current request

        $share_company_name = trim($company_name);

        // अगर value खाली है, तो direct return
        if ($share_company_name === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($share_company_name));

        // पहले से cache में है तो वही लौटाओ
        if (isset($share_company_cache[$cacheKey])) {
            return $share_company_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT company_id 
                FROM xin_companies
                WHERE name LIKE ?
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$share_company_name.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $company_id = $result ? (int) $result->company_id : 0;

        // Cache में save करो
        $share_company_cache[$cacheKey] = $company_id;

        return $company_id;
    }
}

if (!function_exists('get_allowance_id')) {
    /**
     * Get allowance ID by allowance name
     * Cached per request for performance.
     *
     * @param string $allowance_name
     *
     * @return int allowance_id or 0 if not found
     */
    function get_allowance_id($allowance_name)
    {
        static $allowance_cache = []; // cache for current request

        $allowance_name = trim($allowance_name);

        // अगर value खाली है, तो direct return
        if ($allowance_name === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($allowance_name));

        // पहले से cache में है तो वही लौटाओ
        if (isset($allowance_cache[$cacheKey])) {
            return $allowance_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT id
                FROM xin_payment_deduction_types
                WHERE payment_deduction_name LIKE ?
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$allowance_name.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $allowance_id = $result ? (int) $result->id : 0;

        // Cache में save करो
        $allowance_cache[$cacheKey] = $allowance_id;

        return $allowance_id;
    }
}

if (!function_exists('get_commission_id')) {
    /**
     * Get commission ID by commission name
     * Cached per request for performance.
     *
     * @param string $commission_name
     *
     * @return int commission_id or 0 if not found
     */
    function get_commission_id($commission_name)
    {
        static $commission_cache = []; // cache for current request

        $commission_name = trim($commission_name);

        // अगर value खाली है, तो direct return
        if ($commission_name === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($commission_name));

        // पहले से cache में है तो वही लौटाओ
        if (isset($commission_cache[$cacheKey])) {
            return $commission_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT id
                FROM xin_payment_deduction_types
                WHERE payment_deduction_name LIKE ?
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$commission_name.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $commission_id = $result ? (int) $result->id : 0;

        // Cache में save करो
        $commission_cache[$cacheKey] = $commission_id;

        return $commission_id;
    }
}

if (!function_exists('get_deduction_id')) {
    /**
     * Get deduction ID by deduction name
     * Cached per request for performance.
     *
     * @param string $deduction_name
     *
     * @return int deduction_id or 0 if not found
     */
    function get_deduction_id($deduction_name)
    {
        static $deduction_cache = []; // cache for current request

        $deduction_name = trim($deduction_name);

        // अगर value खाली है, तो direct return
        if ($deduction_name === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($deduction_name));

        // पहले से cache में है तो वही लौटाओ
        if (isset($deduction_cache[$cacheKey])) {
            return $deduction_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT deduction_type_id 
                FROM xin_deduction_type
                WHERE deduction_type LIKE ?
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$deduction_name.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $deduction_id = $result ? (int) $result->deduction_type_id : 0;

        // Cache में save करो
        $deduction_cache[$cacheKey] = $deduction_id;

        return $deduction_id;
    }
}

if (!function_exists('get_contribution_id')) {
    /**
     * Get contribution ID by contribution name
     * Cached per request for performance.
     *
     * @param string $contribution_name
     *
     * @return int contribution_id or 0 if not found
     */
    function get_contribution_id($contribution_name)
    {
        static $contribution_cache = []; // cache for current request

        $contribution_name = trim($contribution_name);

        // अगर value खाली है, तो direct return
        if ($contribution_name === '') {
            return 0;
        }

        // cache key बनाओ (case-insensitive)
        $cacheKey = md5(strtolower($contribution_name));

        // पहले से cache में है तो वही लौटाओ
        if (isset($contribution_cache[$cacheKey])) {
            return $contribution_cache[$cacheKey];
        }

        // CodeIgniter instance
        $CI = &get_instance();

        // Secure parameter binding वाला query
        $sql = 'SELECT id
                FROM xin_contribution_funds
                WHERE contribution LIKE ?
                LIMIT 1';

        $query = $CI->db->query($sql, ['%'.$contribution_name.'%']);
        $result = $query->row();

        // ID निकालो (अगर मिला)
        $contribution_id = $result ? (int) $result->id : 0;

        // Cache में save करो
        $contribution_cache[$cacheKey] = $contribution_id;

        return $contribution_id;
    }
}

if (!function_exists('check_working_day')) {
    function check_working_day($office_id, $company_id, $day)
    {
        $CI = &get_instance();
        $sql = 'SELECT `'.$day."_in_time` FROM xin_office_shift WHERE office_shift_id = $office_id AND company_id = $company_id";
        $query = $CI->db->query($sql);
        $result = $query->row();

        if ($result->{$day.'_in_time'}) {
            return true;
        } else {
            return false;
        }
    }
}
if (!function_exists('check_working_day_hour')) {
    function check_working_day_hour($office_id, $company_id, $day)
    {
        $CI = &get_instance();
        $sql = 'SELECT `'.$day.'_in_time`,`'.$day."_out_time` FROM xin_office_shift WHERE office_shift_id = $office_id AND company_id = $company_id";
        $query = $CI->db->query($sql);
        $result = $query->row();

        if ($result->{$day.'_in_time'}) {
            return (((float) $result->{$day.'_out_time'} - (float) $result->{$day.'_in_time'}) - 1) / 2;
        } else {
            return false;
        }
    }
}
if (!function_exists('check_working_day_hour_ot')) {
    function check_working_day_hour_ot($office_id, $company_id, $day)
    {
        $CI = &get_instance();
        $sql = 'SELECT `'.$day.'_in_time`,`'.$day."_out_time` FROM xin_office_shift WHERE office_shift_id = $office_id AND company_id = $company_id";
        $query = $CI->db->query($sql);
        $result = $query->row();

        if ($result->{$day.'_in_time'}) {
            $inTime = DateTime::createFromFormat('H:i', $result->{$day.'_in_time'});
            $outTime = DateTime::createFromFormat('H:i', $result->{$day.'_out_time'});

            if ($inTime && $outTime) {
                $interval = $inTime->diff($outTime);
                $totalMinutes = ($interval->h * 60) + $interval->i;
                // Subtract 1 hour (60 minutes) for break
                $totalMinutes = max(0, $totalMinutes - 60);
                $hours = floor($totalMinutes / 60);
                $minutes = $totalMinutes % 60;

                return sprintf('%02d:%02d', $hours, $minutes);
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}
if (!function_exists('compare_time')) {
    function compare_time($val1, $val2)
    {
        // Normalize time to HH:MM format
        $normalize = function ($time) {
            $time = trim($time);
            if (strpos($time, ':') === false) {
                return str_pad($time, 2, '0', STR_PAD_LEFT).':00';
            } else {
                $parts = explode(':', $time);
                $hour = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
                $minute = isset($parts[1]) ? str_pad($parts[1], 2, '0', STR_PAD_LEFT) : '00';

                return $hour.':'.$minute;
            }
        };

        return $normalize($val1) >= $normalize($val2);
    }
}
if (!function_exists('subtractTime')) {
    function subtractTime($startTime, $endTime)
    {
        $start = DateTime::createFromFormat('H:i', $startTime);
        $end = DateTime::createFromFormat('H:i', $endTime);

        // If end time is less than or equal to start, consider next day
        if ($end <= $start) {
            $end->modify('+1 day');
        }

        $interval = $start->diff($end);

        // Calculate total hours (including days if time crosses midnight)
        $hours = $interval->h + ($interval->days * 24);
        $minutes = $interval->i;

        return sprintf('%02d:%02d', $hours, $minutes);
    }
}

if (!function_exists('compare_time_ot')) {
    function compare_time_ot($val1, $val2)
    {
        // Normalize time to HH:MM format
        $normalize = function ($time) {
            $time = trim($time);
            if (strpos($time, ':') === false) {
                return str_pad($time, 2, '0', STR_PAD_LEFT).':00';
            } else {
                $parts = explode(':', $time);
                $hour = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
                $minute = isset($parts[1]) ? str_pad($parts[1], 2, '0', STR_PAD_LEFT) : '00';

                return $hour.':'.$minute;
            }
        };

        return $normalize($val1) < $normalize($val2);
    }
}

if (!function_exists('get_main_departments_employees')) {
    function get_main_departments_employees()
    {
        $CI = &get_instance();
        $sql = 'select d.*,e.* from xin_departments as d, xin_employees as e where d.department_id = e.department_id';
        $query = $CI->db->query($sql);
        $result = $query->result();

        return $result;
    }
}
if (!function_exists('get_sub_departments_employees')) {
    function get_sub_departments_employees($id, $empid)
    {
        $CI = &get_instance();
        // $sql = "select d.*,e.* from xin_sub_departments as d, xin_employees as e where d.sub_department_id = e.sub_department_id and e.department_id = '".$id."' and e.employee_id!= '".$empid."' group by e.sub_department_id";
        $sql = "select d.*,e.* from xin_sub_departments as d, xin_employees as e where d.sub_department_id = e.sub_department_id and e.department_id = '".$id."' and e.employee_id!= '".$empid."' group by e.sub_department_id";
        $query = $CI->db->query($sql);
        $result = $query->result();

        return $result;
    }
}
if (!function_exists('get_sub_departments_designations')) {
    function get_sub_departments_designations($id, $empid, $mainid)
    {
        $CI = &get_instance();
        $sql = "select d.*,e.* from xin_designations as d, xin_employees as e where d.designation_id = e.designation_id and e.employee_id!= '".$empid."' and e.employee_id!= '".$mainid."' and e.designation_id = '".$id."'";
        $query = $CI->db->query($sql);
        $result = $query->result();

        return $result;
    }
}
if (!function_exists('get_main_companies_chart')) {
    function get_main_companies_chart()
    {
        $CI = &get_instance();
        $sql = 'select * from xin_companies';
        $query = $CI->db->query($sql);
        $result = $query->result();

        return $result;
    }
}
if (!function_exists('get_main_companies_location_chart')) {
    function get_main_companies_location_chart($company_id)
    {
        $CI = &get_instance();
        $sql = "select * from xin_office_location where company_id = '".$company_id."'";
        $query = $CI->db->query($sql);
        $result = $query->result();

        return $result;
    }
}
if (!function_exists('get_location_departments_head_employees')) {
    function get_location_departments_head_employees($location_id)
    {
        $CI = &get_instance();
        $sql = "select * from xin_departments where location_id = '".$location_id."'";
        $query = $CI->db->query($sql);
        $result = $query->result();

        return $result;
    }
}
if (!function_exists('get_main_departments_head_employees')) {
    function get_main_departments_head_employees()
    {
        $CI = &get_instance();
        $sql = 'select * from xin_departments';
        $query = $CI->db->query($sql);
        $result = $query->result();

        return $result;
    }
}
if (!function_exists('get_departments_designations')) {
    function get_departments_designations($department_id, $employee_id)
    {
        $CI = &get_instance();
        $sql = "select d.*,e.* from xin_designations as d, xin_employees as e where d.department_id= '".$department_id."' and d.designation_id = e.designation_id";
        $CI->db->group_by('d.designation_id');
        $query = $CI->db->query($sql);
        $result = $query->result();

        return $result;
    }
}
if (!function_exists('total_salaries_paid')) {
    function total_salaries_paid()
    {
        $CI = &get_instance();
        $CI->db->from('xin_salary_payslips');
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();
            $tinc = 0;
            foreach ($result as $inc) {
                $tinc += $inc->net_salary;
            }

            return $tinc;
        } else {
            return 0;
        }
    }
}

if (!function_exists('get_allowances_type_heler')) {
    function get_allowances_type_heler(int $id, string $month_year, $allname)
    {
        $month_year = '01-'.$month_year;
        $dateTime = DateTime::createFromFormat('d-m-Y', $month_year);
        $newDate = $dateTime->format('Y-m-d');
        $CI = &get_instance();
        $CI->db->select('sa.allowance_id, sa.allowance_title, sa.allowance_amount, sa.salary_month, dt.id, dt.cpf, dt.tax, dt.sdl, dt.shg,SUM(sa.allowance_amount) as total_allowance');
        $CI->db->from('xin_salary_allowances as sa');
        $CI->db->join('xin_payment_deduction_types as dt', 'sa.payment_type_id = dt.id');
        $CI->db->where('sa.employee_id', $id);
        $CI->db->where('sa.allowance_title', $allname);
        $CI->db->where('(sa.salary_month = \''.$newDate.'\' OR sa.salary_month IS NULL)', null, false);
        $result = $CI->db->get();
        if ($result->num_rows() > 0) {
            return $result->row()->allowance_amount;
        } else {
            return false;
        }
    }
}

if (!function_exists('get_deduction_type_heler')) {
    function get_deduction_type_heler(int $id, $date, $type)
    {
        $CI = &get_instance();

        $CI->db->select('SUM(dt_data.amount) as deductin_amount');
        $CI->db->from('xin_deduction_type as de_t');
        $CI->db->join('xin_salary_deductions as dt_data', 'dt_data.deduction_type_id = de_t.deduction_type_id');
        $CI->db->where('dt_data.employee_id', $id);
        $CI->db->where('de_t.deduction_type', $type);
        $CI->db->where("'$date' BETWEEN from_date AND to_date");

        $result = $CI->db->get();
        if ($result->num_rows() > 0) {
            return $result->row()->deductin_amount;
        } else {
            return false;
        }
    }
}
if (!function_exists('get_commission_type_heler')) {
    function get_commission_type_heler(int $id, $date, $type)
    {
        $CI = &get_instance();

        $month_year = '01-'.$date;
        $dateTime = DateTime::createFromFormat('d-m-Y', $month_year);
        $newDate = $dateTime->format('Y-m-d');

        $CI->db->select('SUM(sc.commission_amount) as total_commission_amount, sc.commission_type, dt.pd_type, dt.cpf, dt.tax, dt.sdl, dt.shg');
        $CI->db->from('xin_salary_commissions as sc');
        $CI->db->join('xin_payment_deduction_types as dt', 'sc.commission_type = dt.id');
        $CI->db->where('sc.employee_id', $id);
        $CI->db->where('dt.payment_deduction_name', $type);
        $CI->db->where("MONTH(STR_TO_DATE(sc.commission_date, '%d-%m-%Y')) = MONTH(STR_TO_DATE('$month_year', '%d-%m-%Y'))", null, false);
        $CI->db->where("YEAR(STR_TO_DATE(sc.commission_date, '%d-%m-%Y')) = YEAR(STR_TO_DATE('$month_year', '%d-%m-%Y'))", null, false);

        $result = $CI->db->get();
        // print_r($result->result());die;
        if ($result->num_rows() > 0) {
            return $result->row()->total_commission_amount;
        } else {
            return false;
        }
    }
}
if (!function_exists('total_invoices_paid')) {
    function total_invoices_paid()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_transaction');
        $CI->db->where('transaction_type', 'income');
        $CI->db->where('dr_cr', 'cr');
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();
            $tinc = 0;
            foreach ($result as $inc) {
                $tinc += $inc->amount;
            }

            return $tinc;
        } else {
            return 0;
        }
    }
}
if (!function_exists('count_leaves_info')) {
    function count_leaves_info($leave_type_id, $employee_id)
    {
        $CI = &get_instance();
        $CI->db->from('xin_leave_applications');
        $CI->db->where('employee_id', $employee_id);
        $CI->db->where('leave_type_id', $leave_type_id);
        $CI->db->where('status!=', 3);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();
            $tinc = 0;
            foreach ($result as $inc) {
                $ifrom_date = $inc->from_date;
                $ito_date = $inc->to_date;
                $datetime1 = new DateTime($ifrom_date);
                $datetime2 = new DateTime($ito_date);
                $interval = $datetime1->diff($datetime2);
                if (strtotime($inc->from_date) == strtotime($inc->to_date)) {
                    ++$tinc;
                } else {
                    $tinc += $interval->format('%a') + 1;
                }
            }

            return $tinc;
        } else {
            return 0;
        }
    }
}
if (!function_exists('total_tickets')) {
    function total_tickets()
    {
        $CI = &get_instance();
        $CI->db->from('xin_support_tickets');
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('total_open_tickets')) {
    function total_open_tickets()
    {
        $CI = &get_instance();
        $CI->db->from('xin_support_tickets');
        $CI->db->where('ticket_status', 1);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('total_closed_tickets')) {
    function total_closed_tickets()
    {
        $CI = &get_instance();
        $CI->db->from('xin_support_tickets');
        $CI->db->where('ticket_status', 2);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('active_employees')) {
    function active_employees()
    {
        $CI = &get_instance();
        $CI->db->from('xin_employees');
        $CI->db->where('is_active', 1);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('inactive_employees')) {
    function inactive_employees()
    {
        $CI = &get_instance();
        $CI->db->from('xin_employees');
        $CI->db->where('is_active', 0);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('completed_tasks')) {
    function completed_tasks()
    {
        $CI = &get_instance();
        $CI->db->from('xin_tasks');
        $CI->db->where('task_status', 2);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('inprogress_tasks')) {
    function inprogress_tasks()
    {
        $CI = &get_instance();
        $CI->db->from('xin_tasks');
        $CI->db->where('task_status', 1);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('total_account_balances')) {
    function total_account_balances()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_bankcash');
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();
            $tinc = 0;
            foreach ($result as $inc) {
                $tinc += $inc->account_balance;
            }

            return $tinc;
        } else {
            return 0;
        }
    }
}
// after v1.0.11
if (!function_exists('system_settings_info')) {
    function system_settings_info($id)
    {
        $CI = &get_instance();
        $CI->db->from('xin_system_setting');
        $CI->db->where('setting_id', $id);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->row();

            return $result;
        } else {
            return '';
        }
    }
}
if (!function_exists('xin_company_info')) {
    function xin_company_info($id)
    {
        $CI = &get_instance();
        $CI->db->from('xin_company_info');
        $CI->db->where('company_info_id', $id);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->row();

            return $result;
        } else {
            return '';
        }
    }
}
if (!function_exists('read_invoice_record')) {
    function read_invoice_record($id)
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('invoice_id', $id);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->row();

            return $result;
        } else {
            return '';
        }
    }
}
if (!function_exists('get_invoice_transaction_record')) {
    function get_invoice_transaction_record($id)
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_transaction');
        $CI->db->where('transaction_type', 'income');
        $CI->db->where('invoice_id', $id);
        $query = $CI->db->get();

        return $query;
    }
}
if (!function_exists('system_currency_sign')) {
    // set currency sign
    function system_currency_sign($number)
    {
        // get details
        $system_setting = system_settings_info(1);
        // currency code/symbol
        if ($system_setting->show_currency == 'code') {
            $ar_sc = explode(' -', $system_setting->default_currency_symbol);
            $sc_show = $ar_sc[0];
        } else {
            $ar_sc = explode('- ', $system_setting->default_currency_symbol);
            $sc_show = $ar_sc[1];
        }
        if ($system_setting->currency_position == 'Prefix') {
            $sign_value = $sc_show.''.$number;
        } else {
            $sign_value = $number.''.$sc_show;
        }

        return $sign_value;
    }
}
// single client
if (!function_exists('clients_invoice_paid_count')) {
    function clients_invoice_paid_count($cid)
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('client_id', $cid);
        $CI->db->where('status', 1);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
// all
if (!function_exists('all_invoice_paid_count')) {
    function all_invoice_paid_count()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('status', 1);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
// all
if (!function_exists('all_invoice_unpaid_count')) {
    function all_invoice_unpaid_count()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('status', 0);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('clients_invoice_unpaid_count')) {
    function clients_invoice_unpaid_count($cid)
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('client_id', $cid);
        $CI->db->where('status', 0);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('clients_project_inprogress')) {
    function clients_project_inprogress($cid)
    {
        $CI = &get_instance();
        $CI->db->from('xin_projects');
        $CI->db->where('client_id', $cid);
        $CI->db->where('status', 1);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('clients_project_completed')) {
    function clients_project_completed($cid)
    {
        $CI = &get_instance();
        $CI->db->from('xin_projects');
        $CI->db->where('client_id', $cid);
        $CI->db->where('status', 2);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('clients_project_notstarted')) {
    function clients_project_notstarted($cid)
    {
        $CI = &get_instance();
        $CI->db->from('xin_projects');
        $CI->db->where('client_id', $cid);
        $CI->db->where('status', 0);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('clients_project_deffered')) {
    function clients_project_deffered($cid)
    {
        $CI = &get_instance();
        $CI->db->from('xin_projects');
        $CI->db->where('client_id', $cid);
        $CI->db->where('status', 3);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('clients_invoice_paid_amount')) {
    function clients_invoice_paid_amount($cid)
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('client_id', $cid);
        $CI->db->where('status', 1);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();
            $tinc = 0;
            foreach ($result as $inc) {
                $tinc += $inc->grand_total;
            }

            return $tinc;
        } else {
            return 0;
        }
    }
}
// all
if (!function_exists('all_invoice_paid_amount')) {
    function all_invoice_paid_amount()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('status', 1);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();
            $tinc = 0;
            foreach ($result as $inc) {
                $tinc += $inc->grand_total;
            }

            return $tinc;
        } else {
            return 0;
        }
    }
}
// all
if (!function_exists('all_invoice_unpaid_amount')) {
    function all_invoice_unpaid_amount()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('status', 0);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();
            $tinc = 0;
            foreach ($result as $inc) {
                $tinc += $inc->grand_total;
            }

            return $tinc;
        } else {
            return 0;
        }
    }
}
if (!function_exists('clients_invoice_unpaid_amount')) {
    function clients_invoice_unpaid_amount($cid)
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('client_id', $cid);
        $CI->db->where('status', 0);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();
            $tinc = 0;
            foreach ($result as $inc) {
                $tinc += $inc->grand_total;
            }

            return $tinc;
        } else {
            return 0;
        }
    }
}
if (!function_exists('last_client_invoice_info')) {
    function last_client_invoice_info()
    {
        $CI = &get_instance();
        $sql = 'SELECT * FROM xin_hrsale_invoices order by invoice_id desc limit 1';
        $query = $CI->db->query($sql);
        if ($query->num_rows() > 0) {
            $inv = $query->result();
            if (!is_null($inv)) {
                return $invid = $inv[0]->invoice_id;
            } else {
                return $invid = 0;
            }
        } else {
            return $invid = 0;
        }
    }
}
if (!function_exists('total_travel_expense')) {
    function total_travel_expense()
    {
        $CI = &get_instance();
        $CI->db->from('xin_employee_travels');
        $CI->db->where('status', 1);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();
            $tinc = 0;
            foreach ($result as $inc) {
                $tinc += $inc->actual_budget;
            }

            return $tinc;
        } else {
            return 0;
        }
    }
}
if (!function_exists('pending_travel')) {
    function pending_travel()
    {
        $CI = &get_instance();
        $CI->db->from('xin_employee_travels');
        $CI->db->where('status', 0);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('pending_leave_request')) {
    function pending_leave_request()
    {
        $CI = &get_instance();
        $CI->db->from('xin_leave_applications');
        $CI->db->where('status', 1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('accepted_leave_request')) {
    function accepted_leave_request()
    {
        $CI = &get_instance();
        $CI->db->from('xin_leave_applications');
        $CI->db->where('status', 2);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('rejected_leave_request')) {
    function rejected_leave_request()
    {
        $CI = &get_instance();
        $CI->db->from('xin_leave_applications');
        $CI->db->where('status', 3);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('rejected_leave_request')) {
    function rejected_leave_request()
    {
        $CI = &get_instance();
        $CI->db->from('xin_leave_applications');
        $CI->db->where('status', 3);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('employee_total_shifts')) {
    function employee_total_shifts()
    {
        $CI = &get_instance();
        $CI->db->from('xin_office_shift');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('accepted_travel')) {
    function accepted_travel()
    {
        $CI = &get_instance();
        $CI->db->from('xin_employee_travels');
        $CI->db->where('status', 1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('rejected_travel')) {
    function rejected_travel()
    {
        $CI = &get_instance();
        $CI->db->from('xin_employee_travels');
        $CI->db->where('status', 2);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_training')) {
    function total_training()
    {
        $CI = &get_instance();
        $CI->db->from('xin_training');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_pending_training')) {
    function total_pending_training()
    {
        $CI = &get_instance();
        $CI->db->from('xin_training');
        $CI->db->where('training_status', 0);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_started_training')) {
    function total_started_training()
    {
        $CI = &get_instance();
        $CI->db->from('xin_training');
        $CI->db->where('training_status', 1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_completed_training')) {
    function total_completed_training()
    {
        $CI = &get_instance();
        $CI->db->from('xin_training');
        $CI->db->where('training_status', 2);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_assets')) {
    function total_assets()
    {
        $CI = &get_instance();
        $CI->db->from('xin_assets');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_projects')) {
    function total_projects()
    {
        $CI = &get_instance();
        $CI->db->from('xin_projects');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_last_projects')) {
    function total_last_projects()
    {
        $CI = &get_instance();
        $CI->db->from('xin_projects');
        $CI->db->order_by('project_id', 'desc');
        $CI->db->limit(3);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('total_last_tasks')) {
    function total_last_tasks()
    {
        $CI = &get_instance();
        $CI->db->from('xin_tasks');
        $CI->db->order_by('task_id', 'desc');
        $CI->db->limit(3);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('total_last_invoices')) {
    function total_last_invoices()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->order_by('invoice_id', 'desc');
        $CI->db->limit(4);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('total_last_leaves')) {
    function total_last_leaves()
    {
        $CI = &get_instance();
        $CI->db->from('xin_leave_applications');
        $CI->db->order_by('leave_id', 'desc');
        $CI->db->limit(5);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('total_last_holidays')) {
    function total_last_holidays()
    {
        $CI = &get_instance();
        $CI->db->from('xin_holidays');
        $CI->db->order_by('holiday_id', 'desc');
        $CI->db->limit(2);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('total_last_overtime_request')) {
    function total_last_overtime_request()
    {
        $CI = &get_instance();
        $CI->db->from('xin_attendance_time_request');
        $CI->db->order_by('time_request_id', 'desc');
        $CI->db->limit(2);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('total_last_estimates')) {
    function total_last_estimates()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_quotes');
        $CI->db->order_by('quote_id', 'desc');
        $CI->db->limit(4);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('total_last_5_invoice_payments')) {
    function total_last_5_invoice_payments()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_transaction');
        $CI->db->order_by('transaction_id', 'desc');
        $CI->db->where('invoice_id!=', '');
        $CI->db->limit(5);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('total_last_clients')) {
    function total_last_clients()
    {
        $CI = &get_instance();
        $CI->db->from('xin_clients');
        $CI->db->order_by('client_id', 'desc');
        $CI->db->limit(3);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('total_last_leads')) {
    function total_last_leads()
    {
        $CI = &get_instance();
        $CI->db->from('xin_leads');
        $CI->db->order_by('client_id', 'desc');
        $CI->db->limit(3);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('total_last_5_qprojects')) {
    function total_last_5_qprojects()
    {
        $CI = &get_instance();
        $CI->db->from('xin_quoted_projects');
        $CI->db->order_by('project_id', 'desc');
        $CI->db->limit(5);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('get_projects_status')) {
    function get_projects_status()
    {
        $CI = &get_instance();
        $CI->db->from('xin_projects');
        $CI->db->group_by('status');
        $query = $CI->db->get();

        return $query;
    }
}
if (!function_exists('get_tasks_status')) {
    function get_tasks_status()
    {
        $CI = &get_instance();
        $CI->db->from('xin_tasks');
        $CI->db->group_by('task_status');
        $query = $CI->db->get();

        return $query;
    }
}
if (!function_exists('total_projects_status')) {
    function total_projects_status($status)
    {
        $CI = &get_instance();
        $CI->db->from('xin_projects');
        $CI->db->where('status', $status);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_tasks_status')) {
    function total_tasks_status($status)
    {
        $CI = &get_instance();
        $CI->db->from('xin_tasks');
        $CI->db->where('task_status', $status);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_tasks')) {
    function total_tasks()
    {
        $CI = &get_instance();
        $CI->db->from('xin_tasks');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_completed_tasks')) {
    function total_completed_tasks()
    {
        $CI = &get_instance();
        $CI->db->from('xin_tasks');
        $CI->db->where('task_status', 2);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_inprogress_tasks')) {
    function total_inprogress_tasks()
    {
        $CI = &get_instance();
        $CI->db->from('xin_tasks');
        $CI->db->where('task_status', 1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_cancelled_projects')) {
    function total_cancelled_projects()
    {
        $CI = &get_instance();
        $CI->db->from('xin_projects');
        $CI->db->where('status', 3);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_completed_projects')) {
    function total_completed_projects()
    {
        $CI = &get_instance();
        $CI->db->from('xin_projects');
        $CI->db->where('status', 2);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_clients')) {
    function total_clients()
    {
        $CI = &get_instance();
        $CI->db->from('xin_clients');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_leads')) {
    function total_leads()
    {
        $CI = &get_instance();
        $CI->db->from('xin_leads');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_leads_converted')) {
    function total_leads_converted()
    {
        $CI = &get_instance();
        $CI->db->from('xin_leads');
        $CI->db->where('is_changed', 1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_invoices')) {
    function total_invoices()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_paid_invoices')) {
    function total_paid_invoices()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('status', 1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_unpaid_invoices')) {
    function total_unpaid_invoices()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('status', 0);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_estimate')) {
    function total_estimate()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_quotes');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_estimate_converted')) {
    function total_estimate_converted()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_quotes');
        $CI->db->where('status', 1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_quoted_projects')) {
    function total_quoted_projects()
    {
        $CI = &get_instance();
        $CI->db->from('xin_quoted_projects');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_assets_working')) {
    function total_assets_working()
    {
        $CI = &get_instance();
        $CI->db->from('xin_assets');
        $CI->db->where('is_working', 1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('total_assets_not_working')) {
    function total_assets_not_working()
    {
        $CI = &get_instance();
        $CI->db->from('xin_assets');
        $CI->db->where('is_working', 0);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('cr_quote_quoted')) {
    function cr_quote_quoted()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_quotes');
        $CI->db->where('status', 0);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('cr_quote_project_created')) {
    function cr_quote_project_created()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_quotes');
        $CI->db->where('status', 1);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('cr_quote_inprogress')) {
    function cr_quote_inprogress()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_quotes');
        $CI->db->where('status', 2);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('cr_quote_project_completed')) {
    function cr_quote_project_completed()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_quotes');
        $CI->db->where('status', 3);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('cr_quote_invoiced')) {
    function cr_quote_invoiced()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_quotes');
        $CI->db->where('status', 4);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('cr_quote_paid')) {
    function cr_quote_paid()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_quotes');
        $CI->db->where('status', 5);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('cr_quote_deffered')) {
    function cr_quote_deffered()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_quotes');
        $CI->db->where('status', 6);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
if (!function_exists('employee_leave_halfday_cal')) {
    function employee_leave_halfday_cal($leave_type_id, $employee_id)
    {
        $CI = &get_instance();
        $CI->db->from('xin_leave_applications');
        $CI->db->where('employee_id', $employee_id);
        $CI->db->where('leave_type_id', $leave_type_id);
        $CI->db->where('is_half_day', 1);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return $query->result();
        }
    }
}
if (!function_exists('employee_request_leaves')) {
    function employee_request_leaves()
    {
        $CI = &get_instance();
        $CI->db->from('xin_leave_applications');
        // $CI->db->where('status',1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('employee_holidays')) {
    function employee_holidays()
    {
        $CI = &get_instance();
        $CI->db->from('xin_holidays');
        // $CI->db->where('status',1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('employee_published_holidays')) {
    function employee_published_holidays()
    {
        $CI = &get_instance();
        $CI->db->from('xin_holidays');
        $CI->db->where('is_publish', 1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('employee_unpublished_holidays')) {
    function employee_unpublished_holidays()
    {
        $CI = &get_instance();
        $CI->db->from('xin_holidays');
        $CI->db->where('is_publish', 0);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('employee_overtime_request')) {
    function employee_overtime_request()
    {
        $CI = &get_instance();
        $CI->db->from('xin_attendance_time_request');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('employee_approved_overtime_request')) {
    function employee_approved_overtime_request()
    {
        $CI = &get_instance();
        $CI->db->from('xin_attendance_time_request');
        $CI->db->where('is_approved', 2);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('employee_pending_overtime_request')) {
    function employee_pending_overtime_request()
    {
        $CI = &get_instance();
        $CI->db->from('xin_attendance_time_request');
        $CI->db->where('is_approved', 1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('employee_rejected_overtime_request')) {
    function employee_rejected_overtime_request()
    {
        $CI = &get_instance();
        $CI->db->from('xin_attendance_time_request');
        $CI->db->where('is_approved', 3);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('dashboard_total_sales')) {
    function dashboard_total_sales()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_transaction');
        $CI->db->where('transaction_type', 'income');
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();
            $tinc = 0;
            foreach ($result as $inc) {
                $tinc += $inc->amount;
            }

            return $tinc;
        } else {
            return 0;
        }
    }
}
if (!function_exists('dashboard_total_expense')) {
    function dashboard_total_expense()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_transaction');
        $CI->db->where('transaction_type', 'expense');
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();
            $texp = 0;
            foreach ($result as $exp) {
                $texp += $exp->amount;
            }

            return $texp;
        } else {
            return 0;
        }
    }
}
if (!function_exists('dashboard_total_payees')) {
    function dashboard_total_payees()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_payees');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('dashboard_total_payers')) {
    function dashboard_total_payers()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_payers');
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('dashboard_paid_invoices')) {
    function dashboard_paid_invoices()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('status', 1);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('dashboard_unpaid_invoices')) {
    function dashboard_unpaid_invoices()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('status', 0);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('dashboard_cancelled_invoices')) {
    function dashboard_cancelled_invoices()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->where('status', 2);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
if (!function_exists('dashboard_last_two_invoices')) {
    function dashboard_last_two_invoices()
    {
        $CI = &get_instance();
        $CI->db->from('xin_hrsale_invoices');
        $CI->db->order_by('invoice_id', 'desc');
        $CI->db->limit(2);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();

            return $result;
        } else {
            $result = $query->result();

            return $result;
        }
    }
}
if (!function_exists('dashboard_bankcash')) {
    function dashboard_bankcash()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_bankcash');
        $CI->db->order_by('bankcash_id', 'asc');
        $CI->db->limit(6);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();

            return $result;
        } else {
            $result = $query->result();

            return $result;
        }
    }
}
if (!function_exists('dashboard_last_five_income')) {
    function dashboard_last_five_income()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_transaction');
        $CI->db->where('transaction_type', 'income');
        $CI->db->order_by('transaction_id', 'desc');
        $CI->db->limit(4);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();

            return $result;
        } else {
            $result = $query->result();

            return $result;
        }
    }
}
if (!function_exists('dashboard_last_five_expense')) {
    function dashboard_last_five_expense()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_transaction');
        $CI->db->where('transaction_type', 'expense');
        $CI->db->order_by('transaction_id', 'desc');
        $CI->db->limit(4);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();

            return $result;
        } else {
            $result = $query->result();

            return $result;
        }
    }
}
if (!function_exists('income_transaction_record')) {
    function income_transaction_record()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_transaction');
        $CI->db->where('transaction_type', 'income');
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();

            return $result;
        } else {
            $result = $query->result();

            return $result;
        }
    }
}
if (!function_exists('awards_transaction_record')) {
    function awards_transaction_record()
    {
        $CI = &get_instance();
        $CI->db->from('xin_awards');
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();

            return $result;
        } else {
            $result = $query->result();

            return $result;
        }
    }
}
if (!function_exists('travel_transaction_record')) {
    function travel_transaction_record()
    {
        $CI = &get_instance();
        $CI->db->from('xin_employee_travels');
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();

            return $result;
        } else {
            $result = $query->result();

            return $result;
        }
    }
}
if (!function_exists('payroll_transaction_record')) {
    function payroll_transaction_record()
    {
        $CI = &get_instance();
        $CI->db->from('xin_salary_payslips');
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();

            return $result;
        } else {
            $result = $query->result();

            return $result;
        }
    }
}
if (!function_exists('training_transaction_record')) {
    function training_transaction_record()
    {
        $CI = &get_instance();
        $CI->db->from('xin_training');
        $CI->db->where('training_status', 2);
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();

            return $result;
        } else {
            $result = $query->result();

            return $result;
        }
    }
}
if (!function_exists('invoice_payments_transaction_record')) {
    function invoice_payments_transaction_record()
    {
        $CI = &get_instance();
        $CI->db->from('xin_finance_transaction');
        $CI->db->where('transaction_type', 'income');
        $CI->db->where('description', 'Invoice Payments');
        $query = $CI->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result();

            return $result;
        } else {
            $result = $query->result();

            return $result;
        }
    }
}
if (!function_exists('get_reports_to')) {
    function get_reports_to()
    {
        $CI = &get_instance();
        $CI->db->from('xin_employees');
        $CI->db->where('user_role_id!=', 1);
        $query = $CI->db->get();

        return $query->result();
    }
}
if (!function_exists('get_reports_team_data')) {
    function get_reports_team_data($reports_to)
    {
        $CI = &get_instance();
        $CI->db->from('xin_employees');
        $CI->db->where('reports_to', $reports_to);
        $query = $CI->db->get();

        return $query->num_rows();
    }
}
