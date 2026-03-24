<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Reports_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_employee_leave_balance_report($filter_data)
    {
        $this->db->from('xin_employees');
        $this->db->join('xin_employee_year_leave', 'xin_employee_year_leave.employee_id = xin_employees.user_id', 'left');
        $this->db->join('xin_leave_type', 'xin_leave_type.leave_type_id = xin_employee_year_leave.leave_type_id', 'left');

        if (isset($filter_data['company_id']) && $filter_data['company_id'] != 0) {
            $this->db->where('xin_employees.company_id', $filter_data['company_id']);
        }

        if (isset($filter_data['date_of_year']) && $filter_data['date_of_year'] != 0) {
            $this->db->where('xin_employee_year_leave.leave_year', $filter_data['date_of_year']);
        }

        if (isset($filter_data['leave_id']) && $filter_data['leave_id'] != 0) {
            $this->db->where('xin_leave_type.leave_type_id', $filter_data['leave_id']);
        }

        if (isset($filter_data['employee_id']) && $filter_data['employee_id'] != 0) {
            $this->db->where('xin_employees.user_id', $filter_data['employee_id']);
        }

        return $this->db->get();
    }

    public function get_employee_leave_balance_report_back_date($leave_id, $leave_year, $emp_id)
    {
        return $this->db
        ->from('xin_employee_year_leave')
        ->where('xin_employee_year_leave.employee_id', $emp_id)
        ->where('xin_employee_year_leave.leave_type_id', $leave_id)
        ->where('xin_employee_year_leave.leave_year', $leave_year)
        ->get()->row();
    }

    // get all employee leaves
    public function get_employee_leaves($employee_id, $year, $leave_id)
    {
        $this->db->from('xin_leave_applications');
        $this->db->where('employee_id', $employee_id);
        $this->db->where('status', 2);
        $this->db->where('YEAR(STR_TO_DATE(xin_leave_applications.from_date,"%d-%m-%Y"))', $year);
        $this->db->where('YEAR(STR_TO_DATE(xin_leave_applications.to_date,"%d-%m-%Y"))', $year);

        if (!empty($leave_id)) {
            $this->db->where('leave_type_id', $leave_id);
        }

        return $this->db->get();
    }

    // get payslip list> reports
    public function get_payslip_list($cid = null, $eid = null, $re_date = null, $filter_year = null)
    {
        $this->db->from('xin_salary_payslips');

        // company_id mandatory hai
        if (!empty($cid)) {
            $this->db->where('company_id', $cid);
        }

        // employee_id tabhi filter ho jab value ho
        if (!empty($eid) && $eid != 0) {
            $this->db->where('employee_id', $eid);
        }

        // salary_month tabhi filter ho jab value ho
        if (!empty($re_date)) {
            $this->db->where('salary_month', $re_date);
        }

        // filter_year tabhi filter ho jab value ho
        if (!empty($filter_year)) {
            $this->db->like('salary_month', $filter_year, 'before');
        }

        return $this->db->get();
    }

    // get training list> reports
    public function get_training_list($cid, $sdate, $edate)
    {
        $sql = 'SELECT * from `xin_training` where company_id = ? and start_date >= ? and finish_date <= ?';
        $binds = [$cid, $sdate, $edate];
        $query = $this->db->query($sql, $binds);

        return $query;
    }

    // get leave list> reports
    public function get_leave_application_list()
    {
        $sql = 'SELECT * from `xin_leave_applications` group by employee_id';
        $query = $this->db->query($sql);

        return $query;
    }

    // get filter leave list> reports
    public function get_leave_application_filter_list($sd, $ed, $user_id, $company_id)
    {
        $sql = 'SELECT * from `xin_leave_applications` where company_id = ? and employee_id = ? and from_date >= ? and to_date <= ? group by employee_id';
        $binds = [$company_id, $user_id, $sd, $ed];
        $query = $this->db->query($sql, $binds);

        return $query;
    }

    public function get_leave_report_application_filter_list($year, $user_id, $company_id)
    {
        $sql = 'SELECT * from `xin_leave_applications` where company_id = ? and employee_id = ? and  year(STR_TO_DATE(from_date,"%d-%m-%Y")) = ?  group by employee_id';
        $binds = [$company_id, $user_id, $year];
        $query = $this->db->query($sql, $binds);

        return $query;
    }

    // get pending leave list> reports
    public function get_pending_leave_application_list($employee_id)
    {
        $sql = 'SELECT * from `xin_leave_applications` where employee_id = ? and status = ?';
        $binds = [$employee_id, 1];
        $query = $this->db->query($sql, $binds);

        return $query->num_rows();
    }

    // get approved leave list> reports
    public function get_approved_leave_application_list($employee_id)
    {
        $sql = 'SELECT * from `xin_leave_applications` where employee_id = ? and status = ?';
        $binds = [$employee_id, 2];
        $query = $this->db->query($sql, $binds);

        return $query->num_rows();
    }

    // get upcoming leave list> reports
    public function get_upcoming_leave_application_list($employee_id)
    {
        $sql = 'SELECT * from `xin_leave_applications` where employee_id = ? and status = ?';
        $binds = [$employee_id, 4];
        $query = $this->db->query($sql, $binds);

        return $query->num_rows();
    }

    // get rejected leave list> reports
    public function get_rejected_leave_application_list($employee_id)
    {
        $sql = 'SELECT * from `xin_leave_applications` where employee_id = ? and status = ?';
        $binds = [$employee_id, 3];
        $query = $this->db->query($sql, $binds);

        return $query->num_rows();
    }

    // get only pending leave list> reports
    public function get_pending_leave_list($employee_id, $status)
    {
        $sql = "
    SELECT 
        la.*,
        (
            SELECT el.balance_leave
            FROM xin_employee_year_leave el
            WHERE el.employee_id = la.employee_id
              AND el.leave_type_id = la.leave_type_id   -- leave type match bhi karo
            ORDER BY el.leave_year DESC, el.id DESC    -- latest record lo
            LIMIT 1
        ) AS balance_leave,
        CONCAT(xe.first_name, ' ', xe.last_name) AS full_name
    FROM xin_leave_applications la
    LEFT JOIN xin_employees xe 
        ON la.auth_id = xe.user_id
    WHERE la.employee_id = ? 
      AND la.status = ?
";
        $binds = [$employee_id, $status];
        $query = $this->db->query($sql, $binds);

        return $query;
    }

    // get project list> reports
    public function get_project_list($projId, $projStatus)
    {
        if ($projId == 0 && $projStatus == 'all') {
            return $query = $this->db->query('SELECT * FROM `xin_projects`');
        } elseif ($projId == 0 && $projStatus != 'all') {
            $sql = 'SELECT * from `xin_projects` where status = ?';
            $binds = [$projStatus];
            $query = $this->db->query($sql, $binds);

            return $query;
        } elseif ($projId != 0 && $projStatus == 'all') {
            $sql = 'SELECT * from `xin_projects` where project_id = ?';
            $binds = [$projId];
            $query = $this->db->query($sql, $binds);

            return $query;
        } elseif ($projId != 0 && $projStatus != 'all') {
            $sql = 'SELECT * from `xin_projects` where project_id = ? and status = ?';
            $binds = [$projId, $projStatus];
            $query = $this->db->query($sql, $binds);

            return $query;
        }
    }

    // get employee projects
    public function get_employee_projectsx($id)
    {
        $sql = "SELECT * FROM `xin_projects` where assigned_to like '%$id,%' or assigned_to like '%,$id%' or assigned_to = '$id'";
        $binds = [$id];
        $query = $this->db->query($sql, $binds);

        return $query;
    }

    // get task list> reports
    public function get_task_list($taskId, $taskStatus)
    {
        if ($taskId == 0 && $taskStatus == 4) {
            return $query = $this->db->query('SELECT * FROM xin_tasks');
        } elseif ($taskId == 0 && $taskStatus != 4) {
            $sql = 'SELECT * from xin_tasks where task_status = ?';
            $binds = [$taskStatus];
            $query = $this->db->query($sql, $binds);

            return $query;
        } elseif ($taskId != 0 && $taskStatus == 4) {
            $sql = 'SELECT * from xin_tasks where task_id = ?';
            $binds = [$taskId];
            $query = $this->db->query($sql, $binds);

            return $query;
        } elseif ($taskId != 0 && $taskStatus != 4) {
            $sql = 'SELECT * from xin_tasks where task_id = ? and task_status = ?';
            $binds = [$taskId, $taskStatus];
            $query = $this->db->query($sql, $binds);

            return $query;
        }
    }

    // get roles list> reports
    public function get_roles_employees($role_id)
    {
        if ($role_id == 0) {
            return $query = $this->db->query('SELECT * FROM xin_employees');
        } else {
            $sql = 'SELECT * from xin_employees where user_role_id = ?';
            $binds = [$role_id];
            $query = $this->db->query($sql, $binds);

            return $query;
        }
    }

    // get employees list> reports
    public function get_employees_reports($company_id, $department_id, $designation_id)
    {
        if ($company_id == 0 && $department_id == 0 && $designation_id == 0) {
            return $query = $this->db->query('SELECT * FROM xin_employees');
        } elseif ($company_id != 0 && $department_id == 0 && $designation_id == 0) {
            $sql = 'SELECT * from xin_employees where company_id = ?';
            $binds = [$company_id];
            $query = $this->db->query($sql, $binds);

            return $query;
        } elseif ($company_id != 0 && $department_id != 0 && $designation_id == 0) {
            $sql = 'SELECT * from xin_employees where company_id = ? and department_id = ?';
            $binds = [$company_id, $department_id];
            $query = $this->db->query($sql, $binds);

            return $query;
        } elseif ($company_id != 0 && $department_id != 0 && $designation_id != 0) {
            $sql = 'SELECT * from xin_employees where company_id = ? and department_id = ? and designation_id = ?';
            $binds = [$company_id, $department_id, $designation_id];
            $query = $this->db->query($sql, $binds);

            return $query;
        } else {
            return $query = $this->db->query('SELECT * FROM xin_employees');
        }
    }
}
