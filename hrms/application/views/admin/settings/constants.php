<?php
/* Constants view
*/
?>
<?php $session = $this->session->userdata('username'); ?>
<?php $moduleInfo = $this->Xin_model->read_setting_info(1); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<div class="row match-heights">
    <div class="col-lg-3 col-md-3 <?php echo $get_animate; ?>">

        <div class="box">
            <div class="box-blocks">
                <div class="list-group">
                    <a class="list-group-item list-group-item-action nav-tabs-link active" href="#contract"
                        data-constant="1" data-constant-block="contract" data-toggle="tab" aria-expanded="true"
                        id="constant_1"> <i class="fa fa-pencil-square-o"></i>
                        <?php echo $this->lang->line('xin_e_details_contract_type'); ?> </a> <a
                        class="list-group-item list-group-item-action nav-tabs-link" href="#qualification"
                        data-constant="2" data-constant-block="qualification" data-toggle="tab" aria-expanded="true"
                        id="constant_2"> <i class="fa fa-square-o"></i>
                        <?php echo $this->lang->line('xin_e_details_qualification'); ?> </a> <a
                        class="list-group-item list-group-item-action nav-tabs-link" href="#document_type"
                        data-constant="3" data-constant-block="document_type" data-toggle="tab" aria-expanded="true"
                        id="constant_3"> <i class="fa fa-file-zip-o"></i>
                        <?php echo $this->lang->line('xin_e_details_dtype'); ?> </a>
                    <?php if ($moduleInfo[0]->module_awards == 'true') { ?>
                        <a class="list-group-item list-group-item-action nav-tabs-link" href="#award_type" data-constant="4"
                            data-constant-block="award_type" data-toggle="tab" aria-expanded="true" id="constant_4"> <i
                                class="fa fa-trophy"></i> <?php echo $this->lang->line('xin_award_type'); ?> </a>
                    <?php } ?>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#ethnicity_type"
                        data-constant="16" data-constant-block="ethnicity_type" data-toggle="tab" aria-expanded="true"
                        id="constant_16"> <i class="fa fa-road"></i>
                        <?php echo $this->lang->line('xin_ethnicity_type_title'); ?> </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#adallowance" data-constant="15" data-constant-block="adallowance" data-toggle="tab" aria-expanded="true" id="constant_21"> <i class="fa fa-get-pocket"></i>
                        Allowance </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#Commission" data-constant="15" data-constant-block="Commission" data-toggle="tab" aria-expanded="true" id="constant_25"> <i class="fa fa-get-pocket"></i>
                        Commission </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#leave_type" data-constant="5"
                        data-constant-block="leave_type" data-toggle="tab" aria-expanded="true" id="constant_5"> <i
                            class="fa fa-plane"></i> <?php echo $this->lang->line('xin_leave_type'); ?> </a> <a
                        class="list-group-item list-group-item-action nav-tabs-link" href="#warning_type"
                        data-constant="6" data-constant-block="warning_type" data-toggle="tab" aria-expanded="true"
                        id="constant_6"> <i class="fa fa-exclamation-triangle"></i>
                        <?php echo $this->lang->line('xin_warning_type'); ?> </a> <a
                        class="list-group-item list-group-item-action nav-tabs-link" href="#termination_type"
                        data-constant="7" data-constant-block="termination_type" data-toggle="tab" aria-expanded="true"
                        id="constant_7"> <i class="fa fa-user-times"></i>
                        <?php echo $this->lang->line('xin_termination_type'); ?> </a> <a
                        class="list-group-item list-group-item-action nav-tabs-link" href="#expense_type"
                        data-constant="8" data-constant-block="expense_type" data-toggle="tab" aria-expanded="true"
                        id="constant_8"> <i class="fa fa-money"></i> <?php echo $this->lang->line('xin_expense_type'); ?>
                    </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#income_type"
                        data-constant="17" data-constant-block="income_type" data-toggle="tab" aria-expanded="true"
                        id="constant_17"> <i class="fa fa-gg"></i> <?php echo $this->lang->line('xin_income_type'); ?>
                    </a>
                    <?php if ($moduleInfo[0]->module_recruitment == 'true') { ?>
                        <a class="list-group-item list-group-item-action nav-tabs-link" href="#job_type" data-constant="9"
                            data-constant-block="job_type" data-toggle="tab" aria-expanded="true" id="constant_9"> <i
                                class="fa fa-newspaper-o"></i> <?php echo $this->lang->line('xin_job_type'); ?> </a>
                        <a class="list-group-item list-group-item-action nav-tabs-link" href="#job_categories"
                            data-constant="15" data-constant-block="job_categories" data-toggle="tab" aria-expanded="true"
                            id="constant_15"> <i class="fa fa-newspaper-o"></i>
                            <?php echo $this->lang->line('xin_rec_job_categories'); ?> </a>
                    <?php } ?>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#exit_type" data-constant="10"
                        data-constant-block="exit_type" data-toggle="tab" aria-expanded="true" id="constant_10"> <i
                            class="fa fa-sign-out"></i> <?php echo $this->lang->line('xin_employee_exit_type'); ?> </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#resign_type" data-constant="20"
                        data-constant-block="resign_type" data-toggle="tab" aria-expanded="true" id="constant_20"> <i
                            class="fa fa-sign-out"></i> Resignation Type </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#travel_arr_type"
                        data-constant="11" data-constant-block="travel_arr_type" data-toggle="tab" aria-expanded="true"
                        id="constant_11"> <i class="fa fa-car"></i>
                        <?php echo $this->lang->line('xin_travel_arrangement_type'); ?> </a> <a
                        class="list-group-item list-group-item-action nav-tabs-link" href="#currency_type"
                        data-constant="13" data-constant-block="currency_type" data-toggle="tab" aria-expanded="true"
                        id="constant_13"> <i class="fa fa-dollar"></i>
                        <?php echo $this->lang->line('xin_currency_type'); ?> </a> <a
                        class="list-group-item list-group-item-action nav-tabs-link" href="#company_type"
                        data-constant="14" data-constant-block="company_type" data-toggle="tab" aria-expanded="true"
                        id="constant_14"> <i class="fa fa-building"></i>
                        <?php echo $this->lang->line('xin_company_type'); ?> </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#security_level"
                        data-constant="15" data-constant-block="security_level" data-toggle="tab" aria-expanded="true"
                        id="constant_15">
                        <i class="fa fa-get-pocket"></i>
                        <?php echo $this->lang->line('xin_security_level'); ?>
                    </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#claim_type"
                        data-constant="16" data-constant-block="claim_type" data-toggle="tab" aria-expanded="true"
                        id="constant_16">
                        <i class="fa fa-exchange" aria-hidden="true"></i>
                        <?php echo $this->lang->line('claim_type'); ?>
                    </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#deduction_type"
                        data-constant="17" data-constant-block="deduction_type" data-toggle="tab" aria-expanded="true"
                        id="constant_16">
                        <i class="fa fa-exchange" aria-hidden="true"></i>
                        <?php echo $this->lang->line('xin_deduction_type'); ?>
                    </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#other_payment_type"
                        data-constant="25" data-constant-block="other_payment_type" data-toggle="tab" aria-expanded="true"
                        id="constant_16">
                        <i class="fa fa-exchange" aria-hidden="true"></i>
                        Other Payment
                    </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#race_type"
                        data-constant="18" data-constant-block="race_type" data-toggle="tab" aria-expanded="true"
                        id="constant_18">
                        <i class="fa fa-exchange" aria-hidden="true"></i>
                        Race
                    </a>
                    <a class="list-group-item list-group-item-action nav-tabs-link" href="#festival_type"
                        data-constant="19" data-constant-block="festival_type" data-toggle="tab" aria-expanded="true"
                        id="constant_19">
                        <i class="fa fa-exchange" aria-hidden="true"></i>
                        Festive Season
                    </a>
                   
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="contract">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_e_details_contract_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'contract_type_info', 'id' => 'contract_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_contract_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/contract_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_e_details_contract_type'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="contract_type"
                                placeholder="<?php echo $this->lang->line('xin_e_details_contract_type'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_e_details_contract_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_contract_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_e_details_contract_type'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="adallowance" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            Allowance Type </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'adallowance', 'id' => 'adallowance_form_id', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['allowance' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/adallowance/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name">Allowance Type</label>
                            <input type="text" class="form-control" name="allowance" placeholder="allowance">
                        </div>

                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            Allowance Type </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered" id="adxin_table_allowance">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th>Allowance Type</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="Commission" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            Commission Type </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'commission', 'id' => 'commission_form_id', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['commission' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/commission/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name">Commission Type</label>
                            <input type="text" class="form-control" name="commission" placeholder="commission">
                        </div>

                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            Commission Type </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered" id="adxin_table_commission">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th>Commission Type</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="document_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_e_details_dtype'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'document_type_info', 'id' => 'document_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_document_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/document_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_e_details_dtype'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="document_type"
                                placeholder="<?php echo $this->lang->line('xin_e_details_dtype'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_e_details_dtype'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_document_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_e_details_dtype'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="qualification" style="display:none;">
        <div class="row mb-4">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_e_details_edu_level'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'edu_level_info', 'id' => 'edu_level_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_document_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/edu_level_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_e_details_edu_level'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="name"
                                placeholder="<?php echo $this->lang->line('xin_e_details_edu_level'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_e_details_edu_level'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_education_level">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_e_details_edu_level'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_e_details_language'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'edu_language_info', 'id' => 'edu_language_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_edu_language' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/edu_language_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_e_details_language'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="name"
                                placeholder="<?php echo $this->lang->line('xin_e_details_language'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_e_details_language'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_qualification_language">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_e_details_language'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_skill'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'edu_skill_info', 'id' => 'edu_skill_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_edu_skill' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/edu_skill_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_skill'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="name"
                                placeholder="<?php echo $this->lang->line('xin_skill'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_skill'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_qualification_skill">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_skill'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if ($moduleInfo[0]->module_awards == 'true') { ?>
        <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="award_type" style="display:none;">
            <div class="row">
                <div class="col-md-5">
                    <div class="box">
                        <div class="box-header with-border">
                            <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                                <?php echo $this->lang->line('xin_award_type'); ?> </h3>
                        </div>
                        <div class="box-body">
                            <?php $attributes = ['name' => 'award_type_info', 'id' => 'award_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                            <?php $hidden = ['set_award_type' => 'UPDATE']; ?>
                            <?php echo form_open('admin/settings/award_type_info/', $attributes, $hidden); ?>
                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('xin_award_type'); ?>
                                    <i class="hrsale-asterisk">*</i>
                                </label>
                                <input type="text" class="form-control" name="award_type"
                                    placeholder="<?php echo $this->lang->line('xin_award_type'); ?>">
                            </div>
                            <div class="form-actions box-footer">
                                <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                    <?php echo $this->lang->line('xin_save'); ?> </button>
                            </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="box">
                        <div class="box-header">
                            <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                                <?php echo $this->lang->line('xin_award_type'); ?> </h3>
                        </div>
                        <div class="box-body">
                            <div class="box-datatable table-responsive">
                                <table class="datatables-demo table table-striped table-bordered" id="xin_table_award_type">
                                    <thead>
                                        <tr>
                                            <th><?php echo $this->lang->line('xin_action'); ?></th>
                                            <th><?php echo $this->lang->line('xin_award_type'); ?></th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="leave_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_leave_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'leave_type_info', 'id' => 'leave_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_leave_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/leave_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_leave_type'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="leave_type"
                                placeholder="<?php echo $this->lang->line('xin_leave_type'); ?>">
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" class="minimal" value="1" id="leave_is_paid" name="leave_is_paid"
                                    checked>
                                <span>Is Paid</span>
                            </label>
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_leave_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered" id="xin_table_leave_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_leave_type'); ?></th>
                                        <!-- <th><?php echo $this->lang->line('xin_days_per_year'); ?></th> -->
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="warning_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_warning_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'warning_type_info', 'id' => 'warning_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_warning_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/warning_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_warning_type'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="warning_type"
                                placeholder="<?php echo $this->lang->line('xin_warning_type'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_warning_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_warning_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_warning_type'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="termination_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_termination_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'termination_type_info', 'id' => 'termination_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_termination_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/termination_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_termination_type'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="termination_type"
                                placeholder="<?php echo $this->lang->line('xin_termination_type'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_termination_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_termination_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_termination_type'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="expense_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_expense_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'expense_type_info', 'id' => 'expense_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_expense_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/expense_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="company_name"><?php echo $this->lang->line('module_company_title'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <select class="form-control" name="company" id="aj_company" data-plugin="select_hrm"
                                data-placeholder="<?php echo $this->lang->line('module_company_title'); ?>">
                                <option value=""><?php echo $this->lang->line('xin_select_one'); ?></option>
                                <?php foreach ($all_companies as $company) { ?>
                                    <option value="<?php echo $company->company_id; ?>"> <?php echo $company->name; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_expense_type'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="expense_type"
                                placeholder="<?php echo $this->lang->line('xin_expense_type'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_expense_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_expense_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('left_company'); ?></th>
                                        <th><?php echo $this->lang->line('xin_expense_type'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if ($moduleInfo[0]->module_recruitment == 'true') { ?>
        <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="job_type" style="display:none;">
            <div class="row">
                <div class="col-md-5">
                    <div class="box">
                        <div class="box-header with-border">
                            <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                                <?php echo $this->lang->line('xin_job_type'); ?> </h3>
                        </div>
                        <div class="box-body">
                            <?php $attributes = ['name' => 'job_type_info', 'id' => 'job_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                            <?php $hidden = ['set_job_type' => 'UPDATE']; ?>
                            <?php echo form_open('admin/settings/job_type_info/', $attributes, $hidden); ?>
                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('xin_job_type'); ?>
                                    <i class="hrsale-asterisk">*</i>
                                </label>
                                <input type="text" class="form-control" name="job_type"
                                    placeholder="<?php echo $this->lang->line('xin_job_type'); ?>">
                            </div>
                            <div class="form-actions box-footer">
                                <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                    <?php echo $this->lang->line('xin_save'); ?> </button>
                            </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="box">
                        <div class="box-header">
                            <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                                <?php echo $this->lang->line('xin_job_type'); ?> </h3>
                        </div>
                        <div class="box-body">
                            <div class="box-datatable table-responsive">
                                <table class="datatables-demo table table-striped table-bordered" id="xin_table_job_type">
                                    <thead>
                                        <tr>
                                            <th><?php echo $this->lang->line('xin_action'); ?></th>
                                            <th><?php echo $this->lang->line('xin_job_type'); ?></th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="job_categories" style="display:none;">
            <div class="row">
                <div class="col-md-5">
                    <div class="box">
                        <div class="box-header with-border">
                            <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                                <?php echo $this->lang->line('xin_rec_job_category'); ?> </h3>
                        </div>
                        <div class="box-body">
                            <?php $attributes = ['name' => 'job_category_info', 'id' => 'job_category_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                            <?php $hidden = ['set_job_type' => 'UPDATE']; ?>
                            <?php echo form_open('admin/settings/job_category_info/', $attributes, $hidden); ?>
                            <div class="form-group">
                                <label for="job_category"><?php echo $this->lang->line('xin_rec_job_category'); ?>
                                    <i class="hrsale-asterisk">*</i>
                                </label>
                                <input type="text" class="form-control" name="job_category"
                                    placeholder="<?php echo $this->lang->line('xin_rec_job_category'); ?>">
                            </div>
                            <div class="form-actions box-footer">
                                <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                    <?php echo $this->lang->line('xin_save'); ?> </button>
                            </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="box">
                        <div class="box-header">
                            <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                                <?php echo $this->lang->line('xin_rec_job_categories'); ?> </h3>
                        </div>
                        <div class="box-body">
                            <div class="box-datatable table-responsive">
                                <table class="datatables-demo table table-striped table-bordered"
                                    id="xin_table_job_category">
                                    <thead>
                                        <tr>
                                            <th><?php echo $this->lang->line('xin_action'); ?></th>
                                            <th><?php echo $this->lang->line('xin_rec_job_category'); ?></th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="resign_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            Resignation Type </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'resign_type_info', 'id' => 'resign_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_resign_type_info' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/resign_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name">Resignation Type
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="resign_type"
                                placeholder="Resignation Type">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            Resignation Type </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered" id="xin_table_resign_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th>Resignation Type</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="exit_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_exit_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'exit_type_info', 'id' => 'exit_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_exit_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/exit_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_employee_exit_type'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="exit_type"
                                placeholder="<?php echo $this->lang->line('xin_exit_type'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_exit_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered" id="xin_table_exit_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_employee_exit_type'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="travel_arr_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_travel_arrangement_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'travel_arr_type_info', 'id' => 'travel_arr_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_travel_arr_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/travel_arr_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_travel_arrangement_type'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="travel_arr_type"
                                placeholder="<?php echo $this->lang->line('xin_travel_arrangement_type'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_travel_arrangement_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_travel_arr_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_travel_arrangement_type'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="currency_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_currency_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'currency_type_info', 'id' => 'currency_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_currency_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/currency_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_currency_name'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="name"
                                placeholder="<?php echo $this->lang->line('xin_currency_name'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_currency_code'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="code"
                                placeholder="<?php echo $this->lang->line('xin_currency_code'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_currency_symbol'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="symbol"
                                placeholder="<?php echo $this->lang->line('xin_currency_symbol'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_currencies'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_currency_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_name'); ?></th>
                                        <th><?php echo $this->lang->line('xin_code'); ?></th>
                                        <th><?php echo $this->lang->line('xin_symbol'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="company_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_company_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'company_type_info', 'id' => 'company_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_company_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/company_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_company_type'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="company_type"
                                placeholder="<?php echo $this->lang->line('xin_company_type'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_company_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_company_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_company_type'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="ethnicity_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_ethnicity_type_title'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'ethnicity_type_info', 'id' => 'ethnicity_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_ethnicity_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/ethnicity_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="ethnicity_type"><?php echo $this->lang->line('xin_ethnicity_type_title'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="ethnicity_type"
                                placeholder="<?php echo $this->lang->line('xin_ethnicity_type_title'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_ethnicity_type_title'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_ethnicity_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_ethnicity_type_title'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="income_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_income_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'income_type_info', 'id' => 'income_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_ethnicity_type' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/income_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="income_type"><?php echo $this->lang->line('xin_income_type'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="income_type"
                                placeholder="<?php echo $this->lang->line('xin_income_type'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_income_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_income_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_income_type'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="security_level" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_security_level'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'security_level_info', 'id' => 'security_level_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_security_level' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/security_level_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_security_level'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="security_level"
                                placeholder="<?php echo $this->lang->line('xin_security_level'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_security_level'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered"
                                id="xin_table_security_level">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_security_level'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="claim_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('claim_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'claim_type_info', 'id' => 'claim_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_security_level' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/claim_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('claim_type'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="claim_type"
                                placeholder="<?php echo $this->lang->line('claim_type'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('claim_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered" id="xin_table_claim_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('claim_type'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="deduction_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            <?php echo $this->lang->line('xin_deduction_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'deduction_type_info', 'id' => 'deduction_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_security_level' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/deduction_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name"><?php echo $this->lang->line('xin_deduction_type'); ?>
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="deduction_type"
                                placeholder="<?php echo $this->lang->line('xin_deduction_type'); ?>">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            <?php echo $this->lang->line('xin_deduction_type'); ?> </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered" id="xin_table_deduction_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th><?php echo $this->lang->line('xin_deduction_type'); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="other_payment_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            Other Payment </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'other_payment_type_info', 'id' => 'other_payment_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_security_level' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/other_payment_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name">Other Payment Type
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="other_payment_type"
                                placeholder="Other Payment Type">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            Other Payment </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered" id="xin_table_other_payment_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th>Other Payment Type</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="race_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            Race </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'race_type_info', 'id' => 'race_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_security_level' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/race_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name">Race
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="race_type"
                                placeholder="Race Type">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            Race </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered" id="xin_table_race_type">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th>Race</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9 current-tab <?php echo $get_animate; ?>" id="festival_type" style="display:none;">
        <div class="row">
            <div class="col-md-5">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new'); ?>
                            Festive Season </h3>
                    </div>
                    <div class="box-body">
                        <?php $attributes = ['name' => 'festival_type_info', 'id' => 'festival_type_info', 'autocomplete' => 'off', 'class' => 'm-b-1 add']; ?>
                        <?php $hidden = ['set_security_level' => 'UPDATE']; ?>
                        <?php echo form_open('admin/settings/festival_type_info/', $attributes, $hidden); ?>
                        <div class="form-group">
                            <label for="name">Festive Season
                                <i class="hrsale-asterisk">*</i>
                            </label>
                            <input type="text" class="form-control" name="festival_type"
                                placeholder="Festive Season">
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                <?php echo $this->lang->line('xin_save'); ?> </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"> <?php echo $this->lang->line('xin_list_all'); ?>
                            Festive Season </h3>
                    </div>
                    <div class="box-body">
                        <div class="box-datatable table-responsive">
                            <table class="datatables-demo table table-striped table-bordered" id="xin_table_festive_season">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('xin_action'); ?></th>
                                        <th>Festive Season</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

</div>
<div class="modal fade edit_setting_datail" id="edit_setting_datail" tabindex="-1" role="dialog"
    aria-labelledby="edit-modal-data" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" id="ajax_setting_info"></div>
    </div>
</div>
<style type="text/css">
    .table-striped {
        width: 100% !important;
    }
</style>