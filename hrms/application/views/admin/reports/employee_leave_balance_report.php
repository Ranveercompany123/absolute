<?php
/* Monthly Timesheet view > hrsale
*/
?>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php
$user_info = $this->Xin_model->read_user_info($session['user_id']);
$role_resources_ids = $this->Xin_model->user_role_resource();
$year = $this->input->post('year');
$company_id = 0;
$leave_ty_id = 0;
$company_id = $this->input->post('company_id');
$leave_ty_id = $this->input->post('leave_ty_id');
if (empty($leave_ty_id)) {
    $leave_ty_id = 0;
}
if (empty($year)) {
    $year = date('Y');
}
$employee_id = $user_info[0]->user_id;
$all_leave = $this->Timesheet_model->all_leave_types();
?>

<div class="box mb-4 <?php echo $get_animate; ?>">
    <div class="box-body">
        <div class="row">
            <div class="col-md-12">
                <?php $attributes = ['name' => 'xin-form', 'id' => 'xin-form', 'autocomplete' => 'off']; ?>
                <?php $hidden = ['_user' => $session['user_id']]; ?>
                <?php echo form_open('admin/reports/employee_leave_balance_report', $attributes, $hidden); ?>
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="first_name"><?php echo $this->lang->line('xin_e_details_date'); ?></label>
                            <input class="form-control year" id="filter_year" value="<?php if (!isset($year)) {
                                echo date('Y');
                            } else {
                                echo $year;
                            } ?>" name="year" type="text">
                        </div>
                    </div>
                    <?php if ($user_info[0]->user_role_id == 1) { ?>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="first_name"><?php echo $this->lang->line('left_company'); ?></label>
                                <select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('left_company'); ?>" required>
                                    <option value="0">All</option>
                                    <?php foreach ($get_all_companies as $company) { ?>
                                        <option value="<?php echo $company->company_id; ?>"><?php echo $company->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label for="first_name">Employees</label>

                            <div class="form-group" id="employee_ajax">
                                <select name="employee_id" id="employee_id" class="form-control" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_choose_an_employee'); ?>" >
                                    <option value="0">All</option>
                                    <?php foreach ($result as $employee) { ?>
                                        <option value="<?php echo $employee->user_id; ?>" <?php if ($session['user_id'] == $employee->user_id) { ?> selected <?php } ?>> <?php echo $employee->first_name.' '.$employee->last_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>



                        </div>
                        <div class="col-md-2">
                            <label for="employee">Leave Type</label>
                            <div class="form-group" id="leave_ty_id_m">
                                <select name="leave_ty_id" id="leave_ty_id" class="form-control employee-data"
                                    data-plugin="select_hrm"
                                    data-placeholder="<?php echo $this->lang->line('xin_choose_an_employee'); ?>" required>
                                    <?php $result = $this->Department_model->ajax_company_employee_info($company_id); ?>
                                    <option value="0">All</option>
                                    <?php foreach ($all_leave as $employee) { ?>
                                        <option value="<?php echo $employee->leave_type_id; ?>">

                                            <?php echo $employee->type_name; ?></option>

                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    <?php } ?>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="first_name">&nbsp;</label>
                            <br />
                            <?php echo form_button(['name' => 'hrsale_form', 'type' => 'submit', 'class' => 'btn btn-primary', 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_get')]); ?>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>
<div class="box <?php echo $get_animate; ?>">
    <div class="box-header with-border">
        <h3 class="box-title"> Leave Balance Report</h3>
        <h5>For the month of
            <?php if (isset($year)) {
                echo date('Y', strtotime($year));
            } else {
                echo date('Y');
            } ?>
        </h5>
        <!-- <div class="box-tools pull-right"> A: Absent, P: Present, H: Holiday, L: Leave</div> -->
    </div>
    <div class="box-body">
        <div class="box-datatable table-responsive">
            <table class="datatables-demo table table-striped table-bordered" id="employee_leave_balance_report_table" style="width: 100%;">
                <thead>
                    <tr>
                        <th>S/N</th>
                        <th>Employee Name </th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Date of Commencement</th>
                        <th>Leave Entitlement for <?php echo $year; ?> </th>
                        <th>Balance Brought Forward from Year <?php echo $year - 1; ?></th>
                        <th>Balance Leave for Year <?php echo $year; ?></th>
                        <th>Leave type</th>
                        <th>how many days used</th>
                        
                    </tr>
                </thead>

            </table>
        </div>
    </div>
</div>
<style type="text/css">
    .box-tools {
        margin-right: -5px !important;
    }

    .col-md-8 {
        padding-left: 0px !important;
        padding-right: 0px !important;
    }

    .dataTables_length {
        float: left;
    }

    .dt-buttons {
        position: relative;
        float: right;
        margin-left: 10px;
    }

    .hide-calendar .ui-datepicker-calendar {
        display: none !important;
    }

    .hide-calendar .ui-priority-secondary {
        display: none !important;
    }
</style>