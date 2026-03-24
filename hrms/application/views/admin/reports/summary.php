<style>
  @media print {
    .dataTables_empty {
      display: none;
    }
  }
</style>
<?php
/* Hourly Wage/Rate view
*/
    $recurring_allowances = $this->PaymentDeduction_Model->getAllRecurringAllowances_all();
$xin_payment_title = $this->db->get('xin_payment_title')->result();
$getContributionFunds = $this->Contribution_fund_model->getContributionFunds();
$deduction_type = $this->Xin_model->get_deduction_type();

?>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<div class="row m-b-1 <?php echo $get_animate; ?>">
  <div class="col-md-12">
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title"> <?php echo $this->lang->line('xin_hr_report_filters'); ?> </h3>
      </div>
      <div class="box-body">
        <input type="hidden" id="user_id" value="0" />
        <?php $attributes = ['name' => 'payslip_report', 'id' => 'xin-form', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
        <?php $hidden = ['user_id' => $session['user_id']]; ?>
        <?php echo form_open('admin/reports/summary_report_list', $attributes, $hidden); ?>
        <div class="row">
          <?php if ($user_info[0]->user_role_id == 1) { ?>

            <div class="col-md-2">
              <div class="form-group">
                <label for="company_name"><?php echo $this->lang->line('module_company_title'); ?></label>
                <select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('module_company_title'); ?>">
                  <option value="0">ALL</option>
                  <?php foreach ($all_companies as $company) { ?>
                    <option value="<?php echo $company->company_id; ?>"> <?php echo $company->name; ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
          <?php } else { ?>
            <?php $ecompany_id = $user_info[0]->company_id; ?>
            <div class="col-md-2">
              <div class="form-group">
                <label for="company_name"><?php echo $this->lang->line('module_company_title'); ?></label>
                <select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('module_company_title'); ?>">
                  <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                  <?php foreach ($all_companies as $company) { ?>
                    <?php if ($ecompany_id == $company->company_id) { ?>
                      <option value="<?php echo $company->company_id; ?>"> <?php echo $company->name; ?></option>
                    <?php } ?>
                  <?php } ?>
                </select>
              </div>
            </div>
        </div>
      <?php } ?>
      <div class="col-md-2">
        <div class="form-group" id="employee_ajax">
          <label for="employee"><?php echo $this->lang->line('dashboard_single_employee'); ?></label>
          <select name="employee_id" id="employee_id" class="form-control" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_choose_an_employee'); ?>">
            <option value="0"></option>
          </select>
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label for="month_year"><?php echo $this->lang->line('xin_award_month_year'); ?></label>
          <input class="form-control r_month_year" placeholder="<?php echo $this->lang->line('xin_award_month_year'); ?>" readonly name="month_year" id="month_year" type="text">
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label for="month_year">Yearly</label>
          <input class="form-control r_year" placeholder="yearly" readonly name="filter_year" id="filter_year" type="text">
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label for="">&nbsp;</label><br />
          <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i> <?php echo $this->lang->line('xin_save'); ?> </button>
        </div>
      </div>
      </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>
<div class="col-md-12 <?php echo $get_animate; ?>">
  <div class="box">
    <div class="box-header with-border">
      <h3 class="box-title"> <?php echo $this->lang->line('xin_view'); ?> Payroll Report Summary </h3>
    </div>
    <div class="box-body">
      <div class="box-datatable table-responsive">
        <table class="datatables-demo table table-striped table-bordered" id="xin_table">
          <thead>
            <tr>
              
              <th>Company Name</th>
            
              <th>Basic Salary</th>
              	<?php foreach ($recurring_allowances as $all) { ?>
								<th><?php echo $all->allowance_name; ?> </th>
							<?php } ?>
              <th>Productivity Incentive Amount</th>
              <th>Festive Incentive Amount</th>
              <th>Unpaid Leave</th>
              <th>Leave Encashment</th>
              <th>Commissions</th>
              <th>Total Loan</th>
              <th>Total Overtime</th>
              <th>Statutory deductions</th>
              <?php foreach ($xin_payment_title as $op) { ?>
							<th><?php echo $op->payment_title; ?> </th>
						<?php } ?>
              <th>Bonus</th>
              <th>CPF Employee</th>
              <th>CPF Employer</th>
              <th>Total CPF</th>
              <?php foreach ($getContributionFunds as $con) { ?>
							<th><?php echo $con->contribution; ?> </th>
						<?php } ?>
            <?php foreach ($deduction_type->result() as $deduction) { ?>
								<th><?php echo $deduction->deduction_type; ?> </th>	
							<?php } ?>
              <th>Employee Claims</th>
              <th>ShareOptions Amount</th>
              <!-- <th><?php echo $this->lang->line('xin_paid_amount'); ?></th>
              <th><?php echo $this->lang->line('xin_payment_month'); ?></th>
              <th><?php echo $this->lang->line('xin_payment_date'); ?></th>
              <th><?php echo $this->lang->line('xin_employee_type_wages'); ?></th> -->
            </tr>
          </thead>
        </table>
      </div>
      <!-- responsive -->
    </div>
  </div>
</div>
</div>
<style type="text/css">
  .hide-calendar .ui-datepicker-calendar {
    display: none !important;
  }

  .hide-calendar .ui-priority-secondary {
    display: none !important;
  }
</style>