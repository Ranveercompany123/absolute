<div class="modal-header">
	<?php echo form_button(['aria-label' => 'Close', 'data-dismiss' => 'modal', 'type' => 'button', 'class' => 'close', 'content' => '<span aria-hidden="true">×</span>']); ?>
	<h4 class="modal-title" id="edit-modal-data">Edit Employee Leave Encashment</h4>
</div>
<?php $attributes = ['name' => 'update_leave_encashment', 'id' => 'update_leave_encashment', 'autocomplete' => 'off']; ?>
<?php $hidden = ['u_basic_info' => 'UPDATE']; ?>
<?php echo form_open('admin/employees/update_leave_encashment', $attributes, $hidden); ?>
<?php
	$edata_usr7 = [
	    'type' => 'hidden',
	    'id' => 'user_id',
	    'name' => 'user_id',
	    'value' => $employee_id,
	];
	echo form_input($edata_usr7);
	?>

<div class="modal-body">
	<div class="row">
		<div class="col-md-4">
			<div class="form-group">
				<label for="leavetype">Encash How Many
					<i class="hrsale-asterisk">*</i>
				</label>
				<input type="text" class="form-control" name="edite_ncash_how_many" id="edite_ncash_how_many" placeholder="Encash How Many" value="<?php echo $number_of_leave; ?>">
				<input type="hidden" id="" name="id" value="<?php echo $id; ?>">
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group">
				<label for="leaveyear">Amount
					<i class="hrsale-asterisk">*</i>
				</label>
				<input type="text" class="form-control" name="number_of_amount_edit" id="number_of_amount_edit" placeholder="No of number of amount" value="<?php echo $number_of_amount; ?>">
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group">
				<label for="noofdays">Date
					<i class="hrsale-asterisk">*</i>
				</label>
				<input type="date" class="form-control" name="number_of_date" id="number_of_date" placeholder="No of Date" value="<?php echo $number_of_date; ?>">
			</div>
		</div>
		<div class="col-md-4">
            <div class="form-group">
              <label for="noofdays">Leave Balance
             <i class="hrsale-asterisk">*</i>
                </label>
                <input type="number" class="form-control" name="Leave_balance_edit" value="<?php echo $leave_balance; ?>" id="Leave_balance_edit" placeholder="Leave Balance" readonly>
                 </div>
         </div>
                                                      
             <div class="col-md-4">
             <div class="form-group">
				 <label for="noofdays">Remaining Leave
                 <i class="hrsale-asterisk">*</i>
                    </label>
                 <input type="number" class="form-control" name="remaining_leave_edit" value="<?php echo $remaining_leave; ?>" id="remaining_leave_edit" placeholder="Remaining Leave" readonly>
            </div>
        </div>

	</div>
</div>
<div class="modal-footer">
	<?php echo form_button(['data-dismiss' => 'modal', 'type' => 'button', 'class' => 'btn btn-secondary', 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_close')]); ?>
	<?php echo form_button(['name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_update')]); ?>
</div>
<?php echo form_close(); ?>

<script type="text/javascript">
	$(document).ready(function() {

		$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
		$('[data-plugin="select_hrm"]').select2({
			width: '100%'
		});



		/* Update Employee Leave */
		$("#update_leave_encashment").submit(function(e) {
			/*Form Submit*/
			e.preventDefault();
			var obj = $(this),
				action = obj.attr('name');
			$('.save').prop('disabled', true);
			$.ajax({
				type: "POST",
				url: e.target.action,
				data: obj.serialize() +
					"&is_ajax=11&data=update_leave_encashment&type=update_leave_encashment&form=" +
					action,
				cache: false,
				success: function(JSON) {
					if (JSON.error != '') {
						toastr.error(JSON.error);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.save').prop('disabled', false);
					} else {
						$('.edit-modal-data').modal('toggle');
						// On page load: table_contacts
						var xin_leave_encashment = $('#xin_leave_encashment').dataTable({
							"bDestroy": true,
							"ajax": {
								url: site_url + "employees/getleave_encashment/" + $('#user_id').val(),
								type: 'GET'
							},
							"fnDrawCallback": function(settings) {
								$('[data-toggle="tooltip"]').tooltip();
							}
						});
						xin_leave_encashment.api().ajax.reload(function() {
							toastr.success(JSON.result);
							$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						}, true);
						$('.save').prop('disabled', false);
					}
				}
			});
		});
		$('#edite_ncash_how_many').on('input', function(e) {
			e.preventDefault();
			let number_of_leave = $(this).val();
			let id = $('#user_id').val();
			if (number_of_leave == '' && number_of_leave == 0) {
				$('#encash_how_many').val(0)

			} else {
				$.ajax({
					type: "get",
					url: base_url + "/get_leave_encashment/"+id,
					data: {
						user_id: id,
						val: number_of_leave
					},
					dataType: "json",
					success: function(data) {
						


                        if (data.status) {
							
							
              
                        $("#number_of_amount_edit").val(parseFloat(data.amount_of_encash).toFixed(2));
                        $("#Leave_balance_edit").val(parseFloat(data.balance_leave));
                        $("#remaining_leave_edit").val(parseFloat(data.remaining_leave));
                        } else {
                        toastr.error(data.message);
                        $("#encash_how_many").val(0);
                        $("#number_of_amount_edit").val(0);
                        $("#Leave_balance_edit").val(parseFloat(0));
                        $("#remaining_leave_edit").val(parseFloat(0));
                        }


					}
				})


			}

		});
	});
</script>