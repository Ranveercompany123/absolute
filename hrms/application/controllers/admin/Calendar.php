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

class Calendar extends MY_Controller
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
        $this->load->model('Timesheet_model');
        $this->load->model('Travel_model');
        $this->load->model('Training_model');
        $this->load->model('Project_model');
        $this->load->model('Goal_tracking_model');
        $this->load->model('Events_model');
        $this->load->model('Meetings_model');
        $this->load->model('Trainers_model');
        $this->load->model('Department_model');
        $this->load->model('Clients_model');
    }

    // Logout from admin page
    public function hr()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->lang->line('xin_hr_calendar_title').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_hr_calendar_title');
        $data['path_url'] = 'log';
        $data['all_holidays'] = $this->Timesheet_model->get_holidays_calendar();
        $data['all_leaves_request_calendar'] = $this->Timesheet_model->get_leaves_request_calendar();
        $data['all_upcoming_birthday'] = $this->Xin_model->employees_upcoming_birthday();
        $data['all_travel_request'] = $this->Travel_model->get_travel();
        $data['all_training'] = $this->Training_model->get_training();
        $data['all_projects'] = $this->Project_model->get_projects();
        $data['all_tasks'] = $this->Timesheet_model->get_tasks();
        $data['all_goals'] = $this->Goal_tracking_model->get_goal_tracking();
        $data['all_events'] = $this->Events_model->get_events();
        $data['all_employees'] = $this->Xin_model->all_employees();
        $data['all_meetings'] = $this->Meetings_model->get_meetings();
        $data['get_all_companies'] = $this->Xin_model->get_companies();
        $data['all_clients'] = $this->Clients_model->get_all_clients();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('95', $role_resources_ids)) {
            $data['subview'] = $this->load->view('admin/calendar/calendar_hr', $data, true);
            $this->load->view('admin/layout/layout_main', $data); // page load
        } else {
            redirect('admin/dashboard');
        }
    }

    public function add_calanderholiday_auto_check()
    {
        $url = 'https://data.gov.sg/api/action/datastore_search?resource_id=d_149b61ad0a22f61c09dc80f2df5bbec8';

        $cacheFile = APPPATH.'cache/holidays.json';
        $cacheTime = 86400; // 24 घंटे

        $response = false;

        // 🔹 Try API call
        $response = @file_get_contents($url);

        // 🔹 अगर API fail हो जाए → cache use करो
        if ($response === false) {
            if (file_exists($cacheFile)) {
                $response = file_get_contents($cacheFile);
            } else {
                exit('API Error + No Cache Available');
            }
        } else {
            // API success → cache save करो
            file_put_contents($cacheFile, $response);
        }

        $data = json_decode($response, true);

        // Prepare and insert data
        if (!empty($data['result']['records'])) {
            $company = $this->Xin_model->all_companies_dash();
            foreach ($data['result']['records'] as $event) {
                foreach ($company as $c) {
                    $check_company_holidays = $this->Timesheet_model->check_company_holidays($c->company_id, $event['holiday'], date('Y'));
                    if ($c->country == 195 && count($check_company_holidays->result()) == 0) {
                        $data = [
                            'company_id' => $c->company_id,
                            'start_date' => date('d-m-Y', strtotime($event['date'])),
                            'end_date' => date('d-m-Y', strtotime($event['date'])),
                            'event_name' => $event['holiday'],
                            'is_publish' => 1,
                        ];

                        $this->Timesheet_model->add_holiday_record($data);
                    }
                }
            }
        }
        // echo json_encode(11);
    }

    // Validate and add info in database
    public function add_calendar_events()
    {
        if ($this->input->post('add_type') == 'holiday') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = ['result' => '', 'error' => '', 'csrf_hash' => ''];
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            $start_date = $this->input->post('start_date');
            $end_date = $this->input->post('end_date');
            $description = $this->input->post('description');
            $st_date = strtotime($start_date);
            $ed_date = strtotime($end_date);
            $qt_description = htmlspecialchars(addslashes($description), ENT_QUOTES);

            /* Server side PHP input validation */
            if ($this->input->post('company_id') === '') {
                $Return['error'] = $this->lang->line('error_company_field');
            } elseif ($this->input->post('event_name') === '') {
                $Return['error'] = $this->lang->line('xin_error_event_name');
            } elseif ($this->input->post('start_date') === '') {
                $Return['error'] = $this->lang->line('xin_error_start_date');
            } elseif ($this->input->post('end_date') === '') {
                $Return['error'] = $this->lang->line('xin_error_end_date');
            } elseif ($st_date > $ed_date) {
                $Return['error'] = $this->lang->line('xin_error_start_end_date');
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $data = [
                'event_name' => $this->input->post('event_name'),
                'company_id' => $this->input->post('company_id'),
                'description' => $qt_description,
                'start_date' => $this->input->post('start_date'),
                'end_date' => $this->input->post('end_date'),
                'festival_season' => $this->input->post('festival_season'),
                'is_publish' => $this->input->post('is_publish'),
                'created_at' => date('Y-m-d'),
                'by_calendar' => 1,
            ];
            $result = $this->Timesheet_model->add_holiday_record($data);

            if ($result == true) {
                $row = $this->db->select('*')->limit(1)->order_by('holiday_id', 'DESC')->get('xin_holidays')->row();
                $Return['result'] = $this->lang->line('xin_holiday_added');
                $Return['re_last_id'] = $row->holiday_id;
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
            exit;
        }
    }

    // add record of event/meeting/tasks/projects....
    public function add_cal_record()
    {
        $data['title'] = $this->Xin_model->site_title();
        $record = $this->input->get('record');
        $data = [
            'all_companies' => $this->Xin_model->get_companies(),
            'get_all_companies' => $this->Xin_model->get_companies(),
            'all_employees' => $this->Xin_model->all_employees(),
            'all_tracking_types' => $this->Goal_tracking_model->all_tracking_types(),
            'all_leave_types' => $this->Timesheet_model->all_leave_types(),
            'travel_arrangement_types' => $this->Travel_model->travel_arrangement_types(),
            'all_trainers' => $this->Trainers_model->all_trainers(),
            'all_training_types' => $this->Training_model->all_training_types(),
        ];
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            if ($record == 0) {
                $this->load->view('admin/calendar/options/dialog_add_holiday', $data);
            } elseif ($record == 1) {
                $this->load->view('admin/calendar/options/dialog_add_leave', $data);
            } elseif ($record == 2) {
                $this->load->view('admin/calendar/options/dialog_add_travel', $data);
            } elseif ($record == 3) {
                $this->load->view('admin/calendar/options/dialog_add_training', $data);
            } elseif ($record == 4) {
                $this->load->view('admin/calendar/options/dialog_add_project', $data);
            } elseif ($record == 5) {
                $this->load->view('admin/calendar/options/dialog_add_task', $data);
            } elseif ($record == 6) {
                $this->load->view('admin/calendar/options/dialog_add_events', $data);
            } elseif ($record == 7) {
                $this->load->view('admin/calendar/options/dialog_add_meetings', $data);
            } elseif ($record == 8) {
                $this->load->view('admin/calendar/options/dialog_add_goal', $data);
            } elseif ($record == 9) {
                $this->load->view('admin/calendar/options/dialog_add_events', $data);
            } elseif ($record == 10) {
                $this->load->view('admin/calendar/options/dialog_add_events', $data);
            } elseif ($record == 11) {
                $this->load->view('admin/calendar/options/dialog_add_meetings', $data);
            }
        } else {
            redirect('admin/');
        }
    }
}
