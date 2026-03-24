<?php if (isset($_GET['jd']) && isset($_GET['field_id']) && $_GET['data'] == 'es_employee_claim_info' && $_GET['data'] == 'es_employee_claim_info') {
    $role_resources_ids = $this->Xin_model->user_role_resource();
    $result = $this->Department_model->ajax_company_employee_info($company_id);
    ?>

    <div class="modal-header">
        <?php echo form_button(['aria-label' => 'Close', 'data-dismiss' => 'modal', 'type' => 'button', 'class' => 'close', 'content' => '<span aria-hidden="true">×</span>']); ?>
        <h4 class="modal-title" id="edit-modal-data">Edit Claim</h4>
    </div>
    <?php $attributes = ['name' => 'e_claim_info', 'id' => 'e_claim_info', 'autocomplete' => 'off']; ?>
    <?php $hidden = ['u_basic_info' => 'UPDATE']; ?>
    <?php echo form_open_multipart('admin/claim/e_claim_info', $attributes, $hidden); ?>
    <?php
        $edata_usr7 = [
            'type' => 'hidden',
            'id' => 'user_id',
            'name' => 'user_id',
            'value' => $employee_id,
        ];
    echo form_input($edata_usr7);
    ?>
    <?php
    $edata_usr8 = [
        'type' => 'hidden',
        'id' => 'claim_id',
        'name' => 'claim_id',
        'value' => $claim_id,
    ];
    echo form_input($edata_usr8);
    ?>


    <div class="modal-body">
        <div class="row">
            <div class="col-md-4">

                <div class="form-group">
                    <label for="first_name"><?php echo $this->lang->line('left_company'); ?><i class="hrsale-asterisk">*</i></label>
                    <select class="form-control" name="company_id" id="aj_company_edit" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
                        <option value=""></option>
                        <?php foreach ($get_all_companies as $company) { ?>
                            <option value="<?php echo $company->company_id; ?>" <?php echo ($company->company_id == $company_id) ? 'selected' : ''; ?>>
                                <?php echo $company->name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group" id="employee_ajax_edit">
                    <label for="employees" class="control-label"><?php echo $this->lang->line('xin_employee'); ?><i class="hrsale-asterisk">*</i></label>
                    <select class="form-control" name="employee_id" id="employee_id" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_choose_an_employee'); ?>">
                        <?php foreach ($result as $em) { ?>
                            <option value="<?php echo $em->user_id; ?>" <?php echo ($em->user_id == $employee_id) ? 'selected' : ''; ?>><?php echo $em->first_name.' '.$em->last_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="casual_leave" class="control-label">Claim Type</label>
                    <select name="claim_type" id="claim_type" class="form-control" data-plugin="select_hrm" data-placeholder="Claim Type">
                        <option value="">Select Claim Type</option>
                           <?php foreach ($claim_types as $cl) { ?>
                        <option value="<?php echo $cl->claim_type_id; ?>" <?php echo ($cl->claim_type_id == $claim_type_id) ? 'selected' : ''; ?> >
                            <?php echo $cl->name; ?>
                        </option>
                        <?php }?>

                    </select>
                </div>
            </div>
        </div>
        <div class="row">

            <div class="col-md-4">
                <div class="form-group">
                    <label for="medical_leave" class="control-label">Amount</label>
                    <input class="form-control" placeholder="Amount" name="amount" type="text" value="<?php echo number_format($amount, 2); ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="medical_leave" class="control-label">Date</label>
                    <input class="form-control es_date" placeholder="Date" name="date" type="text" value="<?php echo $date; ?>">
                </div>
            </div>



            <div class="col-md-4">
                <div class="form-group">
                    <label for="medical_leave" class="control-label">Attachment</label>
                    <input class="form-control" placeholder="Attachment" name="attachment" type="file">
                    <span data-toggle="tooltip" data-placement="top" title="Download"><a href="<?php echo site_url().'admin/download?type=claim&filename='.$attachment; ?>"><button type="button" class="btn btn-secondary btn-sm m-b-0-0 waves-effect waves-light" title="'.$this->lang->line('xin_download').'"><i class="fa fa-download"></i></button></a></span>'
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="noofdays">Description
                        <i class="hrsale-asterisk">*</i>
                    </label>
                    <textarea type="text" class="form-control" name="claim_description" placeholder="description"><?php echo $claim_description; ?></textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label for="medical_leave" class="control-label">Status</label>
                    <select name="status" id="" class="form-control">
                        <option value="1" <?php echo ($status == 1) ? 'selected' : ''; ?>>Approve</option>
                        <option value="2" <?php echo ($status == 2) ? 'selected' : ''; ?>>Rejected</option>
                    </select>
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
            jQuery("#aj_company_edit").change(function() {
                jQuery.get(base_url + "/get_leave_employees/" + jQuery(this).val(), function(data, status) {
                    jQuery('#employee_ajax_edit').html(data);
                });
            });
            $('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
            $('[data-plugin="select_hrm"]').select2({
                width: '100%'
            });

            $('.es_date').datepicker({
                changeMonth: true,
                changeYear: true,
                // dateFormat: 'yy-mm-dd',
                dateFormat: js_date_format,
                yearRange: '1950:' + (new Date().getFullYear() + 1)
            });


            /* Update leave info */
            $("#e_claim_info").submit(function(e) {
                /*Form Submit*/
                e.preventDefault();
                var obj = $(this),
                    action = obj.attr('name');
                $('.save').prop('disabled', true);

                var fd = new FormData(this);
                fd.append("is_ajax", 23);
                fd.append("type", 'e_claim_info');
                fd.append("data", 'e_claim_info');
                fd.append("form", action);


                $.ajax({
                    type: "POST",
                    url: e.target.action,
                    // data: obj.serialize() + "&is_ajax=23&data=e_claim_info&type=e_claim_info&form=" +
                    //     action,
                    data: fd,
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(JSON) {
                        if (JSON.error != '') {
                            toastr.error(JSON.error);
                            $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                            $('.save').prop('disabled', false);
                        } else {
                            $('.edit-modal-data').modal('toggle');
                            // On page load:
                            var xin_table = $('#xin_table').dataTable({
                                "bDestroy": true,
                                "ajax": {
                                    url: site_url + "claim/claim_list/",
                                    type: 'GET'
                                },
                                columnDefs: [{
                                        targets: 4,
                                        type: 'custom-date'
                                    } // Apply custom sorting to the first column
                                ],
                                "fnDrawCallback": function(settings) {
                                    $('[data-toggle="tooltip"]').tooltip();
                                }
                            });
                            xin_table.api().ajax.reload(function() {
                                toastr.success(JSON.result);
                                $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                            }, true);
                            $('.save').prop('disabled', false);
                        }
                    }
                });
            });
        });
    </script>


<?php }
