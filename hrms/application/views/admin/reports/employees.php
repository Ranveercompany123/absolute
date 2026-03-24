<style>

.dataTables_scrollBody {
    width: 100% !important;
}

/* Base cell styling */
#xin_table thead th,
#xin_table tbody td {
    white-space: nowrap;
    font-size: 11px;
    padding: 6px 8px !important;
    line-height: 1.2 !important;
    vertical-align: middle !important;

    /* 🔥 BORDER ADD */
    border: 1px solid #d0d0d0 !important;
    background-clip: padding-box;
}

/* Remove double border gap (but keep border visible) */
.dataTables_scrollHead thead th {
    border-bottom: 1px solid #d0d0d0 !important;
}

.dataTables_scrollBody tbody td {
    border-top: 1px solid #d0d0d0 !important;
}

/* ScrollX alignment fix */
.dataTables_scrollHeadInner,
.dataTables_scrollBody table {
    box-sizing: border-box !important;
}

/* Scrollbar compensation */
.dataTables_scrollHeadInner {
    padding-right: 17px;
}

/* Optional: outer table border */
#xin_table {
    border-collapse: collapse !important;
}
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<?php
/* Employees report view
*/

$company_id = $this->input->post('company_id');
$department_id = $this->input->post('department_id');
$designation_id = $this->input->post('designation_id');
$employee = $this->Reports_model->get_employees_reports($company_id, $department_id, $designation_id);
$recurring_allowances = $this->PaymentDeduction_Model->getAllRecurringAllowances_all();
$departments = $this->Company_model->ajax_company_departments_info($company_id);
$designations = $this->Designation_model->ajax_is_designation_information($department_id);
$commission_types_data = $this->PaymentDeduction_Model->getCommissionTypes();
$deduction_type = $this->Employees_model->get_deduction_info();

?>
<?php $session = $this->session->userdata('username'); ?>
<?php $_tasks = $this->Timesheet_model->get_tasks(); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<div class="row m-b-1 <?php echo $get_animate; ?>">
  <div class="col-md-12">
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title"> <?php echo $this->lang->line('xin_hr_report_filters'); ?> </h3>
      </div>
      <div class="box-body">
        <div class="row">
          <div class="col-md-12">

            <?php if ($user_info[0]->user_role_id == 1) { ?>
              <div class="row">
                <div class="col-md-3">
                  <div class="form-group">
                    <label for="first_name"><?php echo $this->lang->line('left_company'); ?></label>
                    <select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
                      <option value="0"><?php echo $this->lang->line('xin_acc_all'); ?></option>
                      <?php foreach ($all_companies as $company) { ?>
                        <option value="<?php echo $company->company_id; ?>" <?php if (isset($company_id)) {
                            if ($company->company_id == $company_id) { ?> selected="selected" <?php }
                            } ?>><?php echo $company->name; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
              <?php } else { ?>
                <?php $ecompany_id = $user_info[0]->company_id; ?>
                <div class="col-md-3">
                  <div class="form-group">
                    <label for="first_name"><?php echo $this->lang->line('left_company'); ?></label>
                    <select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
                      <option value="0"><?php echo $this->lang->line('left_company'); ?></option>
                      <?php foreach ($all_companies as $company) { ?>
                        <?php if ($ecompany_id == $company->company_id) { ?>
                          <option value="<?php echo $company->company_id; ?>" data-comapny="<?php echo $company->name; ?>" <?php if (isset($company_id)) {
                              if ($company->company_id == $company_id) { ?> selected="selected" <?php }
                              } ?>><?php echo $company->name; ?></option>
                        <?php } ?>
                      <?php } ?>
                    </select>
                  </div>
                </div>
              <?php } ?>
              <div class="col-md-3">
                <div class="form-group" id="department_ajax">
                  <label for="department"><?php echo $this->lang->line('xin_employee_department'); ?></label>
                  <select class="form-control aj_department_id" name="department_id" id="department_id" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_employee_department'); ?>">
                    <option value="0"><?php echo $this->lang->line('xin_acc_all'); ?></option>
                    <?php foreach ($departments as $deparment) { ?>
                      <option value="<?php echo $deparment->department_id; ?>" <?php if (isset($department_id)) {
                          if ($deparment->department_id == $department_id) { ?> selected="selected" <?php }
                          } ?>><?php echo $deparment->department_name; ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="col-md-3" id="designation_ajax">
                <div class="form-group">
                  <label for="designation"><?php echo $this->lang->line('xin_designation'); ?></label>
                  <select class="form-control" id="designation_id" name="designation_id" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_designation'); ?>">
                    <option value="0"><?php echo $this->lang->line('xin_acc_all'); ?></option>
                    <?php foreach ($designations as $designation) { ?>
                      <option value="<?php echo $designation->designation_id; ?>" data-designation="<?php echo $designation->designation_name; ?>" <?php if (isset($designation_id)) {
                          if ($designation->designation_id == $designation_id) { ?> selected="selected" <?php }
                          } ?>><?php echo $designation->designation_name; ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label for="submit">&nbsp;</label><br />
                  <button type="button" class="btn btn-primary" id="filter_btn"> <i class="fa fa-check-square-o"></i> <?php echo $this->lang->line('xin_get'); ?> </button>
                </div>
              </div>
              </div>
              <?php echo form_close(); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12 <?php echo $get_animate; ?>">
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title"> <?php echo $this->lang->line('xin_view'); ?> <?php echo $this->lang->line('xin_hr_report_employees'); ?> </h3>
      </div>
      <div class="box-body">
        <div class="box-datatable table-responsive">
          <table class="datatables-demo table table-striped table-bordered" id="xin_table">
            <thead>
              <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Confirmation Date</th>
                <th>Employee ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>Email</th>
                <th>Company</th>
                <th>Location</th>
                <th>Department</th>
                <th>Sub Department</th>
                <th>Designation</th>
                <th>Date of Joining</th>
                <th>Date of Leaving</th>
                <th>Role</th>
                <th>Gender</th>
                <th>Marital Status</th>
                <th>Contact Number</th>
                <th>Status</th>
                <th>Office Shift</th>
                <th>Date of Birth</th>
                <th>Employee Type</th>
                <th>Leave Policy</th>
                <th>Reports To</th>
                <th>Identification Type</th>
                <th>Identification Number</th>
                <th>Passport Number</th>
                <th>View Companies Data</th>
                <th>State / Province</th>
                <th>City</th>
                <th>Zip Code</th>
                <th>Religion</th>
                <th>Residential Address Type</th>
                <th>Address</th>
                <th>Vaccination</th>
                <th>Blood Group</th>
                <th>Nationality</th>
                <th>Citizenship</th>
                <th>Immigration Status</th>
                <th>PR Effective Date</th>
                <th>Attendance Status</th>
                <th>Race</th>
                <th>Document</th>
                <th>Document Number</th>
                <th>Issue Date</th>
                <th>Date of Expiry</th>
                <th>Eligible Review Date</th>
                <th>Country</th>
                <th>Document Type</th>
                <th>Date of Expiry</th>
                <th>Document Title</th>
                <th>Description</th>
                <th>School/University</th>
                <th>Education Level</th>
                <th>Time Period From</th>
                <th>Time Period To</th>
                <th>Professional Course</th>
                <th>Description</th>
                <th>Company Name</th>
                <th>Post</th>
                <th>Time Period From</th>
                <th>Time Period To</th>
                <th>Description</th>
                <th>Bank Name</th>
                <th>Account Number</th>
                <th>Account Title</th>
                <th>Bank Code</th>
                <th>Bank Branch</th>
                <th>Contract Type</th>
                <th>Contract Title</th>
                <th>From Date</th>
                <th>To Date</th>
                <th>Designation</th>
                <th>Description</th>
                <th>Payslip Type</th>
                <th>Salary</th>
                <th>Currency</th>

                <th>Ad Hoc Allowance</th>
                <th>Amount</th>
                <th>Month</th>
                <th>CPF Applicable</th>
                <th>Comission Type</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Remark</th>
                <th>Loan Options</th>
                <th>Title</th>
                <th>Loan Amount</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Reason</th>
                <th>Statutory Deductions</th>
                <th>Title</th>
                <th>Amount</th>
                <th>Deduction Option</th>
                <th>Deduction Type</th>
                <th>Amount</th>
                <th>From Date</th>
                <th>To Date</th>
                <th>Title</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Ad Hoc Allowance</th>
                <th>CPF Applicable</th>
                <th>End Date</th>

                <th>Self-Help Group Contribution</th>
                <th>Additional Self-Help Group Contribution</th>
                <th>Company</th>
                <th>Share Option Scheme</th>
                <th>Type of Plan</th>
                <th>Date of Grant</th>
                <th>Date of Exercise</th>
                <th>Exercise Price</th>
                <th>Share Value at Date of Grant</th>
                <th>Share Value at Date of Exercise</th>
                <th>No of Shares</th>
                <th>Festive Season Incentive Type</th>
                <th>Amount</th>
                <th>Incentive Limit</th>
                <th>Rate</th>
                <?php foreach ($recurring_allowances as $all) { ?>
                  <th><?php echo $all->allowance_name; ?> </th>
                <?php } ?>
                <?php foreach ($commission_types_data as $comm) { ?>
                  <th><?php echo $comm->commission_name; ?> </th>
                <?php } ?>
                <?php foreach ($deduction_type as $sl) { ?>

                  <th><?php echo $sl->deduction_type; ?></th>

                <?php } ?>
                <th>Overtime Type</th>
                <th>Rate Type</th>
                <th>Rates</th>
                <th>Amounts</th>
                <th>Overtime Type</th>
                <th>Rate Type</th>
                <th>Rates</th>
                <th>Amounts</th>
                <th>Overtime Type</th>
                <th>Rate Type</th>
                <th>Rates</th>
                <th>Amounts</th>
              </tr>

            </thead>

          </table>
        </div>
      </div>
    </div>
  </div>
</div>