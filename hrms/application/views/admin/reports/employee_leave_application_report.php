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
$company_id = $this->input->post('company_id');
$employee_id = $user_info[0]->user_id;
?>

<div class="box mb-4 <?php echo $get_animate; ?>">
    <div class="box-body">
        <div class="row">
            <div class="col-md-12">
                <?php $attributes = ['name' => 'xin-form', 'id' => 'xin-form', 'autocomplete' => 'off']; ?>
                <?php $hidden = ['_user' => $session['user_id']]; ?>
                <?php echo form_open('admin/reports/employee_leave_application_report', $attributes, $hidden); ?>
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="first_name"><?php echo $this->lang->line('xin_e_details_date'); ?></label>
                            <input class="form-control year" id="year_date_id" value="<?php if (!isset($year)) {
                                echo date('Y');
                            } else {
                                echo $year;
                            } ?>" name="year" type="text">
                        </div>
                    </div>
                    <?php if ($user_info[0]->user_role_id == 1) { ?>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="first_name"><?php echo $this->lang->line('left_company'); ?></label>
                                <select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('left_company'); ?>" required>
                                    <option value="0">ALL</option>
                                    <?php foreach ($get_all_companies as $company) { ?>
                                        <option value="<?php echo $company->company_id; ?>" <?php if (isset($employee_id)) {
                                            if ($company->company_id == $company_id) { ?> selected="selected" <?php }
                                            } ?>><?php echo $company->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                    <?php } ?>
                    <div class="col-md-3">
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
        <h3 class="box-title"> <?php echo $this->lang->line('xin_employees_monthly_timesheet'); ?></h3>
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
            <table class="datatables-demo table table-striped table-bordered" id="employee_leave_application_balance_report_table" style="width: 100%;">
                <thead>
                    <tr>
                        <th>S/N</th>
                        <th>Employee Name </th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Date of Commencement</th>
                        <th>Type of Leave </th>
                        <th>Date From</th>
                        <th>Date To </th>
                        <th>No. of Days</th>
                        <th>Balance</th>
                        <th>Remarks</th>
                    </tr>
                </thead>



                

                </tbody>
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