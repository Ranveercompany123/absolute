<?php

defined('BASEPATH') or exit('No direct script access allowed');
class company_model extends CI_Model
{
    protected $companies;
    protected $locations;
    protected $departments;
    protected $designations;
    protected $subdepartments;
    protected $office_shifts;
    protected $roles;
    protected $get_all_country;
    protected $document_types;
    protected $degrees;
    protected $skills;
    protected $languages;

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Company_model');
        $this->load->model('Location_model');
        $this->load->model('Department_model');
        $this->load->model('Designation_model');
        $this->load->model('Roles_model');

        $this->companies = $this->get_all_pairs();
        $this->locations = $this->Location_model->get_all_pairs();
        $this->departments = $this->Department_model->get_all_pairs();
        $this->designations = $this->Designation_model->get_all_pairs();
        $this->subdepartments = $this->Designation_model->get_all_pairs_sub_departments();
        $this->office_shifts = $this->Designation_model->get_all_pairs_office_departments();
        $this->roles = $this->Designation_model->get_all_role();
        $this->document_types = $this->Designation_model->get_all_document();
        $this->country_types = $this->Designation_model->get_all_country();
        $this->degrees = $this->Designation_model->get_all_degrees();
        $this->skills = $this->Designation_model->get_all_skills();
        $this->languages = $this->Designation_model->get_all_Language();
    }

    public function get_companies()
    {
        return $this->db->get('xin_companies');
    }

    public function get_company_documents()
    {
        return $this->db->get('xin_company_documents');
    }

    // company types
    public function get_company_types()
    {
        $query = $this->db->get('xin_company_type');

        return $query->result();
    }

    public function get_company_single($company_id)
    {
        $sql = 'SELECT * FROM xin_companies WHERE company_id = ?';
        $binds = [$company_id];
        $query = $this->db->query($sql, $binds);

        return $query;
    }

    public function get_company_documents_single($company_id)
    {
        $sql = 'SELECT * FROM xin_company_documents WHERE company_id = ?';
        $binds = [$company_id];
        $query = $this->db->query($sql, $binds);

        return $query;
    }

    public function get_all_companies()
    {
        $query = $this->db->get('xin_companies');

        return $query->result();
    }

    public function read_company_information($id)
    {
        $sql = 'SELECT * FROM xin_companies WHERE company_id = ?';
        $binds = [$id];
        $query = $this->db->query($sql, $binds);
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return null;
        }
    }

    public function read_company_type($id)
    {
        $sql = 'SELECT * FROM xin_company_type WHERE type_id = ?';
        $binds = [$id];
        $query = $this->db->query($sql, $binds);
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return null;
        }
    }

    public function read_company_document_info($id)
    {
        $sql = 'SELECT * FROM xin_company_documents WHERE document_id = ?';
        $binds = [$id];
        $query = $this->db->query($sql, $binds);
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    // Function to add record in table
    public function add($data)
    {
        $this->db->insert('xin_companies', $data);
        if ($this->db->affected_rows() > 0) {
            return $this->db->insert_id();
        } else {
            return false;
        }
    }

    // Function to add record in table
    public function add_document($data)
    {
        $this->db->insert('xin_company_documents', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    // Function to Delete selected record from table
    public function delete_record($id)
    {
        $this->db->where('company_id', $id);
        $this->db->delete('xin_companies');
    }

    // Function to Delete selected record from table
    public function delete_doc_record($id)
    {
        $this->db->where('document_id', $id);
        $this->db->delete('xin_company_documents');
    }

    // Function to update record in table
    public function update_record($data, $id)
    {
        $this->db->where('company_id', $id);
        if ($this->db->update('xin_companies', $data)) {
            return true;
        } else {
            return false;
        }
    }

    // Function to update record without logo > in table
    public function update_record_no_logo($data, $id)
    {
        $this->db->where('company_id', $id);
        if ($this->db->update('xin_companies', $data)) {
            return true;
        } else {
            return false;
        }
    }

    // Function to update record without logo > in table
    public function update_company_document_record($data, $id)
    {
        $this->db->where('document_id', $id);
        if ($this->db->update('xin_company_documents', $data)) {
            return true;
        } else {
            return false;
        }
    }

    public function get_all_pairs()
    {
        $result = $this->db->get('xin_companies')->result();
        $pairs = [];
        foreach ($result as $row) {
            $pairs[$row->name] = $row->company_id;
        }

        return $pairs;
    }

    public function insert($data)
    {
        $this->db->insert('xin_companies', $data);

        return $this->db->insert_id();
    }

    public function get_data_excel($line)
    {
        $companies = $this->companies;
        $locations = $this->locations;
        $departments = $this->departments;
        $designations = $this->designations;
        $subdepartments = $this->subdepartments;
        $office_shifts = $this->office_shifts;
        $roles = $this->roles;

        $data = [];
        $data['company_id'] = 0;
        $data['location_id'] = 0;
        $data['department_id'] = 0;
        $data['sub_department_id'] = 0;
        $data['designation_id'] = 0;
        $data['office_shift_id'] = 0;
        $data['role_id'] = 0;
        $subdept_id = 0;
        $companyName = trim($line[7]);
        $locationName = trim($line[8]);
        $departmentName = trim($line[9]);
        $designationName = trim($line[11]);
        $subDeptName = trim($line[10]);
        $officeShiftName = trim($line[19]);
        $roleName = trim($line[14]);

        if (!isset($this->companies[$companyName])) {
            $comp_id = $this->Company_model->insert(['name' => $companyName]);
            $this->companies[$companyName] = $comp_id;
        } else {
            $comp_id = $this->companies[$companyName];
        }
        $shiftKey = $comp_id.'-'.$officeShiftName;
        if (!isset($this->office_shifts[$shiftKey])) {
            $shift_id = $this->Designation_model->office_shift_add([
                'company_id' => $comp_id,
                'shift_name' => $officeShiftName,
            ]);
            $this->office_shifts[$shiftKey] = $shift_id;
        } else {
            $shift_id = $this->office_shifts[$shiftKey];
        }
        if (!isset($this->roles[$roleName])) {
            $role_id = $this->Roles_model->add([
                'role_name' => $roleName,
            ]);
            $this->roles[$roleName] = $role_id;
        } else {
            $role_id = $this->roles[$roleName];
        }

        // 🔹 LOCATION (unique per company)
        $locKey = $comp_id.'-'.$locationName;
        if (!isset($this->locations[$locKey])) {
            $loc_id = $this->Location_model->insert([
                'location_name' => $locationName,
                'company_id' => $comp_id,
            ]);
            $this->locations[$locKey] = $loc_id;
        } else {
            $loc_id = $this->locations[$locKey];
        }
        if ($line[10]) {
            $deptKey = $loc_id.'-'.$departmentName;
            if (!isset($this->departments[$deptKey])) {
                $dept_id = $this->Department_model->insert([
                    'department_name' => $departmentName,
                    'location_id' => $loc_id,
                    'company_id' => $comp_id,
                ]);
                $this->departments[$deptKey] = $dept_id;
            } else {
                $dept_id = $this->departments[$deptKey];
            }

            // 🔹 SUB-DEPARTMENT (unique per department)
            $subDeptKey = $dept_id.'-'.$subDeptName;
            if (!isset($this->subdepartments[$subDeptKey])) {
                $subdept_id = $this->Designation_model->insert_sub_department([
                    'department_name' => $subDeptName,
                    'department_id' => $dept_id,
                ]);
                $this->subdepartments[$subDeptKey] = $subdept_id;
            } else {
                $subdept_id = $this->subdepartments[$subDeptKey];
            }

            // 🔹 DESIGNATION (unique per sub-department)
            $desigKey = $comp_id.'-'.$subdept_id.'-'.$designationName;
            if (!isset($this->designations[$desigKey])) {
                $desig_id = $this->Designation_model->insert([
                    'designation_name' => $designationName,
                    'company_id' => $comp_id,
                    'department_id' => $dept_id,
                    'sub_department_id' => $subdept_id,
                ]);
                $this->designations[$desigKey] = $desig_id;
            } else {
                $desig_id = $this->designations[$desigKey];
            }
        } else {
            // 🔹 DEPARTMENT (unique per location)
            $deptKey = $loc_id.'-'.$departmentName;
            if (!isset($this->departments[$deptKey])) {
                $dept_id = $this->Department_model->insert([
                    'department_name' => $departmentName,
                    'location_id' => $loc_id,
                ]);
                $this->departments[$deptKey] = $dept_id;
            } else {
                $dept_id = $this->departments[$deptKey];
            }

            // 🔹 DESIGNATION (unique per department)
            $desigKey = $comp_id.'-'.$dept_id.'-'.$designationName;
            if (!isset($this->designations[$desigKey])) {
                $desig_id = $this->Designation_model->insert([
                    'designation_name' => $designationName,
                    'department_id' => $dept_id,
                ]);
                $this->designations[$desigKey] = $desig_id;
            } else {
                $desig_id = $this->designations[$desigKey];
            }
        }
        $data['company_id'] = $comp_id;
        $data['location_id'] = $loc_id;
        $data['department_id'] = $dept_id;
        $data['designation_id'] = $desig_id;
        $data['sub_department_id'] = $subdept_id;
        $data['office_shift_id'] = $shift_id;
        $data['role_id'] = $role_id;

        return $data;
    }

    public function get_overtime_rate($user_id, $rate_type, $rate)
    {
        $employee_info = $this->Employees_model->read_employee_information($user_id);
        $amount = 0;
        if ($employee_info) {
            $basic_salary = $employee_info[0]->basic_salary;
            $office_shift = $employee_info[0]->office_shift_id;
            if ($basic_salary > 0) {
                $week_hours = 44;

                if ($rate_type == 1 && $employee_info[0]->wages_type == 1) {
                    $hour_pay = round((12 * (float) $basic_salary) / (52 * $week_hours), 2);
                    $per_hour_rate = round((float) $hour_pay * (float) $rate, 2);
                } elseif ($rate_type == 1 && $employee_info[0]->wages_type == 2) {
                    $per_hour_rate = round($basic_salary * $rate, 2);
                } else {
                    $per_hour_rate = $rate;
                }
                $amount = $per_hour_rate;
                $Return['result'] = $per_hour_rate;
            }
        } else {
            $Return['error'] = 'No record found';
        }

        return $amount;
    }

    public function get_data_immi($line)
    {
        $document_types = $this->document_types;      // [name => id]
        $country_types = $this->country_types;      // [name => id]
        $document_name = trim($line[42]);
        $country_name = trim($line[47]);
        if (!isset($document_types[$document_name])) {
            $doc_id = $this->Designation_model->insert_document(['document_type' => $document_name]);
            $this->document_types[$document_name] = $doc_id;
        } else {
            $doc_id = $this->document_types[$document_name];
        }
        if (!isset($country_types[$country_name])) {
            $country_id = $this->Designation_model->insert_country(['country_name' => $country_name]);
            $this->country_types[$country_name] = $country_id;
        } else {
            $country_id = $this->country_types[$country_name];
        }
        $data = [];
        $data['document_type_id'] = $doc_id;

        $data['country_id'] = $country_id;

        return $data;
    }

    public function get_countries($line)
    {
        $country_name = trim($line[42]);
        $country_types = $this->country_types;
        if (!isset($country_types[$country_name])) {
            $country_id = $this->Designation_model->insert_country(['country_name' => $country_name]);
            $this->country_types[$country_name] = $country_id;
        } else {
            $country_id = $this->country_types[$country_name];
        }

        return $country_id;
    }

    public function leave_policy_assign($leave_assing, $id)
    {
        $leave_data = $this->Xin_model->get_leave_table_data_item($leave_assing);

        foreach ($leave_data as $vl) {
            $this->Employees_model->getEmployeeLeaveById_leave_id_delete($vl->leave_type, $id);
        }
        foreach ($leave_data as $vl) {
            $leave_employee = [
                'leave_type_id' => $vl->leave_type,
                'employee_id' => $id,
                'leave_year' => date('Y'),
                'no_of_leaves' => $vl->entitlement,
                'balance_leave' => $vl->entitlement,
                'carried_leave' => $vl->carried_forward,
                'remain_leave' => $vl->carried_forward,
                'balance_leave_check' => $vl->entitlement,
                'is_encashable' => $vl->is_encashable,
                'is_prorated' => $vl->is_prorated,
            ];

            $result = $this->Employees_model->setEmployeeLeave($leave_employee);
        }
    }

    public function get_document_id($line)
    {
        $document_types = $this->document_types;
        $document_name = trim($line[48]);
        if (!isset($document_types[$document_name])) {
            $doc_id = $this->Designation_model->insert_document(['document_type' => $document_name]);
            $this->document_types[$document_name] = $doc_id;
        } else {
            $doc_id = $this->document_types[$document_name];
        }

        return $doc_id;
    }

    public function get_get_all_degrees_id($line)
    {
        $degrees = $this->degrees;
        $skills = $this->skills;
        $languages = $this->languages;
        $degree_name = trim($line[53]);
        $skill_name = trim($line[56]);
        $language_name = trim($line[55]);
        if (!isset($degrees[$degree_name])) {
            $doc_id = $this->Designation_model->insert_degree(['name' => $degree_name]);
            $this->degrees[$degree_name] = $doc_id;
        } else {
            $doc_id = $this->degrees[$degree_name];
        }
        if (!isset($skills[$skill_name])) {
            $skill_id = $this->Designation_model->insert_skill(['name' => $skill_name]);
            $this->skills[$skill_name] = $skill_id;
        } else {
            $skill_id = $this->skills[$skill_name];
        }
        if (!isset($languages[$language_name])) {
            $language_id = $this->Designation_model->insert_language(['name' => $language_name]);
            $this->languages[$language_name] = $language_id;
        } else {
            $language_id = $this->languages[$language_name];
        }
        $do['education_level_id'] = $doc_id;
        $do['skill_id'] = $skill_id;
        $do['language_id'] = $language_id;

        return $do;
    }

    // get company > departments
    public function ajax_company_departments_info($id)
    {
        $condition = 'company_id ='."'".$id."'";
        $this->db->select('*');
        $this->db->from('xin_departments');
        $this->db->where($condition);
        // $this->db->limit(100);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    // get company > departments
    public function ajax_company_departments_info_multiple($company_ids)
    {
        // empty safety
        if (empty($company_ids)) {
            return [];
        }

        // agar comma separated string aaye
        if (!is_array($company_ids)) {
            $company_ids = explode(',', $company_ids);
        }

        $this->db->select('*');
        $this->db->from('xin_departments');
        $this->db->where_in('company_id', $company_ids);
        // $this->db->limit(100);

        $query = $this->db->get();

        return ($query->num_rows() > 0) ? $query->result() : [];
    }
}
