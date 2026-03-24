<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Smalot\PdfParser\Parser;

class CpfPdfImport extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('CpfRate_model');
        $this->load->model('Xin_model');
        $this->load->model('CpfSetting_model');
    }

    public function index()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = "CPF Rate";
        $data['breadcrumbs'] = "CPF";
        $data['path_url'] = 'cpf_rate';

        $role_resources_ids = $this->Xin_model->user_role_resource();
        $data['year'] = $year = $this->input->get("year") ?: date("Y");
        $data['type'] = $type = $this->input->get('type') ?? 'FULL';
        $data['rates'] = $this->CpfRate_model->listAll((int)$year, $type);
        $data['setting'] =  $setting = $this->CpfSetting_model->getByYear($year);
        if (in_array('61', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/settings/cpf_rate", $data, TRUE);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }


    public function save()
    {
        $id = $this->input->post('id');

        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            return;
        }

        // Collect all fields into $data[]
        $data = [
            'cpf_year'         => $this->input->post('cpf_year'),
            'age_from'         => $this->input->post('age_from'),
            'age_to'           => $this->input->post('age_to'),
            'wage_from'        => $this->input->post('wage_from'),
            'wage_to'          => $this->input->post('wage_to'),
            'total_formula'    => $this->input->post('total_formula'),
            'employee_formula' => $this->input->post('employee_formula'),
            'ow_cap'           => $this->input->post('ow_cap'),
            'max_total'        => $this->input->post('max_total'),
            'max_employee'     => $this->input->post('max_employee'),
        ];

        // Remove null empty fields so nulls don’t overwrite
        // $data = array_filter($data, fn($v) => $v !== "");

        $updated = $this->CpfRate_model->updateRate($id, $data);

        echo json_encode(['success' => $updated ? true : false]);
    }


    // public function update_ceiling()
    // {
    //     $data = [
    //         'OW_CEILING'        => $this->input->post('ow'),
    //         'AW_ANNUAL_CEILING' => $this->input->post('aw'),
    //     ];
    //     $updated = $this->db->where('setting_id', 1)->update('xin_system_setting', $data);

    //     echo json_encode(['success' => $updated ? true : false]);
    // }


    public function clone_year()
    {
        $from = (int)$this->input->post('from_year');
        $to   = (int)$this->input->post('to_year');

        if (!$from || !$to || $to <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid year']);
            return;
        }

        if ($from == $to) {
            echo json_encode(['success' => false, 'message' => 'Source and target year cannot be same']);
            return;
        }

        // Check if target year already exists
        if ($this->CpfRate_model->yearExists($to)) {
            echo json_encode([
                'success' => false,
                'message' => "CPF rates for year $to already exist"
            ]);
            return;
        }

        $cloned = $this->CpfRate_model->cloneYear($from, $to);

        echo json_encode(['success' => $cloned]);
    }

    public function save_ceiling()
    {
        $year = (int)$this->input->post('year');
        $ow   = (float)$this->input->post('ow');
        $aw   = (float)$this->input->post('aw');

        if (!$year || !$ow || !$aw) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid input'
            ]);
            return;
        }

        $this->load->model('CpfSetting_model');

        $exists = $this->CpfSetting_model->exists($year);

        if ($exists) {
            $this->CpfSetting_model->update($year, $ow, $aw);
            echo json_encode([
                'success' => true,
                'message' => "Ceiling updated for year {$year}"
            ]);
        } else {
            $this->CpfSetting_model->insert($year, $ow, $aw);
            echo json_encode([
                'success' => true,
                'message' => "Ceiling added for year {$year}"
            ]);
        }
    }
}
