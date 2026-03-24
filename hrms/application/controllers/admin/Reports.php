<?php

/**
 * NOTICE OF LICENSE.
 *
 * This source file is subject to the HRSALE License
 * that is bundled with this package in the file license.txt.
 * It is also available through the world-wide-web at this URL:
 * http://www.hrsale.com/license.txt
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to hrsalesoft@gmail.com so we can send you a copy immediately.
 *
 * @author   HRSALE
 *
 * @author-email  hrsalesoft@gmail.com
 *
 * @copyright  Copyright © hrsale.com. All Rights Reserved
 */
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Reports extends MY_Controller
{
    /* Function to set JSON output */
    public function output($Return = [])
    {
        /* Set response header */
        header('Access-Control-Allow-Origin: *');
        header('Content-Type: application/json; charset=UTF-8');
        /* Final JSON response */
        exit(json_encode($Return));
    }

    public function __construct()
    {
        parent::__construct();
        // load the login model
        $this->load->model('Company_model');
        $this->load->model('Xin_model');
        $this->load->model('Exin_model');
        $this->load->model('Department_model');
        $this->load->model('Payroll_model');
        $this->load->model('Reports_model');
        $this->load->model('Timesheet_model');
        $this->load->model('Training_model');
        $this->load->model('PaymentDeduction_Model');
        $this->load->model('Trainers_model');
        $this->load->model('Project_model');
        $this->load->model('Roles_model');
        $this->load->model('Employees_model');
        $this->load->model('Location_model');
        $this->load->model('Overtime_request_model');
        $this->load->model('Overtime_request_model');
        $this->load->model('Cpf_options_model');
        $this->load->model('Cpf_percentage_model');
        $this->load->model('Contribution_fund_model');
        $this->load->model('Designation_model');
        $this->load->library('CpfService');
    }

    // reports
    public function index()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_hr_report_title').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_hr_report_title');
        $data['path_url'] = 'hrsale_reports';
        $data['all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('110', $role_resources_ids) || in_array('111', $role_resources_ids) || in_array('112', $role_resources_ids) || in_array('113', $role_resources_ids) || in_array('114', $role_resources_ids) || in_array('115', $role_resources_ids) || in_array('116', $role_resources_ids) || in_array('117', $role_resources_ids) || in_array('409', $role_resources_ids) || in_array('83', $role_resources_ids) || in_array('84', $role_resources_ids) || in_array('85', $role_resources_ids) || in_array('86', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/layout/hrsale_reports', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    public function salary_report()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }

        // this is code
        $filter_month = $this->input->post('month_year');

        if ($filter_month) {
            $dateTime = DateTime::createFromFormat('m-Y', $filter_month);
            $newDate = $dateTime->format('m-Y');
            $attendance_month = $newDate;
        } else {
            $attendance_month = date('m-Y', strtotime('-1 month'));
        }
        $data['title'] = 'Salary Report | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Salary Report';
        $data['path_url'] = 'reports_payslip';
        $data['date'] = $attendance_month;
        $data['all_companies'] = $this->Xin_model->get_companies();
        $data['deduction_type'] = $this->db->get('xin_deduction_type')->result();
        $data['recurring_allowances'] = $this->PaymentDeduction_Model->getAllRecurringAllowances();
        $data['commission'] = $this->PaymentDeduction_Model->getCommissionTypes();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('111', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/Salary_Report', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    // payslip reports > employees and company
    public function payslip()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_hr_reports_payslip').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_hr_reports_payslip');
        $data['path_url'] = 'reports_payslip';
        $data['all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('111', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/payslip', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    // payslip reports > employees and company
    public function payroll_report_summary()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = 'Payroll Report Summary | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Payroll Report Summary';
        $data['path_url'] = 'reports_summary';
        $data['all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('111', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/summary', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    // projects report
    public function projects()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_hr_reports_projects').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_hr_reports_projects');
        $data['path_url'] = 'reports_project';
        $data['all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('114', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/projects', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    // tasks report
    public function tasks()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_hr_reports_tasks').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_hr_reports_tasks');
        $data['path_url'] = 'reports_task';
        $data['all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('115', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/tasks', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    // roles/privileges report
    public function roles()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_hr_report_user_roles_report').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_hr_report_user_roles_report');
        $data['path_url'] = 'reports_roles';
        $data['all_companies'] = $this->Xin_model->get_companies();
        $data['all_user_roles'] = $this->Roles_model->all_user_roles();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('116', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/roles', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    // employees report
    public function employees()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_hr_report_employees').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_hr_report_employees');
        $data['path_url'] = 'reports_employees';
        $data['all_companies'] = $this->Xin_model->get_companies();
        $data['all_departments'] = $this->Department_model->all_departments();
        $data['all_designations'] = $this->Designation_model->all_designations();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('117', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/employees', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    // get company > departments
    public function get_departments()
    {
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->uri->segment(4);

        $data = [
            'company_id' => $id,
        ];
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/report_get_departments', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));
    }

    // get departmens > designations
    public function designation()
    {
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->uri->segment(4);

        $data = [
            'department_id' => $id,
            'all_designations' => $this->Designation_model->all_designations(),
        ];
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/report_get_designations', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));
    }

    // reports > employee attendance
    public function employee_attendance()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_hr_reports_attendance_employee').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_hr_reports_attendance_employee');
        $data['path_url'] = 'reports_employee_attendance';
        $data['get_all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('112', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/employee_attendance', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    // reports > employee leave
    public function employee_leave()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_leave_status').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_leave_status');
        $data['path_url'] = 'reports_employee_leave';
        $data['get_all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('31', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/employee_leave', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    public function leave_table_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/leave_table', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));

        $user_id = $this->uri->segment(6);
        if ($user_id == '') {
            $employee = $this->Xin_model->get_leave_table_list();
        }

        $data = [];

        foreach ($employee as $key => $r) {
            // get company

            $data[] = [
                $key + 1,
                $r->title,
                $r->description,
                count($this->Xin_model->get_leave_table_data_item($r->id)),

                '<span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_edit').'"><a href="'.base_url().'admin/reports/edit_leave?id='.$r->id.'" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light"  data-field_id="'.$r->id.'" data-field_type="leave_table"><i class="fa fa-pencil-square-o"></i></a></span><span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_delete').'"><button type="button" class="btn btn-danger btn-sm m-b-0-0 waves-effect waves-light delete"  data-record-id="'.$r->id.'" data-token_type="leave_table"><i class="fa fa-trash-o"></i></button></span>',
            ];
        }
        $output = [
            'draw' => $draw,
            // "recordsTotal" => $employee->num_rows(),
            // "recordsFiltered" => $employee->num_rows(),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    public function leave_policy_add()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['leave_types'] = $this->Timesheet_model->get_leave_types();
        $data['title'] = 'Leave Policy | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Leave Policy';
        $data['path_url'] = 'reports_leave_table';
        $data['get_all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('31', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/employee_leave_add', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    public function delete_leave_table()
    {
        $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
        $Return['csrf_hash'] = $this->security->get_csrf_hash();

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $user_id = $this->input->post('id');

        $result = $this->Xin_model->get_leave_table_data_delete($user_id);
        $this->Xin_model->get_leave_table_data_item_delete($user_id);
        if ($result) {
            $Return['result'] = 'Deleted Successfully';
        } else {
            $Return['error'] = $this->lang->line('xin_error_msg');
        }
        $this->output($Return);
        exit;
    }

    public function edit_leave()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $user_id = $this->input->get('id');

        $data['main_data'] = $this->Xin_model->get_leave_table_data($user_id);
        $data['item_data'] = $this->Xin_model->get_leave_table_data_item($user_id);
        $data['leave_types'] = $this->Timesheet_model->get_leave_types();
        $data['title'] = 'Leave Table | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Leave Table';
        $data['path_url'] = 'reports_leave_table';
        $data['get_all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('31', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/employee_leave_edit', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    public function add_leave_table_data()
    {
        $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
        $Return['csrf_hash'] = $this->security->get_csrf_hash();
        $data = [
            'title' => $this->input->post('leave_title'),
            'description' => $this->input->post('leave_description'),
        ];

        $main_id = $this->Xin_model->add_leave_table_data($data);
        if ($main_id) {
            foreach ($this->input->post('leave_type') as $i => $val) {
                $data_item = [
                    'main_id' => $main_id,
                    'leave_type' => $this->input->post('leave_type')[$i],
                    // 'from_date'	=>	$this->input->post('from_date')[$i],
                    // 'to_date'	=>	$this->input->post('to_date')[$i],
                    'entitlement' => $this->input->post('entitlement')[$i],
                    'anual_encrement' => $this->input->post('anual_encrement')[$i],
                    'm_leave_limit' => $this->input->post('m_leave_limit')[$i],
                    'carried_forward' => $this->input->post('carried_forward')[$i],
                    'is_prorated' => $this->input->post('is_prorated')[$i],
                    'is_encashable' => $this->input->post('is_encashable')[$i],
                ];

                $result = $this->Xin_model->add_leave_table_data_item($data_item);
            }
        }
        if ($main_id == true) {
            $Return['result'] = 'Add Successfully';
        } else {
            $Return['error'] = $this->lang->line('xin_error_msg');
        }
        $this->output($Return);
        exit;
    }

    public function update_leave_table_data()
    {
        $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
        $Return['csrf_hash'] = $this->security->get_csrf_hash();
        $data = [
            'title' => $this->input->post('leave_title'),
            'description' => $this->input->post('leave_description'),
        ];

        $main_id = $this->Xin_model->add_leave_table_data_update($data, $this->input->post('id_id'));
        $this->Xin_model->add_leave_table_item_delete($this->input->post('id_id'));
        if ($main_id) {
            foreach ($this->input->post('leave_type') as $i => $val) {
                $data_item = [
                    'main_id' => $this->input->post('id_id'),
                    'leave_type' => $this->input->post('leave_type')[$i],

                    'entitlement' => $this->input->post('entitlement')[$i],
                    'anual_encrement' => $this->input->post('anual_encrement')[$i],
                    'm_leave_limit' => $this->input->post('m_leave_limit')[$i],
                    'carried_forward' => $this->input->post('carried_forward')[$i],
                    'is_prorated' => $this->input->post('is_prorated')[$i],
                    'is_encashable' => $this->input->post('is_encashable')[$i],
                ];

                $result = $this->Xin_model->add_leave_table_data_item($data_item);
            }
        }
        if ($main_id == true) {
            $Return['result'] = 'Add Successfully';
        } else {
            $Return['error'] = $this->lang->line('xin_error_msg');
        }
        $this->output($Return);
        exit;
    }

    public function leave_policy()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = 'Leave Policy | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Leave Policy';
        $data['path_url'] = 'reports_leave_table';
        $data['get_all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('31', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/leave_table', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    public function employee_leave_report()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_leave_status').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Leave Reports';
        $data['path_url'] = 'reports_employee_leave';
        $data['get_all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('31', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/employee_leave_report', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    public function employee_leave_balance_report()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_leave_status').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Employee Leave Balance Report';
        $data['path_url'] = 'reports_employee_leave';
        $data['get_all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('31', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/employee_leave_balance_report', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    public function leave_application_balance_report()
    {
        $draw = intval($this->input->get('draw'));

        $year = $this->input->get('year') ?? date('Y');
        $company_id = $this->input->get('company_id') ?? 0;
        $data_filter = [
            'year' => $year,
            'company_id' => $company_id,
        ];
        $session = $this->session->userdata('username');

        $user_info = $this->Xin_model->read_user_info($session['user_id']);
        $employee_id = $user_info[0]->user_id;

        $leaves = $this->Timesheet_model->all_leave_types();
        $data = [];
        if ($leaves) {
            foreach ($leaves as $le) {
                $applied_leaves = $this->Timesheet_model->getEmployeeAppliedLeaveCountForLeaveApplicationReport_filter($le->leave_type_id, $data_filter);
                $leaves_taken = 0;
                $total_taken = 0;
                if ($applied_leaves) {
                    foreach ($applied_leaves as $key => $l) {
                        $user_info = $this->Xin_model->read_user_info($l->employee_id);
                        $leaves_check = $this->Timesheet_model->getEmployeeLeaveUsingLeaveTypeId($le->leave_type_id, $l->employee_id, $year);
                        $office_shift = $this->Timesheet_model->read_office_shift_information($user_info[0]->office_shift_id);
                        ++$key;
                        $start_date = new DateTime($l->from_date);
                        $end_date = new DateTime($l->to_date);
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
                                // $leaves_taken += count($leave_period);
                                $leaves_taken = count($leave_period);
                                $total_taken += count($leave_period);
                            } else {
                                $leaves_taken = count($leave_period) / 2;
                                $total_taken += count($leave_period) / 2;
                            }
                        }

                        $read_designation = $this->Designation_model->read_designation_information($user_info[0]->designation_id);
                        $read_department = $this->Department_model->read_department_information($user_info[0]->department_id);
                        $data[] = [
                            $key,
                            $user_info[0]->first_name.' '.$user_info[0]->last_name,
                            $read_designation[0]->designation_name,
                            $read_department[0]->department_name,
                            $user_info[0]->date_of_joining,

                            $le->type_name,
                            $l->from_date,
                            $l->to_date,
                            $leaves_taken,
                            $leaves_check[0]->balance_leave_check - $total_taken,
                            $l->reason,
                        ];
                    }
                }
            }
        }
        $output = [
            'draw' => $draw,
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    public function employee_leave_application_report()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_leave_status').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Leave Application Report';
        $data['path_url'] = 'reports_employee_leave_application_report';
        $data['get_all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('31', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/employee_leave_application_report', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    public function generate_employee_leave_report()
    {
        // Load PHPExcel library
        $this->load->library('excel');
        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();
        // Set document properties
        $objPHPExcel->getProperties()->setCreator('Your Name')
            ->setLastModifiedBy('Your Name')
            ->setTitle('Data Export')
            ->setSubject('Data Export')
            ->setDescription('Data export from database.')
            ->setKeywords('data export')
            ->setCategory('Export');

        $user_id = $this->input->get('employee_id');
        $year = $this->input->get('year');
        $user_info = $this->Xin_model->read_user_info($user_id);
        $read_designation = $this->Designation_model->read_designation_information($user_info[0]->designation_id);
        $read_department = $this->Department_model->read_department_information($user_info[0]->department_id);

        $leaves = $this->Timesheet_model->getEmployeeLeave($user_id);

        $office_shift = $this->Timesheet_model->read_office_shift_information($user_info[0]->office_shift_id);
        $current_year = $this->Employees_model->getEmployeeLeaveCountForLeave(22, $year, $user_id);
        $remaining_leave = 0;
        if ($current_year) {
            $applied_leaves = $this->Timesheet_model->getEmployeeAppliedLeaveCount(22, $year, $user_id);

            $leaves_taken = 0;
            if ($applied_leaves) {
                foreach ($applied_leaves as $l) {
                    $start_date = new DateTime($l->from_date);
                    $end_date = new DateTime($l->to_date);
                    $end_date->modify('+1 day');
                    // $diff = $end_date->diff($start_date)->format("%a");
                    // $l->leave_count = $diff;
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

            $type = $this->Timesheet_model->getEmployeeLeaveCount(22, $user_id);
            $previous_year = $this->Employees_model->getEmployeeLeaveCountForLeave(22, $year - 1, $user_id);
            $current_year = $this->Employees_model->getEmployeeLeaveCountForLeave(22, $year, $user_id);
            $setting = $this->Xin_model->read_setting_info(1);
            if ($setting[0]->module_prorated_leave == 'yes' && 22 == 22) {
                $get_join_year = new DateTime($user_info[0]->date_of_joining);
                $join_year = $get_join_year->format('Y');
                if ($join_year < $year) {
                    // Total Leave/Days per year * (1st January until that day for example 19April is 109 days)

                    $januaryFirst = new DateTime('first day of January this year');
                    $januaryFirstFormatted = $januaryFirst->format('Y-m-d');

                    $today = new DateTime();

                    // Calculate the difference between today and the last day of December
                    $interval = $januaryFirst->diff($today);

                    // Get the number of days as an integer
                    $daysRemaining = $interval->days;
                    // $annual_leave_taken = ($remaining_leave/365) * $daysRemaining;
                    $annual_leave_taken = ($current_year->no_of_leaves / 365) * $daysRemaining;
                } else {
                    $join_date = new DateTime($user_info[0]->date_of_joining);
                    $today = new DateTime();
                    // Calculate the difference between join date and today
                    $interval = $join_date->diff($today);

                    // Get the number of days as an integer
                    $daysRemaining = $interval->days;
                    // $annual_leave_taken = ($remaining_leave/365) * $daysRemaining;
                    $annual_leave_taken = ($current_year->no_of_leaves / 365) * $daysRemaining;
                }
                $annual_leave_taken = intval(ceil($annual_leave_taken));
                $remaining_leave = $annual_leave_taken + (isset($previous_year->remain_leave) && $previous_year->remain_leave != null ? $previous_year->remain_leave : 0);
            } else {
                // $remaining_leave = $l->no_of_leaves;
                // $type = $this->Timesheet_model->getEmployeeLeaveCount($l->leave_type_id, $employee_id);

                if ($type) {
                    $type_name = $type->type_name;
                    $total = $type->no_of_leaves;
                    // $leave_remaining_total =  $type->balance_leave - $leaves_taken;
                    $leave_remaining_total = $type->balance_leave_check - $leaves_taken;
                }
                // $remaining_leave = $l->no_of_leaves - $leaves_taken;
                if ($leave_remaining_total > 0) {
                    $remaining_leave = $leave_remaining_total;
                } else {
                    $remaining_leave = 0;
                }
            }

            if ($remaining_leave > $current_year->balance_leave + (isset($previous_year->remain_leave) && $previous_year->remain_leave != null ? $previous_year->remain_leave : 0)) {
                $remaining_leave = $current_year->balance_leave;
            }
        }

        // Add some data
        $sheet = $objPHPExcel->getActiveSheet();
        $sheet->setCellValue('A1', 'EMPLOYEE ANNUAL LEAVE - YEAR '.$year)
            ->setCellValue('A3', 'Employee Name :')
            ->setCellValue('A4', 'Designation :')
            ->setCellValue('A5', 'Department :')
            ->setCellValue('A6', 'Date of Commencement :')
            ->setCellValue('A7', 'Leave Entitlement for Year '.$year.' :')
            ->setCellValue('A8', 'Add: Balance Brought forward from Year '.$year - 1 .' :')
            ->setCellValue('A9', 'Add: Off In Lieu :')
            ->setCellValue('A10', 'Days of Leave for Year '.$year.'  :')
            ->setCellValue('A11', '')
            ->setCellValue('A12', '');
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getColumnDimension('A')->setWidth(40);

        $sheet->setCellValue('B3', $user_info[0]->first_name.' '.$user_info[0]->last_name)
            ->setCellValue('B4', $read_designation[0]->designation_name)
            ->setCellValue('B5', $read_department[0]->department_name)
            ->setCellValue('B6', $user_info[0]->date_of_joining)
            ->setCellValue('B7', strval($remaining_leave))
            ->setCellValue('B8', $previous_year->carried_leave ?? strval(0))
            ->setCellValue('B9', '')
            ->setCellValue('B10', $current_year->balance_leave ?? strval(0));

        foreach (range('B', 'F') as $kry => $record) {
            ++$kry;
            $sheet->getColumnDimension($record)->setWidth(20);
        }

        $sheet->setCellValue('A13', 'Leave Description')
            ->setCellValue('B13', 'Date From')
            ->setCellValue('C13', 'Date To')
            ->setCellValue('D13', 'No of Days')
            ->setCellValue('E13', 'Balance')
            ->setCellValue('F13', 'Remarks');

        $sheet->getStyle('A13')->getFont()->setBold(true);
        $sheet->getStyle('B13')->getFont()->setBold(true);
        $sheet->getStyle('C13')->getFont()->setBold(true);
        $sheet->getStyle('D13')->getFont()->setBold(true);
        $sheet->getStyle('E13')->getFont()->setBold(true);
        $sheet->getStyle('F13')->getFont()->setBold(true);

        $leaves = $this->Timesheet_model->getEmployeeLeave($user_id);
        $key = 14;
        if ($leaves) {
            foreach ($leaves as $le) {
                $applied_leaves = $this->Timesheet_model->getEmployeeAppliedLeaveCountForLeaveReport($le->leave_type_id, $year, $user_id);
                $leaves_taken = 0;
                if ($applied_leaves) {
                    foreach ($applied_leaves as $l) {
                        $start_date = new DateTime($l->from_date);
                        $end_date = new DateTime($l->to_date);
                        $end_date->modify('+1 day');
                        // $diff = $end_date->diff($start_date)->format("%a");
                        // $l->leave_count = $diff;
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

                        $sheet->setCellValue('A'.$key, $le->type_name)
                            ->setCellValue('B'.$key, $l->from_date)
                            ->setCellValue('C'.$key, $l->to_date)
                            ->setCellValue('D'.$key, strval($leaves_taken))
                            ->setCellValue('E'.$key, strval($le->balance_leave_check - $leaves_taken))
                            // ->setCellValue('E' . $key, strval($leaves_taken_month))
                            ->setCellValue('F'.$key, strval($l->reason));

                        ++$key;
                    }
                }
            }
        }

        // Rename worksheet
        $objPHPExcel->getActiveSheet()->setTitle('Data');

        // Set active sheet index to the first sheet
        $objPHPExcel->setActiveSheetIndex(0);

        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$user_info[0]->first_name.' '.$user_info[0]->last_name.$year.'.xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
        // echo 11;
        exit;
    }

    // reports > employee training
    public function employee_training()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_hr_reports_training').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_hr_reports_training');
        $data['path_url'] = 'reports_employee_training';
        $data['get_all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('113', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/reports/employee_training', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    // Validate and add info in database
    public function payslip_report()
    {
        if ($this->input->post('type') == 'payslip_report') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            /* Server side PHP input validation */
            if ($this->input->post('company_id') === '') {
                $Return['error'] = $this->lang->line('error_company_field');
            } elseif ($this->input->post('employee_id') === '') {
                $Return['error'] = $this->lang->line('xin_error_employee_id');
            } elseif ($this->input->post('month_year') === '') {
                $Return['error'] = $this->lang->line('xin_hr_report_error_month_field');
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }
            $Return['result'] = $this->lang->line('xin_hr_request_submitted');
            $this->output($Return);
        }
    }

    public function role_employees_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/roles', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));

        $roleId = $this->uri->segment(4);
        $employee = $this->Reports_model->get_roles_employees($roleId);

        $data = [];

        foreach ($employee->result() as $r) {
            // get company
            $company = $this->Xin_model->read_company_info($r->company_id);
            if (!is_null($company)) {
                $comp_name = $company[0]->name;
            } else {
                $comp_name = '--';
            }

            // user full name
            $full_name = $r->first_name.' '.$r->last_name;
            // get status
            if ($r->is_active == 0) {
                $status = $this->lang->line('xin_employees_inactive');
            } elseif ($r->is_active == 1) {
                $status = $this->lang->line('xin_employees_active');
            }
            // user role
            $role = $this->Xin_model->read_user_role_info($r->user_role_id);
            if (!is_null($role)) {
                $role_name = $role[0]->role_name;
            } else {
                $role_name = '--';
            }
            // get designation
            $designation = $this->Designation_model->read_designation_information($r->designation_id);
            if (!is_null($designation)) {
                $designation_name = $designation[0]->designation_name;
            } else {
                $designation_name = '--';
            }
            // department
            $department = $this->Department_model->read_department_information($r->department_id);
            if (!is_null($department)) {
                $department_name = $department[0]->department_name;
            } else {
                $department_name = '--';
            }
            $department_designation = $designation_name.' ('.$department_name.')';

            $data[] = [
                $r->employee_id,
                $full_name,
                $comp_name,
                $r->email,
                $role_name,
                $department_designation,
                $status,
            ];
        }
        $output = [
            'draw' => $draw,
            'recordsTotal' => $employee->num_rows(),
            'recordsFiltered' => $employee->num_rows(),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    public function report_employees_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/employees', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));
        $role_resources_ids = $this->Xin_model->user_role_resource();
        $system = $this->Xin_model->read_setting_info(1);
        $user_info = $this->Xin_model->read_user_info($session['user_id']);
        $data_filter = [
            'company_id' => $this->input->get('company_id'),
            'department_id' => $this->input->get('department_id'),
            'designation_id' => $this->input->get('designation_id'),
        ];
        $employee = $this->Employees_model->get_employees_report($data_filter);

        $data = [];

        foreach ($employee->result() as $key => $r) {
            // get company
            $company = $this->Xin_model->read_company_info($r->company_id);
            if (!is_null($company)) {
                $comp_name = $company[0]->name;
            } else {
                $comp_name = '--';
            }

            // user full name
            $full_name = $r->first_name.' '.$r->last_name;
            // user role
            $role = $this->Xin_model->read_user_role_info($r->user_role_id);
            if (!is_null($role)) {
                $role_name = $role[0]->role_name;
            } else {
                $role_name = '--';
            }
            // get report to
            $reports_to = $this->Xin_model->read_user_info($r->reports_to);
            // user full name
            if (!is_null($reports_to)) {
                $report_employee_name = $reports_to[0]->first_name.' '.$reports_to[0]->last_name;
            } else {
                $report_employee_name = '--';
            }
            // get designation
            $designation = $this->Designation_model->read_designation_information($r->designation_id);
            if (!is_null($designation)) {
                $designation_name = $designation[0]->designation_name;
            } else {
                $designation_name = '--';
            }
            // department
            $department = $this->Department_model->read_department_information($r->department_id);
            if (!is_null($department)) {
                $department_name = $department[0]->department_name;
            } else {
                $department_name = '--';
            }
            // location
            $location = $this->Location_model->read_location_information($r->location_id);
            if (!is_null($location)) {
                $location_name = $location[0]->location_name;
            } else {
                $location_name = '--';
            }

            $country_data = $this->Xin_model->read_country_info($r->nationality_id);
            $country_name = '';
            if ($country_data) {
                $country_name = $country_data[0]->country_name;
            }
            $resign_data = $this->Xin_model->employee_resignations($r->user_id);

            $race_data = $this->Xin_model->employee_rae_data($r->race_status);
            $race_name = '';

            if ($race_data) {
                $race_name = $race_data[0]->race_type;
            }
            $get_document = $this->Xin_model->employee_get_document($r->user_id);

            // get status
            if ($r->is_active == 0) {
                $status = '<span class="badge bg-red">'.$this->lang->line('xin_employees_inactive').'</span>';
            } elseif ($r->is_active == 1) {
                $status = '<span class="badge bg-green">'.$this->lang->line('xin_employees_active').'</span>';
            }

            if ($r->user_id != '1') {
                if (in_array('203', $role_resources_ids)) {
                    $del_opt = '<span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_delete').'"><button type="button" class="btn icon-btn btn-xs btn-danger delete" data-toggle="modal" data-target=".delete-modal" data-record-id="'.$r->user_id.'"><span class="fa fa-trash"></span></button></span>';
                } else {
                    $del_opt = '';
                }
            } else {
                $del_opt = '';
            }
            if (in_array('202', $role_resources_ids)) {
                $view_opt = ' <span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_view_details').'"><a href="'.site_url().'admin/employees/detail/'.$r->user_id.'"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"><span class="fa fa-arrow-circle-right"></span></button></a></span>';
            } else {
                $view_opt = '';
            }
            $function = $view_opt.$del_opt.'';
            if ($r->wages_type == 1) {
                $bsalary = $this->Xin_model->currency_sign($r->basic_salary);
            } else {
                $bsalary = $this->Xin_model->currency_sign($r->daily_wages);
            }

            if ($r->profile_picture != '' && $r->profile_picture != 'no file') {
                $ol = '<a href="javascript:void(0);"><span class="avatar box-32"><img src="'.base_url().'uploads/profile/'.$r->profile_picture.'" class="user-image-hr" alt=""></span></a>';
            } else {
                if ($r->gender == 'Male') {
                    $de_file = base_url().'uploads/profile/default_male.jpg';
                } else {
                    $de_file = base_url().'uploads/profile/default_female.jpg';
                }
                $ol = '<a href="javascript:void(0);"><span class="avatar box-32"><img src="'.$de_file.'" class="user-image-hr" alt=""></span></a>';
            }
            // shift info
            $office_shift = $this->Timesheet_model->read_office_shift_information($r->office_shift_id);
            if (!is_null($office_shift)) {
                $shift = $office_shift[0]->shift_name;
            } else {
                $shift = '--';
            }
            $employee_name = $ol.$full_name.'<br><small class="text-muted hrsale-text-info-margin"><i>'.$this->lang->line('xin_employees_id').': '.$r->employee_id.'<i></i></i></small><br><small class="text-muted hrsale-text-info-margin"><i>'.$this->lang->line('xin_e_details_shift').': '.$shift.'<i></i></i></small>';
            if (in_array('421', $role_resources_ids)) {
                $employee_name .= '<br><small class="text-muted hrsale-text-info-margin"><i><a target="_blank" href="'.site_url('admin/employees/download_profile/').$r->user_id.'">'.$this->lang->line('xin_download_profile_title').' <i class="fa fa-arrow-circle-right"></i></a><i></i></i></small>';
            }
            // location
            $location = $this->Location_model->read_location_information($r->location_id);
            if (!is_null($location)) {
                $location_name = $location[0]->location_name;
            } else {
                $location_name = '--';
            }
            $sub_department = $this->Designation_model->read_sub_department_information($r->sub_department_id);

            if (!is_null($sub_department)) {
                $sub_department = $sub_department[0]->department_name;
            } else {
                $sub_department = '--';
            }
            $status = '';
            if ($r->is_active == 0) {
                $status = '<span class="badge bg-red">'.$this->lang->line('xin_employees_inactive').'</span>';
            } elseif ($r->is_active == 1) {
                $status = '<span class="badge bg-green">'.$this->lang->line('xin_employees_active').'</span>';
            }
            // shift info
            $office_shift = $this->Timesheet_model->read_office_shift_information($r->office_shift_id);
            if (!is_null($office_shift)) {
                $shift = $office_shift[0]->shift_name;
            } else {
                $shift = '--';
            }
            // get report to
            $reports_to = $this->Xin_model->read_user_info($r->reports_to);
            // user full name
            if (!is_null($reports_to)) {
                $manager_name = $reports_to[0]->first_name.' '.$reports_to[0]->last_name;
            } else {
                $manager_name = '--';
            }
            // get immigration details
            $immigration = $this->Employees_model->get_employee_immigration($r->user_id);
            if (count($immigration) > 0) {
                $immigration_id = $immigration[0]->immigration_id;
                $issue_date = $immigration[0]->issue_date;
            } else {
                $immigration_id = '--';
                $issue_date = '--';
            }
            // geting race info
            $race = $this->Xin_model->get_race_type_by_id($r->race_status);
            if (count($race) > 0) {
                $race_name = $race[0]->race_type;
            } else {
                $race_name = '--';
            }
            // geting religion info
            $religion = $this->Xin_model->read_ethnicity_type($r->ethnicity_type);
            if (!is_null($religion)) {
                $religion_name = $religion[0]->type;
            } else {
                $religion_name = '--';
            }
            // county name
            $country = $this->Xin_model->read_country_info($r->nationality_id);
            if (!is_null($country)) {
                $country_name = $country[0]->country_name;
            } else {
                $country_name = '--';
            }
            // citizenship name
            $citizenship_id = $this->Xin_model->read_country_info($r->citizenship_id);
            if (!is_null($citizenship_id)) {
                $citizenship_name = $citizenship_id[0]->country_name;
            } else {
                $citizenship_name = '--';
            }
            // immigration info
            $immigration_document = $this->Employees_model->get_employee_documents($r->user_id);
            if (count($immigration_document) > 0) {
                $document_type = $immigration_document[0]->document_type;
                $document_number = $immigration_document[0]->document_number;
                $issue_date = $immigration_document[0]->issue_date;
                $expiry_date = $immigration_document[0]->expiry_date;
                $eligible_review_date = $immigration_document[0]->eligible_review_date;
                $country_id = $immigration_document[0]->country_id;
                $citizenship_id = $this->Xin_model->read_country_info($country_id);
                if (!is_null($citizenship_id)) {
                    $citizenship_name_immi = $citizenship_id[0]->country_name;
                } else {
                    $citizenship_name_immi = '--';
                }
            } else {
                $document_type = '--';
                $document_number = '--';
                $issue_date = '--';
                $expiry_date = '--';
                $eligible_review_date = '--';
                $citizenship_name_immi = '--';
            }
            // document info
            $document = $this->Employees_model->get_employee_documents_by_id($r->user_id);
            if (count($document) > 0) {
                $document_type_document = $document[0]->document_type;
                $document_title = $document[0]->title;
                $document_expiry_date = $document[0]->date_of_expiry;
                $document_description = $document[0]->description;
            } else {
                $document_title = '--';
                $document_type_document = '--';

                $document_expiry_date = '--';
                $document_description = '--';
            }
            // education info
            $education = $this->Employees_model->get_qualification_info($r->user_id);

            if (count($education) > 0) {
                $education_level = $education[0]->education_level_name;
                $skill_name = $education[0]->skill_name;
                $institute_name = $education[0]->name;
                $from_year = $education[0]->from_year;
                $to_year = $education[0]->to_year;
                $education_description = $education[0]->description;
            } else {
                $education_level = '--';
                $skill_name = '--';
                $institute_name = '--';
                $year_of_passing = '--';
                $from_year = '--';
                $to_year = '--';
                $education_description = '--';
            }
            // get company Experience
            $company_exp = $this->Xin_model->read_company_experience_info($r->user_id);
            // print_r($company_exp);

            if (!empty($company_exp) && isset($company_exp[0])) {
                $company_comp_name = $company_exp[0]->company_name;
                $company_from_date = $company_exp[0]->from_date;
                $company_to_date = $company_exp[0]->to_date;
                $company_post = $company_exp[0]->post;
                $company_description = $company_exp[0]->description;
            } else {
                $company_comp_name = '--';
                $company_from_date = '--';
                $company_to_date = '--';
                $company_post = '--';
                $company_description = '--';
            }
            // geting employee bank account info
            $account = $this->Employees_model->get_employee_bank_account_info($r->user_id);
            if (count($account) > 0) {
                $account_number = $account[0]->account_number;
                $bank_name = $account[0]->bank_name;
                $branch_name = $account[0]->bank_branch;
                $account_title = $account[0]->account_title;
                $bankcode = $account[0]->bank_code;
            } else {
                $account_number = '--';
                $bank_name = '--';
                $branch_name = '--';
                $account_title = '--';
                $bankcode = '--';
            }
            // get contract details of employee
            $contract = $this->Employees_model->get_employee_contract_details($r->user_id);
            if (count($contract) > 0) {
                $contract_name = $contract[0]->contract_type_name;
                $contract_title = $contract[0]->title;
                $contract_start_date = $contract[0]->from_date;
                $contract_end_date = $contract[0]->to_date;
                $contract_description = $contract[0]->description;
                $contract_designation_id = $contract[0]->designation_id;
                $contract_designation = $this->Designation_model->read_designation_information($contract_designation_id);
                if (!is_null($contract_designation)) {
                    $designation_name_contract = $contract_designation[0]->designation_name;
                } else {
                    $designation_name_contract = '--';
                }
            } else {
                $contract_name = '--';
                $contract_start_date = '--';
                $contract_end_date = '--';
                $contract_description = '--';
                $contract_title = '--';
                $designation_name_contract = '--';
            }

            // getting adhoc allowance information
            $allowance_adhoc = $this->Employees_model->get_employee_adhoc_allowance_info($r->user_id);
            if (count($allowance_adhoc) > 0) {
                $adhoc_allowance_type = $allowance_adhoc[0]->allowance_title;
                $adhoc_allowance_amount = $allowance_adhoc[0]->allowance_amount;
                $adhoc_allowance_salary_month = $allowance_adhoc[0]->salary_month;
                $adhoc_cpf_status = ($allowance_adhoc[0]->cpf_applicable == 1) ? 'Yes' : 'No';
            } else {
                $adhoc_allowance_type = '--';
                $adhoc_allowance_amount = '--';
                $adhoc_cpf_status = '--';
                $adhoc_allowance_salary_month = '--';
            }
            // getting commission information
            $commission_info = $this->Employees_model->get_employee_commission_info($r->user_id);
            if (count($commission_info) > 0) {
                $commission_type = $commission_info[0]->payment_deduction_name;
                $commission_amount = $commission_info[0]->commission_amount;
                $date_of_commission = $commission_info[0]->commission_date;
                $commission_remark = $commission_info[0]->remark;
            } else {
                $commission_type = '--';
                $commission_amount = '--';
                $commission_cpf_status = '--';
                $date_of_commission = '--';
                $commission_remark = '--';
            }
            // loan information
            $loan_info = $this->Employees_model->get_employee_loan_info($r->user_id);
            if (count($loan_info) > 0) {
                $loan_type = $loan_info[0]->loan_options;
                $loan_deduction_title = $loan_info[0]->loan_deduction_title;
                $loan_amount = $loan_info[0]->loan_deduction_amount;
                $loan_status = $loan_info[0]->reason;
                $loan_start_date = $loan_info[0]->start_date;
                $loan_end_date = $loan_info[0]->end_date;
            } else {
                $loan_type = '--';
                $loan_amount = '--';
                $loan_status = '--';
                $loan_deduction_title = '--';
                $loan_deduction_amount = '--';
                $loan_start_date = '--';
                $loan_end_date = '--';
            }
            // satatury deduciton cpf

            $satatury_deduction = $this->Employees_model->get_employee_statutory_deduction_info($r->user_id);
            if (count($satatury_deduction) > 0) {
                $satatur_name = '';
                switch ($satatury_deduction[0]->statutory_options) {
                    case '1':
                        $satatur_name = 'Social Security System';
                        break;
                    case '2':
                        $satatur_name = 'Health Insurance Corporation';
                        break;
                    case '3':
                        $satatur_name = 'Home Development Mutual Fund';
                        break;
                    case '4':
                        $satatur_name = 'Withholding Tax on Wages';
                        break;
                    case '0':
                        $satatur_name = 'Other Statutory Deduction';
                        break;
                    default:
                        $satatur_name = '--';
                }
                $deduction_title_sataruy = $satatury_deduction[0]->deduction_title;
                $deduction_amount_sataruy = $satatury_deduction[0]->deduction_amount;
            } else {
                $satatur_name = '--';

                $deduction_title_sataruy = '--';
                $deduction_amount_sataruy = '--';
            }
            // deduction information
            $deduction_data = $this->Employees_model->get_employee_deduction_info($r->user_id);
            if (count($deduction_data) > 0) {
                $deduction_type = $deduction_data[0]->deduction_type;
                $deduction_amount = $deduction_data[0]->amount;
                $deduction_type_id = ($deduction_data[0]->type_id == 1) ? 'Recurring' : 'Ad Hoc';
                $deduction_from_date = $deduction_data[0]->from_date;
                $deduction_to_date = $deduction_data[0]->to_date;
            } else {
                $deduction_type = '--';
                $deduction_type_id = '--';
                $deduction_amount = '--';
                $deduction_from_date = '--';
                $deduction_to_date = '--';
            }
            // other payment information
            $other_payment_info = $this->Employees_model->get_employee_other_payment_info($r->user_id);
            if (count($other_payment_info) > 0) {
                $other_payment_type = $other_payment_info[0]->payments_title;
                $other_payment_amount = $other_payment_info[0]->payments_amount;
                $ad_hoc_allowance = $other_payment_info[0]->ad_hoc_allowance;
                $other_payment_end_date = $other_payment_info[0]->end_date;
                $other_payment_state_date = $other_payment_info[0]->date;
                $other_payment_cpf_applicable = ($other_payment_info[0]->cpf_applicable == 1) ? 'Yes' : 'No';
            } else {
                $other_payment_type = '--';
                $other_payment_amount = '--';
                $ad_hoc_allowance = '--';
                $other_payment_end_date = '--';
                $other_payment_state_date = '--';
                $other_payment_cpf_applicable = '--';
            }
            // overtime info
            $overtime_info = $this->Employees_model->get_employee_overtime_info($r->user_id);
            if (count($overtime_info) > 0) {
                $overtime_type = ($overtime_info[0]->overtime_type == 2) ? 'Non Working Day' : ($overtime_info[0]->overtime_type == 1 ? 'Working Day' : 'Public Holiday');
                $overtime_rate = $overtime_info[0]->overtime_rate;
                $overtime_rate_type = ($overtime_info[0]->overtime_rate_type == 2) ? 'Amount' : 'Percentage (x times basic pay)';
                $overtime_pay_rate = $overtime_info[0]->overtime_pay_rate;
            } else {
                $overtime_type = '--';
                $overtime_rate = '--';
                $overtime_rate_type = '--';
                $overtime_pay_rate = '--';
            }
            // contribution info
            $contribution_name1 = '';
            $contribution_name2 = '--';
            $employee_shg_contribution = $this->Contribution_fund_model->getEmployeeSelfHelpContributions($r->user_id);
            if ($employee_shg_contribution) {
                // to be implemented
                $contribution_name1 = get_contribution_name_by_id($employee_shg_contribution->contribution_id);
            } else {
                $contribution_name1 = '--';
            }
            // employee additional shg contributions
            $employee_ashg_contribution = $this->Contribution_fund_model->getEmployeeAdditionalSelfHelpContributions($r->user_id);
            if ($employee_ashg_contribution) {
                $contribution_name2 = get_contribution_name_by_id($employee_ashg_contribution->contribution_id);
            // to be implemented
            } else {
                // $contribution_name2 = '--';
            }
            // share option
            $employee_share_option = $this->Employees_model->get_employee_share_option($r->user_id);
            if (count($employee_share_option) > 0) {
                $share_option = ($employee_share_option[0]->so_plan == 1) ? 'ESOP' : 'ESOW';
                $scheme_shortname = $employee_share_option[0]->scheme_shortname;
                $date_of_grant = $employee_share_option[0]->date_of_grant;
                $date_of_excercise = $employee_share_option[0]->date_of_excercise;
                $excercise_price = $employee_share_option[0]->excercise_price;
                $price_date_of_grant = $employee_share_option[0]->price_date_of_grant;
                $price_date_of_excercise = $employee_share_option[0]->price_date_of_excercise;
                $no_of_shares = $employee_share_option[0]->no_of_shares;

                // get company
                $share_company_name = $this->Xin_model->read_company_info($employee_share_option[0]->company_id);
                if (!is_null($share_company_name)) {
                    $share_comp_name = $share_company_name[0]->name;
                } else {
                    $share_comp_name = '--';
                }
            } else {
                $share_option = '--';
                $scheme_shortname = '--';
                $date_of_grant = '--';
                $date_of_excercise = '--';
                $excercise_price = '--';
                $price_date_of_grant = '--';
                $price_date_of_excercise = '--';
                $no_of_shares = '--';
                $share_option_status = '--';
                $share_comp_name = '--';
            }
            // get leave policy by employee
            $leave_policy = $this->Employees_model->get_employee_leave_policy($r->leave_assing);
            if (count($leave_policy) > 0) {
                $leave_policy_name = $leave_policy[0]->title;
            } else {
                $leave_policy_name = '--';
            }
            $get_deduction_types = [];
            $deduction_types_data = $this->Employees_model->get_deduction_info();
            if ($deduction_types_data) {
                foreach ($deduction_types_data as $dedu) {
                    $get_deduction_types[] = isset($dedu->deduction_type) ? get_deduction($r->user_id, date('m-Y'), $dedu->deduction_type) : '--';
                }
            }
            $commission_types = [];
            $commission_types_data = $this->PaymentDeduction_Model->getCommissionTypes();
            foreach ($commission_types_data as $all) {
                $commission_types[] = isset($all->commission_name) ? get_employee_monthly_commission($r->user_id, date('m-Y'), $all->commission_name) : '--';
            }

            $recurring_allowances = $this->PaymentDeduction_Model->getAllRecurringAllowances();
            $allowance_cells = [];
            foreach ($recurring_allowances as $all) {
                $allowance_cells[] = isset($all->allowance_name) ? get_allowance_amount($r->user_id, date('m-Y'), $all->allowance_name) : '--';
            }
            // Overtime details working day
            $working_day = get_employee_overtime_type($r->user_id, 1, 1);
            $working_day_rate = get_employee_overtime_rate_type($r->user_id, 1, 1);
            $working_day_pay_rate = get_employee_overtime_pay_rate_type($r->user_id, 1, 1);
            $working_day_pay_amount = get_employee_overtime_pay_amount_type($r->user_id, 1, 1);
            // Overtime details non-working day
            $non_working_day = get_employee_overtime_type($r->user_id, 2, 2);
            $non_working_day_rate = get_employee_overtime_rate_type($r->user_id, 2, 2);
            $non_working_day_pay_rate = get_employee_overtime_pay_rate_type($r->user_id, 2, 2);
            $non_working_day_pay_amount = get_employee_overtime_pay_amount_type($r->user_id, 2, 2);
            // Overtime details holiday-working day
            $holiday_working_day = get_employee_overtime_type($r->user_id, 3, 3);
            $holiday_working_day_rate = get_employee_overtime_rate_type($r->user_id, 3, 3);
            $holiday_working_day_pay_rate = get_employee_overtime_pay_rate_type($r->user_id, 3, 3);
            $holiday_working_day_pay_amount = get_employee_overtime_pay_amount_type($r->user_id, 3, 3);
            $contact_info = '<i class="fa fa-user" data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('dashboard_username').'"></i> '.$r->username.'<br><i class="fa fa-envelope" data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('dashboard_email').'"></i> '.$r->email.'<br><i class="fa fa-phone" data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_contact_number').'"></i> '.$r->contact_no;
            $role_status = $role_name.'<br>'.$status;
            $data[] = array_merge(
                [
                    $r->first_name ?? '--',
                    $r->last_name ?? '--',
                    ($r->confirmation_date == '01-01-1970') ? '--' : $r->confirmation_date,
                    $r->employee_id ?? '--',
                    $r->username ?? '--',
                    substr($r->password, 0, 10).'...',
                    $r->email ?? '--',
                    $comp_name ?? '--',
                    $location_name ?? '--',
                    $department_name ?? '--',
                    $sub_department ?? '--',
                    $designation_name ?? '--',
                    $r->date_of_joining ?? '--',
                    ($r->date_of_leaving == '01-01-1970') ? '--' : ($r->date_of_leaving ?? '--'),
                    $role_name ?? '--',
                    $r->gender ?? '--',
                    $r->marital_status ?? '--',
                    $r->contact_no ?? '--',
                    $status ?? '--',
                    $shift ?? '--',
                    $r->date_of_birth ?? '--',
                    ($r->employee_type == 1) ? 'Full Time' : (($r->employee_type == 2) ? 'Part Time' : 'Adhoc'),
                    $leave_policy_name ?? '--',
                    $report_employee_name ?? '--',
                    ($r->id_type == 1) ? 'NRIC' : 'FIN',
                    $r->id_no ?? '--',
                    $r->passport_number ?? '--',
                    '--',
                    $r->state ?? '--',
                    $r->city ?? '--',
                    $r->zipcode ?? '--',
                    $religion_name ?? '--',
                    $r->residential_address_type ?? '--',
                    substr($r->address, 0, 10),
                    $r->vaccination ?? '--',
                    $r->blood_group ?? '--',
                    $country_name ?? '--',
                    $citizenship_name ?? '--',
                    ($immigration_id == '1') ? 'Singapore Citizen' : ($immigration_id == '2' ? 'Singapore PR' : 'Foreign Employee'),
                    $issue_date ?? '--',
                    ($r->attendance_status) ? 'Present' : ' Absent',
                    $race_name ?? '--',
                    $document_type ?? '--',
                    $document_number ?? '--',
                    $issue_date ?? '--',
                    $expiry_date ?? '--',
                    $eligible_review_date ?? '--',
                    $citizenship_name_immi ?? '--',
                    $document_type_document ?? '--',
                    $document_expiry_date ?? '--',
                    $document_title ?? '--',
                    $document_description ?? '--',
                    $institute_name ?? '--',
                    $education_level ?? '--',
                    $from_year ?? '--',
                    $to_year ?? '--',
                    $skill_name ?? '--',
                    $education_description ?? '--',
                    $company_comp_name ?? '--',
                    $company_post ?? '--',
                    $company_from_date ?? '--',
                    $company_to_date ?? '--',
                    $company_description ?? '--',
                    $bank_name ?? '--',
                    $account_number ?? '--',
                    $account_title ?? '--',
                    $bankcode ?? '--',
                    $branch_name ?? '--',
                    $contract_name ?? '--',
                    $contract_title ?? '--',
                    $contract_start_date ?? '--',
                    $contract_end_date ?? '--',
                    $designation_name_contract ?? '--',
                    $contract_description ?? '--',
                    ($r->wages_type == 1) ? 'Monthly Payslip' : ($r->wages_type == 2 ? 'Hourly Payslip' : 'Daily'),
                    $r->basic_salary,
                    $r->currency,

                    $adhoc_allowance_type ?? '--',
                    $adhoc_allowance_amount ?? '--',
                    $adhoc_allowance_salary_month ?? '--',
                    $adhoc_cpf_status ?? '--',
                    $commission_type ?? '--',
                    $commission_amount ?? '--',
                    $date_of_commission ?? '--',
                    $commission_remark ?? '--',
                    $loan_type ?? '--',
                    $loan_deduction_title ?? '--',
                    $loan_amount ?? '--',
                    $loan_start_date ?? '--',
                    $loan_end_date ?? '--',
                    $loan_status ?? '--',
                    $satatur_name ?? '--',
                    $deduction_title_sataruy ?? '--',
                    $deduction_amount_sataruy ?? '--',
                    $deduction_type ?? '--',
                    $deduction_type_id ?? '--',
                    $deduction_amount ?? '--',
                    $deduction_from_date ?? '--',
                    $deduction_to_date ?? '--',
                    $other_payment_type ?? '--',
                    $other_payment_amount ?? '--',
                    $other_payment_state_date ?? '--',
                    $ad_hoc_allowance ?? '--',
                    $other_payment_cpf_applicable ?? '--',
                    $other_payment_end_date ?? '--',

                    $contribution_name1 ?? '--',
                    $contribution_name2 ?? '--',
                    $share_comp_name ?? '--',
                    $scheme_shortname ?? '--',
                    $share_option ?? '--',
                    $date_of_excercise ?? '--',
                    $date_of_grant ?? '--',
                    $excercise_price ?? '--',
                    $price_date_of_grant ?? '--',
                    $price_date_of_excercise ?? '--',
                    $no_of_shares,

                    ($r->festive_type == 0) ? '' : ($r->festive_type == 1 ? 'Daily' : ($r->festive_type == 2 ? 'Hourly' : '')),
                    ($r->festive_amount == 0) ? '' : $r->festive_amount,
                    $r->productivity_limit ?? '--',
                    $r->productivity_rate,
                ],
                $allowance_cells,
                $commission_types,
                $get_deduction_types,
                [
                    $working_day ?? '--',
                    $working_day_rate ?? '--',
                    $working_day_pay_rate ?? '--',
                    $working_day_pay_amount ?? '--',
                    $non_working_day ?? '--',
                    $non_working_day_rate ?? '--',
                    $non_working_day_pay_rate ?? '--',
                    $non_working_day_pay_amount ?? '--',
                    $holiday_working_day ?? '--',
                    $holiday_working_day_rate ?? '--',
                    $holiday_working_day_pay_rate ?? '--',
                    $holiday_working_day_pay_amount ?? '--',
                ],
            );
        }

        $output = [
            'draw' => $draw,
            'recordsTotal' => $employee->num_rows(),
            'recordsFiltered' => $employee->num_rows(),
            'data' => $data,
        ];
        echo json_encode([
            'data' => $data,
        ]);
        exit;
    }

    public function task_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/tasks', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));

        $taskId = $this->uri->segment(4);
        $taskStatus = $this->uri->segment(5);
        $user_info = $this->Xin_model->read_user_info($session['user_id']);
        if ($user_info[0]->user_role_id == 1) {
            $tasks = $this->Reports_model->get_task_list($taskId, $taskStatus);
        } else {
            $tasks = $this->Timesheet_model->get_employee_tasks($session['user_id']);
        }
        $data = [];

        foreach ($tasks->result() as $r) {
            // get start date
            $start_date = $this->Xin_model->set_date_format($r->start_date);
            // get end date
            $end_date = $this->Xin_model->set_date_format($r->end_date);

            // status
            if ($r->task_status == 0) {
                $status = $this->lang->line('xin_not_started');
            } elseif ($r->task_status == 1) {
                $status = $this->lang->line('xin_in_progress');
            } elseif ($r->task_status == 2) {
                $status = $this->lang->line('xin_completed');
            } else {
                $status = $this->lang->line('xin_deffered');
            }

            // assigned user
            if ($r->assigned_to == '') {
                $ol = $this->lang->line('xin_not_assigned');
            } else {
                $ol = '<ol class="nl">';
                foreach (explode(',', $r->assigned_to) as $desig_id) {
                    $assigned_to = $this->Xin_model->read_user_info($desig_id);
                    if (!is_null($assigned_to)) {
                        $assigned_name = $assigned_to[0]->first_name.' '.$assigned_to[0]->last_name;
                        $ol .= '<li>'.$assigned_name.'</li>';
                    }
                }
                $ol .= '</ol>';
            }
            // task category
            $task_cat = $this->Project_model->read_task_category_information($r->task_name);
            if (!is_null($task_cat)) {
                $task_catname = $task_cat[0]->category_name;
            } else {
                $task_catname = '--';
            }
            $data[] = [
                $task_catname,
                $start_date,
                $end_date,
                $ol,
                $status,
            ];
        }

        $output = [
            'draw' => $draw,
            'recordsTotal' => $tasks->num_rows(),
            'recordsFiltered' => $tasks->num_rows(),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    public function employee_leave_balance_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/employee_leave_balance_report', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $date_of_year = $this->input->get('date_of_year');
        $company_id = $this->input->get('company_id');
        $employee_id = $this->input->get('employee_id');
        $leave_id = $this->input->get('leave_id');
        $data_of_filter = [
            'date_of_year' => $date_of_year,
            'company_id' => $company_id,
            'employee_id' => $employee_id,
            'leave_id' => $leave_id,
        ];
        $repoert = $this->Reports_model->get_employee_leave_balance_report($data_of_filter);
        $data = [];

        foreach ($repoert->result() as $ke => $r) {
            // Replace with actual leave days calculation if needed
            $days = get_leave_days($r->user_id, $date_of_year, $r->leave_type_id, $r->office_shift_id);

            $user_info = $this->Xin_model->read_user_info($r->employee_id);
            if (empty($user_info)) {
                continue; // sirf is employee ko skip karega
            }

            $date_of_joining = '--';
            if (!is_null($user_info)) {
                $date_of_joining = $user_info[0]->date_of_joining ?? '--';
            }

            // user full name
            $full_name = $user_info[0]->first_name.' '.$user_info[0]->last_name;
            // get designation
            $designation = $this->Designation_model->read_designation_information($user_info[0]->designation_id);
            if (!is_null($designation)) {
                $designation_name = $designation[0]->designation_name;
            } else {
                $designation_name = '--';
            }
            // department
            $department = $this->Department_model->read_department_information($user_info[0]->department_id);
            if (!is_null($department)) {
                $department_name = $department[0]->department_name;
            } else {
                $department_name = '--';
            }
            $leave_balance_current_year = $this->Reports_model->get_employee_leave_balance_report_back_date($r->leave_type_id, $date_of_year, $r->employee_id);
            if (!is_null($leave_balance_current_year)) {
                $carried_balance_current = $leave_balance_current_year->carried_leave;
                $no_of_leaves_current_year_current = $leave_balance_current_year->no_of_leaves;
            } else {
                $carried_balance_current = 0;
                $no_of_leaves_current_year_current = 0;
            }
            $leave_balance_back_year = $this->Reports_model->get_employee_leave_balance_report_back_date($r->leave_type_id, $date_of_year - 1, $r->employee_id);
            if (!is_null($leave_balance_back_year)) {
                $carried_balance = $leave_balance_back_year->carried_leave;
                $no_of_leaves_back_year = $leave_balance_back_year->no_of_leaves;
            } else {
                $carried_balance = 0;
                $no_of_leaves_back_year = 0;
            }
            $balance = max(0, (float) $carried_balance + (float) $no_of_leaves_current_year_current - (float) $days);
            $data[] = [
                $ke + 1,
                $full_name,
                $designation_name,
                $department_name,
                $date_of_joining,
                $no_of_leaves_current_year_current,
                $carried_balance,
                $balance,
                $r->type_name,
                $days,
            ];
        }

        $output = [
            'draw' => $draw,
            'recordsTotal' => $repoert->num_rows(),
            'recordsFiltered' => $repoert->num_rows(),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    public function project_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/projects', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));

        $projId = $this->uri->segment(4);
        $projStatus = $this->uri->segment(5);
        $role_resources_ids = $this->Xin_model->user_role_resource();
        $user_info = $this->Xin_model->read_user_info($session['user_id']);
        if ($user_info[0]->user_role_id == 1) {
            $project = $this->Reports_model->get_project_list($projId, $projStatus);
        } else {
            $project = $this->Project_model->get_employee_projects($session['user_id']);
        }
        $data = [];

        foreach ($project->result() as $r) {
            // get start date
            $start_date = $this->Xin_model->set_date_format($r->start_date);
            // get end date
            $end_date = $this->Xin_model->set_date_format($r->end_date);

            $pbar = '<p class="m-b-0-5">'.$this->lang->line('xin_completed').' '.$r->project_progress.'%</p>';

            // status
            if ($r->status == 0) {
                $status = $this->lang->line('xin_not_started');
            } elseif ($r->status == 1) {
                $status = $this->lang->line('xin_in_progress');
            } elseif ($r->status == 2) {
                $status = $this->lang->line('xin_completed');
            } else {
                $status = $this->lang->line('xin_deffered');
            }

            // priority
            if ($r->priority == 1) {
                $priority = '<span class="tag tag-danger">'.$this->lang->line('xin_highest').'</span>';
            } elseif ($r->priority == 2) {
                $priority = '<span class="tag tag-danger">'.$this->lang->line('xin_high').'</span>';
            } elseif ($r->priority == 3) {
                $priority = '<span class="tag tag-primary">'.$this->lang->line('xin_normal').'</span>';
            } else {
                $priority = '<span class="tag tag-success">'.$this->lang->line('xin_low').'</span>';
            }

            // assigned user
            if ($r->assigned_to == '') {
                $ol = $this->lang->line('xin_not_assigned');
            } else {
                $ol = '';
                foreach (explode(',', $r->assigned_to) as $desig_id) {
                    $assigned_to = $this->Xin_model->read_user_info($desig_id);
                    if (!is_null($assigned_to)) {
                        $assigned_name = $assigned_to[0]->first_name.' '.$assigned_to[0]->last_name;
                        $ol .= $assigned_name.'<br>';
                    }
                }
                $ol .= '';
            }
            $new_time = $this->Xin_model->actual_hours_timelog($r->project_id);

            // echo $new_time;
            $project_summary = '<div class="text-semibold"><a href="'.site_url().'admin/project/detail/'.$r->project_id.'">'.$r->title.'</a></div>';
            $data[] = [
                $project_summary,
                $priority,
                $start_date,
                $end_date,
                $status,
                $pbar,
                $ol,
                $r->budget_hours,
                $new_time,
            ];
        }

        $output = [
            'draw' => $draw,
            'recordsTotal' => $project->num_rows(),
            'recordsFiltered' => $project->num_rows(),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    public function training_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/employee_training', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));

        $start_date = $this->uri->segment(4);
        $end_date = $this->uri->segment(5);
        $uid = $this->uri->segment(6);
        $cid = $this->uri->segment(7);

        $training = $this->Reports_model->get_training_list($cid, $start_date, $end_date);

        $data = [];

        foreach ($training->result() as $r) {
            $aim = explode(',', $r->employee_id);
            foreach ($aim as $dIds) {
                if ($uid == $dIds) {
                    // get training type
                    $type = $this->Training_model->read_training_type_information($r->training_type_id);
                    if (!is_null($type)) {
                        $itype = $type[0]->type;
                    } else {
                        $itype = '--';
                    }
                    // get trainer
                    $trainer = $this->Trainers_model->read_trainer_information($r->trainer_id);
                    // trainer full name
                    if (!is_null($trainer)) {
                        $trainer_name = $trainer[0]->first_name.' '.$trainer[0]->last_name;
                    } else {
                        $trainer_name = '--';
                    }
                    // get start date
                    $start_date = $this->Xin_model->set_date_format($r->start_date);
                    // get end date
                    $finish_date = $this->Xin_model->set_date_format($r->finish_date);
                    // training date
                    $training_date = $start_date.' '.$this->lang->line('dashboard_to').' '.$finish_date;
                    // set currency
                    $training_cost = $this->Xin_model->currency_sign($r->training_cost);
                    /* get Employee info */
                    if ($uid == '') {
                        $ol = '--';
                    } else {
                        $user = $this->Exin_model->read_user_info($uid);
                        $fname = $user[0]->first_name.' '.$user[0]->last_name;
                    }
                    // status
                    if ($r->training_status == 0) {
                        $status = $this->lang->line('xin_pending');
                    } elseif ($r->training_status == 1) {
                        $status = $this->lang->line('xin_started');
                    } elseif ($r->training_status == 2) {
                        $status = $this->lang->line('xin_completed');
                    } else {
                        $status = $this->lang->line('xin_terminated');
                    }

                    // get company
                    $company = $this->Xin_model->read_company_info($r->company_id);
                    if (!is_null($company)) {
                        $comp_name = $company[0]->name;
                    } else {
                        $comp_name = '--';
                    }

                    $data[] = [
                        $comp_name,
                        $fname,
                        $itype,
                        $trainer_name,
                        $training_date,
                        $training_cost,
                        $status,
                    ];
                }
            }
        } // e- training

        $output = [
            'draw' => $draw,
            'recordsTotal' => $training->num_rows(),
            'recordsFiltered' => $training->num_rows(),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    // hourly_list > templates
    public function payslip_report_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/payslip', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));

        $cid = $this->uri->segment(4);
        $eid = $this->uri->segment(5);
        $re_date = $this->uri->segment(6);

        $payslip_re = $this->Reports_model->get_payslip_list($cid, $eid, $re_date);

        $data = [];

        foreach ($payslip_re->result() as $r) {
            // get addd by > template
            $user = $this->Xin_model->read_user_info($r->employee_id);
            // user full name
            if (!is_null($user)) {
                $full_name = $user[0]->first_name.' '.$user[0]->last_name;
                $emp_link = $user[0]->employee_id;
                $company = $this->Xin_model->read_company_info($user[0]->company_id);
                if (!is_null($company)) {
                    $comp_name = $company[0]->name;
                } else {
                    $comp_name = '--';
                }

                // $month_payment = date("F, Y", strtotime($r->salary_month));

                $basic_salary = $r->basic_salary ?? '';
                $month_payment = $r->salary_month ?? '';
                $festive_amount = $r->festive_amount ?? '';
                $leave_deduction = $r->leave_deduction ?? '';
                $total_commissions = $r->total_commissions ?? '';
                $total_loan = $r->total_loan ?? '';
                $total_overtime = $r->total_overtime_amount ?? '';
                $total_statutory_deductions = $r->total_statutory_deductions ?? '';
                $bonus_amount = $r->bonus_amount ?? '';
                $cpf_employee_amount = $r->cpf_employee_amount ?? '';
                $cpf_employer_amount = $r->cpf_employer_amount ?? '';
                $claim_amount = $r->claim_amount ?? '';
                $share_option_amount = $r->share_option_amount ?? '';

                $p_amount = $this->Xin_model->currency_sign($r->net_salary);
                if ($r->wages_type == 1) {
                    $payroll_type = $this->lang->line('xin_payroll_basic_salary');
                } else {
                    $payroll_type = $this->lang->line('xin_employee_daily_wages');
                }
                $amount_productivity_amount = 0;
                $amount_productivity_amount = $this->Payroll_model->read_incentive_payment($r->employee_id, $r->salary_month);
                if ($amount_productivity_amount) {
                    $amount_productivity_amount = $amount_productivity_amount->total_amount;
                }
                $leave_encashment = $this->Payroll_model->read_make_payment_for_leave_encashment($r->employee_id, $r->salary_month);
                $leave_encashment_amount = 0;
                if ($leave_encashment) {
                    $leave_encashment_amount = $leave_encashment->amount;
                }
                $recurring_allowances = $this->PaymentDeduction_Model->getAllRecurringAllowances_all();
                $getContributionFunds = $this->Contribution_fund_model->getContributionFunds();
                $deduction_type = $this->Xin_model->get_deduction_type();

                $xin_payment_title = $this->db->get('xin_payment_title')->result();
                $other_payment_cell = []; // for holding individual <td> values
                $contribution_list = []; // for holding individual <td> values
                $employee_deduction_list = []; // for holding individual <td> values
                foreach ($getContributionFunds as $cont) {
                    $contribution_list[] = get_contribution_amount_after_payment($r->payslip_id, $cont->id);
                }
                foreach ($xin_payment_title as $oth) {
                    $other_payment_cell[] = get_other_amount_after_payment($r->employee_id, $r->salary_month, $oth->payment_title);
                }
                $allowance_cells = [];
                foreach ($recurring_allowances as $all) {
                    // create a safe key for use in IDs/classes (remove non-alphanumeric and use underscores for spaces)

                    $allowance_cells[] = get_allowance_amount_after_payment($r->employee_id, $r->salary_month, $all->allowance_name);
                }
                foreach ($deduction_type->result() as $de) {
                    $employee_deduction_list[] = get_deduction_amount_after_payment($r->employee_id, $r->salary_month, $de->deduction_type);
                }
                // get date > created at > and format
                $created_at = $this->Xin_model->set_date_format($r->created_at);

                $data[] = array_merge([
                    $emp_link,
                    $comp_name,
                    $full_name,
                    $basic_salary,
                ], $allowance_cells, [
                    $amount_productivity_amount,
                    $festive_amount,
                    $leave_deduction,
                    $leave_encashment_amount,
                    $total_commissions,
                    $total_loan,
                    $total_overtime,
                    $total_statutory_deductions,
                ], $other_payment_cell, [
                    $bonus_amount,
                    $cpf_employee_amount,
                    $cpf_employer_amount,
                    $cpf_employee_amount + $cpf_employer_amount,
                ], $contribution_list, $employee_deduction_list, [
                    $claim_amount,
                    $share_option_amount,
                    $p_amount,
                    $month_payment,
                    $created_at,
                    $payroll_type,
                ]);
            }
        }

        $output = [
            'draw' => $draw,
            'recordsTotal' => $payslip_re->num_rows(),
            'recordsFiltered' => $payslip_re->num_rows(),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    // hourly_list > templates
    public function summary_report_list()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }

        $draw = (int) $this->input->get('draw');
        $company_id = $this->uri->segment(4);

        $eid = $this->uri->segment(5);
        $re_date = $this->uri->segment(6);
        $filter_year = $this->uri->segment(7);

        // ===== MASTER DATA (AS IN OLD CODE) =====
        $allowances = $this->PaymentDeduction_Model->getAllRecurringAllowances_all();
        $otherPayments = $this->db->get('xin_payment_title')->result();
        $contributions = $this->Contribution_fund_model->getContributionFunds();
        $deductions = $this->Xin_model->get_deduction_type()->result();
        if ($company_id) {
            $companies = $this->db->limit(5)->where('company_id', $company_id)->get('xin_companies')->result();
        } else {
            $companies = $this->db->limit(5)->get('xin_companies')->result();
        }

        $data = [];

        // ===== GRAND TOTAL INIT =====
        $g_basic_salary = 0;
        $g_festive_amount = 0;
        $g_leave_deduction = 0;
        $g_leave_encashment_amount = 0;
        $g_total_commissions = 0;
        $g_total_loan = 0;
        $g_total_overtime = 0;
        $g_total_statutory_deductions = 0;
        $g_bonus_amount = 0;
        $g_cpf_employee_amount = 0;
        $g_cpf_employer_amount = 0;
        $g_claim_amount = 0;
        $g_share_option_amount = 0;
        $g_productivity = 0;

        $g_allowanceTotals = [];
        foreach ($allowances as $al) {
            $g_allowanceTotals[$al->allowance_name] = 0;
        }

        $g_otherPaymentTotals = [];
        foreach ($otherPayments as $op) {
            $g_otherPaymentTotals[$op->payment_title] = 0;
        }

        $g_contributionTotals = [];
        foreach ($contributions as $cont) {
            $g_contributionTotals[$cont->id] = 0;
        }

        $g_deductionTotals = [];
        foreach ($deductions as $de) {
            $g_deductionTotals[$de->deduction_type] = 0;
        }

        // ===== COMPANY LOOP =====
        foreach ($companies as $c) {
            $basic_salary = 0;
            $festive_amount = 0;
            $leave_deduction = 0;
            $leave_encashment_amount = 0;
            $total_commissions = 0;
            $total_loan = 0;
            $total_overtime = 0;
            $total_statutory_deductions = 0;
            $bonus_amount = 0;
            $cpf_employee_amount = 0;
            $cpf_employer_amount = 0;
            $claim_amount = 0;
            $share_option_amount = 0;
            $net_salary = 0;
            $productivity = 0;

            $allowanceTotals = [];
            foreach ($allowances as $al) {
                $allowanceTotals[$al->allowance_name] = 0;
            }

            $otherPaymentTotals = [];
            foreach ($otherPayments as $op) {
                $otherPaymentTotals[$op->payment_title] = 0;
            }

            $contributionTotals = [];
            foreach ($contributions as $cont) {
                $contributionTotals[$cont->id] = 0;
            }

            $deductionTotals = [];
            foreach ($deductions as $de) {
                $deductionTotals[$de->deduction_type] = 0;
            }

            $payslip_re = $this->Reports_model
                ->get_payslip_list($c->company_id, $eid, $re_date, $filter_year);

            foreach ($payslip_re->result() as $r) {
                $basic_salary += (float) ($r->basic_salary ?? 0);
                $festive_amount += (float) ($r->festive_amount ?? 0);
                $leave_deduction += (float) ($r->leave_deduction ?? 0);
                $total_commissions += (float) ($r->total_commissions ?? 0);
                $total_loan += (float) ($r->total_loan ?? 0);
                $total_overtime += (float) ($r->total_overtime_amount ?? 0);
                $total_statutory_deductions += (float) ($r->total_statutory_deductions ?? 0);
                $bonus_amount += (float) ($r->bonus_amount ?? 0);
                $cpf_employee_amount += (float) ($r->cpf_employee_amount ?? 0);
                $cpf_employer_amount += (float) ($r->cpf_employer_amount ?? 0);
                $claim_amount += (float) ($r->claim_amount ?? 0);
                $share_option_amount += (float) ($r->share_option_amount ?? 0);
                $net_salary += (float) ($r->net_salary ?? 0);

                $prod = $this->Payroll_model
                    ->read_incentive_payment($r->employee_id, $r->salary_month);
                if ($prod) {
                    $productivity += (float) $prod->total_amount;
                }

                $enc = $this->Payroll_model
                    ->read_make_payment_for_leave_encashment($r->employee_id, $r->salary_month);
                if ($enc) {
                    $leave_encashment_amount += (float) $enc->amount;
                }

                foreach ($allowances as $al) {
                    $amt = get_allowance_amount_after_payment(
                        $r->employee_id,
                        $r->salary_month,
                        $al->allowance_name
                    );
                    $allowanceTotals[$al->allowance_name] += (float) ($amt ?: 0);
                }

                foreach ($otherPayments as $op) {
                    $amt = get_other_amount_after_payment(
                        $r->employee_id,
                        $r->salary_month,
                        $op->payment_title
                    );
                    $otherPaymentTotals[$op->payment_title] += (float) ($amt ?: 0);
                }

                foreach ($contributions as $cont) {
                    $amt = get_contribution_amount_after_payment(
                        $r->payslip_id,
                        $cont->id
                    );
                    $contributionTotals[$cont->id] += (float) ($amt ?: 0);
                }

                foreach ($deductions as $de) {
                    $amt = get_deduction_amount_after_payment(
                        $r->employee_id,
                        $r->salary_month,
                        $de->deduction_type
                    );
                    $deductionTotals[$de->deduction_type] += (float) ($amt ?: 0);
                }
            }

            // ---- COMPANY ROW ----
            $row = [];
            $row[] = $c->name;
            $row[] = $this->Xin_model->currency_sign($basic_salary);

            foreach ($allowances as $al) {
                $row[] = $this->Xin_model->currency_sign($allowanceTotals[$al->allowance_name]);
                $g_allowanceTotals[$al->allowance_name] += $allowanceTotals[$al->allowance_name];
            }

            $row[] = $this->Xin_model->currency_sign($productivity);
            $row[] = $this->Xin_model->currency_sign($festive_amount);
            $row[] = $this->Xin_model->currency_sign($leave_deduction);
            $row[] = $this->Xin_model->currency_sign($leave_encashment_amount);
            $row[] = $this->Xin_model->currency_sign($total_commissions);
            $row[] = $this->Xin_model->currency_sign($total_loan);
            $row[] = $this->Xin_model->currency_sign($total_overtime);
            $row[] = $this->Xin_model->currency_sign($total_statutory_deductions);

            foreach ($otherPayments as $op) {
                $row[] = $this->Xin_model->currency_sign($otherPaymentTotals[$op->payment_title]);
                $g_otherPaymentTotals[$op->payment_title] += $otherPaymentTotals[$op->payment_title];
            }

            $row[] = $this->Xin_model->currency_sign($bonus_amount);
            $row[] = $this->Xin_model->currency_sign($cpf_employee_amount);
            $row[] = $this->Xin_model->currency_sign($cpf_employer_amount);
            $row[] = $this->Xin_model->currency_sign($cpf_employee_amount + $cpf_employer_amount);

            foreach ($contributions as $cont) {
                $row[] = $this->Xin_model->currency_sign($contributionTotals[$cont->id]);
                $g_contributionTotals[$cont->id] += $contributionTotals[$cont->id];
            }

            foreach ($deductions as $de) {
                $row[] = $this->Xin_model->currency_sign($deductionTotals[$de->deduction_type]);
                $g_deductionTotals[$de->deduction_type] += $deductionTotals[$de->deduction_type];
            }

            $row[] = $this->Xin_model->currency_sign($claim_amount);
            $row[] = $this->Xin_model->currency_sign($share_option_amount);

            $data[] = $row;

            // ---- ADD TO GRAND TOTAL ----
            $g_basic_salary += $basic_salary;
            $g_festive_amount += $festive_amount;
            $g_leave_deduction += $leave_deduction;
            $g_leave_encashment_amount += $leave_encashment_amount;
            $g_total_commissions += $total_commissions;
            $g_total_loan += $total_loan;
            $g_total_overtime += $total_overtime;
            $g_total_statutory_deductions += $total_statutory_deductions;
            $g_bonus_amount += $bonus_amount;
            $g_cpf_employee_amount += $cpf_employee_amount;
            $g_cpf_employer_amount += $cpf_employer_amount;
            $g_claim_amount += $claim_amount;
            $g_share_option_amount += $share_option_amount;
            $g_productivity += $productivity;
        }

        // ===== GRAND TOTAL ROW =====
        $totalRow = [];
        $totalRow[] = 'TOTAL';
        $totalRow[] = $this->Xin_model->currency_sign($g_basic_salary);

        foreach ($allowances as $al) {
            $totalRow[] = $this->Xin_model->currency_sign($g_allowanceTotals[$al->allowance_name]);
        }

        $totalRow[] = $this->Xin_model->currency_sign($g_productivity);
        $totalRow[] = $this->Xin_model->currency_sign($g_festive_amount);
        $totalRow[] = $this->Xin_model->currency_sign($g_leave_deduction);
        $totalRow[] = $this->Xin_model->currency_sign($g_leave_encashment_amount);
        $totalRow[] = $this->Xin_model->currency_sign($g_total_commissions);
        $totalRow[] = $this->Xin_model->currency_sign($g_total_loan);
        $totalRow[] = $this->Xin_model->currency_sign($g_total_overtime);
        $totalRow[] = $this->Xin_model->currency_sign($g_total_statutory_deductions);

        foreach ($otherPayments as $op) {
            $totalRow[] = $this->Xin_model->currency_sign($g_otherPaymentTotals[$op->payment_title]);
        }

        $totalRow[] = $this->Xin_model->currency_sign($g_bonus_amount);
        $totalRow[] = $this->Xin_model->currency_sign($g_cpf_employee_amount);
        $totalRow[] = $this->Xin_model->currency_sign($g_cpf_employer_amount);
        $totalRow[] = $this->Xin_model->currency_sign($g_cpf_employee_amount + $g_cpf_employer_amount);

        foreach ($contributions as $cont) {
            $totalRow[] = $this->Xin_model->currency_sign($g_contributionTotals[$cont->id]);
        }

        foreach ($deductions as $de) {
            $totalRow[] = $this->Xin_model->currency_sign($g_deductionTotals[$de->deduction_type]);
        }

        $totalRow[] = $this->Xin_model->currency_sign($g_claim_amount);
        $totalRow[] = $this->Xin_model->currency_sign($g_share_option_amount);

        $data[] = $totalRow;

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $data,
        ]);
        exit;
    }

    // get company > employees
    public function get_employees()
    {
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->uri->segment(4);

        $data = [
            'company_id' => $id,
        ];
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/get_employees', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));
    }

    // get company > employees
    public function get_employees_att()
    {
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->uri->segment(4);

        $data = [
            'company_id' => $id,
        ];
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/get_employees_att', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));
    }

    // daily attendance list > timesheet
    public function empdtwise_attendance_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/employee_attendance', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));

        $employee = $this->Xin_model->read_user_attendance_info();

        $data = [];

        foreach ($employee->result() as $r) {
            $data[] = ['', '', '', '', '', '', '', ''];
        }

        $output = [
            'draw' => $draw,
            'recordsTotal' => $employee->num_rows(),
            'recordsFiltered' => $employee->num_rows(),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    // date wise attendance list > timesheet
    public function employee_date_wise_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        $user_info = $this->Xin_model->read_user_info($session['user_id']);
        if (!empty($session)) {
            $this->load->view('admin/reports/employee_attendance', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));

        $employee_id = $this->input->get('user_id');
        // $employee = $this->Xin_model->read_user_info($employee_id);

        $employee = $this->Xin_model->read_user_info($employee_id);

        $start_date = new DateTime($this->input->get('start_date'));
        $end_date = new DateTime($this->input->get('end_date'));
        $end_date = $end_date->modify('+1 day');

        $interval_re = new DateInterval('P1D');
        $date_range = new DatePeriod($start_date, $interval_re, $end_date);
        $attendance_arr = [];

        $data = [];
        foreach ($date_range as $date) {
            $attendance_date = $date->format('d-m-Y');

            // get office shift for employee
            $get_day = strtotime($attendance_date);
            $day = date('l', $get_day);
            if (empty($employee)) {
                continue;
            }

            // office shift
            $office_shift = $this->Timesheet_model->read_office_shift_information($employee[0]->office_shift_id);

            // get clock in/clock out of each employee
            if ($day == 'Monday') {
                if ($office_shift[0]->monday_in_time == '') {
                    $in_time = '00:00:00';
                    $out_time = '00:00:00';
                } else {
                    $in_time = $office_shift[0]->monday_in_time;
                    $out_time = $office_shift[0]->monday_out_time;
                }
            } elseif ($day == 'Tuesday') {
                if ($office_shift[0]->tuesday_in_time == '') {
                    $in_time = '00:00:00';
                    $out_time = '00:00:00';
                } else {
                    $in_time = $office_shift[0]->tuesday_in_time;
                    $out_time = $office_shift[0]->tuesday_out_time;
                }
            } elseif ($day == 'Wednesday') {
                if ($office_shift[0]->wednesday_in_time == '') {
                    $in_time = '00:00:00';
                    $out_time = '00:00:00';
                } else {
                    $in_time = $office_shift[0]->wednesday_in_time;
                    $out_time = $office_shift[0]->wednesday_out_time;
                }
            } elseif ($day == 'Thursday') {
                if ($office_shift[0]->thursday_in_time == '') {
                    $in_time = '00:00:00';
                    $out_time = '00:00:00';
                } else {
                    $in_time = $office_shift[0]->thursday_in_time;
                    $out_time = $office_shift[0]->thursday_out_time;
                }
            } elseif ($day == 'Friday') {
                if ($office_shift[0]->friday_in_time == '') {
                    $in_time = '00:00:00';
                    $out_time = '00:00:00';
                } else {
                    $in_time = $office_shift[0]->friday_in_time;
                    $out_time = $office_shift[0]->friday_out_time;
                }
            } elseif ($day == 'Saturday') {
                if ($office_shift[0]->saturday_in_time == '') {
                    $in_time = '00:00:00';
                    $out_time = '00:00:00';
                } else {
                    $in_time = $office_shift[0]->saturday_in_time;
                    $out_time = $office_shift[0]->saturday_out_time;
                }
            } elseif ($day == 'Sunday') {
                if ($office_shift[0]->sunday_in_time == '') {
                    $in_time = '00:00:00';
                    $out_time = '00:00:00';
                } else {
                    $in_time = $office_shift[0]->sunday_in_time;
                    $out_time = $office_shift[0]->sunday_out_time;
                }
            }
            // check if clock-in for date
            $attendance_status = '';
            $check = $this->Timesheet_model->attendance_first_in_check($employee[0]->user_id, $attendance_date);

            $in_lat = '';
            $in_long = '';
            $out_lat = '';
            $out_long = '';
            if ($check->num_rows() > 0) {
                // check clock in time
                $attendance = $this->Timesheet_model->attendance_first_in($employee[0]->user_id, $attendance_date);

                // clock in
                $clock_in = new DateTime($attendance[0]->clock_in);
                $clock_in2 = $clock_in->format('h:i a');
                $clkInIp = $clock_in2.'<br><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data" data-ipaddress="'.$attendance[0]->clock_in_ip_address.'" data-uid="'.$employee[0]->user_id.'" data-att_type="clock_in" data-start_date="'.$attendance_date.'"><i class="ft-map-pin"></i> '.$this->lang->line('xin_attend_clkin_ip').'</button>';

                $office_time = new DateTime($in_time.' '.$attendance_date);
                // time diff > total time late
                $office_time_new = strtotime($in_time.' '.$attendance_date);
                $clock_in_time_new = strtotime($attendance[0]->clock_in);
                if ($clock_in_time_new <= $office_time_new) {
                    $total_time_l = '00:00';
                } else {
                    $interval_late = $clock_in->diff($office_time);
                    $hours_l = $interval_late->format('%h');
                    $minutes_l = $interval_late->format('%i');
                    $total_time_l = $hours_l.'h '.$minutes_l.'m';
                }

                // total hours work/ed
                $total_hrs = $this->Timesheet_model->total_hours_worked_attendance($employee[0]->user_id, $attendance_date);
                $hrs_old_int1 = 0;
                $Total = '';
                $Trest = '';
                $hrs_old_seconds = 0;
                $hrs_old_seconds_rs = 0;
                $total_time_rs = '';
                $hrs_old_int_res1 = 0;
                foreach ($total_hrs->result() as $hour_work) {
                    // total work
                    $timee = $hour_work->total_work.':00';
                    $str_time = $timee;

                    $str_time = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", '00:$1:$2', $str_time);

                    sscanf($str_time, '%d:%d:%d', $hours, $minutes, $seconds);

                    $hrs_old_seconds = $hours * 3600 + $minutes * 60 + $seconds;

                    $hrs_old_int1 += $hrs_old_seconds;

                    $Total = gmdate('H:i', $hrs_old_int1);
                }
                if ($Total == '') {
                    $total_work = '00:00';
                } else {
                    $total_work = $Total;
                }

                // total rest >
                $total_rest = $this->Timesheet_model->total_rest_attendance($employee[0]->user_id, $attendance_date);
                foreach ($total_rest->result() as $rest) {
                    // total rest
                    $str_time_rs = $rest->total_rest.':00';
                    // $str_time_rs =$timee_rs;

                    $str_time_rs = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", '00:$1:$2', $str_time_rs);

                    sscanf($str_time_rs, '%d:%d:%d', $hours_rs, $minutes_rs, $seconds_rs);

                    $hrs_old_seconds_rs = $hours_rs * 3600 + $minutes_rs * 60 + $seconds_rs;

                    $hrs_old_int_res1 += $hrs_old_seconds_rs;

                    $total_time_rs = gmdate('H:i', $hrs_old_int_res1);
                }

                // check attendance status
                $status = $attendance[0]->attendance_status;
                if ($total_time_rs == '') {
                    $Trest = '00:00';
                } else {
                    $Trest = $total_time_rs;
                }
                // clock-in location
                if ($attendance[0]->clock_in_latitude) {
                    $in_lat = $attendance[0]->clock_in_latitude;
                } else {
                    $in_lat = '';
                }
                if ($attendance[0]->clock_in_longitude) {
                    $in_long = $attendance[0]->clock_in_longitude;
                } else {
                    $in_long = '';
                }
            } else {
                $clock_in2 = '-';
                $total_work = '00:00';

                // get holiday
                $h_date_chck = $this->Timesheet_model->holiday_date_check($attendance_date);

                $holiday_arr = [];
                if ($h_date_chck->num_rows() == 1) {
                    $h_date = $this->Timesheet_model->holiday_date($attendance_date);
                    $begin = new DateTime($h_date[0]->start_date);
                    $end = new DateTime($h_date[0]->end_date);
                    $end = $end->modify('+1 day');

                    $interval = new DateInterval('P1D');
                    $daterange = new DatePeriod($begin, $interval, $end);

                    foreach ($daterange as $date) {
                        $holiday_arr[] = $date->format('Y-m-d');
                    }
                } else {
                    $holiday_arr[] = '99-99-99';
                }

                // get leave/employee
                $leave_date_chck = $this->Timesheet_model->leave_date_check($employee[0]->user_id, $attendance_date);
                $leave_arr = [];
                if ($leave_date_chck->num_rows() == 1) {
                    $leave_date = $this->Timesheet_model->leave_date($employee[0]->user_id, $attendance_date);
                    $begin1 = new DateTime($leave_date[0]->from_date);
                    $end1 = new DateTime($leave_date[0]->to_date);
                    $end1 = $end1->modify('+1 day');

                    $interval1 = new DateInterval('P1D');
                    $daterange1 = new DatePeriod($begin1, $interval1, $end1);

                    foreach ($daterange1 as $date1) {
                        $leave_arr[] = $date1->format('Y-m-d');
                    }
                } else {
                    $leave_arr[] = '99-99-99';
                }

                if ($office_shift[0]->monday_in_time == '' && $day == 'Monday') {
                    $status = '';
                } elseif ($office_shift[0]->tuesday_in_time == '' && $day == 'Tuesday') {
                    $status = '';
                } elseif ($office_shift[0]->wednesday_in_time == '' && $day == 'Wednesday') {
                    $status = '';
                } elseif ($office_shift[0]->thursday_in_time == '' && $day == 'Thursday') {
                    $status = '';
                } elseif ($office_shift[0]->friday_in_time == '' && $day == 'Friday') {
                    $status = '';
                } elseif ($office_shift[0]->saturday_in_time == '' && $day == 'Saturday') {
                    $status = '';
                } elseif ($office_shift[0]->sunday_in_time == '' && $day == 'Sunday') {
                    $status = '';
                } elseif (in_array($attendance_date, $holiday_arr)) { // holiday
                    $status = '';
                } elseif (in_array($attendance_date, $leave_arr)) { // on leave
                    $status = $this->lang->line('xin_on_leave');
                } else {
                    $status = $this->lang->line('xin_absent');
                }
            }

            // check if clock-out for date
            $check_out = $this->Timesheet_model->attendance_first_out_check($employee[0]->user_id, $attendance_date);
            if ($check_out->num_rows() == 1) {
                /* early time */
                $early_time = new DateTime($out_time.' '.$attendance_date);
                // check clock in time
                $first_out = $this->Timesheet_model->attendance_first_out($employee[0]->user_id, $attendance_date);
                // clock out
                $clock_out = new DateTime($first_out[0]->clock_out);

                if ($first_out[0]->clock_out != '') {
                    $clock_out2 = $clock_out->format('h:i a');
                    $clkOutIp = $clock_out2.'<br><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data" data-ipaddress="'.$attendance[0]->clock_out_ip_address.'" data-uid="'.$employee[0]->user_id.'" data-att_type="clock_out" data-start_date="'.$attendance_date.'"><i class="ft-map-pin"></i> '.$this->lang->line('xin_attend_clkout_ip').'</button>';
                    // early leaving
                    $early_new_time = strtotime($out_time.' '.$attendance_date);
                    $clock_out_time_new = strtotime($first_out[0]->clock_out);

                    if ($early_new_time <= $clock_out_time_new) {
                        $total_time_e = '00:00';
                    } else {
                        $interval_lateo = $clock_out->diff($early_time);
                        $hours_e = $interval_lateo->format('%h');
                        $minutes_e = $interval_lateo->format('%i');
                        $total_time_e = $hours_e.'h '.$minutes_e.'m';
                    }

                    /* over time */
                    $over_time = new DateTime($out_time.' '.$attendance_date);
                    $overtime2 = $over_time->format('h:i a');
                    // over time
                    $over_time_new = strtotime($out_time.' '.$attendance_date);
                    $clock_out_time_new1 = strtotime($first_out[0]->clock_out);

                    if ($clock_out_time_new1 <= $over_time_new) {
                        $overtime2 = '00:00';
                    } else {
                        $interval_lateov = $clock_out->diff($over_time);
                        $hours_ov = $interval_lateov->format('%h');
                        $minutes_ov = $interval_lateov->format('%i');
                        $overtime2 = $hours_ov.'h '.$minutes_ov.'m';
                    }
                } else {
                    $clock_out2 = '-';
                }

                // clock-out location
                if ($attendance[0]->clock_out_latitude) {
                    $out_lat = $attendance[0]->clock_out_latitude;
                } else {
                    $out_lat = '';
                }
                if ($attendance[0]->clock_out_longitude) {
                    $out_long = $attendance[0]->clock_out_longitude;
                } else {
                    $out_long = '';
                }
            } else {
                $clock_out2 = '-';
                $total_time_e = '00:00';
                $overtime2 = '00:00';
                $clkOutIp = $clock_out2;
            }
            // user full name
            $full_name = $employee[0]->first_name.' '.$employee[0]->last_name;
            // get company
            $company = $this->Xin_model->read_company_info($employee[0]->company_id);
            if (!is_null($company)) {
                $comp_name = $company[0]->name;
            } else {
                $comp_name = '--';
            }
            // attendance date
            $tdate = $this->Xin_model->set_date_format($attendance_date);

            $data[] = [
                $full_name,
                $comp_name,
                $status,
                $tdate,
                $clock_in2,
                $in_lat,
                $in_long,
                $clock_out2,
                $out_lat,
                $out_long,

                $total_work,
            ];
        }

        $output = [
            'draw' => $draw,

            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    public function employee_leave_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/employee_leave', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $sd = $this->uri->segment(4);
        $ed = $this->uri->segment(5);
        $user_id = $this->uri->segment(6);
        $company_id = $this->uri->segment(7);
        if ($user_id == '') {
            $employee = $this->Reports_model->get_leave_application_list();
        } else {
            $employee = $this->Reports_model->get_leave_application_filter_list($sd, $ed, $user_id, $company_id);
        }
        $data = [];

        foreach ($employee->result() as $r) {
            // get company
            $company = $this->Xin_model->read_company_info($r->company_id);
            if (!is_null($company)) {
                $comp_name = $company[0]->name;
            } else {
                $comp_name = '--';
            }
            $employee = $this->Xin_model->read_user_info($r->employee_id);
            // user full name
            if (!is_null($employee)) {
                $full_name = $employee[0]->first_name.' '.$employee[0]->last_name;
            } else {
                $full_name = '--';
            }
            // approved leave
            $rapproved = $this->Reports_model->get_approved_leave_application_list($r->employee_id);
            $approved = '<a style="cursor:pointer" data-toggle="modal" data-target=".edit-modal-data" data-leave_opt="Approved" data-employee_id="'.$r->employee_id.'">'.$rapproved.' '.$this->lang->line('xin_view').'</a>';
            // pending leave
            $rpending = $this->Reports_model->get_pending_leave_application_list($r->employee_id);
            $pending = '<a style="cursor:pointer" data-toggle="modal" data-target=".edit-modal-data" data-leave_opt="Pending" data-employee_id="'.$r->employee_id.'">'.$rpending.' '.$this->lang->line('xin_view').'</a>';
            // upcoming leave
            $rupcoming = $this->Reports_model->get_upcoming_leave_application_list($r->employee_id);
            $upcoming = '<a style="cursor:pointer" data-toggle="modal" data-target=".edit-modal-data" data-leave_opt="Upcoming" data-employee_id="'.$r->employee_id.'">'.$rupcoming.' '.$this->lang->line('xin_view').'</a>';
            // rejected leave
            $rrejected = $this->Reports_model->get_rejected_leave_application_list($r->employee_id);
            $rejected = '<a style="cursor:pointer" data-toggle="modal" data-target=".edit-modal-data" data-leave_opt="Rejected" data-employee_id="'.$r->employee_id.'">'.$rrejected.' '.$this->lang->line('xin_view').'</a>';

            $data[] = [
                $comp_name,
                $full_name,
                $approved,
                $pending,
                $upcoming,
                $rejected,
            ];
        }
        $output = [
            'draw' => $draw,
            // "recordsTotal" => $employee->num_rows(),
            // "recordsFiltered" => $employee->num_rows(),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    public function employee_leave_report_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/reports/employee_leave', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));

        $year = $this->uri->segment(4);
        $user_id = $this->uri->segment(5);
        $company_id = $this->uri->segment(6);

        if ($user_id == '') {
            $employee = $this->Reports_model->get_leave_application_list();
        } else {
            $employee = $this->Reports_model->get_leave_report_application_filter_list($year, $user_id, $company_id);
        }
        $data = [];

        foreach ($employee->result() as $r) {
            // get company
            $company = $this->Xin_model->read_company_info($r->company_id);
            if (!is_null($company)) {
                $comp_name = $company[0]->name;
            } else {
                $comp_name = '--';
            }
            $employee = $this->Xin_model->read_user_info($r->employee_id);
            // user full name
            if (!is_null($employee)) {
                $full_name = $employee[0]->first_name.' '.$employee[0]->last_name;
            } else {
                $full_name = '--';
            }
            // approved leave
            $rapproved = $this->Reports_model->get_approved_leave_application_list($r->employee_id);
            $approved = '<a style="cursor:pointer" data-toggle="modal" data-target=".edit-modal-data" data-leave_opt="Approved" data-employee_id="'.$r->employee_id.'">'.$rapproved.' '.$this->lang->line('xin_view').'</a>';
            // pending leave
            $rpending = $this->Reports_model->get_pending_leave_application_list($r->employee_id);
            $pending = '<a style="cursor:pointer" data-toggle="modal" data-target=".edit-modal-data" data-leave_opt="Pending" data-employee_id="'.$r->employee_id.'">'.$rpending.' '.$this->lang->line('xin_view').'</a>';
            // upcoming leave
            $rupcoming = $this->Reports_model->get_upcoming_leave_application_list($r->employee_id);
            $upcoming = '<a style="cursor:pointer" data-toggle="modal" data-target=".edit-modal-data" data-leave_opt="Upcoming" data-employee_id="'.$r->employee_id.'">'.$rupcoming.' '.$this->lang->line('xin_view').'</a>';
            // rejected leave
            $rrejected = $this->Reports_model->get_rejected_leave_application_list($r->employee_id);
            $rejected = '<a style="cursor:pointer" data-toggle="modal" data-target=".edit-modal-data" data-leave_opt="Rejected" data-employee_id="'.$r->employee_id.'">'.$rrejected.' '.$this->lang->line('xin_view').'</a>';

            $data[] = [
                $comp_name,
                $full_name,
                $approved,
                $pending,
                $upcoming,
                $rejected,
            ];
        }
        $output = [
            'draw' => $draw,
            // "recordsTotal" => $employee->num_rows(),
            // "recordsFiltered" => $employee->num_rows(),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    public function read_leave_details()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }

        $data['title'] = $this->Xin_model->site_title();
        $id = $this->input->get('employee_id');

        // $result = $this->Job_post_model->read_job_application_info($id);
        $data = 'A';
        if (!empty($session)) {
            $this->load->view('admin/reports/dialog_leave_details', $data);
        } else {
            redirect('admin/');
        }
    }
}
