<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['transfer_id']) && $_GET['data'] == 'transfer') {
    ?>
<?php $session = $this->session->userdata('username'); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
    </button>
    <h4 class="modal-title" id="edit-modal-data"><?php echo $this->lang->line('xin_edit_transfer'); ?></h4>
</div>
<?php $attributes = ['name' => 'edit_transfer', 'id' => 'edit_transfer', 'autocomplete' => 'off', 'class' => 'm-b-1']; ?>
<?php $hidden = ['_method' => 'EDIT', '_token' => $transfer_id, 'ext_name' => $employee_id]; ?>
<?php echo form_open('admin/transfers/update/'.$transfer_id, $attributes, $hidden); ?>
<div class="modal-body">
    <div class="row">
        <div class="col-md-6">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="transfer_date"><?php echo $this->lang->line('xin_transfer_date'); ?></label>
                        <input class="form-control edate"
                            placeholder="<?php echo $this->lang->line('xin_transfer_date'); ?>" readonly
                            name="transfer_date" type="text" value="<?php echo $transfer_date; ?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group" id="department_ajx">
                        <?php $cresult = $this->Company_model->ajax_company_departments_info($company_id); ?>
                        <label
                            for="transfer_department"><?php echo $this->lang->line('xin_transfer_to_department'); ?></label>
                        <select class="select2" data-plugin="select_hrm"
                            data-placeholder="<?php echo $this->lang->line('xin_select_department'); ?>"
                            name="transfer_department" id="transfer_department">
                            <option value=""></option>
                            <?php foreach ($cresult as $department) {?>
                            <option value="<?php echo $department->department_id; ?>"
                                <?php if ($department->department_id == $transfer_department) { ?> selected="selected"
                                <?php }?>><?php echo $department->department_name; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group" id="subdepartment_ajx">
                        <?php $sresult = get_sub_departments($transfer_department); ?>
                        <label
                            for="transfer_subdepartment"><?php echo $this->lang->line('xin_transfer_to_subdepartment'); ?></label>
                        <select class="select2" data-plugin="select_hrm"
                            data-placeholder="<?php echo $this->lang->line('xin_select_sub_department'); ?>"
                            name="transfer_subdepartment" id="aj_subdepartment">
                            <option value=""></option>
                            <?php foreach ($sresult as $sub_department) {?>
                            <option value="<?php echo $sub_department->sub_department_id; ?>"
                                <?php if ($sub_department->sub_department_id == $transfer_sub_department) { ?> selected="selected"
                                <?php }?>><?php echo $sub_department->department_name; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
            <div class="col-md-6">
                    <div class="form-group" id="designation_div">
                        <?php $dresult = $this->Designation_model->ajax_designation_information($transfer_sub_department); ?>
                        <label
                            for="transfer_location"><?php echo $this->lang->line('xin_transfer_to_designation'); ?></label>
                        <select class="select2" data-plugin="select_hrm"
                            data-placeholder="<?php echo $this->lang->line('xin_transfer_select_designation'); ?>"
                            name="transfer_designation">
                            <option value=""></option>
                            <?php foreach ($dresult as $designation) {?>
                            <option value="<?php echo $designation->designation_id; ?>"
                                <?php if ($designation->designation_id == $transfer_designation) { ?> selected="selected"
                                <?php }?>><?php echo $designation->designation_name; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group" id="location_ajx">
                        <?php $lresult = $this->Department_model->ajax_location_information($company_id); ?>
                        <label
                            for="transfer_location"><?php echo $this->lang->line('xin_transfer_to_location'); ?></label>
                        <select class="select2" data-plugin="select_hrm"
                            data-placeholder="<?php echo $this->lang->line('xin_transfer_select_location'); ?>"
                            name="transfer_location">
                            <option value=""></option>
                            <?php foreach ($lresult as $location) {?>
                            <option value="<?php echo $location->location_id; ?>"
                                <?php if ($location->location_id == $transfer_location) { ?> selected="selected"
                                <?php }?>><?php echo $location->location_name; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="status"><?php echo $this->lang->line('dashboard_xin_status'); ?></label>
                        <select name="status" id="select2-demo-6" class="form-control" data-plugin="select_hrm"
                            data-placeholder="<?php echo $this->lang->line('xin_choose_status'); ?>">
                            <option value="0" <?php if ($status == '0') { ?> selected <?php } ?>>
                                <?php echo $this->lang->line('xin_pending'); ?></option>
                            <option value="1" <?php if ($status == '1') { ?> selected <?php } ?>>
                                <?php echo $this->lang->line('xin_accepted'); ?></option>
                            <option value="2" <?php if ($status == '2') { ?> selected <?php } ?>>
                                <?php echo $this->lang->line('xin_rejected'); ?></option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="description"><?php echo $this->lang->line('xin_description'); ?></label>
                        <textarea class="form-control textarea"
                            placeholder="<?php echo $this->lang->line('xin_description'); ?>" name="description"
                            cols="30" rows="5" id="description2"><?php echo $description; ?></textarea>
                    </div>
                </div>
                <div class="col-md-12">
                                        <?php if ($user_info[0]->user_role_id == 1) { ?>
                                <div class="form-group">
                                    <label for="first_name">Transfer To(<?php echo $this->lang->line('left_company'); ?>)<i
                                            class="hrsale-asterisk">*</i></label>
                                    <select class="form-control" name="company_id_to" id="aj_company_to"
                                        data-plugin="select_hrm"
                                        data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
                                        <option value=""></option>
                                        <?php foreach ($get_all_companies as $company) {?>
                                        <option value="<?php echo $company->company_id; ?>" <?php if ($company->company_id == $company_id_to) { ?> selected <?php } ?>><?php echo $company->name; ?>
                                        </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <?php } else {?>
                                <?php $ecompany_id = $user_info[0]->company_id; ?>
                                <div class="form-group">
                                    <label for="first_name">Transfer To(<?php echo $this->lang->line('left_company'); ?>)<i
                                            class="hrsale-asterisk">*</i></label>
                                    <select class="form-control" name="company_id_to" id="aj_company_to"
                                        data-plugin="select_hrm"
                                        data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
                                        <option value=""></option>
                                        <?php foreach ($get_all_companies as $company) {?>
                                        <?php if ($ecompany_id == $company->company_id) { ?>
                                        <option value="<?php echo $company->company_id; ?>" <?php if ($company->company_id == $company_id_to) { ?> selected <?php } ?>><?php echo $company->name; ?>
                                        </option>
                                        <?php }?>
                                        <?php } ?>
                                    </select>
                                </div>
                                <?php } ?>
                                    </div>
            </div>

        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary"
        data-dismiss="modal"><?php echo $this->lang->line('xin_close'); ?></button>
    <button type="submit" class="btn btn-primary"><?php echo $this->lang->line('xin_update'); ?></button>
</div>
<?php echo form_close(); ?>
<script type="text/javascript">
$(document).ready(function() {

    jQuery("#ajx_company").change(function() {
        jQuery.get(base_url + "/get_departments/" + jQuery(this).val(), function(data, status) {
            jQuery('#department_ajx').html(data);
        });
        jQuery.get(base_url + "/get_locations/" + jQuery(this).val(), function(data, status) {
            jQuery('#location_ajx').html(data);
        });
        jQuery.get(base_url + "/get_employees/" + jQuery(this).val(), function(data, status) {
            jQuery('#employee_ajx').html(data);
        });
    });
    jQuery("#transfer_department").change(function(){
        console.log(1);
		jQuery.get(base_url+"/get_edit_sub_departments/"+jQuery(this).val(), function(data, status){
            
			jQuery('#subdepartment_ajx').html(data);
		});
	});
    jQuery("#edit_subdepartment").change(function() {
      
        jQuery.get(base_url + "/designation/" + jQuery(this).val(), function(data, status) {
            jQuery('#designation_div').html(data);
        });
    });
    $('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
    $('[data-plugin="select_hrm"]').select2({
        width: '100%'
    });

    $('.edate').datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: 'dd-mm-yy',
        yearRange: '1900:' + (new Date().getFullYear() + 15),
        beforeShow: function(input) {
            $(input).datepicker("widget").show();
        }
    });

    /* Edit data */
    $("#edit_transfer").submit(function(e) {
        e.preventDefault();
        var obj = $(this),
            action = obj.attr('name');
        $('.save').prop('disabled', true);
        $.ajax({
            type: "POST",
            url: e.target.action,
            data: obj.serialize() + "&is_ajax=1&edit_type=transfer&form=" + action,
            cache: false,
            success: function(JSON) {
                if (JSON.error != '') {
                    toastr.error(JSON.error);
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    $('.save').prop('disabled', false);
                } else {
                    // On page load: datatable
                    var xin_table = $('#xin_table').dataTable({
                        "bDestroy": true,
                        "ajax": {
                            url: "<?php echo site_url('admin/transfers/transfer_list'); ?>",
                            type: 'GET'
                        },
                        dom: 'lBfrtip',
                        "buttons": ['csv', 'excel', 'pdf',
                        'print'], // colvis > if needed
                        "fnDrawCallback": function(settings) {
                            $('[data-toggle="tooltip"]').tooltip();
                        }
                    });
                    xin_table.api().ajax.reload(function() {
                        toastr.success(JSON.result);
                    }, true);
                    $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
                    $('.edit-modal-data').modal('toggle');
                    $('.save').prop('disabled', false);
                }
            }
        });
    });
});
</script>
<?php } elseif (isset($_GET['jd']) && isset($_GET['transfer_id']) && $_GET['data'] == 'view_transfer') {
    ?>
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
    </button>
    <h4 class="modal-title" id="edit-modal-data"><?php echo $this->lang->line('xin_view_transfer'); ?></h4>
</div>
<form class="m-b-1">
    <div class="modal-body">
        <table class="footable-details table table-striped table-hover toggle-circle">
            <tbody>
                <tr>
                    <th><?php echo $this->lang->line('module_company_title'); ?></th>
                    <td style="display: table-cell;"><?php foreach ($get_all_companies as $company) {?>
                        <?php if ($company_id == $company->company_id) { ?>
                        <?php echo $company->name; ?>
                        <?php }?>
                        <?php } ?></td>
                </tr>
                <tr>
                    <th><?php echo $this->lang->line('xin_employee_transfer'); ?></th>
                    <td style="display: table-cell;"><?php foreach ($all_employees as $employee) {?>
                        <?php if ($employee_id == $employee->user_id) { ?>
                        <?php echo $employee->first_name.' '.$employee->last_name; ?>
                        <?php }?>
                        <?php } ?></td>
                </tr>
                <tr>
                    <th><?php echo $this->lang->line('xin_transfer_date'); ?></th>
                    <td style="display: table-cell;"><?php echo $this->Xin_model->set_date_format($transfer_date); ?>
                    </td>
                </tr>
                <tr>
                    <th><?php echo $this->lang->line('xin_transfer_to_department'); ?></th>
                    <td style="display: table-cell;"><?php foreach ($all_departments as $department) {?>
                        <?php if ($transfer_department == $department->department_id) { ?>
                        <?php echo $department->department_name; ?>
                        <?php }?>
                        <?php } ?></td>
                </tr>
                <tr>
                    <th><?php echo $this->lang->line('xin_transfer_to_subdepartment'); ?></th>
                    <td style="display: table-cell;"><?php foreach ($all_sub_department->result() as $sub_department) {?>
                        <?php if ($transfer_sub_department == $sub_department->sub_department_id) { ?>
                        <?php echo $sub_department->department_name; ?>
                        <?php }?>
                        <?php } ?></td>
                </tr>
                <tr>
                    <th><?php echo $this->lang->line('xin_transfer_to_designation'); ?></th>
                    <td style="display: table-cell;"><?php foreach ($all_designations as $designation) {?>
                        <?php if ($transfer_designation == $designation->designation_id) { ?>
                        <?php echo $designation->designation_name; ?>
                        <?php }?>
                        <?php } ?></td>
                </tr>
                <tr>
                    <th><?php echo $this->lang->line('xin_transfer_to_location'); ?></th>
                    <td style="display: table-cell;"><?php foreach ($all_locations as $location) {?>
                        <?php if ($transfer_location == $location->location_id) { ?>
                        <?php echo $location->location_name; ?>
                        <?php }?>
                        <?php } ?></td>
                </tr>
                <tr>
                    <th><?php echo $this->lang->line('dashboard_xin_status'); ?></th>
                    <td style="display: table-cell;">
                        <?php if ($status == '0') {
                            $t_status = $this->lang->line('xin_pending'); ?>
                        <?php } ?>
                        <?php if ($status == '1') {
                            $t_status = $this->lang->line('xin_accepted'); ?>
                        <?php } ?>
                        <?php if ($status == '2') {
                            $t_status = $this->lang->line('xin_rejected'); ?>
                        <?php } ?>
                        <?php echo $t_status; ?></td>
                </tr>
                <tr>
                    <th><?php echo $this->lang->line('xin_description'); ?></th>
                    <td style="display: table-cell;"><?php echo html_entity_decode($description); ?></td>
                </tr>
                 <tr>
                    <th>Transfer To (<?php echo $this->lang->line('module_company_title'); ?>)</th>
                    <td style="display: table-cell;"><?php foreach ($get_all_companies as $company) {?>
                        <?php if ($company_id_to == $company->company_id) { ?>
                        <?php echo $company->name; ?>
                        <?php }?>
                        <?php } ?></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
            data-dismiss="modal"><?php echo $this->lang->line('xin_close'); ?></button>
    </div>
    <?php echo form_close(); ?>
    <?php }
?>