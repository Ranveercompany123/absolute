<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']);

$employees = $this->db->get('xin_employees')->result();
$all_office_shifts = $this->Location_model->all_office_locations();
$employee_Type = '';

$p_month = date('F Y', strtotime('01-'.$date));
$pa_month = date('Y-m', strtotime('01-'.$date));

?>
<div class="row m-b-1 <?php echo $get_animate; ?>">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">

            </div>
            <div class="box-body">
                <form action="<?php echo base_url(); ?>admin/reports/Salary_Report" method="post" id="generate_report_table">

                    <div class="row ">
                        <?php if ($user_info[0]->user_role_id == 1) { ?>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="company_name"><?php echo $this->lang->line('module_company_title'); ?></label>
                                    <select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('module_company_title'); ?>">
                                        <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                                        <?php foreach ($all_companies as $company) { ?>
                                            <option value="<?php echo $company->name; ?>"> <?php echo $company->name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        <?php } else { ?>
                            <?php $ecompany_id = $user_info[0]->company_id; ?>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="company_name"><?php echo $this->lang->line('module_company_title'); ?></label>
                                    <select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('module_company_title'); ?>">
                                        <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                                        <?php foreach ($all_companies as $company) { ?>
                                            <?php if ($ecompany_id == $company->company_id) { ?>
                                                <option value="<?php echo $company->company_id; ?>"> <?php echo $company->name; ?></option>
                                            <?php } ?>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                    </div>
                <?php } ?>
                <div class="col-md-3" id="employee_div_id">
                    <div class="form-group">
                        <label for="company_name">Employees</label>
                        <select class="form-control" name="company_id" id="Employees_name_id" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('module_company_title'); ?>">
                            <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                            <?php foreach ($employees as $em) { ?>

                                <option value="<?php echo $em->first_name; ?>"> <?php echo $em->first_name; ?></option>
                            <?php } ?>

                        </select>
                    </div>

                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="name"><?php echo $this->lang->line('left_location'); ?></label>
                        <select name="location_id" id="customFilterSelect" class="form-control" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('left_location'); ?>">
                            <option value="">ALL</option>
                            <?php foreach ($all_office_shifts as $elocation) { ?>
                                <option value="<?php echo $elocation->location_name; ?>">
                                    <?php echo $elocation->location_name; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class=" col-md-2">
                    <div class="form-group">
                        <label for="month_year"><?php echo $this->lang->line('xin_award_month_year'); ?></label>
                        <input class="form-control r_month_year" placeholder="<?php echo $this->lang->line('xin_award_month_year'); ?>" readonly name="month_year" id="month_year" type="text">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="">&nbsp;</label><br />
                        <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i> <?php echo $this->lang->line('xin_save'); ?> </button>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>

<div class="col-md-12 <?php echo $get_animate; ?>" id="salary_1">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title"> <?php echo $this->lang->line('xin_view'); ?> <?php echo $date; ?></h3>
        </div>
        <div class="box-body">
            <div class="box-datatable table-responsive">
                <table class="datatables-demo table table-striped table-bordered" id="Salary_Reportg1">
                    <thead>
                        <tr>
                            <th>SR No</th>
                            <th>Co</th>
                            <th>Employee No</th>
                            <th>Bank Details</th>
                            <th>Name Of Staff</th>
                            <th>Client/Location</th>
                            <th>Designation</th>
                            <th>Employee Type</th>

                            <th>ID No.</th>
                            <th>Start work</th>
                            <th>Last Day</th>
                            <th>Shift</th>

                            <th> Basic </th>
                            <th> OverTime pay </th>

                            <?php foreach ($recurring_allowances as $sl) { ?>

                                <th><?php echo $sl->allowance_name; ?></th>

                            <?php } ?>

                            <th> Claim </th>
                            <th> Un Paid leave </th>
                            <th>Total gross salary </th>


                            <?php foreach ($deduction_type as $sl) { ?>

                                <th><?php echo $sl->deduction_type; ?></th>

                            <?php } ?>
                            <?php foreach ($commission as $com) { ?>

                                <th><?php echo $com->commission_name; ?></th>

                            <?php } ?>

                            <th> CPF Employee</th>
                            <th> CPF Employer</th>
                            <th> Total CPF</th>
                            <th> CDAC </th>
                            <th> MBMF </th>
                            <th> SINDA </th>
                            <th> ECF </th>
                            <th> SDL </th>
                            <th> Total Salary Payouts </th>
                            <th>Pay Date</th>
                            <th>Month</th>


                        </tr>
                    </thead>
                    <tbody>
                        <!-- this is code  -->
                        <?php
                        $d = $this->db->where('is_active', 1)->get('xin_employees')->result();

foreach ($d as $rs => $e) { ?>
                            <?php

    $system = $this->Xin_model->read_setting_info(1);
    $payment_month = strtotime('01-'.$this->input->get('pay_date'));
    $p_month = date('F Y', $payment_month);
    $basic_salary = $e->basic_salary;
    $hourly_rate = $e->basic_salary;
    $comapny_n = $this->db->where('company_id', $e->company_id)->get('xin_companies')->row()->name ?? '';
    $location_g = $this->db->where('location_id', $e->location_id)->get('xin_office_location')->row()->location_name;

    $pay_date = $date;

    ?>
                            <?php

    // office shift
    $office_shift = $this->Timesheet_model->read_office_shift_information($e->office_shift_id);

    // overtime request
    $overtime_count = $this->Overtime_request_model->get_overtime_request_count($e->user_id, $this->input->get('month_year'));
    $re_hrs_old_int1 = 0;
    $re_hrs_old_seconds = 0;
    $re_pcount = 0;
    foreach ($overtime_count as $overtime_hr) {
        // total work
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
    $result = $this->Payroll_model->total_hours_worked($e->user_id, $pay_date);

    $hrs_old_int1 = 0;
    $pcount = 0;
    $Trest = 0;
    $total_time_rs = 0;
    $hrs_old_int_res1 = 0;

    // this is the allowance
    $aloow = $this->db->where('employee_id', $e->user_id)->get('xin_salary_allowances')->result();
    // $alo_time = $this->db->where('user_id', $e->user_id)->get('hrms_timecards')->result();
    $alo_rate = $this->db->where('employee_id', $e->user_id)->get('xin_employee_overtime_rate')->result();
    $add_amount = 0;
    $all_overtime = 0;
    $all_overtime_P = 0;
    $all_work = 0;
    $a_work_day = 0;
    foreach ($aloow as $al) {
        $add_amount += $al->allowance_amount;
    }
    foreach ($result->result() as $hour_work) {
        // total work
        $clock_in = new DateTime($hour_work->clock_in ?? date('d-m-Y H:i:s'));
        $clock_out = new DateTime($hour_work->clock_out ?? date('d-m-Y H:i:s'));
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

    // 1: salary type
    if ($e->wages_type == 1) {
        // $wages_type = $this->lang->line('xin_payroll_basic_salary');
        if ($system[0]->is_half_monthly == 1) {
            $basic_salary = $basic_salary / 2;
        } else {
            $basic_salary = $basic_salary;
        }
        $p_class = 'emo_monthly_pay';
        $view_p_class = 'payroll_template_modal';
    } elseif ($e->wages_type == 2) {
        // $wages_type = $this->lang->line('xin_employee_daily_wages');
        if ($pcount > 0) {
            $basic_salary = $pcount * $basic_salary;
        } else {
            $basic_salary = $pcount;
        }
        $p_class = 'emo_hourly_pay';
        $view_p_class = 'hourlywages_template_modal';
    } else {
        // $wages_type = $this->lang->line('xin_payroll_basic_salary');
        if ($system[0]->is_half_monthly == 1) {
            $basic_salary = $basic_salary / 2;
        } else {
            $basic_salary = $basic_salary;
        }
        $p_class = 'emo_monthly_pay';
        $view_p_class = 'payroll_template_modal';
    }
    // echo "<pre>";
    // print_r($basic_salary);
    // new add
    $ordinary_wage = 0;
    $ow = 0;
    $ow_cpf_employer = 0;
    $ow_cpf_employee = 0;
    $aw = 0;
    $aw_cpf_employer = 0;
    $aw_cpf_employee = 0;
    // end new add

    $g_ordinary_wage = 0;
    $g_additional_wage = 0;
    $g_shg = 0;
    $g_sdl = 0;
    $basic_salary = $basic_salary;
    $g_ordinary_wage += (float) $basic_salary;

    $g_shg += (float) $basic_salary;
    $g_sdl += (float) $basic_salary;

    $pay_date = $date;

    // Allowance
    $allowance_amount = 0;
    $gross_allowance_amount = 0;
    $salary_allowances = $this->Employees_model->getEmployeeMonthlyAllowance($e->user_id, $pay_date);
    if ($salary_allowances) {
        foreach ($salary_allowances as $sa) {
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
                // $g_ordinary_wage += $eallowance_amount;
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

            if ($sa->sdl == 1) {
                $g_sdl += $eallowance_amount;
            }
            if ($sa->shg == 1) {
                $g_shg += $eallowance_amount;
            }

            $allowance_amount += $eallowance_amount;
        }
    }
    $employee_deduction = $this->Payroll_model->get_deduction_detail($e->user_id, $pay_date);
    // print_r($employee_deduction);die;
    $deduction_amount = 0;
    if ($employee_deduction) {
        foreach ($employee_deduction as $deduction) {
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
    $holidays_count = 0;
    $no_of_working_days = 0;
    // $month_start_date = new DateTime($pay_date . '-01');
    $month_start_date = new DateTime('01-'.$pay_date);
    $month_end_date = new DateTime($month_start_date->format('Y-m-t'));
    $month_end_date->modify('+1 day');
    $interval = new DateInterval('P1D');
    $period = new DatePeriod($month_start_date, $interval, $month_end_date);
    foreach ($period as $p) {
        $p_day = $p->format('l');
        $p_date = $p->format('Y-m-d');

        // holidays in a month
        $is_holiday = $this->Timesheet_model->is_holiday_on_date($e->company_id, $p_date);
        if ($is_holiday) {
            ++$holidays_count;
        }

        // working days excluding holidays based on office shift
        if ($p_day == 'Monday') {
            if ($office_shift[0]->monday_in_time ?? 0 != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Tuesday') {
            if ($office_shift[0]->tuesday_in_time ?? '' != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Wednesday') {
            if ($office_shift[0]->wednesday_in_time ?? 0 != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Thursday') {
            if ($office_shift[0]->thursday_in_time ?? 0 != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Friday') {
            if ($office_shift[0]->friday_in_time ?? 0 != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Saturday') {
            if ($office_shift[0]->saturday_in_time ?? 0 != '') {
                ++$no_of_working_days;
            }
        } elseif ($p_day == 'Sunday') {
            if ($office_shift[0]->sunday_in_time ?? 0 != '') {
                ++$no_of_working_days;
            }
        }
    }
    $des = $this->db->where('designation_id', $e->designation_id)->get('xin_designations')->row()->designation_name ?? '';

    // unpaid leave
    $unpaid_leave_amount = 0;
    $leaves_taken_count = 0;
    $Annual_taken_count = 0;
    $leave_period = [];
    $unpaid_leaves = $this->Employees_model->getEmployeeMonthUnpaidLeaves($e->user_id, $pay_date);
    if ($unpaid_leaves) {
        foreach ($unpaid_leaves as $k => $l) {
            // $pay_date_month = new DateTime($pay_date . '-01');
            $pay_date_month = new DateTime('01-'.$pay_date);
            $l_from_date = new DateTime($l->from_date);
            $l_to_date = new DateTime($l->to_date);
            if ($l->type_name == 'Annual Leave') {
                ++$Annual_taken_count;
            }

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
                    if ($office_shift[0]->monday_in_time != '') {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Tuesday') {
                    if ($office_shift[0]->tuesday_in_time != '') {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Wednesday') {
                    if ($office_shift[0]->wednesday_in_time != '') {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Thursday') {
                    if ($office_shift[0]->thursday_in_time != '') {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Friday') {
                    if ($office_shift[0]->friday_in_time != '') {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Saturday') {
                    if ($office_shift[0]->saturday_in_time != '') {
                        $leave_period[$k]['leave_date'][] = $d->format('Y-m-d');
                        if ($l->is_half_day == 0) {
                            ++$leaves_taken_count;
                        } else {
                            $leaves_taken_count += 0.5;
                        }
                    }
                } elseif ($p_day == 'Sunday') {
                    if ($office_shift[0]->sunday_in_time != '') {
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

    $no_of_days_worked = ($no_of_working_days - ($leaves_taken_count + $holidays_count)) + $holidays_count;
    if ($no_of_working_days > 0) {
        $gross_pay = round((((float) $basic_salary + $gross_allowance_amount) / $no_of_working_days) * $no_of_days_worked, 2);

        $unpaid_leave_amount = ((float) $basic_salary + $gross_allowance_amount) - $gross_pay;
    } else {
        $gross_pay = 0;
        $unpaid_leave_amount = 0;
    }

    // 3: all loan/deductions
    $salary_loan_deduction = $this->Employees_model->read_salary_loan_deductions($e->user_id);
    $count_loan_deduction = $this->Employees_model->count_employee_deductions($e->user_id);
    $loan_de_amount = 0;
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

    // 4: other payment
    $other_payments = $this->Employees_model->set_employee_other_payments_with_month($e->user_id, $pay_date);

    $other_payments_amount = 0;
    if (!is_null($other_payments)) {
        foreach ($other_payments->result() as $sl_other_payments) {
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
    }
    // print_r($other_payments_amount);echo "<br>";
    // 5: commissions
    $commissions_amount = 0;
    $commissions = $this->Employees_model->getEmployeeMonthlyCommission($e->user_id, $pay_date);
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

    // share options
    $share_options_amount = 0;
    $share_options = $this->Employees_model->getEmployeeShareOptions($e->user_id, $pay_date);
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
    $gross_pay = round((float) $basic_salary + (float) $other_payments_amount + (float) $allowance_amount, 2);

    // 6: statutory deductions
    $statutory_deductions = $this->Employees_model->set_employee_statutory_deductions($e->user_id);
    if (!is_null($statutory_deductions)) {
        $statutory_deductions_amount = 0;
        foreach ($statutory_deductions->result() as $sl_statutory_deductions) {
            if ($system[0]->statutory_fixed != 'yes') {
                $sta_salary = $gross_pay;
                $st_amount = $sta_salary / 100 * $sl_statutory_deductions->deduction_amount;
                // print_r($sta_salary);exit;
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
    $overtime_amount = 0;
    $overtime = $this->Overtime_request_model->getEmployeeMonthOvertime($e->user_id, $pay_date);
    if ($overtime) {
        $ot_hrs = 0;
        $ot_mins = 0;
        foreach ($overtime as $ot) {
            $total_hours = explode(':', $ot->total_hours);
            $ot_hrs += $total_hours[0];
            $ot_mins += $total_hours[1];
        }
        if ($ot_mins > 0) {
            $ot_hrs += round($ot_mins / 60, 2);
        }

        // overtime rate
        $overtime_rate = $this->Employees_model->getEmployeeOvertimeRate($e->user_id);
        if ($overtime_rate) {
            $rate = $overtime_rate->overtime_pay_rate ?? 0;
        } else {
            $week_hours = 0;
            if ($office_shift_id) {
                $shift = $this->Employees_model->read_shift_information($e->office_shift_id);
                // print_r($shift);
                if ($shift) {
                    if ($shift[0]->monday_in_time != '' && $shift[0]->monday_out_time != '') {
                        $time1 = $shift[0]->monday_in_time;
                        $time2 = $shift[0]->monday_out_time;
                        $time1 = explode(':', $time1);
                        $time2 = explode(':', $time2);
                        $hours1 = $time1[0];
                        $hours2 = $time2[0];
                        $mins1 = $time1[1];
                        $mins2 = $time2[1];
                        $hours = $hours2 - $hours1;
                        $mins = 0;
                        if ($hours < 0) {
                            $hours = 24 + $hours;
                        }
                        if ($mins2 >= $mins1) {
                            $mins = $mins2 - $mins1;
                        } else {
                            $mins = ($mins2 + 60) - $mins1;
                            --$hours;
                        }
                        if ($mins > 0) {
                            $hours += round($mins / 60, 2);
                        }
                        $week_hours += $hours;
                    }
                    if ($shift[0]->tuesday_in_time != '' && $shift[0]->tuesday_out_time != '') {
                        $time1 = $shift[0]->tuesday_in_time;
                        $time2 = $shift[0]->tuesday_out_time;
                        $time1 = explode(':', $time1);
                        $time2 = explode(':', $time2);
                        $hours1 = $time1[0];
                        $hours2 = $time2[0];
                        $mins1 = $time1[1];
                        $mins2 = $time2[1];
                        $hours = $hours2 - $hours1;
                        $mins = 0;
                        if ($hours < 0) {
                            $hours = 24 + $hours;
                        }
                        if ($mins2 >= $mins1) {
                            $mins = $mins2 - $mins1;
                        } else {
                            $mins = ($mins2 + 60) - $mins1;
                            --$hours;
                        }
                        if ($mins > 0) {
                            $hours += round($mins / 60, 2);
                        }
                        $week_hours += $hours;
                    }
                    if ($shift[0]->wednesday_in_time != '' && $shift[0]->wednesday_out_time != '') {
                        $time1 = $shift[0]->wednesday_in_time;
                        $time2 = $shift[0]->wednesday_out_time;
                        $time1 = explode(':', $time1);
                        $time2 = explode(':', $time2);
                        $hours1 = $time1[0];
                        $hours2 = $time2[0];
                        $mins1 = $time1[1];
                        $mins2 = $time2[1];
                        $hours = $hours2 - $hours1;
                        $mins = 0;
                        if ($hours < 0) {
                            $hours = 24 + $hours;
                        }
                        if ($mins2 >= $mins1) {
                            $mins = $mins2 - $mins1;
                        } else {
                            $mins = ($mins2 + 60) - $mins1;
                            --$hours;
                        }
                        if ($mins > 0) {
                            $hours += round($mins / 60, 2);
                        }
                        $week_hours += $hours;
                    }
                    if ($shift[0]->thursday_in_time != '' && $shift[0]->thursday_out_time != '') {
                        $time1 = $shift[0]->thursday_in_time;
                        $time2 = $shift[0]->thursday_out_time;
                        $time1 = explode(':', $time1);
                        $time2 = explode(':', $time2);
                        $hours1 = $time1[0];
                        $hours2 = $time2[0];
                        $mins1 = $time1[1];
                        $mins2 = $time2[1];
                        $hours = $hours2 - $hours1;
                        $mins = 0;
                        if ($hours < 0) {
                            $hours = 24 + $hours;
                        }
                        if ($mins2 >= $mins1) {
                            $mins = $mins2 - $mins1;
                        } else {
                            $mins = ($mins2 + 60) - $mins1;
                            --$hours;
                        }
                        if ($mins > 0) {
                            $hours += round($mins / 60, 2);
                        }
                        $week_hours += $hours;
                    }
                    if ($shift[0]->friday_in_time != '' && $shift[0]->friday_out_time != '') {
                        $time1 = $shift[0]->friday_in_time;
                        $time2 = $shift[0]->friday_out_time;
                        $time1 = explode(':', $time1);
                        $time2 = explode(':', $time2);
                        $hours1 = $time1[0];
                        $hours2 = $time2[0];
                        $mins1 = $time1[1];
                        $mins2 = $time2[1];
                        $hours = $hours2 - $hours1;
                        $mins = 0;
                        if ($hours < 0) {
                            $hours = 24 + $hours;
                        }
                        if ($mins2 >= $mins1) {
                            $mins = $mins2 - $mins1;
                        } else {
                            $mins = ($mins2 + 60) - $mins1;
                            --$hours;
                        }
                        if ($mins > 0) {
                            $hours += round($mins / 60, 2);
                        }
                        $week_hours += $hours;
                    }
                    if ($shift[0]->saturday_in_time != '' && $shift[0]->saturday_out_time != '') {
                        $time1 = $shift[0]->saturday_in_time;
                        $time2 = $shift[0]->saturday_out_time;
                        $time1 = explode(':', $time1);
                        $time2 = explode(':', $time2);
                        $hours1 = $time1[0];
                        $hours2 = $time2[0];
                        $mins1 = $time1[1];
                        $mins2 = $time2[1];
                        $hours = $hours2 - $hours1;
                        $mins = 0;
                        if ($hours < 0) {
                            $hours = 24 + $hours;
                        }
                        if ($mins2 >= $mins1) {
                            $mins = $mins2 - $mins1;
                        } else {
                            $mins = ($mins2 + 60) - $mins1;
                            --$hours;
                        }
                        if ($mins > 0) {
                            $hours += round($mins / 60, 2);
                        }
                        $week_hours += $hours;
                    }
                    if ($shift[0]->sunday_in_time != '' && $shift[0]->sunday_out_time != '') {
                        $time1 = $shift[0]->sunday_in_time;
                        $time2 = $shift[0]->sunday_out_time;
                        $time1 = explode(':', $time1);
                        $time2 = explode(':', $time2);
                        $hours1 = $time1[0];
                        $hours2 = $time2[0];
                        $mins1 = $time1[1];
                        $mins2 = $time2[1];
                        $hours = $hours2 - $hours1;
                        $mins = 0;
                        if ($hours < 0) {
                            $hours = 24 + $hours;
                        }
                        if ($mins2 >= $mins1) {
                            $mins = $mins2 - $mins1;
                        } else {
                            $mins = ($mins2 + 60) - $mins1;
                            --$hours;
                        }
                        if ($mins > 0) {
                            $hours += round($mins / 60, 2);
                        }
                        $week_hours += $hours;
                    }
                }
            } else {
                $week_hours = 40;
            }
            $rate = round((12 * $basic_salary) / (52 * $week_hours), 2);
        }

        if ($ot_hrs > 0) {
            // $overtime_amount = round($ot_hrs * $rate, 2);
            $overtime_amount = round($all_overtime_P, 2);
        }
        if ($system[0]->is_half_monthly == 1) {
            if ($system[0]->half_deduct_month == 2) {
                $overtime_amount = $overtime_amount / 2;
            }
        }
    }

    // overtime
    $overtime_amount = 0;
    $overtime_data = $this->Employees_model->get_overtime_new($e->user_id, $pay_date);

    if ($overtime_data) {
        $overtime_amount = $overtime_data['overtime_amount'];

        $g_ordinary_wage += $overtime_amount;
        $g_sdl += $overtime_amount;
    }
    $leave_encahsment_amount = 0;
    $leave_encahsment_data_array = $this->Employees_model->get_leave_encahsment_data_by_user_id($e, $pay_date);
    if ($leave_encahsment_data_array) {
        $leave_encahsment_amount = $leave_encahsment_data_array->number_of_amount;
    }
    // $all_overtime_P = $overtime_amount;
    $new_leave_deduction_value = 0;
    $g_additional_wage += $leave_encahsment_amount;
    $g_shg += $leave_encahsment_amount;
    $g_sdl += $leave_encahsment_amount;
    $adhok_festiv_amount = 0;
    $festive_amount_data = $this->Employees_model->get_festive_amount($e, $pay_date);
    $adhok_festiv_amount = $festive_amount_data['festive_amount'];
    $adhok_productivity_amount = 0;
    $productivity_amount = $this->Employees_model->get_productivity_amount($e, $basic_salary, $pcount);
    if ($productivity_amount) {
        $adhok_productivity_amount = $productivity_amount['new_amount'];
    }
    $g_ordinary_wage += $adhok_productivity_amount;
    $g_ordinary_wage += $adhok_festiv_amount;

    $productivity_amount = 0;
    $restday_pay = 0;
    // all other payment
    // $deduction = ;

    $all_other_payment = $other_payments_amount + $share_options_amount;
    $gross_salary = (float) $basic_salary + $allowance_amount + $commissions_amount + $adhok_productivity_amount + $adhok_festiv_amount + $leave_encahsment_amount + $overtime_amount + $all_other_payment;
    // add amount
    $add_salary = $allowance_amount + (float) $basic_salary + $productivity_amount + $adhok_productivity_amount + $adhok_festiv_amount + $leave_encahsment_amount + $overtime_amount + $restday_pay + $all_other_payment + $commissions_amount;
    // add amount
    $net_salary_default = $add_salary - floatval($loan_de_amount) - (float) $statutory_deductions_amount - (float) $new_leave_deduction_value - $deduction_amount;
    $sta_salary = $allowance_amount + (float) $basic_salary;

    $estatutory_deductions = $statutory_deductions_amount;

    $net_salary = $net_salary_default;
    $new_pay = number_format((float) $basic_salary, 2, '.', '');

    $g_ordinary_wage += $restday_pay;
    $g_ordinary_wage -= $new_leave_deduction_value;
    $g_ordinary_wage -= $deduction_amount;

    /**
     * Author : Syed Anees
     * Sub Functionality : CPF on Gross Salary.
     */
    $emp_dob = $e->date_of_birth;
    $dob = new DateTime($emp_dob ?? date('Y-m-d'));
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
    $im_status = $this->Employees_model->getEmployeeImmigrationStatus($e->user_id);
    $emp_dob = $e->date_of_birth ?? date('d-m-Y');

    $im_data = $this->cpfservice->compute($ow, $aw, $emp_dob, $pay_date, $im_status->immigration_id, $im_status->issue_date, $e->pr_type ?? '');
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

    $net_salary = $net_salary - $cpf_employee;

    $show_main_salary = 0;
    if ($no_of_working_days > 0 && $basic_salary > 0) {
        $show_main_salary = round(($basic_salary / (int) $no_of_working_days) * (int) $no_of_days_worked, 2);
    }
    $gross_pay_1 = round($show_main_salary + $other_payments_amount + $allowance_amount, 2);

    // leave deduction
    // $net_salary = $net_salary - $ashg_fund_deduction_amount;
    $get_cliam_data = 0;
    $shg_fund_deduction_amount = 0;
    // Other Fund Contributions
    $employee_contributions = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($e->user_id);
    if ($employee_contributions) {
        $gross_s = $g_shg;
        $contribution_id = $employee_contributions->contribution_id;
        $contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
        $shg_fund_deduction_amount += $contribution_amount;
        $net_salary = $net_salary - $shg_fund_deduction_amount;
    }

    $ashg_fund_deduction_amount = 0;

    $employee_ashg_contributions = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($e->user_id);
    if ($employee_ashg_contributions) {
        $gross_s = $g_shg;

        $contribution_id = $employee_ashg_contributions->contribution_id;
        $contribution_amount = $this->Contribution_fund_model->getContributionRate($gross_s, $contribution_id);
        $ashg_fund_deduction_amount += $contribution_amount;
        $net_salary = $net_salary - $ashg_fund_deduction_amount;
    }

    $sdl_total_amount = 0;
    if ($g_sdl > 1 && $g_sdl <= 800) {
        $sdl_total_amount += 2;
    } elseif ($g_sdl > 800 && $g_sdl <= 4500) {
        $sdl_amount = (0.25 * $g_sdl) / 100;
        $sdl_total_amount += $sdl_amount;
    } elseif ($g_sdl > 4500) {
        $sdl_total_amount += 11.25;
    }

    $fund_deduction_amount = $shg_fund_deduction_amount + $ashg_fund_deduction_amount;
    $net_salary = number_format((float) $net_salary, 2, '.', '');

    // check
    $half_title = '1';
    if ($system[0]->is_half_monthly == 1) {
        $payment_check = $this->Payroll_model->read_make_payment_payslip_half_month_check($e->user_id, $this->input->get('pay_date'));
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
    $ac = $this->db->where('employee_id', $e->user_id)->get('xin_employee_bankaccount')->row();

    ?>
                            <tr>
                                <th scope="row"><?php echo $rs + 1; ?> </th>
                                <th scope="row"> <?php echo $comapny_n; ?></th>
                                <th scope="row"><?php echo $e->employee_id ?? ''; ?> </th>
                                <th scope="row"><?php echo $ac->account_number ?? ''; ?> </th>
                                <th scope="row"><?php echo $e->first_name; ?> <?php echo $e->last_name; ?></th>
                                <th scope="row"><?php echo $location_g; ?></th>
                                <td><?php echo $des ?? ''; ?></td>
                                <td><?php echo ($e->employee_type == 1) ? 'Full Time' : (($e->employee_type == 2) ? 'Part Time' : 'Adhoc'); ?></td>

                                <td><?php echo $e->id_no ?? ''; ?></td>
                                <td><?php echo $e->date_of_joining ?? ''; ?></td>
                                <td><?php echo $e->date_of_leaving ?? ''; ?></td>

                                <td><?php echo $office_shift[0]->shift_name ?? ''; ?></td>

                                <td><?php echo $this->Xin_model->currency_sign($e->basic_salary ?? 0, $e->user_id); ?></td>
                                <th scope="row"><?php echo $this->Xin_model->currency_sign($overtime_amount, $e->user_id); ?></th>

                                <?php foreach ($recurring_allowances as $sl) { ?>



                                    <td><?php echo $this->Xin_model->currency_sign(get_allowances_type_heler($e->user_id, $pay_date, ''.$sl->allowance_name.''), $e->user_id); ?></td>
                                <?php } ?>



                                <td><?php echo $get_cliam_data; ?></td>
                                <td><?php echo $this->Xin_model->currency_sign($new_leave_deduction_value, $e->user_id); ?></td>
                                <td><?php echo $add_salary; ?></td>

                                <?php foreach ($deduction_type as $sl) { ?>

                                    <td><?php echo $this->Xin_model->currency_sign(get_deduction_type_heler($e->user_id, $pay_date, ''.$sl->deduction_type.''), $e->user_id); ?></td>


                                <?php } ?>

                                <?php foreach ($commission as $com) { ?>

                                    <td><?php echo $this->Xin_model->currency_sign(get_commission_type_heler($e->user_id, $pay_date, ''.$com->commission_name.''), $e->user_id); ?></td>

                                <?php } ?>
                                <!-- contribution helper -->
                                <td><?php echo $this->Xin_model->currency_sign($cpf_employee, $e->user_id); ?></td>
                                <td><?php echo $this->Xin_model->currency_sign($cpf_employer, $e->user_id); ?></td>
                                <td><?php echo $this->Xin_model->currency_sign($cpf_total, $e->user_id); ?></td>
                                <td><?php echo get_contribution($e, $gross_pay_1, $net_salary, 3); ?></td>
                                <td><?php echo get_contribution($e, $gross_pay_1, $net_salary, 1); ?></td>
                                <td><?php echo get_contribution($e, $gross_pay_1, $net_salary, 2); ?></td>
                                <td><?php echo get_contribution($e, $gross_pay_1, $net_salary, 4); ?></td>
                                <td><?php echo round($sdl_total_amount, 2); ?></td>

                                <td><?php echo $this->Xin_model->currency_sign($net_salary + $get_cliam_data, $e->user_id); ?></td>
                                <td><?php echo $pay_details->year_to_date ?? ''; ?></td>

                                <td><?php echo $date; ?></td>


                            </tr>

                        <?php }
?>
                        <!-- this is code  -->

                    <tfoot>
                        <tr id="salaryFooter"></tr>
                    </tfoot>

                    </tbody>
                </table>
            </div>
            <!-- responsive -->
        </div>
    </div>
</div>
</div>

<?php
$date_e = DateTime::createFromFormat('m-Y', $date);
$formattedDate = $date_e->format('F`Y');

?>
</div>
<style type="text/css">
    .hide-calendar .ui-datepicker-calendar {
        display: none !important;
    }

    .hide-calendar .ui-priority-secondary {
        display: none !important;
    }
</style>
<?php
$jsonArray = json_encode($employees);

?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.3.js" integrity="sha256-nQLuAZGRRcILA+6dMBOvcRh5Pe310sBpanc6+QBmyVM=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/gh/linways/table-to-excel@v1.0.4/dist/tableToExcel.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>

<script>
    function salary(a, b) {


        var jsArray = <?php echo $jsonArray; ?>;
        var filteredEmployees_data = jsArray.filter(function(em) {
            return em.client == b;
        });



        filteredEmployees_data.forEach(function(em) {
            $('#Employees_name_id').append(
                $('<option></option>').val(em.first_name).text(em.first_name)
            );
        });


    }
</script>


<script>
    $(document).ready(function() {

        // thead ko clone karke footer bana do
        $('#Salary_Reportg1 tfoot').html($('#Salary_Reportg1 thead').html());

        var table = $('#Salary_Reportg1').DataTable({
            dom: 'lBfrtip',
            paging: false,
            buttons: [{
                    extend: 'csv',
                    footer: true
                },
                {
                    extend: 'excel',
                    footer: true
                }
            ],

           footerCallback: function (row, data, start, end, display) {

    var api = this.api();

    function parseValue(i) {
        if (typeof i === 'string') {
            return parseFloat(i.replace(/[^\d.-]/g, '')) || 0;
        }
        return typeof i === 'number' ? i : 0;
    }

    var totalColumns = api.columns().count();

    api.columns().every(function () {

        var column = this;
        var columnIndex = column.index();

        // first 12 column skip + last column skip
        if (columnIndex <= 11 || columnIndex === totalColumns - 1) {
            $(column.footer()).html('');
            return;
        }

        var total = column.data().reduce(function (a, b) {
            return parseValue(a) + parseValue(b);
        }, 0);

        if (total > 0) {
            $(column.footer()).html(total.toLocaleString());
        } else {
            $(column.footer()).html('');
        }

    });

}
        });

    });
</script>