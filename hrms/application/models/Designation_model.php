<?php

defined('BASEPATH') or exit('No direct script access allowed');
class designation_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_designations()
    {
        return $this->db->get('xin_designations');
    }

    public function read_designation_information($id)
    {
        $sql = 'SELECT * FROM xin_designations WHERE designation_id = ?';
        $binds = [$id];
        $query = $this->db->query($sql, $binds);

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return null;
        }
    }

    public function read_sub_department_information($id)
    {
        $sql = 'SELECT * FROM xin_sub_departments WHERE sub_department_id = ?';
        $binds = [$id];
        $query = $this->db->query($sql, $binds);

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return null;
        }
    }

    public function get_all_pairs()
    {
        $result = $this->db->get('xin_designations')->result();
        $pairs = [];
        foreach ($result as $row) {
            $key = $row->company_id.'-'.$row->department_id.'-'.$row->designation_name;
            $pairs[$key] = $row->designation_id;
        }

        return $pairs;
    }

    public function get_all_pairs_sub_departments()
    {
        $result = $this->db->get('xin_sub_departments')->result();
        $pairs = [];
        foreach ($result as $row) {
            $key = $row->department_id.'-'.$row->department_name;
            $pairs[$key] = $row->sub_department_id;
        }

        return $pairs;
    }

    public function get_all_pairs_office_departments()
    {
        $result = $this->db->get('xin_office_shift')->result();
        $pairs = [];
        foreach ($result as $row) {
            $key = $row->company_id.'-'.$row->shift_name;
            $pairs[$key] = $row->office_shift_id;
        }

        return $pairs;
    }

    public function get_all_role()
    {
        $result = $this->db->get('xin_user_roles')->result();
        $pairs = [];
        foreach ($result as $row) {
            $key = $row->role_name;
            $pairs[$key] = $row->role_id;
        }

        return $pairs;
    }

    public function get_all_document()
    {
        $result = $this->db->get('xin_document_type')->result();
        $pairs = [];
        foreach ($result as $row) {
            $key = $row->document_type;
            $pairs[$key] = $row->document_type_id;
        }

        return $pairs;
    }

    public function get_all_country()
    {
        $result = $this->db->get('xin_countries')->result();
        $pairs = [];
        foreach ($result as $row) {
            $key = $row->country_name;
            $pairs[$key] = $row->country_id;
        }

        return $pairs;
    }

    public function get_all_degrees()
    {
        $result = $this->db->get('xin_qualification_education_level')->result();
        $pairs = [];
        foreach ($result as $row) {
            $key = $row->name;
            $pairs[$key] = $row->education_level_id;
        }

        return $pairs;
    }

    public function get_all_skills()
    {
        $result = $this->db->get('xin_qualification_skill')->result();
        $pairs = [];
        foreach ($result as $row) {
            $key = $row->name;
            $pairs[$key] = $row->skill_id;
        }

        return $pairs;
    }

    public function get_all_Language()
    {
        $result = $this->db->get('xin_qualification_language')->result();
        $pairs = [];
        foreach ($result as $row) {
            $key = $row->name;
            $pairs[$key] = $row->language_id;
        }

        return $pairs;
    }

    public function insert_sub_department($data)
    {
        $this->db->insert('xin_sub_departments', $data);

        return $this->db->insert_id();
    }

    public function insert_degree($data)
    {
        $this->db->insert('xin_qualification_education_level', $data);

        return $this->db->insert_id();
    }

    public function insert_skill($data)
    {
        $this->db->insert('xin_qualification_skill', $data);

        return $this->db->insert_id();
    }

    public function insert_language($data)
    {
        $this->db->insert('xin_qualification_language', $data);

        return $this->db->insert_id();
    }

    public function insert_document($data)
    {
        $this->db->insert('xin_document_type', $data);

        return $this->db->insert_id();
    }

    public function insert_country($data)
    {
        $this->db->insert('xin_countries', $data);

        return $this->db->insert_id();
    }

    public function insert($data)
    {
        $this->db->insert('xin_designations', $data);

        return $this->db->insert_id();
    }

    public function office_shift_add($data)
    {
        $this->db->insert('xin_office_shift', $data);

        return $this->db->insert_id();
    }

    // Function to add record in table
    public function add($data)
    {
        $this->db->insert('xin_designations', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    // Function to Delete selected record from table
    public function delete_record($id)
    {
        $this->db->where('designation_id', $id);
        $this->db->delete('xin_designations');
    }

    // Function to update record in table
    public function update_record($data, $id)
    {
        $this->db->where('designation_id', $id);
        if ($this->db->update('xin_designations', $data)) {
            return true;
        } else {
            return false;
        }
    }

    // get all designations
    public function all_designations()
    {
        $query = $this->db->query('SELECT * from xin_designations');

        return $query->result();
    }

    // get department > designations
    public function ajax_designation_information($id)
    {
        $sql = 'SELECT * FROM xin_designations WHERE sub_department_id = ?';
        $binds = [$id];
        $query = $this->db->query($sql, $binds);

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    // get department > designations
    public function ajax_is_designation_information($id)
    {
        $sql = 'SELECT * FROM xin_designations WHERE department_id = ?';
        $binds = [$id];
        $query = $this->db->query($sql, $binds);

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    // get company > designations
    public function ajax_company_designation_info($id)
    {
        $sql = 'SELECT * FROM xin_designations WHERE company_id = ?';
        $binds = [$id];
        $query = $this->db->query($sql, $binds);

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    public function get_company_designations($company_id)
    {
        $sql = 'SELECT * FROM xin_designations WHERE company_id = ?';
        $binds = [$company_id];
        $query = $this->db->query($sql, $binds);

        return $query;
    }
}
