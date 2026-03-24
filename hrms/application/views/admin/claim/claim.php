<?php
/* Leave Application view
*/
?>
<?php $session = $this->session->userdata('username'); ?>
<?php $user = $this->Xin_model->read_employee_info($session['user_id']); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $xuser_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>
<?php
// reports to
$reports_to = get_reports_team_data($session['user_id']); ?>
<?php if ($xuser_info[0]->user_role_id == 1) { ?>
    <div id="filter_hrsale" class="collapse add-formd <?php echo $get_animate; ?>" data-parent="#accordion" style="">
        <div class="row">
            <div class="col-md-12">
                <div class="box mb-4">
                    <div class="box-header  with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('xin_filter'); ?></h3>
                        <div class="box-tools pull-right"> <a class="text-dark collapsed" data-toggle="collapse" href="#filter_hrsale" aria-expanded="false">
                                <button type="button" class="btn btn-xs btn-primary"> <span class="fa fa-minus"></span>
                                    <?php echo $this->lang->line('xin_hide'); ?></button>
                            </a> </div>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
                                <?php $attributes = ['name' => 'ihr_report', 'id' => 'ihr_report', 'class' => 'm-b-1 add form-hrm']; ?>
                                <?php $hidden = ['user_id' => $session['user_id']]; ?>
                                <?php echo form_open('admin/timesheet/leave_list', $attributes, $hidden); ?>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="department"><?php echo $this->lang->line('module_company_title'); ?></label>
                                            <select class="form-control" name="company" id="aj_companyf" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('module_company_title'); ?>" >
                                                <option value="0"><?php echo $this->lang->line('xin_all_companies'); ?>
                                                </option>
                                                <?php foreach ($get_all_companies as $company) { ?>
                                                    <option value="<?php echo $company->company_id; ?>">
                                                        <?php echo $company->name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group" id="employee_ajaxf">
                                            <label for="department"><?php echo $this->lang->line('dashboard_single_employee'); ?></label>
                                            <select id="employee_id" name="employee_id" class="form-control" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_choose_an_employee'); ?>">
                                                <option value="0"><?php echo $this->lang->line('xin_all_employees'); ?>
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="status"><?php echo $this->lang->line('dashboard_xin_status'); ?></label>
                                            <select class="form-control" name="status" id="status" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('dashboard_xin_status'); ?>">
                                                <option value="ALL"><?php echo $this->lang->line('xin_acc_all'); ?></option>
                                                <option value="0"><?php echo $this->lang->line('xin_pending'); ?></option>
                                                <option value="1"><?php echo $this->lang->line('xin_approved'); ?></option>
                                                <option value="2"><?php echo $this->lang->line('xin_rejected'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="status">From Date</label>
                                            <input type="date" name="from_date" class="form-control" value="" id="from_date">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-1"><label for="xin_get">&nbsp;</label><button name="hrsale_form" type="submit" class="btn btn-primary"><i class="fa fa fa-check-square-o"></i>
                                            <?php echo $this->lang->line('xin_get'); ?></button>
                                    </div>
                                </div>

                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<?php if (in_array('287', $role_resources_ids)) { ?>

    <?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>

    <div class="box mb-4 <?php echo $get_animate; ?>">
        <div id="accordion">
            <div class="box-header with-border">
                <h3 class="box-title">Add Claim</h3>
                <div class="box-tools pull-right"> <a class="text-dark collapsed" data-toggle="collapse" href="#add_form" aria-expanded="false">
                        <button type="button" class="btn btn-xs btn-primary"> <span class="ion ion-md-add"></span>
                            <?php echo $this->lang->line('xin_add_new'); ?></button>
                    </a> </div>
            </div>
            <div id="add_form" class="collapse add-form <?php echo $get_animate; ?>" data-parent="#accordion" style="">
                <div class="box-body">
                    <?php $attributes = ['name' => 'add_leave', 'id' => 'employee_update_claim', 'autocomplete' => 'off']; ?>
                    <?php $hidden = ['_user' => $session['user_id']]; ?>
                    <?php echo form_open('admin/claim/add_claim', $attributes, $hidden); ?>



                    <div class="bg-white">
                        <div class="box-block">
                            <div class="row">
                                <div class="col-md-12">
                                    <?php $role_resources_ids = $this->Xin_model->user_role_resource();
    if ($user_info[0]->user_role_id == 1) { ?>
                                        <div class="row">
                                            <div class="col-md-4">

                                                <div class="form-group">
                                                    <label for="first_name"><?php echo $this->lang->line('left_company'); ?><i class="hrsale-asterisk">*</i></label>
                                                    <select class="form-control" name="company_id" id="aj_company" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('left_company'); ?>">
                                                        <option value=""></option>
                                                        <?php foreach ($get_all_companies as $company) { ?>
                                                            <option value="<?php echo $company->company_id; ?>">
                                                                <?php echo $company->name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group" id="employee_ajax">
                                                    <label for="employees" class="control-label"><?php echo $this->lang->line('xin_employee'); ?><i class="hrsale-asterisk">*</i></label>
                                                    <select disabled="disabled" class="form-control" name="employee_id" id="employee_id" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_choose_an_employee'); ?>">
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="leavetype">Claim Type
                                                        <i class="hrsale-asterisk">*</i>
                                                    </label>
                                                    <select name="claim_type" id="claim_type" class="form-control" data-plugin="select_hrm" data-placeholder="Claim Type">
                                                        <option value="">Select Claim Type</option>
                                                        <?php foreach ($claim_types as $list) { ?>
                                                            <option value="<?php echo $list->claim_type_id; ?>">
                                                                <?php echo $list->name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="noofdays">Amount
                                                        <i class="hrsale-asterisk">*</i>
                                                    </label>
                                                    <input type="text" class="form-control" name="amount" placeholder="Amount">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="noofdays">Date
                                                        <i class="hrsale-asterisk">*</i>
                                                    </label>
                                                    <input type="text" class="form-control cont_date" name="date" placeholder="Date">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="noofdays">Attachment
                                                        <i class="hrsale-asterisk">*</i>
                                                    </label>
                                                    <input type="file" class="form-control" name="attachment" placeholder="Attachment">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="noofdays">Description
                                                        <i class="hrsale-asterisk">*</i>
                                                    </label>
                                                    <textarea type="text" class="form-control" name="claim_description" placeholder="description"></textarea>
                                                </div>
                                            </div>

                                        </div>
                                    <?php } ?>

                                </div>

                            </div>

                            <div class="form-actions box-footer">
                                <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                    <?php echo $this->lang->line('xin_save'); ?> </button>
                            </div>
                        </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($xuser_info[0]->user_role_id == 1) { ?>
    <div class="box <?php echo $get_animate; ?>">
        <div class="box-header with-border">
            <h3 class="box-title"><?php echo $this->lang->line('xin_list_all'); ?>
                Claim</h3>
            <?php if ($xuser_info[0]->user_role_id == 1) { ?><div class="box-tools pull-right"> <a class="text-dark collapsed" data-toggle="collapse" href="#filter_hrsale" aria-expanded="false">
                        <button type="button" class="btn btn-xs btn-primary"> <span class="fa fa-filter"></span>
                            <?php echo $this->lang->line('xin_filter'); ?></button>
                    </a> </div><?php } ?>
        </div>
        <div class="box-body">
            <div class="box-datatable table-responsive">
                <table class="datatables-demo table table-striped table-bordered" id="xin_table">
                    <thead>
                        <tr>
                            <th><?php echo $this->lang->line('xin_action'); ?></th>
                            <th>Status Button</th>
                            <th>Company Name</th>
                            <th>Employee Name</th>
                            <th>Claim Type
                            </th>

                            <th>Amount</th>
                            <th>Date</th>
                            <th>Attachment</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
<?php } ?>