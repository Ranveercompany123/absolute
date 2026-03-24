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

class Import extends MY_Controller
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
        // load the models
        $this->load->model('Employees_model');
        $this->load->model('Xin_model');
        $this->load->model('Department_model');
        $this->load->model('Designation_model');
        $this->load->model('Roles_model');
        $this->load->model('Location_model');
        // $this->load->model("Company_model");
        $this->load->model('Timesheet_model');
        $this->load->model('Custom_fields_model');
        $this->load->model('Assets_model');
        $this->load->model('Training_model');
        $this->load->model('Trainers_model');
        $this->load->library('pagination');
        $this->load->model('Awards_model');
        $this->load->model('Travel_model');
        $this->load->model('Tickets_model');
        $this->load->model('Transfers_model');
        $this->load->model('Promotion_model');
        $this->load->model('Complaints_model');
        $this->load->model('Warning_model');
        $this->load->model('Project_model');
        $this->load->model('Payroll_model');
        $this->load->model('Events_model');
        $this->load->model('Meetings_model');
        $this->load->model('Exin_model');
        $this->load->model('PaymentDeduction_Model');
        $this->load->model('Contribution_fund_model');
        $this->load->model('PmUser_model');
        $this->load->library('Pdf');
        $this->load->helper('string');
    }

    // import
    public function index()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_hr_imports').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_hr_imports');
        $data['path_url'] = 'hrsale_import';
        $data['all_companies'] = $this->Xin_model->get_companies();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('111', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/layout/hrsale_import', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    // Validate and add info in database

    public function import_employees()
    {
        // Check if the request is an AJAX call with specific identifier
        if ($this->input->post('is_ajax') == '3') {
            // Initialize response array for returning data and errors
            $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            // Define allowed MIME types for CSV files
            $csvMimes = [
                'text/x-comma-separated-values',
                'text/comma-separated-values',
                'application/octet-stream',
                'application/vnd.ms-excel',
                'application/x-csv',
                'text/x-csv',
                'text/csv',
                'application/csv',
                'application/excel',
                'application/vnd.msexcel',
                'text/plain',
            ];

            // Validate if a file was uploaded
            if ($_FILES['file']['name'] === '') {
                $Return['error'] = $this->lang->line('xin_employee_imp_allowed_size');
            } else {
                // Check if uploaded file is of valid CSV MIME type
                if (in_array($_FILES['file']['type'], $csvMimes)) {
                    // Verify if file was successfully uploaded
                    if (is_uploaded_file($_FILES['file']['tmp_name'])) {
                        // Check file size (limit to 2MB)
                        if (filesize($_FILES['file']['tmp_name']) > 2000000) {
                            $Return['error'] = $this->lang->line('xin_error_employees_import_size');
                        } else {
                            // Open CSV file in read-only mode
                            $csvFile = fopen($_FILES['file']['tmp_name'], 'r');

                            // Skip the header row of the CSV
                            fgetcsv($csvFile);

                            // Process CSV data line by line
                            while (($line = fgetcsv($csvFile)) !== false) {
                                // Debug: Output the current line being processed
                                // Fetch additional data from models

                                $value = $line[68];
                                unset($line[68]);     // index 68 remove karo
                                $line = array_values($line);
                                $line[] = $value;
                                // Debug: Output the modified line after rearranging index 68

                                // index 68 value add karo last index par
                                $exce_data = $this->Company_model->get_data_excel($line);
                                $exce_immi = $this->Company_model->get_data_immi($line);
                                $get_country_id = $this->Company_model->get_countries($line);
                                $get_document_id = $this->Company_model->get_document_id($line);
                                $get_degree_id = $this->Company_model->get_get_all_degrees_id($line);
                                // Debug: Output the modified line after rearranging index 68
                                // Hash password using BCRYPT with cost factor 12
                                $options = ['cost' => 12];
                                $password_hash = password_hash($line[5], PASSWORD_BCRYPT, $options);

                                // Prepare user data for PM system
                                $pm_data = [
                                    'created' => date('Y-m-d h:i:s'),
                                    'creatorid' => $this->session->userdata('username')['user_id'],
                                    'email' => $line[6],
                                    'username' => $line[4],
                                    'password' => $password_hash,
                                    'first_name' => $line[0],
                                    'last_name' => $line[1],
                                    'phone' => $line[17],
                                    'type' => 'team',
                                    'role_id' => $exce_data['role_id'],
                                ];

                                // Prepare employee data
                                $data = [
                                    'first_name' => $line[0],
                                    'last_name' => $line[1],
                                    'confirmation_date' => (date('d-m-Y', strtotime($line[2])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[2])),
                                    'employee_id' => $line[3],
                                    'username' => $line[4],
                                    'password' => $password_hash,
                                    'email' => $line[6],
                                    'company_id' => $exce_data['company_id'],
                                    'location_id' => $exce_data['location_id'],
                                    'department_id' => $exce_data['department_id'],
                                    'sub_department_id' => $exce_data['sub_department_id'],
                                    'designation_id' => $exce_data['designation_id'],
                                    'date_of_joining' => (date('d-m-Y', strtotime($line[12])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[12])),
                                    'date_of_leaving' => (date('d-m-Y', strtotime($line[13])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[13])),
                                    'user_role_id' => $exce_data['role_id'],
                                    'gender' => $line[15],
                                    'marital_status' => $line[16],
                                    'contact_no' => $line[17],
                                    'is_active' => ($line[18] == 'Active') ? 1 : 0,
                                    'office_shift_id' => $exce_data['office_shift_id'],
                                    'date_of_birth' => (date('d-m-Y', strtotime($line[20])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[20])),
                                    'employee_type' => ($line[21] == 'Full Time') ? 1 : (($line[21] == 'Part Time') ? 2 : 3),
                                    'leave_assing' => get_leave_policy_id($line[22]),
                                    'reports_to' => get_report_employee_name($line[23]),
                                    'id_type' => ($line[24] == 'NRIC') ? 1 : 2,
                                    'id_no' => $line[25],
                                    'passport_number' => $line[26],
                                    'view_companies_id' => get_company_id($line[27]),
                                    'state' => $line[28],
                                    'city' => $line[29],
                                    'zipcode' => $line[30],
                                    'ethnicity_type' => get_religion_id($line[31]),
                                    'residential_address_type' => $line[32],
                                    'address' => $line[33],
                                    'vaccination' => $line[34],
                                    'blood_group' => $line[35],
                                    'nationality_id' => get_country_id($line[36]),
                                    'citizenship_id' => get_country_id($line[37]),
                                    'attendance_status' => ($line[40] == 'Present') ? 1 : 0,
                                    'race_status' => get_race_id($line[41]),
                                    'created_at' => date('Y-m-d h:i:s'),
                                    'work_permit_number' => $line[127],
                                ];

                                // Check if employee already exists by employee ID
                                $emp = $this->Employees_model->get_by_employee_id($line[3]);
                                if ($emp) {
                                    $last_insert_id = $emp;

                                    // Update existing user and employee information
                                    $this->PmUser_model->basic_info_user($pm_data, $last_insert_id);
                                    $this->Employees_model->basic_info($data, $last_insert_id);

                                    // Assign leave policy if specified
                                    if ($line[22]) {
                                        $this->Company_model->leave_policy_assign(get_leave_policy_id($line[22]), $last_insert_id);
                                    }

                                    // Prepare immigration data
                                    $im_data = [
                                        'employee_id' => $last_insert_id,
                                        'immigration_id' => ($line[38] == 'Singapore Citizen') ? 1 : (($line[38] == 'Singapore PR') ? 2 : 3),
                                    ];
                                    if ($line[38]) {
                                        $im_data['issue_date'] = (date('Y-m-d', strtotime($line[39])) == '1970-01-01') ? '' : date('Y-m-d', strtotime($line[39]));
                                    }
                                    $im_result = $this->Employees_model->updateEmployeeImmigrationStatus($im_data, $last_insert_id);

                                    // Prepare immigration document data
                                    $immigration_data = [
                                        'document_type_id' => $exce_immi['document_type_id'],
                                        'document_number' => $line[43],
                                        'document_file' => $line[22],
                                        'issue_date' => (date('d-m-Y', strtotime($line[44])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[44])),
                                        'expiry_date' => (date('d-m-Y', strtotime($line[45])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[45])),
                                        'country_id' => $exce_immi['country_id'],
                                        'eligible_review_date' => (date('d-m-Y', strtotime($line[46])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[46])),
                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y h:i:s'),
                                    ];
                                    if (!empty($immigration_data['document_type_id']) && !empty($immigration_data['document_number'])) {
                                        $this->Employees_model->immigration_info_delete($exce_immi['document_type_id'], $last_insert_id);
                                        $this->Employees_model->immigration_info_add($immigration_data);
                                    }

                                    // Prepare document data
                                    $document_data = [
                                        'document_type_id' => $get_document_id,
                                        'date_of_expiry' => (date('d-m-Y', strtotime($line[49])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[49])),
                                        'title' => $line[50],
                                        'description' => $line[51],
                                        'document_file' => '',
                                        'is_alert' => '',
                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y'),
                                    ];
                                    if (!empty($document_data['document_type_id']) && !empty($document_data['title'])) {
                                        $this->Employees_model->document_info_add_delete($get_document_id, $last_insert_id);
                                        $this->Employees_model->document_info_add($document_data);
                                    }

                                    // Prepare qualification data
                                    $qualificaton_data = [
                                        'name' => $line[52],
                                        'education_level_id' => $get_degree_id['education_level_id'],
                                        'from_year' => $line[52],
                                        'to_year' => $line[53],
                                        'skill_id' => $get_degree_id['skill_id'],
                                        'language_id' => '',
                                        'description' => $line[57],
                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y'),
                                    ];
                                    if (!empty($qualificaton_data['name'])) {
                                        $this->Employees_model->qualification_info_add_delete($get_degree_id['skill_id'], $last_insert_id);
                                        $this->Employees_model->qualification_info_add($qualificaton_data);
                                    }

                                    // Prepare work experience data
                                    $experience_data = [
                                        'company_name' => $line[58],
                                        'post' => $line[59],
                                        'from_date' => (date('d-m-Y', strtotime($line[60])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[60])),
                                        'to_date' => (date('d-m-Y', strtotime($line[61])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[61])),
                                        'description' => $line[62],
                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y'),
                                    ];
                                    if (!empty($experience_data['company_name'])) {
                                        $this->Employees_model->work_experience_info_add_delete($line[58], $last_insert_id);
                                        $this->Employees_model->work_experience_info_add($experience_data);
                                    }

                                    // Prepare bank account data
                                    $bank_account_data = [
                                        'account_title' => $line[63],
                                        'account_number' => $line[64],
                                        'bank_name' => $line[65],
                                        'bank_code' => $line[66],
                                        'bank_branch' => $line[67],
                                        'swift_bic_code' => $line[128],
                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y'),
                                    ];
                                    if (!empty($bank_account_data['account_title'])) {
                                        $this->Employees_model->bank_account_info_add_delete($line[65], $last_insert_id);
                                        $this->Employees_model->bank_account_info_add($bank_account_data);
                                    }

                                    // Prepare contract data
                                    $contract_data = [
                                        'contract_type_id' => get_contract_id($line[68]),
                                        'title' => $line[69],
                                        'from_date' => (date('d-m-Y', strtotime($line[70])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[70])),
                                        'to_date' => (date('d-m-Y', strtotime($line[71])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[71])),
                                        'designation_id' => $exce_data['designation_id'],
                                        'description' => $line[73],
                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y'),
                                    ];
                                    if (!empty($contract_data['contract_type_id'])) {
                                        $this->Employees_model->contract_info_add_delete(get_contract_id($line[68]), $last_insert_id);
                                        $this->Employees_model->contract_info_add($contract_data);
                                    }

                                    // Prepare wages data
                                    $data_wages = [
                                        'wages_type' => ($line[74] == 'Monthly Payslip') ? 1 : ($line[74] == 'Hourly Payslip' ? 2 : 3),
                                        'basic_salary' => $line[75],
                                        'currency' => $line[76],
                                    ];
                                    if ($data_wages['wages_type']) {
                                        $result = $this->Employees_model->basic_info($data_wages, $last_insert_id);
                                        if ($result) {
                                            $data_wages['user_id'] = $last_insert_id;
                                            $this->Employees_model->add_basic_info($data_wages);
                                        }
                                    }

                                    // Prepare recurring allowance data
                                    $data_allowance = [
                                        'allowance' => get_allowance_id($line[77]),
                                        'allowance_amount' => $line[78],
                                        'cpf_applicable' => ($line[79] == 'Yes') ? 1 : 0,
                                    ];
                                    if (!empty($data_allowance['allowance'])) {
                                        $this->PaymentDeduction_Model->employee_recurring_allowance_delete(get_allowance_id($line[77]), $last_insert_id);
                                        $this->PaymentDeduction_Model->employee_recurring_allowance($data_allowance, $last_insert_id);
                                    }

                                    // Prepare ad-hoc allowance data
                                    $data_adhoc = [
                                        'allowance' => get_allowance_id($line[80]),
                                        'allowance_amount' => $line[81],
                                        'allowance_month' => (date('d-m-Y', strtotime('01-'.$line[82])) == '01-01-1970') ? '' : date('d-m-Y', strtotime('01-'.$line[82])),
                                        'cpf_applicable' => ($line[83] == 'Yes') ? 1 : 0,
                                    ];
                                    if (!empty($data_adhoc['allowance'])) {
                                        $this->PaymentDeduction_Model->employee_recurring_allowance_delete_adhoc(get_allowance_id($line[80]), $last_insert_id);
                                        $this->PaymentDeduction_Model->updateEmployeeAllowance($data_adhoc, $last_insert_id);
                                    }

                                    // Prepare commission data
                                    $commission_data = [
                                        'commission_type' => get_commission_id($line[84]),
                                        'commission_date' => (date('d-m-Y', strtotime($line[85])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[85])),
                                        'commission_amount' => $line[86],
                                        'employee_id' => $last_insert_id,
                                        'remark' => $line[87],
                                    ];
                                    if (!empty($commission_data['commission_type'])) {
                                        $this->Employees_model->add_salary_commissions_delete(get_commission_id($line[84]), $last_insert_id);
                                        $this->Employees_model->add_salary_commissions($commission_data);
                                    }

                                    // Prepare loan data
                                    if (!empty($line[91]) && !empty($line[92])) {
                                        $tm = $this->Employees_model->get_month_diff($line[91], $line[92]);
                                        $m_ins = ($tm < 1) ? $line[90] : intval($line[90]) / $tm;
                                        $data_loan = [
                                            'loan_options' => ($line[88] == 'Social Security System Loan') ? '1' : (($line[88] == 'Home Development Mutual Fund Loan') ? '2' : '0'),
                                            'loan_deduction_title' => $line[89],
                                            'monthly_installment' => $line[90],
                                            'loan_deduction_amount' => $m_ins,
                                            'start_date' => (date('d-m-Y', strtotime($line[91])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[91])),
                                            'end_date' => date('d-m-Y', strtotime($line[92])),
                                            'loan_time' => $tm,
                                            'employee_id' => $last_insert_id,
                                            'reason' => $line[93],
                                        ];
                                        if (!empty($data_loan['loan_options'])) {
                                            $this->Employees_model->add_salary_loan_delete($data_loan['loan_options'], $last_insert_id);
                                            $this->Employees_model->add_salary_loan($data_loan);
                                        }
                                    }

                                    // Prepare statutory deduction data
                                    $data_statutory = [
                                        'statutory_options' => ($line[94] == 'Home Development Mutual Fund') ? '3' : (($line[94] == 'Health Insurance Corporation') ? '2' : (($line[94] == 'Social Security System') ? '1' : (($line[94] == 'Withholding Tax on Wages') ? '4' : '0'))),
                                        'deduction_title' => $line[95],
                                        'deduction_amount' => $line[96],
                                        'employee_id' => $last_insert_id,
                                    ];
                                    if (!empty($data_statutory['statutory_options'])) {
                                        $this->Employees_model->add_salary_statutory_deductions_delete($data_statutory['statutory_options'], $last_insert_id);
                                        $this->Employees_model->add_salary_statutory_deductions($data_statutory);
                                    }

                                    // Prepare other deduction data
                                    $data_Of_deduction = [
                                        'employee_id' => $last_insert_id,
                                        'deduction_type_id' => get_deduction_id($line[97]),
                                        'type_id' => ($line[98] == 'Recurring') ? 1 : 2,
                                        'amount' => $line[99],
                                        'from_date' => (date('d-m-Y', strtotime($line[100])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[100])),
                                        'to_date' => date('d-m-Y', strtotime($line[101])),
                                        'created_at' => date('Y-m-d h:i:s'),
                                    ];
                                    if (!empty($data_Of_deduction['deduction_type_id'])) {
                                        $this->Employees_model->add_salary_deduction_delete(get_deduction_id($line[97]), $last_insert_id);
                                        $this->Employees_model->add_salary_deduction($data_Of_deduction);
                                    }

                                    // Prepare other payment data
                                    $data_payment = [
                                        'payments_title' => $line[102],
                                        'payments_amount' => $line[103],
                                        'date' => $line[104],
                                        'ad_hoc_allowance' => $line[105],
                                        'cpf_applicable' => ($line[106] == 'Yes') ? 1 : 0,
                                        'end_date' => $line[107],
                                        'employee_id' => $last_insert_id,
                                    ];
                                    if (!empty($data_payment['payments_title'])) {
                                        $this->Employees_model->add_salary_other_payments_delete($line[102], $last_insert_id);
                                        $this->Employees_model->add_salary_other_payments($data_payment);
                                    }

                                    // Prepare overtime data
                                    if ($line[110]) {
                                        $ot_amount = $this->Company_model->get_overtime_rate($last_insert_id, ($line[109] == 'Amount') ? 2 : 1, $line[110]);
                                        $data_overtime = [
                                            'overtime_type' => ($line[108] == 'Working Day') ? 1 : (($line[108] == 'Non Working Day') ? 2 : 3),
                                            'employee_id' => $last_insert_id,
                                            'overtime_rate_type' => ($line[109] == 'Amount') ? 2 : 1,
                                            'overtime_rate' => $line[110],
                                            'overtime_pay_rate' => $ot_amount,
                                        ];
                                        if (!empty($data_overtime['overtime_type'])) {
                                            $this->Employees_model->add_employee_overtime_rate_delete($data_overtime['overtime_type'], $last_insert_id);
                                            $this->Employees_model->add_employee_overtime_rate($data_overtime, 0);
                                        }
                                    }

                                    // Prepare contribution data
                                    $data_contribution = [
                                        'shgcontribution' => get_contribution_id($line[112]),
                                        'ashgcontribution' => get_contribution_id($line[113]),
                                    ];
                                    if (!empty($data_contribution['shgcontribution']) || !empty($data_contribution['ashgcontribution'])) {
                                        $this->Contribution_fund_model->updateEmployeeContribution($data_contribution, $last_insert_id);
                                    }

                                    // Prepare share options data
                                    $data_Of_share_options = [
                                        'company_id' => get_share_company_id($line[114]),
                                        'employee_id' => $last_insert_id,
                                        'so_scheme' => get_share_option_id($line[115]),
                                        'so_plan' => ($line[116] == 'ESOP') ? 1 : 2,
                                        'date_of_grant' => (date('d-m-Y', strtotime($line[117])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[117])),
                                        'date_of_excercise' => date('d-m-Y', strtotime($line[118])),
                                        'excercise_price' => $line[119],
                                        'price_date_of_excercise' => $line[121],
                                        'no_of_shares' => $line[122],
                                    ];
                                    if ($line[120]) {
                                        $data_Of_share_options['price_date_of_grant'] = $line[120];
                                    }
                                    if (!empty($data_Of_share_options['company_id'])) {
                                        $this->Employees_model->saveEmployeeShareOptions_delete($data_Of_share_options['company_id'], $last_insert_id);
                                        $this->Employees_model->saveEmployeeShareOptions($data_Of_share_options);
                                    }

                                    // Prepare festive bonus data
                                    $data_festive = [
                                        'festive_type' => get_festive_type($line[123]),
                                        'festive_amount' => $line[124],
                                        'currency' => 'Singapore',
                                    ];
                                    if ($data_festive['festive_type']) {
                                        $this->Employees_model->basic_info($data_festive, $last_insert_id);
                                    }

                                    // Prepare productivity data
                                    $data_productivity = [
                                        'productivity_limit' => $line[125],
                                        'productivity_rate' => $line[126],
                                    ];
                                    if ($data_productivity['productivity_limit']) {
                                        $this->Employees_model->basic_info($data_productivity, $last_insert_id);
                                    }
                                } else {
                                    // Add new user to PM system
                                    $pm_result = $this->PmUser_model->savePmUser($pm_data);
                                    $data['user_id'] = $pm_result;
                                    $last_insert_id = $this->Employees_model->add($data);

                                    // Assign leave policy if specified
                                    if ($line[22]) {
                                        $this->Company_model->leave_policy_assign(get_leave_policy_id($line[22]), $last_insert_id);
                                    }

                                    // Save immigration status
                                    $im_data = [
                                        'employee_id' => $last_insert_id,
                                        'immigration_id' => ($line[38] == 'Singapore Citizen') ? 1 : (($line[38] == 'Singapore PR') ? 2 : 3),
                                    ];
                                    if ($line[38]) {
                                        $im_data['issue_date'] = (date('Y-m-d', strtotime($line[39])) == '1970-01-01') ? '' : date('Y-m-d', strtotime($line[39]));
                                    }
                                    $this->Employees_model->saveEmployeeImmigrationStatus($im_data);

                                    // Add immigration document
                                    $immigration_data = [
                                        'document_type_id' => $exce_immi['document_type_id'],
                                        'document_number' => $line[43],
                                        'document_file' => $line[22],
                                        'issue_date' => (date('d-m-Y', strtotime($line[44])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[44])),
                                        'expiry_date' => (date('d-m-Y', strtotime($line[45])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[45])),
                                        'country_id' => $exce_immi['country_id'],
                                        'eligible_review_date' => date('d-m-Y', strtotime($line[46])) == '01-01-1970' ? '' : date('d-m-Y', strtotime($line[46])),
                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y h:i:s'),
                                    ];
                                    if (!empty($immigration_data['document_type_id']) && !empty($immigration_data['document_number'])) {
                                        $this->Employees_model->immigration_info_add($immigration_data);
                                    }

                                    // Add document
                                    $document_data = [
                                        'document_type_id' => $get_document_id,
                                        'date_of_expiry' => (date('d-m-Y', strtotime($line[49])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[49])),
                                        'title' => $line[50],
                                        'description' => $line[51],
                                        'document_file' => '',
                                        'is_alert' => '',
                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y'),
                                    ];
                                    if (!empty($document_data['document_type_id']) && !empty($document_data['title'])) {
                                        $this->Employees_model->document_info_add($document_data);
                                    }

                                    // Add qualification
                                    $qualificaton_data = [
                                        'name' => $line[52],
                                        'education_level_id' => $get_degree_id['education_level_id'],
                                        'from_year' => (date('d-m-Y', strtotime($line[52])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[52])),
                                        'to_year' => $line[53],
                                        'skill_id' => $get_degree_id['skill_id'],
                                        'language_id' => '',
                                        'description' => $line[57],
                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y'),
                                    ];
                                    if (!empty($qualificaton_data['name'])) {
                                        $this->Employees_model->qualification_info_add($qualificaton_data);
                                    }

                                    // Add work experience
                                    $experience_data = [
                                        'company_name' => $line[58],
                                        'post' => (date('d-m-Y', strtotime($line[59])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[59])),
                                        'from_date' => (date('d-m-Y', strtotime($line[60])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[60])),
                                        'to_date' => (date('d-m-Y', strtotime($line[61])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[61])),
                                        'description' => $line[62],
                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y'),
                                    ];
                                    if (!empty($experience_data['company_name'])) {
                                        $this->Employees_model->work_experience_info_add($experience_data);
                                    }

                                    // Add bank account
                                    $bank_account_data = [
                                        'account_title' => $line[63],
                                        'account_number' => $line[64],
                                        'bank_name' => $line[65],
                                        'bank_code' => $line[66],
                                        'bank_branch' => $line[67],
                                        'swift_bic_code' => $line[128],

                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y'),
                                    ];
                                    if (!empty($bank_account_data['account_title'])) {
                                        $this->Employees_model->bank_account_info_add($bank_account_data);
                                    }

                                    // Add contract
                                    $contract_data = [
                                        'contract_type_id' => get_contract_id($line[68]),
                                        'title' => $line[69],
                                        'from_date' => (date('d-m-Y', strtotime($line[70])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[70])),
                                        'to_date' => (date('d-m-Y', strtotime($line[71])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[71])),
                                        'designation_id' => $exce_data['designation_id'],
                                        'description' => $line[73],
                                        'employee_id' => $last_insert_id,
                                        'created_at' => date('d-m-Y'),
                                    ];
                                    if (!empty($contract_data['contract_type_id'])) {
                                        $this->Employees_model->contract_info_add($contract_data);
                                    }

                                    // Add wages
                                    $data_wages = [
                                        'wages_type' => ($line[74] == 'Monthly Payslip') ? 1 : ($line[74] == 'Hourly Payslip' ? 2 : 3),
                                        'basic_salary' => $line[75],
                                        'currency' => $line[76],
                                    ];
                                    if ($data_wages['wages_type']) {
                                        $result = $this->Employees_model->basic_info($data_wages, $last_insert_id);
                                        if ($result) {
                                            $data_wages['user_id'] = $last_insert_id;
                                            $this->Employees_model->add_basic_info($data_wages);
                                        }
                                    }

                                    // Add recurring allowance
                                    $data_allowance = [
                                        'allowance' => get_allowance_id($line[77]),
                                        'allowance_amount' => $line[78],
                                        'cpf_applicable' => ($line[79] == 'Yes') ? 1 : 0,
                                    ];
                                    if (!empty($data_allowance['allowance'])) {
                                        $this->PaymentDeduction_Model->employee_recurring_allowance($data_allowance, $last_insert_id);
                                    }

                                    // Add ad-hoc allowance
                                    $data_adhoc = [
                                        'allowance' => get_allowance_id($line[80]),
                                        'allowance_amount' => $line[81],
                                        'allowance_month' => date('d-m-Y', strtotime('01-'.$line[82])),
                                        'cpf_applicable' => ($line[83] == 'Yes') ? 1 : 0,
                                    ];
                                    if (!empty($data_adhoc['allowance'])) {
                                        $this->PaymentDeduction_Model->updateEmployeeAllowance($data_adhoc, $last_insert_id);
                                    }

                                    // Add commission
                                    $commission_data = [
                                        'commission_type' => get_commission_id($line[84]),
                                        'commission_date' => (date('d-m-Y', strtotime($line[85])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[85])),
                                        'commission_amount' => $line[86],
                                        'employee_id' => $last_insert_id,
                                        'remark' => $line[87],
                                    ];
                                    if (!empty($commission_data['commission_type'])) {
                                        $this->Employees_model->add_salary_commissions($commission_data);
                                    }

                                    // Add loan
                                    if (!empty($line[91]) && !empty($line[92])) {
                                        $tm = $this->Employees_model->get_month_diff($line[91], $line[92]);
                                        $m_ins = ($tm < 1) ? $line[90] : intval($line[90]) / $tm;
                                        $data_loan = [
                                            'loan_options' => ($line[88] == 'Social Security System Loan') ? '1' : (($line[88] == 'Home Development Mutual Fund Loan') ? '2' : '0'),
                                            'loan_deduction_title' => $line[89],
                                            'monthly_installment' => $line[90],
                                            'loan_deduction_amount' => $m_ins,
                                            'start_date' => (date('d-m-Y', strtotime($line[91])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[91])),
                                            'end_date' => (date('d-m-Y', strtotime($line[92])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[92])),
                                            'loan_time' => $tm,
                                            'employee_id' => $last_insert_id,
                                            'reason' => $line[93],
                                        ];
                                        if (!empty($data_loan['loan_options'])) {
                                            $this->Employees_model->add_salary_loan($data_loan);
                                        }
                                    }

                                    // Add statutory deductions
                                    $data_statutory = [
                                        'statutory_options' => ($line[94] == 'Home Development Mutual Fund') ? '3' : (($line[94] == 'Health Insurance Corporation') ? '2' : (($line[94] == 'Social Security System') ? '1' : (($line[94] == 'Withholding Tax on Wages') ? '4' : '0'))),
                                        'deduction_title' => $line[95],
                                        'deduction_amount' => $line[96],
                                        'employee_id' => $last_insert_id,
                                    ];
                                    if (!empty($data_statutory['statutory_options'])) {
                                        $this->Employees_model->add_salary_statutory_deductions($data_statutory);
                                    }

                                    // Add other deductions
                                    $data_Of_deduction = [
                                        'employee_id' => $last_insert_id,
                                        'deduction_type_id' => get_deduction_id($line[97]),
                                        'type_id' => ($line[98] == 'Recurring') ? 1 : 2,
                                        'amount' => $line[99],
                                        'from_date' => (date('d-m-Y', strtotime($line[100])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[100])),
                                        'to_date' => (date('d-m-Y', strtotime($line[101])) == '01-01-1970') ? '' : date('d-m-Y', strtotime($line[101])),
                                        'created_at' => date('Y-m-d h:i:s'),
                                    ];
                                    if (!empty($data_Of_deduction['deduction_type_id'])) {
                                        $this->Employees_model->add_salary_deduction($data_Of_deduction);
                                    }

                                    // Add other payments
                                    $data_payment = [
                                        'payments_title' => $line[102],
                                        'payments_amount' => $line[103],
                                        'date' => $line[104],
                                        'ad_hoc_allowance' => $line[105],
                                        'cpf_applicable' => ($line[106] == 'Yes') ? 1 : 0,
                                        'end_date' => $line[107],
                                        'employee_id' => $last_insert_id,
                                    ];
                                    if (!empty($data_payment['payments_title'])) {
                                        $this->Employees_model->add_salary_other_payments($data_payment);
                                    }

                                    // Add overtime
                                    if ($line[110]) {
                                        $ot_amount = $this->Company_model->get_overtime_rate($last_insert_id, ($line[109] == 'Amount') ? 2 : 1, $line[110]);
                                        $data_overtime = [
                                            'overtime_type' => ($line[108] == 'Working Day') ? 1 : (($line[108] == 'Non Working Day') ? 2 : 3),
                                            'employee_id' => $last_insert_id,
                                            'overtime_rate_type' => ($line[109] == 'Amount') ? 2 : 1,
                                            'overtime_rate' => $line[110],
                                            'overtime_pay_rate' => $ot_amount,
                                        ];
                                        if (!empty($data_overtime['overtime_type'])) {
                                            $this->Employees_model->add_employee_overtime_rate($data_overtime, 0);
                                        }
                                    }

                                    // Add contributions
                                    $data_contribution = [
                                        'shgcontribution' => get_contribution_id($line[112]),
                                        'ashgcontribution' => get_contribution_id($line[113]),
                                    ];
                                    if (!empty($data_contribution['shgcontribution']) || !empty($data_contribution['ashgcontribution'])) {
                                        $this->Contribution_fund_model->updateEmployeeContribution($data_contribution, $last_insert_id);
                                    }

                                    // Add share options
                                    $data_Of_share_options = [
                                        'company_id' => get_share_company_id($line[114]),
                                        'employee_id' => $last_insert_id,
                                        'so_scheme' => get_share_option_id($line[115]),
                                        'so_plan' => ($line[116] == 'ESOP') ? 1 : 2,
                                        'date_of_grant' => date('d-m-Y', strtotime($line[117])) == '01-01-1970' ? '' : date('d-m-Y', strtotime($line[117])),
                                        'date_of_excercise' => date('d-m-Y', strtotime($line[118])) == '01-01-1970' ? '' : date('d-m-Y', strtotime($line[118])),
                                        'excercise_price' => $line[119],
                                        'price_date_of_excercise' => $line[121],
                                        'no_of_shares' => $line[122],
                                    ];
                                    if ($line[120]) {
                                        $data_Of_share_options['price_date_of_grant'] = $line[120];
                                    }
                                    if (!empty($data_Of_share_options['company_id'])) {
                                        $this->Employees_model->saveEmployeeShareOptions($data_Of_share_options);
                                    }

                                    // Add festive bonus
                                    $data_festive = [
                                        'festive_type' => get_festive_type($line[123]),
                                        'festive_amount' => $line[124],
                                        'currency' => 'Singapore',
                                    ];
                                    if ($data_festive['festive_type']) {
                                        $this->Employees_model->basic_info($data_festive, $last_insert_id);
                                    }

                                    // Add productivity data
                                    $data_productivity = [
                                        'productivity_limit' => $line[125],
                                        'productivity_rate' => $line[126],
                                    ];
                                    if ($data_productivity['productivity_limit']) {
                                        $this->Employees_model->basic_info($data_productivity, $last_insert_id);
                                    }
                                }
                            }

                            // Close the CSV file
                            fclose($csvFile);

                            // Set success message
                            $Return['result'] = $this->lang->line('xin_success_attendance_import');
                        }
                    } else {
                        $Return['error'] = $this->lang->line('xin_error_not_employee_import');
                    }
                } else {
                    $Return['error'] = $this->lang->line('xin_error_invalid_file');
                }
            }

            // Output response (with error or success message)
            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $this->output($Return);
            exit;
        }
    }

    // Validate and add info in database
    public function import_attendance()
    {
        if ($this->input->post('is_ajax') == '3') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            // validate whether uploaded file is a csv file
            $csvMimes = ['text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain'];

            if (empty($_FILES['file']['name'])) {
                $Return['error'] = $this->lang->line('xin_attendance_allowed_size');
            } else {
                if (in_array($_FILES['file']['type'], $csvMimes)) {
                    if (is_uploaded_file($_FILES['file']['tmp_name'])) {
                        // check file size
                        if (filesize($_FILES['file']['tmp_name']) > 512000) {
                            $Return['error'] = $this->lang->line('xin_error_attendance_import_size');
                        } else {
                            // open uploaded csv file with read only mode
                            $csvFile = fopen($_FILES['file']['tmp_name'], 'r');

                            // skip first line
                            fgetcsv($csvFile);

                            // parse data from csv file line by line
                            while (($line = fgetcsv($csvFile)) !== false) {
                                $attendance_date = $line[1];
                                $clock_in = $line[2];
                                $clock_out = $line[3];
                                $clock_in2 = $attendance_date.' '.$clock_in;
                                $clock_out2 = $attendance_date.' '.$clock_out;

                                // total work
                                $total_work_cin = new DateTime($clock_in2);
                                $total_work_cout = new DateTime($clock_out2);

                                $interval_cin = $total_work_cout->diff($total_work_cin);
                                $hours_in = $interval_cin->format('%h');
                                $minutes_in = $interval_cin->format('%i');
                                $total_work = $hours_in.':'.$minutes_in;

                                $user = $this->Xin_model->read_user_by_employee_id($line[0]);
                                if (!is_null($user)) {
                                    $user_id = $user[0]->user_id;
                                } else {
                                    $user_id = '0';
                                }

                                $data = [
                                    'employee_id' => $user_id,
                                    'attendance_date' => $attendance_date,
                                    'clock_in' => $clock_in2,
                                    'clock_out' => $clock_out2,
                                    'time_late' => $clock_in2,
                                    'total_work' => $total_work,
                                    'early_leaving' => $clock_out2,
                                    'overtime' => $clock_out2,
                                    'attendance_status' => 'Present',
                                    'clock_in_out' => '0',
                                ];
                                $result = $this->Timesheet_model->add_employee_attendance($data);
                            }
                            // close opened csv file
                            fclose($csvFile);

                            $Return['result'] = $this->lang->line('xin_success_attendance_import');
                        }
                    } else {
                        $Return['error'] = $this->lang->line('xin_error_not_attendance_import');
                    }
                } else {
                    $Return['error'] = $this->lang->line('xin_error_invalid_file');
                }
            } // file empty

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $this->output($Return);
            exit;
        }
    }

    // Validate and add info in database
    public function import_leads()
    {
        if ($this->input->post('is_ajax') == '3') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            // validate whether uploaded file is a csv file
            $csvMimes = ['text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain'];

            if ($_FILES['file']['name'] === '') {
                $Return['error'] = $this->lang->line('xin_employee_imp_allowed_size');
            } else {
                if (in_array($_FILES['file']['type'], $csvMimes)) {
                    if (is_uploaded_file($_FILES['file']['tmp_name'])) {
                        // check file size
                        if (filesize($_FILES['file']['tmp_name']) > 2000000) {
                            $Return['error'] = $this->lang->line('xin_error_employees_import_size');
                        } else {
                            // open uploaded csv file with read only mode
                            $csvFile = fopen($_FILES['file']['tmp_name'], 'r');

                            // skip first line
                            fgetcsv($csvFile);
                            // parse data from csv file line by line
                            while (($line = fgetcsv($csvFile)) !== false) {
                                $options = ['cost' => 12];
                                $password_hash = password_hash($line[2], PASSWORD_BCRYPT, $options);
                                $data = [
                                    'name' => $line[0],
                                    'email' => $line[1],
                                    'client_password' => $password_hash,
                                    'contact_number' => $line[3],
                                    'company_name' => $line[4],
                                    'website_url' => $line[5],
                                    'address_1' => $line[6],
                                    'address_2' => $line[7],
                                    'city' => $line[8],
                                    'state' => $line[9],
                                    'zipcode' => $line[10],
                                    'country' => $line[11],
                                    'is_active' => 1,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'is_changed' => '0',
                                    'client_profile' => '',
                                ];
                                $this->Clients_model->add_lead($data);
                            }
                            // close opened csv file
                            fclose($csvFile);

                            $Return['result'] = $this->lang->line('xin_success_leads_import');
                        }
                    } else {
                        $Return['error'] = $this->lang->line('xin_error_not_leads_import');
                    }
                } else {
                    $Return['error'] = $this->lang->line('xin_error_invalid_file');
                }
            } // file empty

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $this->output($Return);
            exit;
        }
    }
}
