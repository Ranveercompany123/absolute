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

class Claim extends MY_Controller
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
        $this->load->model('Employees_model');
    }

    public function claim_list()
    {
        // set data
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/claim/claim', $data);
        } else {
            redirect('admin/');
        }
        $role_resources_ids = $this->Xin_model->user_role_resource();

        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));
        $employee_re = $this->input->get('employee_id');
        $company_id_re = $this->input->get('company_id');
        $status_re = $this->input->get('status');
        $date_range = $this->input->get('from_date');
        $data_array_re = [
            'employee_id' => $employee_re,
            'company_id' => $company_id_re,
            'status' => $status_re,
        ];
        if ($date_range) {
            $data_array_re['date_range'] = date('d-m-Y', strtotime($date_range));
        }

        $emp_claim = $this->Employees_model->getEmployeeClaim_all($data_array_re);
        $status_btn = '';
        $data = [];

        foreach ($emp_claim->result() as $el) {
            $action = '<span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_edit').'"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".edit-modal-data" data-field_id="'.$el->claim_id.'" data-field_type="employee_claim"><span class="fa fa-pencil"></span></button></span><span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_delete').'"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="'.$el->claim_id.'" data-token_type="employee_claim"><span class="fa fa-trash"></span></button></span>';
            $approval = '<button type="button" class="btn btn-primary status_btn btn-sm m-1 p-2" data-id="'.$el->claim_id.'" data-val="1" data-user="'.$el->employee_id.'">Approve</button>';
            $rejecte = '<button type="button" class="btn btn-danger status_btn btn-sm m-1 p-2" data-id="'.$el->claim_id.'" data-val="2" data-user="'.$el->employee_id.'">Reject</button>';
            if ($el->status == 0) {
                $status = 'Pending';
            } elseif ($el->status == 1) {
                $status = 'Approved';
            } else {
                $status = 'Rejected';
            }
            // print_r($role_resources_ids);die;
            if (in_array('374', $role_resources_ids)) {
                if ($el->status == 0) {
                    $status_btn = $approval;
                } elseif ($el->status == 1) {
                    $status_btn = $rejecte.''.$approval;
                } else {
                    $status_btn = $approval.''.$rejecte;
                }
            }

            $data[] = [
                $action,
                $status_btn,
                $el->c_name,
                $el->first_name.' '.$el->last_name,
                $el->name,
                number_format($el->amount, 2),
                $el->date,
                '<span data-toggle="tooltip" data-placement="top" title="Download"><a href="'.site_url().'admin/download?type=claim&filename='.$el->attachment.'"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" title="'.$this->lang->line('xin_download').'"><i class="fa fa-download"></i></button></a></span>',
                $status,
            ];
        }

        $output = [
            'draw' => $draw,
            'recordsTotal' => $emp_claim->num_rows(),
            'recordsFiltered' => $emp_claim->num_rows(),
            'data' => $data,
        ];
        echo json_encode($output);
        exit;
    }

    // leave calendar
    public function index()
    {
        $session = $this->session->userdata('username');

        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = 'Claim List | '.$this->Xin_model->site_title();
        $data['all_employees'] = $this->Xin_model->all_employees();
        $data['claim_types'] = $this->Xin_model->get_all_claims();

        $data['get_all_companies'] = $this->Xin_model->get_companies();
        $data['breadcrumbs'] = 'Claim';
        $role_resources_ids = $this->Xin_model->user_role_resource();
        $data['path_url'] = 'claim';
        // reports to
        $reports_to = get_reports_team_data($session['user_id']);
        if (in_array('46', $role_resources_ids) || $reports_to > 0) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view('admin/claim/claim', $data, true);
                $this->load->view('admin/layout/layout_main', $data); // page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }

    // claim
    public function add_claim()
    {
        if ($this->input->post('type') == 'employee_claim_form') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            $claim_type = $this->input->post('claim_type');
            if ($this->input->post('company_id') === '') {
                $Return['error'] = 'Please select Company';
            } elseif ($this->input->post('employee_id') === '') {
                $Return['error'] = 'Please select Employee';
            } elseif ($this->input->post('claim_type') === '') {
                $Return['error'] = 'Please select Claim type';
            } elseif ($this->input->post('amount') === '') {
                $Return['error'] = 'Please enter no of Claim Amount';
            } elseif ($this->input->post('amount') !== '' && !preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $this->input->post('amount'))) {
                $Return['error'] = 'Entered Amount is not correct';
            } elseif ($this->input->post('date') === '') {
                $Return['error'] = 'Please Select Date';
            } elseif ($_FILES['attachment']['size'] == 0 && null == $this->input->post('attachment')) {
                $Return['error'] = 'Please Select File';
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $fname = '';
            if (is_uploaded_file($_FILES['attachment']['tmp_name'])) {
                // checking image type
                $allowed = ['png', 'jpg', 'jpeg', 'pdf', 'gif'];
                $filename = $_FILES['attachment']['name'];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);

                if (in_array($ext, $allowed)) {
                    $tmp_name = $_FILES['attachment']['tmp_name'];
                    $profile = 'uploads/claim/';
                    $set_img = base_url().'uploads/claim/';
                    // basename() may prevent filesystem traversal attacks;
                    // further validation/sanitation of the filename may be appropriate
                    $name = basename($_FILES['attachment']['name']);
                    $newfilename = 'claim_'.round(microtime(true)).'.'.$ext;
                    move_uploaded_file($tmp_name, $profile.$newfilename);
                    $fname = $newfilename;
                } else {
                    $Return['error'] = $this->lang->line('xin_employee_picture_type');
                }
            }

            $data = [
                'claim_type_id' => $claim_type,
                'employee_id' => $this->input->post('employee_id'),
                'company_id' => $this->input->post('company_id'),

                'amount' => $this->input->post('amount'),
                'claim_description' => $this->input->post('claim_description'),

                'date' => $this->input->post('date'),
                'attachment' => $fname,
                'status' => 0,
            ];

            $result = $this->Employees_model->setEmployeeClaim($data);

            if ($result == true) {
                $Return['result'] = 'Employee Claim updated successfully!';
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }

            $this->output($Return);
            exit;
        }
    }

    public function dialog_employee_claim()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->input->get('field_id');
        $result = $this->Employees_model->read_employee_claim_information($id);
        $data = [
            'all_employees' => $this->Xin_model->all_employees(),
            'claim_types' => $this->Xin_model->get_all_claims(),

            'get_all_companies' => $this->Xin_model->get_companies(),
            'claim_id' => $result[0]->claim_id,
            'company_id' => $result[0]->company_id,
            'employee_id' => $result[0]->employee_id,
            'claim_type_id' => $result[0]->claim_type_id,
            'claim_type_name' => $result[0]->name,
            'claim_description' => $result[0]->claim_description,
            'amount' => $result[0]->amount,
            'claim_types' => $this->Xin_model->get_all_claims(),
            'date' => $result[0]->date,
            'attachment' => $result[0]->attachment,
            'status' => $result[0]->status,
        ];
        if (!empty($session)) {
            $this->load->view('admin/claim/edit_claim', $data);
        } else {
            redirect('admin/');
        }
    }

    public function claim_status()
    {
        if ($this->input->post('type') == 'claim_status') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            $employee_id = $this->input->post('user');
            $claim_type = $this->input->post('key');

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $data = [
                'status' => $this->input->post('key'),
            ];
            $claim_id = $this->input->post('id');

            $result = $this->Employees_model->claim_info_update($data, $claim_id, $employee_id);
            if ($result == true) {
                $Return['result'] = 'Claim Updated.';
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
            exit;
        }
    }

    // delete  record
    public function delete_claim()
    {
        if ($this->input->post('form') == 'delete_record') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            $id = $this->uri->segment(4);
            $result = $this->Employees_model->read_employee_claim_information($id);
            if (isset($result[0]->attachment)) {
                $imagePath = FCPATH.'uploads/claim/'.$result[0]->attachment;

                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            $result_res = $this->Employees_model->delete_claim_record($id);
            if ($id) {
                $Return['result'] = 'Claim Delete ';
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
        }
    }

    public function e_claim_info()
    {
        if ($this->input->post('type') == 'e_claim_info') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            $claim_type = $this->input->post('claim_type');
            if ($this->input->post('company_id') === '') {
                $Return['error'] = 'Please select Company';
            } elseif ($this->input->post('employee_id') === '') {
                $Return['error'] = 'Please select Employee';
            } elseif ($this->input->post('claim_type') === '') {
                $Return['error'] = 'Please select Claim type';
            } elseif ($this->input->post('claim_year') === '') {
                $Return['error'] = 'Please select year';
            } elseif ($this->input->post('amount') === '') {
                $Return['error'] = 'Please enter no of Claim days';
            } elseif ($this->input->post('amount') !== '' && !preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $this->input->post('amount'))) {
                $Return['error'] = 'Entered Amount is not correct';
            } elseif ($this->input->post('date') == '') {
                $Return['error'] = 'Please Select Date';
            }
            if ($Return['error'] != '') {
                $this->output($Return);
            }
            $result = $this->Employees_model->read_employee_claim_information($this->input->post('claim_id'));
            $fname = $result[0]->attachment;
            if (is_uploaded_file($_FILES['attachment']['tmp_name'])) {
                unlink('uploads/claim/'.$result[0]->attachment);
                // checking image type
                $allowed = ['png', 'jpg', 'jpeg', 'pdf', 'gif'];
                $filename = $_FILES['attachment']['name'];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                if (in_array($ext, $allowed)) {
                    $tmp_name = $_FILES['attachment']['tmp_name'];
                    $profile = 'uploads/claim/';
                    $newfilename = 'claim_'.round(microtime(true)).'.'.$ext;
                    move_uploaded_file($tmp_name, $profile.$newfilename);
                    $fname = $newfilename;
                } else {
                    $Return['error'] = $this->lang->line('xin_employee_picture_type');
                }
            }
            $data = [
                'claim_type_id' => $claim_type,
                'employee_id' => $this->input->post('employee_id'),
                'company_id' => $this->input->post('company_id'),
                'amount' => $this->input->post('amount'),
                'claim_description' => $this->input->post('claim_description'),
                'date' => $this->input->post('date'),
                'status' => $this->input->post('status'),
                'attachment' => $fname,
            ];
            $claim_id = $this->input->post('claim_id');
            $employee_id = $this->input->post('employee_id');
            $result = $this->Employees_model->claim_info_update_module($data, $claim_id);
            // print_r($this->db->last_query());die;
            if ($result == true) {
                $Return['result'] = 'Claim Updated.';
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
            exit;
        }
    }

    public function get_leave_employees()
    {
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->uri->segment(4);

        $data = [
            'company_id' => $id,
        ];
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view('admin/timesheet/get_leave_employees', $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get('draw'));
        $start = intval($this->input->get('start'));
        $length = intval($this->input->get('length'));
    }
}
