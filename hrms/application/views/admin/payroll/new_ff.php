<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $name; ?> Pay Slip</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Comic+Neue:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap" rel="stylesheet">
	<style>
		body {
			margin-top: 5%;
			margin-left: 6%;
			margin-right: 6%;
			margin-bottom: 5%;
			font-family: times new roman !important;
			font-weight: 400;
			font-size: 25px;
		}

		table,
		.bordered-table-d {
			width: 100% !important;
		}

		.bordered-table-d {
			border-collapse: collapse;
		}


		.va-top {
			vertical-align: top;
		}

		.td-head {
			color: #ffffff;
			font-weight: bold;
			background: black;
			border-radius: 15px;
			padding-top: 10px;
			padding-bottom: 10px;
			padding-left: 20px;
			padding-right: 20px;
		}

		.text-center-d {
			text-align: center;
		}

		.no-pm {
			margin: 0;
			padding: 0;
		}


		.bordered-table-d td,
		.bordered-table-d th {
			border: 1px solid black;
			border-collapse: collapse;
		}


		.bordered-table-d td {
			padding: 10px;
		}

		.blue-text {
			/* font-family: 'Comic Sans MS', cursive; */
			font-family: times new roman !important;
			color: #32AADE;
			font-weight: bold;
		}

		.bg-new {
			background: black;
			color: #ffffff;
			font-weight: bold;
			/* border-radius: 15px 0 0 0; */
		}

		.bg-second {
			background: #e6e7e9;
			/* border-radius: 15px 0 0 0; */
		}

		/* thi=s ci tbale c=s=s */
		.company-logo {
			max-width: 100%;
			height: auto;
			margin-bottom: 20px;
		}
	</style>
</head>

<?php
$url = base_url();
if (strpos($url, 'localhost') !== false) {
	$newUrl = str_replace('https://', 'http://', $url);
} else {
	$newUrl = str_replace('https://', 'https://', $url);
}

?>

<body>

	<table>
		<tbody>
			<tr>
				<td colspan="3" style="text-align: center;">
					<img src="<?php echo $newUrl; ?>uploads/logo/payroll/<?php echo $company_logo; ?>" alt="Company Logo" class="company-logo" style="width: 10%;">
				</td>
			</tr>

			<tr>
				<td></td>


				<td style="width: 8%;"></td>

				<td style="width: 46%;">
					<!-- <p style="font-size: 25px;pt-2">For the period:</p> -->
					<table>
						<tbody>

						</tbody>
					</table>
				</td>
			</tr>

			<!--    -->
			<tr class="va-top">
				<td>
					<p class="td-head">
						Name of Employer</p>
					<p class="blue-text" style="padding-left: 3%;"><?php echo $company_name; ?></p>
				</td>
				<td></td>

				<td>
					<p class="td-head">Date of Payment</p>
					<p class="blue-text" style="padding-left: 3%;">
						<?php
						foreach ($payslip_detail as $p) { ?>
							<?php echo date('d-m-Y', strtotime($p->year_to_date)) . ''; ?>
						<?php } ?>
					</p>
				</td>
			</tr>


			<tr class="va-top">
				<td>
					<p class="td-head">
						Name of Employee</p>
					<p class="blue-text" style="padding-left: 3%; font-size: 28px;"><?php echo $name; ?></p>
				</td>
				<td></td>
				<td>
					<p class="td-head">Mode of Payment</p>
					<p style="padding-left: 1%;">
						<?php if ($mode == 'cash') { ?>
							<span>Cash</span>
						<?php } elseif ($mode == 'Cheque') { ?>
							<span>Cheque</span>
						<?php } elseif ($mode == 'Bank' || $mode == 'account') { ?>
							<span>GIRO</span>
						<?php } else { ?>
							<span>—</span> <!-- optional: show dash if nothing matches -->
						<?php } ?>
					</p>

				</td>
			</tr>

			<tr>
				<td class="va-top">
					<table class="bordered-table-d" style="font-size: 25px;">
						<tbody>
							<tr>
								<td class="bg-new">Item</td>
								<td class="bg-new" colspan="2">Amount</td>
							</tr>
							<tr>
								<td class="bg-second">Basic Pay</td>
								<td class="blue-text"><?php echo $this->Xin_model->currency_sign($basic_pay, $user_id); ?></td>
								<td class="bg-second" style="width: 15%;text-align: center;">(A)</td>
							</tr>


							<tr>
								<td class="bg-second">Total Allowances<br>
									<span style="font-size: 20px; font-style: italic;">(Breakdown shown below)</span>
								</td>
								<?php
								$allowance_total = 0;
								if ($allowances) {
									foreach ($allowances as $al) {
										$allowance_total += $al->allowance_amount;
									}
								}
								?>
								<td class="blue-text"><?php echo $this->Xin_model->currency_sign($allowance_total ?? 0, $user_id); ?></td>
								<td class="bg-second" style="width: 15%;text-align: center;">(B)</td>
							</tr>

							<?php
							if ($allowances) {
								foreach ($allowances as $al) {
							?>
									<tr>
										<td style="height: 25px;"><?php echo $al->allowance_title; ?></td>
										<td class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($al->allowance_amount, $user_id); ?></td>
									</tr>
							<?php }
							}
							?>
							<tr>
								<td class="bg-second">Gross Pay (A + B)</td>
								<td class="blue-text"><?php echo $this->Xin_model->currency_sign($basic_pay + $allowance_total, $user_id); ?></td>
								<td class="bg-second" style="width: 15%;text-align: center;">(C)</td>
							</tr>
							<tr>
								<td style="height: 25px;"></td>
								<td class="blue-text" colspan="2"></td>
							</tr>

							<tr>
								<?php
								$total_deduction = 0;
								if ($deductions) {
									foreach ($deductions as $deduction) {
										$total_deduction += $deduction->amount;
									}
								}
								if ($loans) {
									foreach ($loans as $loan) {
										$total_deduction += $loan->loan_amount;
									}
								}
								if ($statutory_deductions) {
									foreach ($statutory_deductions as $statutory_deduction) {
										$total_deduction += $statutory_deduction->deduction_amount;
									}
								}
								if ($leave_deduction) {
									$total_deduction += $leave_deduction;
								}
								?>
								<td class="bg-second">Total Deductions<br>
									<span style="font-size: 20px;font-style: italic;">(Breakdown shown below)</span>
								</td>
								<td class="blue-text"><?php echo $this->Xin_model->currency_sign($total_deduction + $cpf_employee, $user_id);
														?></td>
								<td class="bg-second" style="width: 15%;text-align: center;">(D)</td>
							</tr>

							<?php
							if ($deductions) {
								foreach ($deductions as $deduction) {
							?>
									<tr>
										<td style="height: 25px;"><?php echo $deduction->name; ?></td>
										<td class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($deduction->amount, $user_id); ?></td>

									</tr>
								<?php } ?>
							<?php } ?>
							<?php if ($loans) {
								foreach ($loans as $loan) {
							?>
									<tr>
										<td style="height: 25px;"><?php echo $loan->loan_title; ?> (Loan)</td>
										<td class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($loan->loan_amount, $user_id); ?></td>

									</tr>
								<?php } ?>
							<?php } ?>

							<?php
							if ($statutory_deductions) {
								foreach ($statutory_deductions as $statutory_deduction) {
							?>
									<tr>
										<td style="height: 25px;"><?php echo $statutory_deduction->deduction_title; ?></td>
										<td class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($statutory_deduction->deduction_amount, $user_id); ?></td>
									</tr>
							<?php
								}
							} ?>
							<?php if ($leave_deduction) { ?>
								<tr>
									<td>Leave Deductions</td>
									<td class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($leave_deduction, $user_id); ?></td>
								</tr>
							<?php } ?>
							<?php if ($sdl_amount_new) { ?>
								<tr>
									<td>SDL Amount</td>
									<td class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($sdl_amount_new, $user_id); ?></td>
								</tr>
							<?php } ?>
							<tr style="display: <?php echo ($cpf_employee > 0) ? 'table-row' : 'none'; ?>">
								<td>Employee’s CPF Deduction</td>
								<td class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($cpf_employee, $user_id); ?></td>
							</tr>
						</tbody>
					</table>
				</td>
				<td></td>
				<td class="va-top">
					<table class="bordered-table-d" style="font-size: 25px;">
						<tbody>
							<tr>
								<td colspan="3" class="bg-new">Overtime Details</td>
							</tr>
							<tr>
								<td class="bg-second">
									Overtime Payment Period(s)
								</td>
								<td class="blue-text" colspan="2">01-<?php echo $date_of_payment; ?> to <?php echo cal_days_in_month(CAL_GREGORIAN, date('06', strtotime($date_of_payment)), date('Y', strtotime($date_of_payment))); ?>-<?php echo $date_of_payment; ?></td>
							</tr>
							<?php
							$overtime_hours = 0;
							$overtime_hours_pay = 0;
							if ($overtimes) {
								foreach ($overtimes as $over_time) {
									$overtime_hours += $over_time->overtime_hours;
									$overtime_hours_pay += (float) $over_time->total_overtime;
								}
							}
							?>
							<tr>
								<td class="bg-second">Overtime Hours Worked</td>
								<td class="blue-text" colspan="2"><?php echo $overtime_hours; ?></td>
							</tr>
							<tr>
								<td class="bg-second">Total Overtime Pay</td>
								<td class="blue-text"><?php echo $this->Xin_model->currency_sign($overtime_hours_pay + $total_overtime_amount, $user_id); ?></td>
								<td class="bg-second" style="width: 15%;text-align: center;">(E)</td>
							</tr>
							<?php
							if ($commissions) {
								foreach ($commissions as $c) {
									$name = $this->PaymentDeduction_Model->get_commissions_title($c->commission_id);
							?>
									<tr>
										<td style="height: 25px;"><?php echo $name[0]->payment_deduction_name ?? ''; ?></td>
										<td class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($c->commission_amount ?? ''); ?></td>
									</tr>
							<?php }
							}
							?>

							<?php
							$total_other_payment = 0;
							if ($other_payments) {
								foreach ($other_payments as $other_payment) {
									$total_other_payment += $other_payment->payments_amount;
								}
							}
							if ($claims) {
								foreach ($claims as $claim) {
									$total_other_payment += (float) $claim->amount;
								}
							}
							?>
							<tr>
								<td class="bg-second">Other Additional Payments<br>
									<span style="font-size: 20px;font-style: italic;">(Breakdown shown below)</span>
								</td>
								<td class="blue-text"><?php echo $this->Xin_model->currency_sign($total_other_payment + $bonus_amount, $user_id);
														?></td>
								<td class="bg-second" style="width: 15%;text-align: center;">(F)</td>
							</tr>
							<?php
							if ($other_payments) {
								foreach ($other_payments as $other_payment) { ?>
									<tr>
										<td style="height: 25px;"><?php echo $other_payment->payments_title; ?></td>
										<td class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($other_payment->payments_amount, $user_id); ?></td>
									</tr>
							<?php }
							}
							?>
							<?php
							if ($claims) {
								foreach ($claims as $claim) { ?>
									<tr>
										<td style="height: 25px;"><?php echo $claim->claim_type; ?></td>
										<td class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($claim->amount, $user_id); ?></td>
									</tr>
							<?php }
							}
							?>


							<tr style="display: <?php echo ($amount_productivity_amount > 0) ? 'table-row' : 'none'; ?>">
								<td class="bg-second" style="height: 40px;">Productivity Incentive</td>
								<td colspan="2" class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($amount_productivity_amount); ?></td>
							</tr>
							<tr style="display: <?php echo ($leave_encashment_amount > 0) ? 'table-row' : 'none'; ?>">
								<td class="bg-second" style="height: 40px;">Leave Encashment</td>
								<td colspan="2" class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($leave_encashment_amount); ?></td>
							</tr>
							<tr style="display: <?php echo ($festive_amount > 0) ? 'table-row' : 'none'; ?>">
								<td class="bg-second" style="height: 40px;">Festive Season Incentive</td>
								<td colspan="2" class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($festive_amount); ?></td>
							</tr>
							<tr>
								<td class="bg-second" style="height: 40px;">Net Pay (C-D+E+F)</td>
								<td colspan="2" class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($total_pay+ $bonus_amount + $advance_pay, $user_id); ?></td>
							</tr>
							<tr style="display: <?php echo ($cpf_employer > 0) ? 'table-row' : 'none'; ?>">
								<td class="bg-second" style="height: 65px;">Employer’s CPF Contribution</td>
								<td colspan="2" class="blue-text" colspan="2"><?php echo $this->Xin_model->currency_sign($cpf_employer, $user_id); ?></td>
							</tr>
						</tbody>
					</table>
				</td>
			</tr>
		</tbody>
	</table>
</body>

</html>