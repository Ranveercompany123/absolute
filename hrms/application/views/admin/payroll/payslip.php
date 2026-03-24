<?php
/* Payslip view
*/
?>
<?php $session = $this->session->userdata('username'); ?>
<?php $system = $this->Xin_model->read_setting_info(1); ?>
<?php
$role_resources_ids = $this->Xin_model->user_role_resource();
$user_info = $this->Xin_model->read_user_info($session['user_id']);
// check
$half_title = '';
if ($system[0]->is_half_monthly == 1) {
    $payment_check1 = $this->Payroll_model->read_make_payment_payslip_half_month_check_first($euser_id, $payment_date);
    $payment_check2 = $this->Payroll_model->read_make_payment_payslip_half_month_check_last($euser_id, $payment_date);
    $payment_check = $this->Payroll_model->read_make_payment_payslip_half_month_check($euser_id, $payment_date);
    if ($payment_check->num_rows() > 1) {
        if ($payment_check2[0]->payslip_key == $this->uri->segment(5)) {
            $half_title = '('.$this->lang->line('xin_title_second_half').')';
        } elseif ($payment_check1[0]->payslip_key == $this->uri->segment(5)) {
            $half_title = '('.$this->lang->line('xin_title_first_half').')';
        } else {
            $half_title = '';
        }
    } else {
        $half_title = '('.$this->lang->line('xin_title_first_half').')';
    }
    $half_title = $half_title;
} else {
    $half_title = '';
}
?>
<?php
if ($user_info[0]->user_role_id == 1 || in_array('404', $role_resources_ids) || in_array('405', $role_resources_ids)) {
    $cmdp_1st = 'col-md-9';
    $cmdp_2nd = 'col-md-3';
} else {
    $cmdp_1st = 'col-md-12';
    $cmdp_2nd = '';
}
// echo date('Y-m',strtotime('01-'.$payment_date));exit;
?>

<div class="row">
	<div class="<?php echo $cmdp_1st; ?>">
		<div class="box mb-4">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo $half_title.' - '.$this->lang->line('xin_payslip'); ?> -
					</strong><?php echo date('F, Y', strtotime(date('Y-m', strtotime('01-'.$payment_date)))); ?></h3>
				<div class="box-tools pull-right"> <a href="<?php echo site_url(); ?>admin/payroll/pdf_create/p/<?php echo $payslip_key; ?>/" class="btn btn-social-icon mb-1 btn-outline-github" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('xin_payroll_download_payslip'); ?>"><i class="fa fa-file-pdf-o"></i></a> </div>
			</div>
			<div class="box-body">
				<div class="table-responsive" data-pattern="priority-columns">
					<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
						<tbody>
							<tr>
								<td><strong class="help-split"><?php echo $this->lang->line('dashboard_employee_id'); ?>:
									</strong>#<?php echo $employee_id; ?></td>
								<td><strong class="help-split"><?php echo $this->lang->line('xin_employee_name'); ?>:
									</strong><?php echo $first_name.' '.$last_name; ?></td>
								<td><strong class="help-split"><?php echo $this->lang->line('xin_payslip_number'); ?>:
									</strong><?php echo $make_payment_id; ?></td>
							</tr>
							<tr>
								<td><strong class="help-split"><?php echo $this->lang->line('xin_phone'); ?>:
									</strong><?php echo $contact_no; ?></td>
								<td><strong class="help-split"><?php echo $this->lang->line('xin_joining_date'); ?>:
									</strong><?php echo $this->Xin_model->set_date_format($date_of_joining); ?></td>
							</tr>
							<tr>
								<td><strong class="help-split"><?php echo $this->lang->line('left_department'); ?>:
									</strong><?php echo $department_name; ?></td>
								<td><strong class="help-split"><?php echo $this->lang->line('left_designation'); ?>:
									</strong><?php echo $designation_name; ?></td>
								<td><strong class="help-split">&nbsp;</strong></td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<?php if ($user_info[0]->user_role_id == 1 || in_array('404', $role_resources_ids) || in_array('405', $role_resources_ids)) { ?>
		<div class="<?php echo $cmdp_2nd; ?>">
			<div class="box">
				<div class="box-body">
					<div class="form-group">

						<?php $attributes2 = ['name' => 'update_status', 'id' => 'update_status', 'autocomplete' => 'off']; ?>
						<?php $hidden2 = ['user_id' => $session['user_id']]; ?>
						<?php echo form_open('admin/payroll/update_payroll_status', $attributes2, $hidden2); ?>
						<?php
                        $data2 = [
                            'name' => 'payroll_id',
                            'id' => 'payroll_id',
                            'type' => 'hidden',
                            'value' => $this->uri->segment(5),
                            'class' => 'form-control',
                        ];

	    echo form_input($data2);
	    ?>

						<label for="status"><?php echo $this->lang->line('dashboard_xin_status'); ?></label>
						<?php if ($user_info[0]->user_role_id == 1) { ?>
							<select class="form-control" name="status" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('dashboard_xin_status'); ?>">

								<option value=""><?php echo $this->lang->line('dashboard_xin_status'); ?></option>
								<option value="0" <?php if ($approval_status == '0') { ?> selected <?php } ?>>
									<?php echo $this->lang->line('xin_not_approve_payroll_title'); ?></option>
								<option value="1" <?php if ($approval_status == '1') { ?> selected <?php } ?>>
									<?php echo $this->lang->line('xin_role_first_level_approval'); ?></option>
								<option value="2" <?php if ($approval_status == '2') { ?> selected <?php } ?>>
									<?php echo $this->lang->line('xin_second_level_payroll_approver_title'); ?></option>

							</select>
						<?php } elseif (in_array('404', $role_resources_ids)) { ?>

							<select class="form-control" name="status" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('dashboard_xin_status'); ?>">
								<option value=""><?php echo $this->lang->line('dashboard_xin_status'); ?></option>
								<option value="1" <?php if ($approval_status == '1') { ?> selected <?php } ?>>
									<?php echo $this->lang->line('xin_role_first_level_approval'); ?></option>
							</select>
						<?php } elseif (in_array('405', $role_resources_ids)) { ?>

							<select class="form-control" name="status" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('dashboard_xin_status'); ?>">
								<option value=""><?php echo $this->lang->line('dashboard_xin_status'); ?></option>
								<option value="2" <?php if ($approval_status == '2') { ?> selected <?php } ?>>
									<?php echo $this->lang->line('xin_second_level_payroll_approver_title'); ?></option>
							</select>
						<?php } ?>
					</div>
					<div class="form-actions box-footer">
						<button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
							<?php echo $this->lang->line('xin_save'); ?> </button>
					</div>
					<?php echo form_close(); ?>
				</div>
			</div>
		</div>
	<?php }
	?>
</div>
<?php $user_id = $employee_id; ?>
<div class="row m-b-1">
	<div class="col-md-6">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title"> <?php echo $this->lang->line('xin_payment_details'); ?> </h3>
			</div>
			<div class="box-body">
				<div id="accordion">
					<div class="card hrsale-payslip mb-2">
						<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse" href="#basic_salary" aria-expanded="false">
								<strong><?php echo $this->lang->line('xin_payroll_basic_salary'); ?></strong> </a> </div>
						<div id="basic_salary" class="collapse" data-parent="#accordion">
							<div class="box-body">
								<div class="table-responsive" data-pattern="priority-columns">
									<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
										<tbody>
											<tr>
												<td><strong><?php echo $this->lang->line('xin_payroll_basic_salary'); ?>:</strong>
													<span class="pull-right"><?php echo $this->Xin_model->currency_sign($basic_salary); ?></span>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
					<?php $count_other_payments = $this->Employees_model->count_employee_other_payments_payslip($euser_id, $payment_date); ?>
					<?php $other_payments = $this->Employees_model->set_employee_other_payments_payslip($euser_id, $payment_date); ?>


					<?php if ($count_other_payments > 0) { ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse" href="#set_other_payments" aria-expanded="false">
									<strong><?php echo $this->lang->line('xin_employee_set_other_payment'); ?></strong> </a>
							</div>
							<div id="set_other_payments" class="collapse" data-parent="#accordion" style="">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php
	                                             $other_payments_amount = 0;
					    $total_other_payments = 0;
					    foreach ($other_payments->result() as $sl_other_payments) { ?>
													<?php $other_payments_amount += $sl_other_payments->payments_amount; ?>
													<?php $total_other_payments += $sl_other_payments->payments_amount; ?>
													<tr>
														<td><strong><?php echo $sl_other_payments->payments_title; ?>:</strong>
															<span class="pull-right"><?php echo $this->Xin_model->currency_sign($sl_other_payments->payments_amount); ?></span>
														</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span class="pull-right"><?php echo $this->Xin_model->currency_sign($other_payments_amount); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php } else { ?>
						<?php $other_payments_amount = 0; ?>
					<?php } ?>

					<?php $count_commissions = $this->Employees_model->count_employee_commissions_payslip($euser_id, $payment_date); ?>
					<?php $commissions = $this->Employees_model->set_employee_commissions_payslip($euser_id, $payment_date); ?>
					<?php if ($count_commissions > 0) { ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse" href="#set_commissions" aria-expanded="false">
									<strong><?php echo $this->lang->line('xin_hr_commissions'); ?></strong> </a> </div>
							<div id="set_commissions" class="collapse" data-parent="#accordion" style="">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php $commissions_amount = 0;
					    foreach ($commissions->result() as $sl_commissions) { ?>
													<?php $commissions_amount += $sl_commissions->commission_amount; ?>
													<?php
					        $commissions_title = $this->PaymentDeduction_Model->get_commissions_title($sl_commissions->commission_id);
					        ?>
													<td>
														<!-- <strong><?php echo $sl_commissions->commission_title; ?>:</strong> -->
														<?php echo $commissions_title[0]->payment_deduction_name; ?>
														<span class="pull-right"><?php echo $this->Xin_model->currency_sign($sl_commissions->commission_amount); ?></span>
													</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span class="pull-right"><?php echo $this->Xin_model->currency_sign($commissions_amount); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php } else { ?>
						<?php $commissions_amount = 0; ?>
					<?php } ?>


					<?php $count_loan = $this->Employees_model->count_employee_deductions_payslip($euser_id, $payment_date); ?>
					<?php $loan = $this->Employees_model->set_employee_deductions_payslip($euser_id, $payment_date); ?>
					<?php if ($count_loan > 0) { ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse" href="#set_loan_deductions" aria-expanded="false">
									<strong><?php echo $this->lang->line('xin_employee_set_loan_deductions'); ?></strong>
								</a> </div>
							<div id="set_loan_deductions" class="collapse" data-parent="#accordion" style="">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php $loan_de_amount = 0;
					    foreach ($loan->result() as $r_loan) { ?>
													<?php $loan_de_amount += $r_loan->loan_amount; ?>
													<tr>
														<td><strong><?php echo $r_loan->loan_title; ?>:</strong> <span class="pull-right"><?php echo $this->Xin_model->currency_sign($r_loan->loan_amount); ?></span>
														</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span class="pull-right"><?php echo $this->Xin_model->currency_sign(floatval($loan_de_amount)); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php } else { ?>
						<?php $loan_de_amount = 0; ?>
					<?php } ?>
					<?php $count_statutory_deductions = $this->Employees_model->count_employee_statutory_deductions_payslip($euser_id, $payment_date); ?>
					<?php $statutory_deductions = $this->Payroll_model->read_make_payment_statutory_deductions($euser_id, $payment_date); ?>
					<?php if ($statutory_deductions > 0) { ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse" href="#set_statutory_deductions" aria-expanded="false">
									<strong><?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?></strong>
								</a> </div>
							<div id="set_statutory_deductions" class="collapse" data-parent="#accordion" style="">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php $statutory_deductions_amount = 0;
					    foreach ($statutory_deductions as $sl_statutory_deductions) { ?>
													<?php
					        $statutory_deductions_amount += $sl_statutory_deductions->deduction_amount;
					        ?>
													<tr>
														<td><strong><?php echo $sl_statutory_deductions->deduction_title; ?>
																:</strong> <span class="pull-right"><?php echo $this->Xin_model->currency_sign($sl_statutory_deductions->deduction_amount); ?></span>
														</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span class="pull-right"><?php echo $this->Xin_model->currency_sign($statutory_deductions_amount); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php } else { ?>
						<?php $statutory_deductions_amount = 0; ?>
					<?php } ?>

					<?php $count_overtime = $this->Employees_model->count_employee_overtime_payslip($euser_id, $payment_date); ?>
					<?php $overtime = $this->Employees_model->set_employee_overtime_payslip($euser_id, $payment_date); ?>
					<?php if ($count_overtime > 0) { ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse" href="#overtime" aria-expanded="false">
									<strong><?php echo $this->lang->line('dashboard_overtime'); ?></strong> </a> </div>
							<div id="overtime" class="collapse" data-parent="#accordion" style="">
								<div class="box-body">
									<div class="table-responsive">
										<table class="table table-bordered mb-0">
											<thead>
												<tr>
													<th>#</th>
													<!-- <th><?php echo $this->lang->line('xin_employee_overtime_title'); ?></th> -->
													<th><?php echo $this->lang->line('xin_employee_overtime_no_of_days'); ?>
													</th>
													<th><?php echo $this->lang->line('xin_employee_overtime_hour'); ?></th>
													<th><?php echo $this->lang->line('xin_employee_overtime_rate'); ?></th>
												</tr>
											</thead>
											<tbody>
												<?php $i = 1;
					    $overtime_amount = 0;
					    foreach ($overtime->result() as $r_overtime) { ?>
													<?php
					        $overtime_total = $r_overtime->overtime_hours * $r_overtime->overtime_rate;
					        $overtime_amount += $overtime_total;
					        ?>
													<tr>
														<th scope="row"><?php echo $i; ?></th>
														<!-- <td><?php echo $r_overtime->overtime_title; ?></td> -->
														<td><?php echo $r_overtime->overtime_no_of_days; ?></td>
														<td><?php echo $r_overtime->overtime_hours; ?></td>
														<td><?php echo $r_overtime->overtime_rate; ?></td>
													</tr>
												<?php ++$i;
					    } ?>
											</tbody>
											<tfoot>
												<tr>
													<td colspan="3" align="right">
														<strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
													</td>
													<td><?php echo $this->Xin_model->currency_sign($overtime_amount); ?></td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php } else { ?>
						<?php $overtime_amount = 0; ?>
					<?php } ?>

					<?php
                    $deductions_amount = 0;
if ($deductions) {
    ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse" href="#set_deduction" aria-expanded="false">
									<strong>Employee Deduction</strong>
								</a> </div>
							<div id="set_deduction" class="collapse" data-parent="#accordion">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php
                                foreach ($deductions as $deduction) {
                                    $deductions_amount += $deduction->amount;
                                    ?>
													<tr>
														<td><strong><?php echo $deduction->name; ?>
																:</strong> <span class="pull-right"><?php echo $this->Xin_model->currency_sign($deduction->amount, $user_id); ?></span>
														</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span class="pull-right"><?php echo $this->Xin_model->currency_sign($deductions_amount, $user_id); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php
}
?>

					<?php
$claim_amount = 0;
if ($claims) {
    ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse" href="#set_claims" aria-expanded="false">
									<strong>Claims</strong>
								</a> </div>
							<div id="set_claims" class="collapse" data-parent="#accordion" style="">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php
                                foreach ($claims as $claim) {
                                    $claim_amount += (float) $claim->amount;
                                    ?>
													<tr>
														<td><strong><?php echo $claim->claim_type; ?>
																:</strong> <span class="pull-right"><?php echo $this->Xin_model->currency_sign($claim->amount, $user_id); ?></span>
														</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span class="pull-right"><?php echo $this->Xin_model->currency_sign($claim_amount, $user_id); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php
}
?>

					<?php
$total_allowance = 0;
if ($allowances) {
    ?>
						<div class="card hrsale-payslip mb-2">
							<div class="card-header"> <a class="text-dark collapsed" data-toggle="collapse" href="#set_allowances" aria-expanded="false">
									<strong>Allowance</strong>
								</a> </div>
							<div id="set_allowances" class="collapse" data-parent="#accordion" style="">
								<div class="box-body">
									<div class="table-responsive" data-pattern="priority-columns">
										<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
											<tbody>
												<?php
                                foreach ($allowances as $allowance) {
                                    $total_allowance += $allowance->allowance_amount;
                                    ?>
													<tr>
														<td><strong><?php echo $allowance->allowance_title; ?>
																:</strong> <span class="pull-right"><?php echo $this->Xin_model->currency_sign($allowance->allowance_amount, $user_id); ?></span>
														</td>
													</tr>
												<?php } ?>
												<tr>
													<td><strong><?php echo $this->lang->line('xin_acc_total'); ?>:</strong>
														<span class="pull-right"><?php echo $this->Xin_model->currency_sign($total_allowance, $user_id); ?></span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					<?php
}
?>


				</div>
			</div>
		</div>
	</div>

	<?php
    $final_share_price = 0;
$share_price = $this->Employees_model->get_share_data($make_payment_id);
foreach ($share_price->result() as $share) {
    $final_share_price += $share->amount;
}
?>

	<?php
$deductions = $this->Payroll_model->read_make_payment_deduction($euser_id, $payment_date);
$leave_encashment = $this->Payroll_model->read_make_payment_for_leave_encashment($euser_id, $payment_date);

$leave_encashment_amount = 0;
if ($leave_encashment) {
    $leave_encashment_amount = $leave_encashment->amount;
}
$deduction_amount = 0;
if ($deductions) {
    foreach ($deductions as $deduction) {
        $deduction_amount += $deduction->amount;
        ?>
		<?php } ?>
	<?php } ?>


	<div class="col-md-6">
		<div class="row">
			<div class="col-md-12">
				<div class="box">
					<div class="box-header with-border">
						<h3 class="box-title"> <?php echo $this->lang->line('xin_payslip_earning'); ?> </h3>
					</div>
					<div class="box-body">
						<div class="table-responsive" data-pattern="priority-columns">
							<table class="datatables-demo table table-striped table-bordered dataTable no-footer">
								<tbody>
									<?php if ($wages_type == 1) { ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_payroll_basic_salary'); ?>:</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($basic_salary); ?></span>
											</td>
										</tr>
									<?php } else { ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_employee_daily_wages'); ?>:</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($daily_wages); ?></span>
											</td>
										</tr>
									<?php } ?>
									<?php if ($total_allowance != 0 || $total_allowance != '') { ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_payroll_total_allowance'); ?>:</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($total_allowance); ?></span>
											</td>
										</tr>
									<?php } ?>
									<?php if (isset($amount_productivity_amount) != 0 || isset($amount_productivity_amount) != '') { ?>
										<tr>
											<td><strong>Productivity incentive</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($amount_productivity_amount); ?></span>
											</td>
										</tr>
									<?php } ?>
									<?php if (isset($leave_encashment) != 0 || isset($leave_encashment) != '') { ?>
										<tr>
											<td><strong>Leave Encashment</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($leave_encashment_amount); ?></span>
											</td>
										</tr>
									<?php } ?>
									<?php if (isset($festive_amount) != 0 || isset($festive_amount) != '') { ?>
										<tr>
											<td><strong>Festive Season Incentive</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($festive_amount); ?></span>
											</td>
										</tr>
									<?php } ?>

									<?php if ($commissions_amount != 0 || $commissions_amount != '') { ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_hr_commissions'); ?>:</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($commissions_amount); ?></span>
											</td>
										</tr>
									<?php } ?>
									<?php if ($total_loan != 0 || $total_loan != '') { ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_payroll_total_loan'); ?>:</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign(number_format((float) $total_loan, 2, '.', ',')); ?></span>
											</td>
										</tr>
									<?php } ?>
									<?php if ($total_other_payments != 0 || $total_other_payments != '') { ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_employee_set_other_payment'); ?>:</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($total_other_payments); ?></span>
											</td>
										</tr>
										<?php
                                            $other_payments_amount = (float) $total_other_payments + (float) $final_share_price;
									    ?>
									<?php } ?>

									<?php if ($claim_amount != 0 || $claim_amount != '') { ?>
										<tr>
											<td><strong>Claims:</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($claim_amount, $user_id); ?></span>
											</td>
										</tr>
										<?php
									    $other_payments_amount = (float) $total_other_payments + (float) $final_share_price;
									    ?>
									<?php } ?>
									<?php if ($bonus != 0 || $bonus != '') { ?>
										<tr>
											<td><strong>Bonus:</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($bonus, $user_id); ?></span>
											</td>
										</tr>
										<?php
									    $other_payments_amount = (float) $total_other_payments + (float) $final_share_price;
									    ?>
									<?php } ?>

									<?php if ($total_overtime_amount != 0 || $total_overtime_amount != '') { ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_payroll_total_overtime'); ?>:</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($total_overtime_amount); ?></span>
											</td>
										</tr>
									<?php } ?>
									<?php if ($statutory_deductions_amount != 0 || $statutory_deductions_amount != '') { ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_employee_set_statutory_deductions'); ?>:</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($statutory_deductions_amount); ?></span>
											</td>
										</tr>
									<?php } ?>
									<?php if (!empty($final_share_price)) { ?>
										<tr>
											<td><strong><?php echo 'Share Option'; ?>:</strong>
												<span class="pull-right"><?php echo $this->Xin_model->currency_sign($final_share_price); ?></span>
											</td>
										</tr>
									<?php } ?>


									<!-- cpf -->
									<?php if (isset($cpf_employee) && isset($cpf_employer)) { ?>
										<tr>
											<td><strong>CPF Employer:</strong> <span class="pull-right"><?php echo $this->Xin_model->currency_sign($cpf_employer); ?></span>
											</td>
										</tr>
										<tr>
											<td><strong>CPF Employee:</strong> <span class="pull-right"><?php echo $this->Xin_model->currency_sign($cpf_employee); ?></span>
											</td>
										</tr>
									<?php } ?>

									<!-- Contribution Funds -->
									<?php if (isset($contribution_fund)) {
									    foreach ($contribution_fund as $cf) { ?>
											<tr>
												<td><strong><?php echo $cf['contribution']; ?>:</strong> <span class="pull-right"><?php echo $this->Xin_model->currency_sign($cf['contribution_amount']); ?></span>
												</td>
											</tr>
									<?php }
									    } ?>

									<!-- Leave Deduction -->
									<?php if (isset($leave_deduction)) { ?>
										<tr>
											<td><strong>Leave Deductions:</strong> <span class="pull-right"><?php echo $this->Xin_model->currency_sign($leave_deduction); ?></span>
											</td>
										</tr>
									<?php } ?>
									<?php if (isset($sdl_amount_new)) { ?>
										<tr>
											<td><strong>SDL Amount:</strong> <span class="pull-right"><?php echo $this->Xin_model->currency_sign($sdl_amount_new); ?></span>
											</td>
										</tr>
									<?php } ?>
									<!-- Leave Deduction -->
									<?php if (isset($deduction_amount)) { ?>
										<tr>
											<td><strong>Employee Deductions:</strong> <span class="pull-right"><?php echo $this->Xin_model->currency_sign($deduction_amount); ?></span>
											</td>
										</tr>
									<?php } ?>

									<?php if ($net_salary != 0 || $net_salary != '') { ?>
										<?php
									        if ($wages_type == 1) {
									            $bs = $basic_salary;
									        } else {
									            $bs = $daily_wages;
									        }
									    // $total_earning = $bs + $total_allowances + $overtime_amount + $commissions_amount + $other_payments_amount;
									    $total_earning = (float) $bs + $festive_amount + $leave_encashment_amount + $amount_productivity_amount + (float) $total_allowance + (float) $total_overtime_amount + (float) $bonus + (float) $commissions_amount + (float) $total_other_payments + (float) $claim_amount;
									    $total_deduction = floatval($loan_de_amount) + (float) $statutory_deductions_amount;
									    $total_net_salary = (float) $total_earning - (float) $total_deduction - (float) $deduction_amount;

									    // echo $total_overtime;
									    // cpf
									    if (isset($cpf_employee)) {
									        $total_net_salary = (float) $total_net_salary - (float) $cpf_employee;
									    }

									    // contributions
									    if (isset($contribution_fund)) {
									        $total_contribution = 0;
									        foreach ($contribution_fund as $cf) {
									            $total_contribution += $cf['contribution_amount'];
									        }
									        $total_net_salary = $total_net_salary - $total_contribution;
									    }

									    // Leave Deduction
									    if (isset($leave_deduction)) {
									        $total_net_salary = $total_net_salary - $leave_deduction;
									    }
									    ?>
										<tr>
											<td><strong><?php echo $this->lang->line('xin_paid_amount'); ?>:</strong> <span class="pull-right">
													<?php echo $this->Xin_model->currency_sign($total_net_salary); ?></span>
											</td>
										</tr>
									<?php } ?>
									<?php /*?><?php if($payment_method):?>
                                    <tr>
                                        <td><strong><?php echo $this->lang->line('xin_payment_method');?>:</strong>
                                            <span class="pull-right"><?php echo $payment_method;?></span>
                                        </td>
                                    </tr>
                                    <?php endif;?>
                                    <?php if($net_salary!=0 || $net_salary!=''):?>
                                    <tr>
                                        <td><strong><?php echo $this->lang->line('xin_payment_comment');?>:</strong>
                                            <span class="pull-right"><?php echo $pay_comments;?></span>
                                        </td>
                                    </tr>
                                    <?php endif;?><?php */ ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>