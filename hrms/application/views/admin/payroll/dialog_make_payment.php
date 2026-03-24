<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['employee_id']) && $_GET['data'] == 'payment' && $_GET['type'] == 'monthly_payment') { ?>
    <style>
        .tcpdf-div {
            border: 1px solid #000;
            padding: 10px;
        }

        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .total {
            font-weight: bold;
        }
    </style>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>


    <?php
    $system = $this->Xin_model->read_setting_info(1);
    // $basic_salary_am = $this->Employees_model->basic_salary($user_id,$this->input->get('pay_date'));
    // print_r($basic_salary_am);die;
    $payment_month = strtotime($this->input->get('pay_date'));
    $pay_date = $this->input->get('pay_date');
    // office shift
    $office_shift = $this->Timesheet_model->read_office_shift_information($office_shift_id);
    $p_month = date('F Y', strtotime('01-'.$this->input->get('pay_date')));
    $pa_month = date('Y-m', strtotime('01-'.$this->input->get('pay_date')));

    $check = $this->Payroll_model->check_make_payment_payslip_as_desc($user_id, $pay_date);
    $check_payment = $check && !empty($check[0]->check_id) ? explode(',', $check[0]->check_id) : [];
    $database_cpf_employee = 0;
    $advance_amount = 0;
    if ($check) {
        foreach ($check as $c) {
            $database_cpf_employee += $c->cpf_employee_amount;
            if ($check[0]->is_advance == 1) {
                $advance_amount += $check[0]->advance_amount;
            }
        }
    }
    // echo $database_cpf_employee;
    if (isset($final_calculation['cpf_employee'])) {
        $database_cpf_employee = $final_calculation['cpf_employee'] - $database_cpf_employee;
    }

    // logic for hourly payment
    // overtime request
    $overtime_count = $this->Overtime_request_model->get_overtime_request_count($user_id, $pay_date);
    $re_hrs_old_int1 = 0;
    $re_hrs_old_seconds = 0;
    $re_pcount = 0;
    foreach ($overtime_count as $overtime_hr) {
        $request_clock_in = new DateTime($overtime_hr->request_clock_in);
        $request_clock_out = new DateTime($overtime_hr->request_clock_out);
        $re_interval_late = $request_clock_in->diff($request_clock_out);
        $re_hours_r = $re_interval_late->format('%h');
        $re_minutes_r = $re_interval_late->format('%i');
        $re_total_time = $re_hours_r.':'.$re_minutes_r.':00';

        $re_str_time = $re_total_time;

        $re_str_time = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", '00:$1:$2', $re_str_time);

        sscanf($re_str_time, '%d:%d:%d', $hours, $minutes, $seconds);

        $re_hrs_old_seconds = $hours * 3600 + $minutes * 60 + $seconds;

        $re_hrs_old_int1 += $re_hrs_old_seconds;

        $re_pcount = gmdate('H', $re_hrs_old_int1);
    }

    $result = $this->Payroll_model->total_hours_worked($user_id, $pay_date);

    $hrs_old_int1 = 0;
    $pcount = 0;
    $t = 0;
    foreach ($result->result() as $hour_work) {
        $clock_in = new DateTime($hour_work->clock_in);
        $clock_out = new DateTime($hour_work->clock_out);
        $interval_late = $clock_in->diff($clock_out);
        $hours_r = $interval_late->format('%h');
        $minutes_r = $interval_late->format('%i');
        $total_time = $hours_r.':'.$minutes_r.':00';

        $str_time = $total_time;
        $str_time = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", '00:$1:$2', $str_time);

        sscanf($str_time, '%d:%d:%d', $hours, $minutes, $seconds);

        $hrs_old_seconds = $hours * 3600 + $minutes * 60 + $seconds;

        $hrs_old_int1 += $hrs_old_seconds;

        $pcount = gmdate('H', $hrs_old_int1);
    }
    $pcount = $pcount + $re_pcount;

    if ($wages_type == 1) {
        if ($system[0]->is_half_monthly == 1) {
            $basic_salary = $basic_salary / 2;
        } else {
            $basic_salary = $basic_salary;
        }
    } elseif ($wages_type == 2) {
        if ($pcount > 0) {
            $basic_salary = $pcount * $basic_salary;
        } else {
            $basic_salary = $pcount;
        }
    } elseif ($wages_type == 3) {
        $basic_salary = $this->Employees_model->basic_salary($user_id, $this->input->get('pay_date'));
    } else {
        $basic_salary = $daily_wages;
    }

    $basic_salary_2 = $basic_salary;

    if (in_array('chk_gross_salary', $check_payment)) {
        $basic_salary = 0;
    } elseif ($check && $check[0]->is_advance == 1) {
        $basic_salary = $basic_salary - $advance_amount;
        $basic_salary_2 = $basic_salary - $advance_amount;
    }

    $main_salary = $basic_salary;
    // user information
    $user = $this->Xin_model->read_user_info($user_id);

    ?>

    <?php

    $ordinary_wage = 0;
    $ow = 0;
    $ow_cpf_employer = 0;
    $ow_cpf_employee = 0;
    $aw = 0;
    $aw_cpf_employer = 0;
    $aw_cpf_employee = 0;
    $g_ordinary_wage = 0;
    $g_additional_wage = 0;
    $g_shg = 0;
    $g_sdl = 0;

    // employee deduction
    $employee_deduction = $this->Payroll_model->get_deduction_detail($user_id, $pay_date);
    $deduction_amount = 0;
    if (!in_array('chk_total_employee_deduction', $check_payment)) {
        if ($employee_deduction) {
            foreach ($employee_deduction as $deduction) {
                $pay = date('Y-m', strtotime($this->input->get('pay_date')));

                if ($this->input->get('pay_date') >= date('m-Y', strtotime($deduction->from_date))) {
                    if (!in_array('chk_deduction_name_'.str_replace(' ', '', $deduction->deduction_type).'_'.$deduction->deduction_type_id, $check_payment)) {
                        if ($deduction->type_id == 1) {
                            $deduction_amount += $deduction->amount;
                        }
                        if ($deduction->type_id == 2) {
                            $from_month_year = date('Y-m', strtotime($deduction->from_date));
                            $to_month_year = date('Y-m-d', strtotime($deduction->to_date));

                            if ($from_month_year != '' && $to_month_year != '') {
                                if ($pa_month == $from_month_year || $pa_month == $to_month_year) {
                                    $deduction_amount += $deduction->amount;
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    // 3: Gross rate of pay (unpaid leave deduction)
    $holidays_count = 0;
    $no_of_working_days = 0;
    $month_start_date = new DateTime('01-'.$pay_date);
    $month_end_date = new DateTime($month_start_date->format('Y-m-t'));
    $month_end_date->modify('+1 day');
    $holiday_array_new = [];
    $interval = new DateInterval('P1D');
    $period = new DatePeriod($month_start_date, $interval, $month_end_date);
    $holiday_array_new = [];
    foreach ($period as $p) {
        $p_day = $p->format('l');
        $p_date = $p->format('Y-m-d');
        $p_date_n = $p->format('Y-m-d');

        // holidays in a month

        $is_holiday = $this->Timesheet_model->is_holiday_on_date($company_id, $p_date);
        if ($is_holiday) {
            ++$holidays_count;
            $holiday_array_new[] = $p_date_n;
        }

        // working days excluding holidays based on office shift
        if ($p_day == 'Monday') {
            if ($office_shift[0]->monday_in_time != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Tuesday') {
            if ($office_shift[0]->tuesday_in_time != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Wednesday') {
            if ($office_shift[0]->wednesday_in_time != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Thursday') {
            if ($office_shift[0]->thursday_in_time != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Friday') {
            if ($office_shift[0]->friday_in_time != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Saturday') {
            if ($office_shift[0]->saturday_in_time != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Sunday') {
            if ($office_shift[0]->sunday_in_time != '') {
                ++$no_of_working_days;
            }
        }
    }

    // unpaid leave
    $unpaid_leave_amount = 0;
    $leaves_taken_count = 0;
    $leave_period = [];
    $unpaid_leaves = $this->Employees_model->getEmployeeMonthUnpaidLeaves($user_id, $pay_date);
    if ($unpaid_leaves) {
        foreach ($unpaid_leaves as $k => $l) {
            $pay_date_month = new DateTime('01-'.$pay_date);
            $l_from_date = new DateTime($l->from_date);
            $l_to_date = new DateTime($l->to_date);

            if ($l_from_date->format('m') == $l_to_date->format('m')) {
                $start_date = $l_from_date;
                $end_date = $l_to_date;
            } elseif ($l_from_date->format('m') == $pay_date_month->format('m')) {
                $start_date = $l_from_date;
                $end_date = new DateTime($start_date->format('Y-m-t'));
            } elseif ($l_to_date->format('m') == $pay_date_month->format('m')) {
                $start_date = $pay_date_month;
                $end_date = $l_to_date;
            }
            $end_date->modify('+1 day');
            $interval = new DateInterval('P1D');
            $period = new DatePeriod($start_date, $interval, $end_date);

            foreach ($period as $d) {
                $p_day = $d->format('l');
                if ($p_day == 'Monday') {
                    if ($office_shift[0]->monday_in_time != '' && in_array($d->format('Y-m-d'), $holiday_array_new) !== true) {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Tuesday') {
                    if ($office_shift[0]->tuesday_in_time != '' && in_array($d->format('Y-m-d'), $holiday_array_new) !== true) {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Wednesday') {
                    if ($office_shift[0]->wednesday_in_time != '' && in_array($d->format('Y-m-d'), $holiday_array_new) !== true) {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Thursday') {
                    if ($office_shift[0]->thursday_in_time != '' && in_array($d->format('Y-m-d'), $holiday_array_new) !== true) {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Friday') {
                    if ($office_shift[0]->friday_in_time != '' && in_array($d->format('Y-m-d'), $holiday_array_new) !== true) {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Saturday') {
                    if ($office_shift[0]->saturday_in_time != '' && in_array($d->format('Y-m-d'), $holiday_array_new) !== true) {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Sunday') {
                    if ($office_shift[0]->sunday_in_time != '' && in_array($d->format('Y-m-d'), $holiday_array_new) !== true) {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                }
            }
            $leave_period[$k]['is_half'] = $l->is_half_day;
        }
    }

    // if joining date and pay date same then this logic work
    $month_date_join = date('m-Y', strtotime($user[0]->date_of_joining));
    $lastday = date('t-m-Y', strtotime('01-'.$pay_date));
    $month_last_date = date('m-Y', strtotime($lastday));
    $first_date = new DateTime($user[0]->date_of_joining);

    $no_of_days_worked = 0;
    $same_month_holidays_count = 0;
    if ($month_date_join == $pay_date) {
        $interval = new DateInterval('P1D');
        $period = new DatePeriod($first_date, $interval, $month_end_date);
        foreach ($period as $p) {
            $p_day = $p->format('l');
            $p_date = $p->format('Y-m-d');

            // holidays in a month

            $is_holiday = $this->Timesheet_model->is_holiday_on_date($company_id, $p_date);

            if ($is_holiday) {
                ++$same_month_holidays_count;
            }

            // working days excluding holidays based on office shift
            if ($p_day == 'Monday') {
                if ($office_shift[0]->monday_in_time != '') {
                    ++$no_of_days_worked;
                }
            } elseif ($p_day == 'Tuesday') {
                if ($office_shift[0]->tuesday_in_time != '') {
                    ++$no_of_days_worked;
                }
            } elseif ($p_day == 'Wednesday') {
                if ($office_shift[0]->wednesday_in_time != '') {
                    ++$no_of_days_worked;
                }
            } elseif ($p_day == 'Thursday') {
                if ($office_shift[0]->thursday_in_time != '') {
                    ++$no_of_days_worked;
                }
            } elseif ($p_day == 'Friday') {
                if ($office_shift[0]->friday_in_time != '') {
                    ++$no_of_days_worked;
                }
            } elseif ($p_day == 'Saturday') {
                if ($office_shift[0]->saturday_in_time != '') {
                    ++$no_of_days_worked;
                }
            } elseif ($p_day == 'Sunday') {
                if ($office_shift[0]->sunday_in_time != '') {
                    ++$no_of_days_worked;
                }
            }
        }
        // $no_of_days_worked = $no_of_days_worked - ($same_month_holidays_count + $leaves_taken_count);
        $no_of_days_worked = $no_of_days_worked - $same_month_holidays_count;
    } else {
        // $no_of_days_worked = ($no_of_working_days - ($leaves_taken_count + $holidays_count));
        $no_of_days_worked = $no_of_working_days - $holidays_count;
    }

    if ($month_date_join == $pay_date) {
        $show_main_salary = round(($basic_salary / $no_of_working_days) * $no_of_days_worked, 2);
    } else {
        $show_main_salary = $basic_salary;
    }
    // print_r($no_of_days_worked);
    // die;

    $adhok_festiv_amount = 0;
    $festive_amount_data = $this->Employees_model->get_festive_amount($user[0], $pay_date);
    if (!in_array('chk_festive_incentive_amount', $check_payment) && $festive_amount_data) {
        $adhok_festiv_amount = $festive_amount_data['festive_amount'];
    }
    $leave_encahsment_amount = 0;
    $leave_encahsment_data_array = $this->Employees_model->get_leave_encahsment_data_by_user_id($user[0], $pay_date);
    if (!in_array('chk_leave_encashment', $check_payment) && $leave_encahsment_data_array) {
        $leave_encahsment_amount = $leave_encahsment_data_array->number_of_amount;
    }

    $adhok_productivity_amount = 0;
    $productivity_amount = $this->Employees_model->get_productivity_amount($user[0], $basic_salary_2, $pcount);
    if (!in_array('chk_productivity_incentive_amount', $check_payment) && $productivity_amount) {
        $adhok_productivity_amount = $productivity_amount['new_amount'];
    }
    $g_ordinary_wage += $adhok_festiv_amount;
    $g_ordinary_wage += $adhok_productivity_amount;
    $g_ordinary_wage += $show_main_salary;
    $g_shg += $show_main_salary;
    $g_sdl += $show_main_salary;
    $g_additional_wage += $leave_encahsment_amount;
    $g_ordinary_wage -= $deduction_amount;
    $g_shg -= $deduction_amount;
    $g_sdl -= $deduction_amount;

    // 3: all loan/deductions
    $salary_loan_deduction = $this->Employees_model->read_salary_loan_deductions($user_id);
    $count_loan_deduction = $this->Employees_model->count_employee_deductions($user_id);
    $loan_de_amount = 0;
    if (!in_array('chk_loan_de_amount', $check_payment)) {
        if ($count_loan_deduction > 0) {
            foreach ($salary_loan_deduction as $sl_salary_loan_deduction) {
                if ($system[0]->is_half_monthly == 1) {
                    if ($system[0]->half_deduct_month == 2) {
                        $er_loan = $sl_salary_loan_deduction->loan_deduction_amount / 2;
                    } else {
                        $er_loan = $sl_salary_loan_deduction->loan_deduction_amount;
                    }
                } else {
                    $er_loan = $sl_salary_loan_deduction->loan_deduction_amount;
                }
                $loan_de_amount += $er_loan;
            }
        } else {
            $loan_de_amount = 0;
        }
        $loan_de_amount = round($loan_de_amount, 2);
    }

    // Allowance
    $allowance_amount = 0;
    $gross_allowance_amount = 0;
    $salary_allowances = $this->Employees_model->getEmployeeMonthlyAllowance($user_id, $pay_date);

    if (!in_array('chk_total_allowances', $check_payment)) {
        if ($salary_allowances) {
            foreach ($salary_allowances as $sa) {
                $all_key = preg_replace('/[^A-Za-z0-9_]/', '', str_replace(' ', '_', $sa->allowance_title));

                if (!in_array('chk_allowance_name_'.$all_key.'_'.$sa->payment_type_id, $check_payment)) {
                    if ($system[0]->is_half_monthly == 1) {
                        if ($system[0]->half_deduct_month == 2) {
                            $eallowance_amount = $sa->allowance_amount / 2;
                        } else {
                            $eallowance_amount = $sa->allowance_amount;
                        }
                    } else {
                        $eallowance_amount = $sa->allowance_amount;
                    }
                    if (!empty($sa->salary_month)) {
                        // $g_additional_wage += $eallowance_amount;
                    } else {
                        // for no of working day
                        if ($month_date_join == $pay_date) {
                            $eallowance_amount = round(($eallowance_amount / $no_of_working_days) * $no_of_days_worked, 2);
                        }

                        if ($sa->id == 2) {
                            $gross_allowance_amount = $eallowance_amount;
                        }
                    }
                    if ($sa->cpf_applicable == 1) {
                        if (!empty($sa->salary_month)) {
                            $g_additional_wage += $eallowance_amount;
                            $g_shg += $eallowance_amount;
                            $g_sdl += $eallowance_amount;
                        } else {
                            $g_ordinary_wage += $eallowance_amount;
                            $g_shg += $eallowance_amount;
                            $g_sdl += $eallowance_amount;
                        }
                    }

                    $allowance_amount += $eallowance_amount;
                }
            }
        }
        $gross_allowance_amount = $allowance_amount;
    }

    // commissions
    $commissions_amount = 0;
    $commissions = [];
    if (!in_array('chk_total_commissions', $check_payment)) {
        $commissions = $this->Employees_model->getEmployeeMonthlyCommission($user_id, $pay_date);
        if ($commissions) {
            foreach ($commissions as $c) {
                if ($system[0]->is_half_monthly == 1) {
                    if ($system[0]->half_deduct_month == 2) {
                        $ecommissions_amount = $c->commission_amount / 2;
                    } else {
                        $ecommissions_amount = $c->commission_amount;
                    }
                } else {
                    $ecommissions_amount = $c->commission_amount;
                }

                if ($c->commission_type == 9) {
                    $g_ordinary_wage += $ecommissions_amount;
                } elseif ($c->commission_type == 10) {
                    $g_additional_wage += $ecommissions_amount;
                }

                if ($c->sdl == 1) {
                    $g_sdl += $ecommissions_amount;
                }
                if ($c->shg == 1) {
                    $g_shg += $ecommissions_amount;
                }

                $commissions_amount += $ecommissions_amount;
            }
        }
    }

    // share options
    $share_options_amount = 0;
    if (!in_array('chk_total_share', $check_payment)) {
        $share_options = $this->Employees_model->getEmployeeShareOptions($user_id, $pay_date);
        if ($share_options) {
            $eebr_amount = 0;
            $eris_amount = 0;
            foreach ($share_options as $s) {
                $scheme = $s->so_scheme;
                if ($scheme == 1) {
                    $price_doe = $s->price_date_of_excercise;
                    $price_ex = $s->excercise_price;
                    $no_shares = $s->no_of_shares;
                    $amount = ($price_doe - $price_ex) * $no_shares;
                    $eebr_amount += $amount;
                } else {
                    $price_doe = $s->price_date_of_excercise;
                    $price_dog = $s->price_date_of_grant;
                    $price_ex = $s->excercise_price;
                    $no_shares = $s->no_of_shares;

                    $tax_exempt_amount = ($price_doe - $price_dog) * $no_shares;
                    $tax_no_exempt_amount = ($price_dog - $price_ex) * $no_shares;
                    $eris_amount += $tax_exempt_amount + $tax_no_exempt_amount;
                }
            }
            $share_options_amount = round($eebr_amount + $eris_amount, 2);
            $g_additional_wage += $share_options_amount;
            $g_sdl += $share_options_amount;
            $g_shg += $share_options_amount;
        }
    }

    // 4: other payment
    $other_payments = [];
    $other_payments = $this->Employees_model->set_employee_other_payments($user_id);

    // print_r($other_payments->result());die;

    $other_payments_amount = 0;
    if (!in_array('chk_total_other_payments', $check_payment)) {
        if (!is_null($other_payments)) {
            foreach ($other_payments->result() as $sl_other_payments) {
                if (!in_array('chk_other_payment_name_'.str_replace(' ', '', $sl_other_payments->payments_title).'_'.$sl_other_payments->id, $check_payment)) {
                    if ($sl_other_payments->ad_hoc_allowance == 'Ad Hoc') {
                        if ($pay_date == date('m-Y', strtotime($sl_other_payments->date))) {
                            if ($system[0]->is_half_monthly == 1) {
                                if ($system[0]->half_deduct_month == 2) {
                                    $epayments_amount = $sl_other_payments->payments_amount / 2;
                                } else {
                                    $epayments_amount = $sl_other_payments->payments_amount;
                                }
                            } else {
                                $epayments_amount = $sl_other_payments->payments_amount;
                            }

                            if ($sl_other_payments->cpf_applicable == 1) {
                                $g_additional_wage += $epayments_amount;
                                $g_shg += $epayments_amount;
                                $g_sdl += $epayments_amount;
                            }

                            $other_payments_amount += $epayments_amount;
                        }
                    } else {
                        $first_date = new DateTime($sl_other_payments->date);
                        if ($first_date->format('m-Y') == $pay_date) {
                            $first_date = new DateTime($sl_other_payments->date);
                        } else {
                            $first_date = new DateTime('01-'.$pay_date);
                        }

                        $month_end_date_for_other = new DateTime($month_start_date->format('Y-m-t'));

                        if (!empty($sl_other_payments->end_date)) {
                            $last_date = new DateTime($sl_other_payments->end_date);
                            if ($last_date->format('m-Y') == $pay_date) {
                                $last_date = new DateTime($sl_other_payments->end_date);
                            } elseif ($last_date->format('m-Y') >= $pay_date) {
                                $last_date = $month_end_date_for_other;
                            } else {
                                $last_date = '';
                            }
                        } else {
                            $last_date = $month_end_date_for_other;
                        }

                        if (!empty($last_date)) {
                            $last_date->modify('+1 day');
                            $final_last_day = new DateTime($last_date->format('d-m-Y'));
                            if ($final_last_day->format('m-Y') >= $pay_date) {
                                if ($system[0]->is_half_monthly == 1) {
                                    if ($system[0]->half_deduct_month == 2) {
                                        $epayments_amount = $sl_other_payments->payments_amount / 2;
                                    } else {
                                        $epayments_amount = $sl_other_payments->payments_amount;
                                    }
                                } else {
                                    $epayments_amount = $sl_other_payments->payments_amount;
                                }

                                // it for no of working day
                                $no_of_days_worked_for_other_payment = 0;
                                $same_month_holidays_count_for_other_payment = 0;
                                $interval = new DateInterval('P1D');
                                $period = new DatePeriod($first_date, $interval, $last_date);
                                foreach ($period as $p) {
                                    $p_day = $p->format('l');
                                    $p_date = $p->format('Y-m-d');

                                    // holidays in a month

                                    $is_holiday = $this->Timesheet_model->is_holiday_on_date($company_id, $p_date);
                                    if ($is_holiday) {
                                        ++$same_month_holidays_count_for_other_payment;
                                    }

                                    // working days excluding holidays based on office shift
                                    if ($p_day == 'Monday') {
                                        if ($office_shift[0]->monday_in_time != '') {
                                            ++$no_of_days_worked_for_other_payment;
                                        }
                                    } elseif ($p_day == 'Tuesday') {
                                        if ($office_shift[0]->tuesday_in_time != '') {
                                            ++$no_of_days_worked_for_other_payment;
                                        }
                                    } elseif ($p_day == 'Wednesday') {
                                        if ($office_shift[0]->wednesday_in_time != '') {
                                            ++$no_of_days_worked_for_other_payment;
                                        }
                                    } elseif ($p_day == 'Thursday') {
                                        if ($office_shift[0]->thursday_in_time != '') {
                                            ++$no_of_days_worked_for_other_payment;
                                        }
                                    } elseif ($p_day == 'Friday') {
                                        if ($office_shift[0]->friday_in_time != '') {
                                            ++$no_of_days_worked_for_other_payment;
                                        }
                                    } elseif ($p_day == 'Saturday') {
                                        if ($office_shift[0]->saturday_in_time != '') {
                                            ++$no_of_days_worked_for_other_payment;
                                        }
                                    } elseif ($p_day == 'Sunday') {
                                        if ($office_shift[0]->sunday_in_time != '') {
                                            ++$no_of_days_worked_for_other_payment;
                                        }
                                    }
                                }

                                $no_of_days_worked_for_other_payment = $no_of_days_worked_for_other_payment - $same_month_holidays_count;
                                if ($no_of_working_days > 0) {
                                    $epayments_amount = round(($epayments_amount / $no_of_working_days) * $no_of_days_worked_for_other_payment, 2);
                                } else {
                                    $epayments_amount = 0;
                                }

                                if ($sl_other_payments->cpf_applicable == 1) {
                                    $g_additional_wage += $epayments_amount;
                                    $g_shg += $epayments_amount;
                                    $g_sdl += $epayments_amount;
                                }
                                $other_payments_amount += $epayments_amount;
                            }
                        }
                    }
                }
            }
        }
    }

    $gross_pay = round($show_main_salary + $other_payments_amount + $allowance_amount, 2);

    if ($unpaid_leaves) {
        $unpaid_leave_amount = round(($gross_pay / $no_of_days_worked) * $leaves_taken_count, 2);
    }

    // $g_ordinary_wage = $gross_pay;
    $g_shg = $gross_pay;
    $g_sdl = $gross_pay;

    $g_ordinary_wage -= $unpaid_leave_amount;

    // other benefit
    $other_benefit_mount = 0;
    $other_benefit_list = [];
    if (!in_array('chk_total_other_payments', $check_payment)) {
        $other_benefit_list = $this->PaymentDeduction_Model->get_all_employee_other_benefits_for_payslip($user_id, $pay_date);
        foreach ($other_benefit_list->result() as $benefit_list) {
            $other_benefit_mount += $benefit_list->other_benefit_cost;
        }
    }

    // 6: statutory deductions
    $statutory_deductions_amount = 0;
    if (!in_array('chk_total_statutory_deductions', $check_payment) || in_array('chk_total_allowances', $check_payment) || in_array('chk_total_other_payments', $check_payment) || in_array('chk_gross_salary', $check_payment)) {
        $statutory_deductions = $this->Employees_model->set_employee_statutory_deductions($user_id);
        if (!is_null($statutory_deductions)) {
            foreach ($statutory_deductions->result() as $sl_statutory_deductions) {
                if ($system[0]->statutory_fixed != 'yes') {
                    $sta_salary = $gross_pay;
                    $st_amount = $sta_salary / 100 * $sl_statutory_deductions->deduction_amount;
                    if ($system[0]->is_half_monthly == 1) {
                        if ($system[0]->half_deduct_month == 2) {
                            $single_sd = $st_amount / 2;
                        } else {
                            $single_sd = $st_amount;
                        }
                    } else {
                        $single_sd = $st_amount;
                    }
                    $statutory_deductions_amount += $single_sd;
                } else {
                    if ($system[0]->is_half_monthly == 1) {
                        if ($system[0]->half_deduct_month == 2) {
                            $single_sd = $sl_statutory_deductions->deduction_amount / 2;
                        } else {
                            $single_sd = $sl_statutory_deductions->deduction_amount;
                        }
                    } else {
                        $single_sd = $sl_statutory_deductions->deduction_amount;
                    }
                    $statutory_deductions_amount += $single_sd;
                }
            }
        }
    }

    // overtime
    $overtime_amount = 0;
    $total_overtime_time = 0;
    if (!in_array('chk_total_overtime', $check_payment)) {
        $overtime_data = $this->Employees_model->get_overtime_new($user_id, $pay_date);

        if ($overtime_data) {
            $overtime_amount = $overtime_data['overtime_amount'];

            $g_ordinary_wage += $overtime_amount;
            $g_sdl += $overtime_amount;
        }
    }

    // employee accommodations
    $employee_accommodations = 0;
    if (!in_array('chk_total_employee_deduction', $check_payment)) {
        $get_employee_accommodations = $this->PaymentDeduction_Model->get_employee_accommodations_by_employee_id($user_id, $pay_date);
        foreach ($get_employee_accommodations as $get_employee_accommodation) {
            $period_from = date('m-Y', strtotime($get_employee_accommodation->period_from));
            $period_to = date('m-Y', strtotime($get_employee_accommodation->period_to));
            if ($period_from == $pay_date || $period_to == $pay_date) {
                if (!empty($get_employee_accommodation->rent_paid)) {
                    $employee_accommodations += $get_employee_accommodation->rent_paid;
                }
            }
        }
    }

    // employee claims
    $claim_amount = 0;
    if (!in_array('chk_employee_claim', $check_payment)) {
        $get_employee_claims = $this->Employees_model->getEmployeeClaim($user_id);
        foreach ($get_employee_claims->result() as $claims) {
            $date = date('m-Y', strtotime($claims->date));
            if ($date == $pay_date) {
                if (!in_array('chk_claim_name_'.str_replace(' ', '', $claims->name).'_'.$claims->claim_type_id, $check_payment)) {
                    $claim_amount += $claims->amount;
                }
            }
        }
    }

    $total_earning = $show_main_salary + $adhok_festiv_amount + (float) $leave_encahsment_amount + $adhok_productivity_amount + $allowance_amount + $overtime_amount + $commissions_amount + $other_payments_amount + $share_options_amount;
    $total_deduction = $loan_de_amount + $statutory_deductions_amount + $other_benefit_mount + $deduction_amount + $employee_accommodations;
    $total_net_salary = ($total_earning + $claim_amount) - $total_deduction - $unpaid_leave_amount;

    $emp_dob = $user[0]->date_of_birth;
    $dob = new DateTime($emp_dob);
    $today = new DateTime('01-'.$pay_date);
    $age = $dob->diff($today);
    $age_year = $age->y;
    $age_month = $age->m;

    $age_upto = $this->Cpf_options_model->get_option_value('emp_upto_age')->option_value;
    $age_above = $this->Cpf_options_model->get_option_value('emp_above_age')->option_value;
    $ordinary_wage_cap = $this->Cpf_options_model->get_option_value('ordinary_wage_cap')->option_value;

    if ($age_month > 0) {
        $age_year = $age_year + 1;
    }
    if ($age_year < $age_upto) {
        $age_from = null;
        $age_to = $age_year;
    } elseif ($age_year > $age_above) {
        $age_from = $age_year;
        $age_to = null;
    } elseif ($age_year > $age_upto && $age_year <= $age_above) {
        $age_from = $age_year;
        $age_to = $age_year;
    } else {
        $age_from = null;
        $age_to = null;
    }

    // cpf new calculation end
    $ow = $g_ordinary_wage;
    $aw = $g_additional_wage;
    $im_status = $this->Employees_model->getEmployeeImmigrationStatus($user_id);
    // echo($ow.' '.$aw.', '.$user[0]->date_of_birth.', '.$pay_date.', '.$im_status->immigration_id.', '.$im_status->issue_date.', '.$user[0]->pr_type);die;
    $emp_dob = $user[0]->date_of_birth ?? date('d-m-Y');
    // cpf calculation
    // print_r($ow.' '.$aw.', '.$emp_dob.', '.$pay_date.', '.$im_status->immigration_id.', '.$im_status->issue_date.', '.$user[0]->pr_type ?? '');
    // exit;
    $im_data = $this->cpfservice->compute($ow, $aw, $user[0]->date_of_birth ?? date('d-m-Y'), $pay_date, $im_status->immigration_id, $im_status->issue_date, $user[0]->pr_type ?? '');
    $ow_paid = $im_data['ow_paid'];
    $aw_paid = $im_data['aw_paid'];
    $ow_cpf = $im_data['ow_cpf'];
    $aw_cpf = $im_data['aw_cpf'];

    $cpf_employee = $im_data['cpf_employee_total'];
    $cpf_employer = $im_data['cpf_employer_total'];
    $cpf_total = $im_data['cpf_total'];

    $ow_cpf_employee = $im_data['ow_cpf_employee'];
    $ow_cpf_employer = $im_data['ow_cpf_employer'];
    $aw_cpf_employee = $im_data['aw_cpf_employee'];
    $aw_cpf_employer = $im_data['aw_cpf_employer'];

    $total_net_salary = $total_net_salary - $cpf_employee;
    // cpf new calculation end
    // print_r($ow);die;

    $shg_fund_deduction_amount = 0;
    // Other Fund Contributions
    $employee_contributions = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($user_id);

    if (!$check && $employee_contributions && $g_shg > 0) {
        $gross_s = $g_shg;
        $contribution_id = $employee_contributions->contribution_id;
        $contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
        $contribution_type = $this->Contribution_fund_model->getContributionFundsById($contribution_id);
        $shg_fund_name = $contribution_type[0]->contribution ?? '';
        $shg_fund_deduction_amount += $contribution_amount;
        $total_net_salary = $total_net_salary - $shg_fund_deduction_amount;
    }
    $ashg_fund_deduction_amount = 0;

    $employee_ashg_contributions = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($user_id);
    if (!$check && $employee_ashg_contributions && $g_shg > 0) {
        $gross_s = $g_shg;
        $contribution_id = $employee_ashg_contributions->contribution_id;
        $contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
        $contribution_type = $this->Contribution_fund_model->getContributionFundsById($contribution_id);
        $ashg_fund_name = $contribution_type[0]->contribution;

        $ashg_fund_deduction_amount += $contribution_amount;
        $total_net_salary = $total_net_salary - $ashg_fund_deduction_amount;
    }

    if ($check && $check[0]->is_advance == 1) {
        $total_net_salary = $total_net_salary - $final_calculation['contribution'];
        $total_contribution = $final_calculation['contribution'];
    } elseif ($check && $check[0]->is_advance != 1) {
        $total_contribution = $final_calculation['contribution'];
    } else {
        $total_contribution = $shg_fund_deduction_amount + $ashg_fund_deduction_amount;
    }
    // print_r($final_calculation);die;
    // SDL Calculation

    $sdl_total_amount = 0;
    if ($g_sdl > 1 && $g_sdl <= 800) {
        $sdl_total_amount += 2;
    } elseif ($g_sdl > 800 && $g_sdl <= 4500) {
        $sdl_amount = (0.25 * $g_sdl) / 100;
        $sdl_total_amount += $sdl_amount;
    } elseif ($g_sdl > 4500) {
        $sdl_total_amount += 11.25;
    }

    $net_salary = number_format((float) $total_net_salary, 2, '.', '');
    $basic_salary = number_format((float) $basic_salary, 2, '.', '');

    $half_title = '1';
    if ($system[0]->is_half_monthly == 1) {
        $payment_check = $this->Payroll_model->read_make_payment_payslip_half_month_check($user_id, $this->input->get('pay_date'));
        if ($payment_check->num_rows() > 1) {
            $half_title = '';
        } elseif ($payment_check->num_rows() > 0) {
            $half_title = '('.$this->lang->line('xin_title_second_half').')';
        } else {
            $half_title = '('.$this->lang->line('xin_title_first_half').')';
        }
        $half_title = $half_title;
    } else {
        $half_title = '';
    }
    $_des_name = $this->Designation_model->read_designation_information($user[0]->designation_id);
    if (!is_null($_des_name)) {
        $_designation_name = $_des_name[0]->designation_name;
    } else {
        $_designation_name = '';
    }
    $company = $this->Xin_model->read_company_info($company_id);
    // print_r($ow);die;

    ?>
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
        </button>
        <h4 class="modal-title" id="edit-modal-data"><strong><?php echo $this->lang->line('xin_payment_for'); ?></strong>
            <?php echo $half_title; ?> <?php echo $p_month; ?></h4>
    </div>
    <div class="modal-body" style="overflow:auto; height:530px;">

        <?php $attributes = ['name' => 'pay_monthly', 'id' => 'pay_monthly', 'autocomplete' => 'off', 'class' => 'm-b-1']; ?>
        <?php $hidden = ['_method' => 'ADD']; ?>
        <?php echo form_open('admin/payroll/add_pay_monthly/', $attributes, $hidden); ?>


        <div class="sender-reciver">
            <div>
                <div class="row" style="margin-left:20px;">
                    <h4>Employee Detail</h4>
                    <table>
                        <tr>
                            <td style="border: none;">
                                <b>Employee Name:</b>
                            </td>
                            <td style="border: none;">
                                <span><?php echo $user[0]->first_name.' '.$user[0]->last_name; ?></span>
                            </td>

                            <td style="border: none;">
                                <b>Employee NRIC/FIN:</b>
                            </td>
                            <td style="border: none;">
                                <span> <?php echo $user[0]->id_no; ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td style="border: none;">
                                <b>Employee DOB:</b>
                            </td>
                            <td style="border: none;">
                                <span><?php echo date('d-m-Y', strtotime($user[0]->date_of_birth)); ?></span>
                            </td>


                            <td style="border: none;">
                                <b>Designation:</b>
                            </td>
                            <td style="border: none;">
                                <span> <?php echo $_designation_name; ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td style="border: none;">
                                <b>Reference:</b>
                            </td>
                            <td style="border: none;">
                                <span> </span>
                            </td>

                            <td style="border: none;">
                                <b>Date of Joining:</b>
                            </td>
                            <td style="border: none;">
                                <span><?php echo date('d-m-Y', strtotime($user[0]->date_of_joining)); ?></span>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="row" style="margin-left: 20px;">
                    <h4>Payslip Detail</h4>

                    <table>

                        <tr>
                            <td style="border: none;">
                                <b>Payslip Month:</b>
                            </td>
                            <td style="border: none;">
                                <span><?php echo $p_month; ?></span>
                            </td>

                            <td style="border: none;">
                                <b>Salary Period:</b>
                            </td>
                            <td style="border: none;">
                                <span><?php echo date('01-m-Y', strtotime('01-'.$p_month)).' To '.date('t-m-Y', strtotime('01-'.$p_month)); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td style="border: none;">
                                <b>Payment Status:</b>
                            </td>
                            <td style="border: none;">
                                <span> Pending</span>
                            </td>

                            <td style="border: none;">
                                <b>Payment Date:</b>
                            </td>
                            <td style="border: none;">
                                <span><?php echo date('d-m-Y'); ?> </span>
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
            <hr>
            <div id="tabs">
                <ul>
                    <li><a href="#tabs-1">Details</a></li>
                    <li><a href="#tabs-2">Allowances & Deductions</a></li>

                </ul>
                <div id="tabs-1">
                    <div class="row" style="margin: 5px;">

                        <input type="hidden" name="department_id" value="<?php echo $department_id; ?>" />
                        <input type="hidden" name="designation_id" value="<?php echo $designation_id; ?>" />
                        <input type="hidden" name="company_id" value="<?php echo $company_id; ?>" />
                        <input type="hidden" name="location_id" value="<?php echo $location_id; ?>" />
                        <input type="hidden" id="emp_id" value="<?php echo $user_id; ?>" name="emp_id">
                        <input type="hidden" id="u_id" value="<?php echo $user_id; ?>" name="u_id">
                        <input type="hidden" value="<?php echo $main_salary; ?>" name="basic_salary">
                        <input type="hidden" value="<?php echo $wages_type; ?>" name="wages_type">
                        <input type="hidden" value="<?php echo $office_shift_id; ?>" name="office_shift_id">
                        <input type="hidden" value="<?php echo $this->input->get('pay_date'); ?>" name="pay_date" id="pay_date">
                        <input type="hidden" value="<?php echo $ordinary_wage; ?>" name="ow_paid">
                        <input type="hidden" value="<?php echo $ow; ?>" name="ow_cpf">
                        <input type="hidden" value="<?php echo $ow_cpf_employer; ?>" name="ow_cpf_employer">
                        <input type="hidden" value="<?php echo $ow_cpf_employee; ?>" name="ow_cpf_employee">
                        <input type="hidden" value="<?php echo $aw; ?>" name="aw_paid">
                        <input type="hidden" value="<?php echo $aw; ?>" name="aw_cpf">
                        <input type="hidden" value="<?php echo $aw_cpf_employer; ?>" name="aw_cpf_employer">
                        <input type="hidden" value="<?php echo $aw_cpf_employee; ?>" name="aw_cpf_employee">
                        <input type="hidden" value="<?php echo $emp_dob; ?>" name="emp_dob" id="emp_dob">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('xin_payroll_basic_salary'); ?></label>
                                <input type="checkbox" name="chk_gross_salary" id="chk_gross_salary" class="bc_checked_class " data-in_id="gross_salary_bc" data-ou_id="gross_salary" <?php if (in_array('chk_gross_salary', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="gross_salary" id="gross_salary" class="form-control ontim_data_change basic_salary_onchange" value="<?php echo $show_main_salary; ?>">
                            </div>
                        </div>
                        <?php if ($wages_type == 2) { ?>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="leave_deductions"> Working Hour </label>
                                    <input type="text" name="total_working_hour" id="total_working_hour" class="form-control ontim_data_change" value="<?php echo $pcount; ?>">
                                </div>
                            </div>
                        <?php } ?>
                        <div class="col-md-<?php echo $wages_type == 2 ? 12 : 6; ?>">
                            <div class="form-group">
                                <label for="leave_deductions">Unpaid Leave Deduction</label>
                                <input type="checkbox" name="chk_leave_deductions" id="chk_leave_deductions" class="bc_checked_class" data-in_id="leave_deductions_bc" data-ou_id="leave_deductions" <?php if (in_array('chk_leave_deductions', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="leave_deductions" id="leave_deductions" class="form-control ontim_data_change" value="<?php echo $unpaid_leave_amount; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('xin_payroll_total_allowance'); ?></label>
                                <input type="checkbox" name="chk_total_allowances" id="chk_total_allowances" class="bc_checked_class" data-in_id="total_allowances_bc" data-ou_id="total_allowances" <?php if (in_array('chk_total_allowances', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="total_allowances" id="total_allowances" class="form-control ontim_data_change" value="<?php echo $allowance_amount; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('xin_hr_commissions'); ?></label>
                                <input type="checkbox" name="chk_total_commissions" id="chk_total_commissions" class="bc_checked_class" data-in_id="total_commissions_bc" data-ou_id="total_commissions" <?php if (in_array('chk_total_commissions', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="total_commissions" id="total_commissions" class="form-control ontim_data_change" value="<?php echo $commissions_amount; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin: 5px;">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('xin_payroll_total_loan'); ?></label>
                                <input type="checkbox" name="chk_loan_de_amount" id="chk_loan_de_amount" class="bc_checked_class" data-in_id="loan_de_amount_bc" data-ou_id="total_loan" <?php if (in_array('chk_loan_de_amount', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="total_loan" id="total_loan" class="form-control" value="<?php echo $loan_de_amount; ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('xin_payroll_total_overtime'); ?></label>
                                <input type="checkbox" name="chk_total_overtime" id="chk_total_overtime" class="bc_checked_class" data-in_id="total_overtime_bc" data-ou_id="total_overtime" <?php if (in_array('chk_total_overtime', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="total_overtime" class="form-control ontim_data_change" value="<?php echo $overtime_amount; ?>" id="total_overtime">
                                <input type="hidden" name="total_overtime_time" value="<?php echo $total_overtime_time; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?></label>
                                <input type="checkbox" name="chk_total_statutory_deductions" id="chk_total_statutory_deductions" class="bc_checked_class" data-in_id="total_statutory_deductions_bc" data-ou_id="total_statutory_deductions" <?php if (in_array('chk_total_statutory_deductions', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="total_statutory_deductions" id="total_statutory_deductions" class="form-control" value="<?php echo $statutory_deductions_amount > 0 ? $statutory_deductions_amount : 0; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('xin_employee_set_other_payment'); ?></label>
                                <input type="checkbox" name="chk_total_other_payments" id="chk_total_other_payments" class="bc_checked_class" data-in_id="total_other_payments_bc" data-ou_id="total_other_payments" <?php if (in_array('chk_total_other_payments', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" id="total_other_payments" name="total_other_payments" class="form-control ontim_data_change" value="<?php echo $other_payments_amount; ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin: 5px;">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_cpf_employee">CPF Employee</label>
                                <input type="text" name="total_cpf_employee" id="total_cpf_employee" class="form-control" value="<?php echo isset($cpf_employee) && $cpf_employee > 0 ? $cpf_employee : 0; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_employee_deduction">Employee Deduction</label>
                                <input type="checkbox" name="chk_total_employee_deduction" id="chk_total_employee_deduction" class="bc_checked_class" data-in_id="total_employee_deduction_bc" data-ou_id="total_employee_deduction" <?php if (in_array('chk_total_employee_deduction', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="total_employee_deduction" id="total_employee_deduction" class="form-control" value="<?php echo isset($total_deduction) && $total_deduction > 0 ? $total_deduction : 0; ?>">
                            </div>
                        </div>

                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_cpf">CPF Employer</label>
                                <input type="text" name="total_cpf_employer" id="total_cpf_employer" class="form-control" value="<?php echo isset($cpf_employer) && $cpf_employer > 0 ? $cpf_employer : 0; ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_cpf">Total CPF</label>
                                <input type="text" name="total_cpf" id="total_cpf" class="form-control" value="<?php echo isset($cpf_total) && $cpf_total > 0 ? $cpf_total : 0; ?>" readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_cpf_employer">Employee Claim</label>
                                <input type="checkbox" name="chk_employee_claim" id="chk_employee_claim" class="bc_checked_class" data-in_id="employee_claim_bc" data-ou_id="employee_claim" <?php if (in_array('chk_employee_claim', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="employee_claim" id="employee_claim" class="form-control ontim_data_change" value="<?php echo isset($claim_amount) && $claim_amount > 0 ? $claim_amount : 0; ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_fund_contribution">Contribution Funds <small>(MBMF, SINDA, CDAC, ECF)</small></label>
                                <input type="text" name="total_fund_contribution" id="total_fund_contribution" class="form-control" value="<?php echo $total_contribution; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_share">Share Options Amount</label>
                                <input type="checkbox" name="chk_total_share" id="chk_total_share" class="bc_checked_class" data-in_id="total_share_bc" data-ou_id="total_share" <?php if (in_array('chk_total_share', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="total_share" id="total_share" class="form-control ontim_data_change" value="<?php echo $share_options_amount > 0 ? $share_options_amount : 0; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_share">Productivity Incentive</label>
                                <input type="checkbox" name="chk_productivity_incentive_amount" id="chk_productivity_incentive_amount" class="bc_checked_class" data-in_id="productivity_incentive_amount_bc" data-ou_id="productivity_incentive_amount" <?php if (in_array('chk_productivity_incentive_amount', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="productivity_incentive_amount" id="productivity_incentive_amount" class="form-control ontim_data_change" value="<?php echo $adhok_productivity_amount > 0 ? $adhok_productivity_amount : 0; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="festive season">Festive Season Incentive</label>
                                <input type="checkbox" name="chk_festive_incentive_amount" id="chk_festive_incentive_amount" class="bc_checked_class" data-in_id="festive_amount_bc" data-ou_id="festive_amount" <?php if (in_array('chk_festive_incentive_amount', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="festive_incentive_amount" id="festive_incentive_amount" class="form-control ontim_data_change" value="<?php echo $adhok_festiv_amount > 0 ? $adhok_festiv_amount : 0; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="festive season">Leave Encashment</label>
                                <input type="checkbox" name="chk_leave_encashment" id="chk_leave_encashment" class="bc_checked_class" data-in_id="leave_encashment_bc" data-ou_id="leave_encashment" <?php if (in_array('chk_leave_encashment', $check_payment)) {
                                    echo 'disabled';
                                } ?>>
                                <input type="text" name="leave_encashment" id="leave_encashment" class="form-control ontim_data_change" value="<?php echo $leave_encahsment_amount > 0 ? $leave_encahsment_amount : 0; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('xin_payroll_net_salary'); ?></label>
                                <input type="text" id="net_salary_s" name="net_salary" class="form-control" value="<?php echo $net_salary; ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('xin_payroll_payment_amount'); ?></label>
                                <input type="text" id="payment_amount_s" name="payment_amount" class="form-control" value="<?php echo $net_salary; ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Balance Amount</label>
                                <input type="text" id="balance_amount" name="balance_amount" class="form-control" value="0" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">payment mode</label>
                                <select class="form-control" name="payment_mode" id="payment_mode">
                                    <option value="cash">Cash</option>
                                    <option value="Bank">Bank</option>
                                    <option value="Cheque">Cheque</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-12">
                            <div class="form-group">
                                <span><strong>NOTE:</strong>
                                    <?php echo $this->lang->line('xin_payroll_total_allowance'); ?>,<?php echo $this->lang->line('xin_hr_commissions'); ?>,<?php echo $this->lang->line('xin_payroll_total_loan'); ?>,<?php echo $this->lang->line('xin_payroll_total_overtime'); ?>,<?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?>,<?php echo $this->lang->line('xin_employee_set_other_payment'); ?>
                                    are not editable.</span>
                            </div>
                        </div>
                    </div>
                </div>


                <div id="tabs-2">
                    <?php
                    // echo "<pre>";print_r($shg_fund_deduction_amount);exit;

                    $allowance_data = $this->Employees_model->get_employee_allowances($user_id);

    $contribution_data = $this->Employees_model->set_employee_contribution($user_id);

    $statutory_deductions = $this->Employees_model->set_employee_statutory_deductions($user_id);
    $employee_deduction = $this->Payroll_model->get_deduction_detail($user_id, $pay_date);

    // $allowances = $this->Employees_model->set_employee_allowances_payslip($payment[0]->payslip_id);
    ?>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-12">
                            <h4>Allowances</h4>
                            <?php
            $a = 1;

    foreach ($allowance_data as $allowance) {
        if ($allowance->salary_month == '') {
            ?>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="name"><?php echo $allowance->allowance_title; ?></label>
                                            <input type="hidden" id="allowance_type_<?php echo $a; ?>" name="allowance_type[]" class="form-control" value="<?php echo $allowance->allowance_title; ?>">
                                            <input type="text" id="allowance_amount_<?php echo $a; ?>" name="allowance_amount[]" class="form-control" value="<?php echo $allowance->allowance_amount; ?>">
                                        </div>
                                    </div>
                                    <?php
                    ++$a;
        } else {
            if ($allowance->salary_month == '01-'.$this->input->get('pay_date')) {
                ?>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name"><?php echo $allowance->allowance_title; ?></label>
                                                <input type="hidden" id="allowance_type_<?php echo $a; ?>" name="allowance_type[]" class="form-control" value="<?php echo $allowance->allowance_title; ?>">
                                                <input type="text" id="allowance_amount_<?php echo $a; ?>" name="allowance_amount[]" class="form-control" value="<?php echo $allowance->allowance_amount; ?>">
                                            </div>
                                        </div>
                            <?php
                    ++$a;
            }
        }
    } ?>


                        </div>

                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-12">
                            <h4>Commissions</h4>
                            <?php
    $a = 1;
    if ($commissions) {
        foreach ($commissions as $k => $c) { ?>


                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="name"><?php echo $c->payment_deduction_name; ?></label>
                                            <input type="hidden" id="allowance_type_<?php echo $k; ?>" name="allowance_type[]" class="form-control" value="<?php echo $c->payment_deduction_name; ?>">
                                            <input type="text" id="allowance_amount_<?php echo $k; ?>" name="allowance_amount[]" class="form-control" value="<?php echo $c->commission_amount; ?>">
                                        </div>
                                    </div>

                            <?php
        }
    }
    ?>


                        </div>

                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-12">
                            <h4>Claims</h4>
                            <?php
    $get_employee_claims = $this->Employees_model->getEmployeeClaim($user_id);
    if ($get_employee_claims) {
        foreach ($get_employee_claims->result() as $claims) {
            $date = date('m-Y', strtotime($claims->date));
            if ($date == $pay_date) {
                ?>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name"><?php echo $claims->name; ?></label>
                                                <input type="text" class="form-control" value="<?php echo $claims->amount; ?>">
                                            </div>
                                        </div>

                            <?php
            }
        }
    }
    ?>


                        </div>

                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-12">
                            <h4>Others Payments</h4>
                            <?php
    $a = 1;
    if ($other_benefit_list) {
        foreach ($other_benefit_list->result() as $k => $p) { ?>


                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="name"><?php echo $p->payments_title; ?></label>
                                            <input type="hidden" id="allowance_type_<?php echo $k; ?>" name="allowance_type[]" class="form-control" value="<?php echo $p->payments_amount; ?>">
                                            <input type="text" id="allowance_amount_<?php echo $k; ?>" name="allowance_amount[]" class="form-control" value="<?php echo $p->payments_amount; ?>">
                                        </div>
                                    </div>

                            <?php
        }
    }
    ?>


                        </div>

                    </div>
                    <div class="row" style="margin: 5px;">
                        <div class="col-md-12">
                            <h4>Deductions</h4>
                            <?php
    $other_benefit = $this->PaymentDeduction_Model->get_all_employee_other_benefits_for_payslip($user_id, $pay_date);

    foreach ($other_benefit->result() as $benefit) {
        ?>
                                <div class="col-md-6">
                                    <label><?php echo $benefit->other_benefit; ?> </label>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" readonly name="other_benefit_amount[]" class="form-control" value="<?php echo $benefit->other_benefit_cost; ?>">

                                </div>
                            <?php } ?>

                            <?php
        $get_employee_accommodations = $this->PaymentDeduction_Model->get_employee_accommodations_by_employee_id($user_id, $pay_date);

    foreach ($get_employee_accommodations as $get_employee_accommodation) {
        $period_from = date('m-Y', strtotime($get_employee_accommodation->period_from));
        $period_to = date('m-Y', strtotime($get_employee_accommodation->period_to));
        if ($period_from == $pay_date || $period_to == $pay_date) {
            ?>
                                    <div class="col-md-6">
                                        <label><?php echo $get_employee_accommodation->title; ?> </label>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" readonly name="employee_accommodation[]" class="form-control" value="<?php echo $get_employee_accommodation->rent_paid; ?>">

                                    </div>
                            <?php }
        } ?>

                            <?php
        if ($shg_fund_deduction_amount > 0) {
            ?>

                                <div class="col-md-12" id="shg_fund_deduction_amount">
                                    <div class="form-group" id="shg_fund_deduction_amount1">
                                        <label for="name"><?php echo $shg_fund_name; ?></label>
                                        <input type="hidden" id="loan_title_1" name="loan_title[]" class="form-control" value="<?php echo $shg_fund_name; ?>">
                                        <input type="text" id="loan_amount_1" name="loan_amount[]" class="form-control" value="<?php echo $shg_fund_deduction_amount; ?>">
                                    </div>
                                </div>
                            <?php
        }

    ?>
                            <?php
    if ($ashg_fund_deduction_amount > 0) {
        ?>

                                <div class="col-md-12" id="ashg_fund_deduction_amount">
                                    <div class="form-group" id="ashg_fund_deduction_amount1">
                                        <label for="name"><?php echo $ashg_fund_name; ?></label>
                                        <input type="hidden" id="loan_title_1" name="loan_title[]" class="form-control" value="<?php echo $ashg_fund_name; ?>">
                                        <input type="text" id="loan_amount_1" name="loan_amount[]" class="form-control" value="<?php echo $ashg_fund_deduction_amount; ?>">
                                    </div>
                                </div>
                            <?php
    }

    ?>
                            <?php
    if (count($statutory_deductions->result()) > 0) {
        $c = 1;
        foreach ($statutory_deductions->result() as $sd) {
            ?>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="name"><?php echo $sd->deduction_title; ?></label>
                                            <input type="hidden" id="statutory_amount_<?php echo $c; ?>" name="statutory_title[]" class="form-control" value="<?php echo $sd->deduction_title; ?>">
                                            <input type="text" id="statutory_amount_<?php echo $c; ?>" name="statutory_amount[]" class="form-control" value="<?php echo $sd->deduction_amount; ?>">
                                        </div>
                                    </div>
                                    <?php
                    ++$c;
        }
    }
    if ($employee_deduction) {
        $d = 1;

        foreach ($employee_deduction as $deduction) {
            if ($this->input->get('pay_date') >= date('m-Y', strtotime($deduction->from_date))) {
                if ($deduction->type_id == 1) {
                    ?>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="name"><?php echo $deduction->deduction_type; ?></label>
                                                    <input type="hidden" id="deduction_type_<?php echo $d; ?>" name="deduction_type[]" class="form-control" value="<?php echo $deduction->deduction_type; ?>">
                                                    <input type="text" id="deduction_amount_<?php echo $d; ?>" name="deduction_amount[]" class="form-control" value="<?php echo $deduction->amount; ?>">
                                                </div>
                                            </div>
                                        <?php
                }
                if ($deduction->type_id == 2) {
                    $from_month_year = date('Y-m', strtotime($deduction->from_date));
                    $to_month_year = date('Y-m-d', strtotime($deduction->to_date));

                    if ($from_month_year != '' && $to_month_year != '') {
                        if ($pa_month == $from_month_year || $pa_month == $to_month_year) {
                        }
                    }
                    ?>
                                            <divm class="col-md-12">
                                                <div class="form-group">
                                                    <label for="name"><?php echo $deduction->deduction_type; ?></label>
                                                    <input type="hidden" id="deduction_type_<?php echo $d; ?>" name="deduction_type[]" class="form-control" value="<?php echo $deduction->deduction_type; ?>">
                                                    <input type="text" id="deduction_amount_<?php echo $d; ?>" name="deduction_amount[]" class="form-control" value="<?php echo $deduction->amount; ?>">
                                                </div>
                        </div>
        <?php
                }
                ++$d;
            }
        }
    }

    ?>
                    </div>
                </div>
            </div>
            <div class="form-actions box-footer">
                <?php echo form_button(['name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_pay')]); ?>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
    <script>
        $(function() {
            $("#tabs").tabs();
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {

            $('.basic_salary_onchange').on('input', function() {

                // Get the updated basic salary value
                let basic_salary = $(this).val();

                // Arrays for checked & unchecked IDs
                let check_id = [];
                let uncheck_id = [];

                // Loop through all checkbox fields
                $('.bc_checked_class').each(function() {
                    if ($(this).is(':checked')) {
                        check_id.push($(this).attr('id'));
                    } else {
                        uncheck_id.push($(this).attr('id'));
                    }
                });

                // Ajax call
                $.ajax({
                    url: "check_payment_make_payment",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        basic_salary: basic_salary, // send salary input value
                        user_id: "<?php echo $user_id; ?>",
                        pay_date: "<?php echo $pay_date; ?>",
                        check_id: check_id,
                        uncheck_id: uncheck_id,
                        'is_basic_salary_change': 1 // flag to indicate basic salary change
                    },
                    success: function(data) {
                        console.log(data);

                        $('#leave_deductions').val(data.unpaid_leave_amount);
                        $('#total_employee_deduction').val(data.total_deduction);
                        $('#total_cpf_employee').val(data.total_cpf_employee);
                        $('#total_cpf_employer').val(data.total_cpf_employer);
                        $('#total_cpf').val(data.cpf_total);
                        $('#total_fund_contribution').val(data.contribution);
                        $('#payment_amount_s').val(data.net_salary);
                        $('#net_salary_s').val(data.net_salary);
                        $('#balance_amount').val(data.balance);
                        $('#total_statutory_deductions').val(data.statutory_deductions);
                    },
                    error: function(error) {
                        console.log(error);
                    }
                });
            });

            $('.bc_checked_class').click(function() {
                let check_id = [];
                let uncheck_id = [];
                $('.bc_checked_class').each(function(index, data) {
                    if ($(this).prop('checked')) {
                        check_id.push($(this).prop('id'));
                    } else {
                        uncheck_id.push($(this).prop('id'));
                    }
                })
                // console.log(check_id);
                let check_value = $(this).prop('checked') ? 1 : 0;
                $.ajax({
                    url: "check_payment_make_payment",
                    type: 'get',
                    dataType: 'json',
                    data: {
                        check: check_value,
                        user_id: "<?php echo $user_id; ?>",
                        pay_date: "<?php echo $pay_date; ?>",
                        check_id: check_id,
                        uncheck_id: uncheck_id,
                    },
                    success: function(data) {

                        $('#leave_deductions').val(data.unpaid_leave_amount);
                        $('#total_employee_deduction').val(data.total_deduction);
                        $('#total_cpf_employee').val(data.total_cpf_employee);
                        $('#total_cpf_employer').val(data.total_cpf_employer);
                        $('#total_cpf').val(data.cpf_total);
                        $('#total_fund_contribution').val(data.contribution)
                        $('#payment_amount_s').val(data.net_salary);
                        $('#net_salary_s').val(data.net_salary);
                        $('#balance_amount').val(data.balance);
                        $('#total_statutory_deductions').val(data.statutory_deductions);
                    },
                    error: function(error) {
                        console.log(error)
                    }
                });
            });


            // Initial calculation of payment amount

            // Handle change in checkboxes
            $('.bc_checked_class').prop('checked', true);







            // Form submission handling
            $("#pay_monthly").submit(function(e) {
                e.preventDefault();
                var fd = new FormData(this);
                var obj = $(this),
                    action = obj.attr('name');

                let check_id = [];
                let uncheck_id = [];
                $('.bc_checked_class').each(function(index, data) {
                    if ($(this).prop('checked')) {
                        check_id.push($(this).prop('id'));
                    } else {
                        uncheck_id.push($(this).prop('id'));
                    }
                })

                fd.append("is_ajax", 11);
                fd.append("add_type", 'add_monthly_payment');
                fd.append("data", 'monthly');
                fd.append("form", action);
                fd.append("check_id", check_id);

                $.ajax({
                    type: "POST",
                    url: e.target.action,
                    data: fd,
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(JSON) {
                        console.log(JSON);

                        if (JSON.error != '') {
                            toastr.error(JSON.error);
                            $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                            $('.save').prop('disabled', false);
                        } else {
                            $('.emo_monthly_pay').modal('toggle');

                            var xin_table = $('#xin_table').dataTable({
                                "bDestroy": true,
                                order: [
                                    [1, 'asc']
                                ], // 👈 FIX: 1 se start

                                "ajax": {
                                    url: "<?php echo site_url('admin/payroll/payslip_list'); ?>?employee_id=0&company_id=0&month_year=<?php echo $this->input->get('pay_date'); ?>",
                                    type: 'GET'
                                },
                                "fnDrawCallback": function(settings) {
                                    $('[data-toggle="tooltip"]').tooltip();
                                }
                            });
                            xin_table.api().ajax.reload(function() {
                                toastr.success(JSON.result);
                            }, true);
                            $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                            $('.save').prop('disabled', false);
                        }
                    },
                    error: function(eData) {
                        console.log(eData);
                    }
                });
            });
        });
    </script>




<?php } ?>