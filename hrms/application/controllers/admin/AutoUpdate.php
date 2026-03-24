<?php
// application/controllers/AutoUpdate.php

use phpDocumentor\Reflection\PseudoTypes\LowercaseString;

if (! defined('BASEPATH')) exit('No direct script access allowed');
class AutoUpdate extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();


        //load the model
        $this->load->model('Employees_model');
        $this->load->model('Xin_model');
        $this->load->model('Timesheet_model');
        $this->load->model('Overtime_request_model');
    }
    public function update_leave_balance($key = null)
    {
        date_default_timezone_set('Asia/Kolkata');
        if ($key !== 'mysecurekey123') {
            show_404();
            return;
        }


        $result = $this->Employees_model->get_all_employees();

        foreach ($result->result() as $em) {
            $data = $this->Xin_model->get_leave_table_data_item($em->leave_assing);

            foreach ($data as $da) {
                $result_leave = $this->Employees_model->getEmployeeLeaveById_leave_id($da->leave_type);
                if ($result_leave) {
                    $obj = $em->date_of_joining;
                    $currentDate = date('Y-m-d');
                    $date1 = new DateTime($obj);
                    $date2 = new DateTime($currentDate);
                    $interval = $date1->diff($date2);
                    $joinig_year = (int)$interval->y * (int)$da->anual_encrement;
                    $entitle_emple = (int)$joinig_year + (int)$da->entitlement;


                    $data = array(
                        'leave_type_id' => $da->leave_type,
                        'employee_id'     => $em->user_id,
                        'leave_year'     => date('Y'),
                        'no_of_leaves'     => ($entitle_emple <= $da->m_leave_limit) ? $entitle_emple : $da->m_leave_limit,
                        'balance_leave' => ($entitle_emple <= $da->m_leave_limit) ? $entitle_emple : $da->m_leave_limit,
                        'updates_year' => date('Y'),
                        'carried_leave'  => ($result_leave->remain_leave > 6) ? 6 : $result_leave->remain_leave,
                        'remain_leave'  => ($entitle_emple <= $da->m_leave_limit) ? $entitle_emple : $da->m_leave_limit,
                        'balance_leave_check' => ($entitle_emple <= $da->m_leave_limit) ? $entitle_emple : $da->m_leave_limit,
                        'is_encashable' => $result_leave->is_encashable,
                        'is_prorated' => $result_leave->is_prorated,
                    );
                    $result = $this->Employees_model->updateEmployeeLeave($data);
                }
            }
            if ($em->date_of_birth) {
                $this->Employees_model->getEmployeeLeaveById_leave_id_delete_birthday(31, $em->user_id);
                $leave_employee = array(
                    'leave_type_id' => 31,
                    'employee_id' => $em->user_id,
                    'leave_year' => date('Y'),
                    'no_of_leaves' => 1,
                    'balance_leave' => 1,
                    'carried_leave' => 0,
                    'remain_leave'  => 1,
                    'balance_leave_check' => 1,

                );

                $this->Employees_model->setEmployeeLeave($leave_employee);
            }
        }
    }
    public function check_working_attandance($key = null)
    {
        if ($key !== 'mysecurekey123') {
            show_404();
            return;
        }
        date_default_timezone_set('Asia/Kolkata');

        $result = $this->Employees_model->get_all_employees();

        foreach ($result->result() as $em) {

            if ($em->employee_type == 2) {

                $check = $this->Timesheet_model->attendance_first_in_check($em->user_id, date('d-m-Y'));
                $holiday = $this->Timesheet_model->holiday_date_check(date('d-m-Y'));

                if (empty($check->result()) && check_working_day($em->office_shift_id, $em->company_id, strtolower(date('l'))) && empty($holiday->result())) {
                    $data = array(
                        'employee_id'         => $em->user_id,
                        'company_id'         => $em->company_id,
                        'leave_type_id'     => 26,
                        'from_date'         => date('d-m-Y'),
                        'to_date'             => date('d-m-Y'),
                        'applied_on'         => date('d-m-Y h:i:s'),
                        'reason'             => "Absent",
                        'remarks'             => "",
                        'leave_attachment'     => '',
                        'status'             => '1',
                        'is_notify'         => '1',
                        'is_half_day'         => 0,
                        'created_at'         => date('Y-m-d h:i:s')
                    );
                    $result = $this->Timesheet_model->add_leave_record($data);
                }
                // total hours work/ed
                $total_hrs = $this->Timesheet_model->total_hours_worked_attendance($em->user_id, date('d-m-Y'));
                $hrs_old_int1 = 0;
                $Total = '';
                $Trest = '';
                $total_time_rs = '';
                $hrs_old_int_res1 = '';
                // $final_total = 0;
                foreach ($total_hrs->result() as $hour_work) {
                    // total work			
                    $timee = $hour_work->total_work . ':00';
                    $str_time = $timee;


                    $str_time = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", "00:$1:$2", $str_time);

                    sscanf($str_time, "%d:%d:%d", $hours, $minutes, $seconds);

                    $hrs_old_seconds = $hours * 3600 + $minutes * 60 + $seconds;

                    $hrs_old_int1 += $hrs_old_seconds;
                    $Total = gmdate("H:i", $hrs_old_int1);

                    // echo gettype($hrs_old_seconds);
                    // $final_total = $hrs_old_seconds + $final_total;
                }
                if ($Total == '') {
                    $total_work = '00:00';
                    // $final_total = 0;
                } else {
                    $total_work = $Total;
                    // $final_total = gmdate("H:i:s", $final_total);
                }

                if (!empty($check->result()) && compare_time(check_working_day_hour($em->office_shift_id, $em->company_id, strtolower(date('l'))), $total_work)) {
                    $data = array(
                        'employee_id'         => $em->user_id,
                        'company_id'         => $em->company_id,
                        'leave_type_id'     => 26,
                        'from_date'         => date('d-m-Y'),
                        'to_date'             => date('d-m-Y'),
                        'applied_on'         => date('d-m-Y h:i:s'),
                        'reason'             => "Half Day Wroked",
                        'remarks'             => "",
                        'leave_attachment'     => '',
                        'status'             => '1',
                        'is_notify'         => '1',
                        'is_half_day'         => 1,
                        'created_at'         => date('Y-m-d h:i:s')
                    );
                    $result = $this->Timesheet_model->add_leave_record($data);
                }
                if (!empty($check->result()) && compare_time_ot(check_working_day_hour_ot($em->office_shift_id, $em->company_id, strtolower(date('l'))), $total_work)) {
                    $check = $this->Timesheet_model->attendance_first_in_check($em->user_id, date('d-m-Y'));
                    if ($check->num_rows() > 0) {
                        $attendance = $this->Timesheet_model->attendance_first_in($em->user_id, date('d-m-Y'));
                        $clock_in = new DateTime($attendance[0]->clock_in);
                        $clock_in2 = $clock_in->format('h:i a');
                        $first_out = $this->Timesheet_model->attendance_first_out($em->user_id, date('d-m-Y'));
                        $check_out = $this->Timesheet_model->attendance_first_out_check($em->user_id, date('d-m-Y'));
                        $clock_out = new DateTime($first_out[0]->clock_out);
                        $clock_out2 = $clock_out->format('h:i a');

                        $data_over = array(
                            'company_id' => $em->company_id,
                            'employee_id' => $em->user_id,
                            'overtime_date' => date('d-m-Y'),
                            'in_time' => $clock_in2,
                            'out_time' => $clock_out2,
                            'total_hours' => subtractTime(check_working_day_hour_ot($em->office_shift_id, $em->company_id, strtolower(date('l'))), $total_work),
                            'status' => 1
                        );


                        $this->Overtime_request_model->add_employee_overtime($data_over);
                    }
                }
            }
        }
    }
}
