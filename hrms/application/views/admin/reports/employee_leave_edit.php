<?php
/* Date Wise Attendance Report > EMployees view
*/
// print_r($item_data);die;
?>
<select id="leave_type_template" style="display: none;">
    <?php foreach ($leave_types as $l): ?>
        <option value="<?php echo $l->leave_type_id; ?>">
            <?php echo $l->type_name; ?>
        </option>
    <?php endforeach; ?>
</select>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<div class="row m-b-1 <?php echo $get_animate; ?>">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Edit Leave Table</h3>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-lg-12">
                        <?php $attributes = array('name' => 'add_leave_table', 'id' => 'add_leave_table_update', 'autocomplete' => 'off', 'class' => 'add form-hrm'); ?>
                        <?php $hidden = array('euser_id' => $session['user_id']); ?>
                        <?php echo form_open('admin/reports/update_leave_table_data', $attributes, $hidden); ?>
                        <?php
                        $data = array(
                            'name'        => 'id_id',
                            'id'          => 'user_id',
                            'type'        => 'hidden',
                            'value'          => $main_data->id,
                            'class'       => 'form-control',
                        );

                        echo form_input($data);
                        ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="Leave">Leave Title</label>
                                    <input class="form-control"
                                        placeholder="leave title.."
                                        id="leave_title" name="leave_title" type="text"
                                        value="<?= $main_data->title ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input class="form-control "
                                        placeholder="leave_description"
                                        id="leave_description" name="leave_description" type="text" value="<?= $main_data->description ?>">
                                </div>
                            </div>
                        </div>
                        <div id="main_dive">
                            <table class="table" id="main_dive">
                                <thead>
                                    <tr>

                                        <th scope="col">Leave Type</th>
                                        <th scope="col">Entitlement</th>
                                        <th scope="col">Annual Increment</th>
                                        <th scope="col">Max Leave Limit</th>
                                        <th scope="col">Carried Forward</th>
                                        <th scope="col">Is Prorated</th>
                                        <th scope="col">Is Encashable</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($item_data): foreach ($item_data as $val): ?>
                                            <tr>

                                                <td> <select name="leave_type[]" class="form-control " id="">
                                                        <?php foreach ($leave_types as $l) { ?>
                                                            <option value="<?php echo $l->leave_type_id ?>" <?= ($l->leave_type_id == $val->leave_type) ? 'selected' : '' ?>>
                                                                <?php echo $l->type_name ?></option>
                                                        <?php } ?>
                                                    </select></td>
                                                <td><input class="form-control "
                                                        placeholder="leave entitlement.."
                                                        id="entitlement" name="entitlement[]" type="number"
                                                        value="<?= $val->entitlement ?>"></td>
                                                <td> <input class="form-control anual_encrement"
                                                        placeholder="Anual Increment"
                                                        id="anual_encrement" name="anual_encrement[]" type="number"
                                                        value="<?= $val->anual_encrement ?>"></td>
                                                <td> <input class="form-control max_limit"
                                                        placeholder="Max Leave Limit"
                                                        id="m_leave_limit" name="m_leave_limit[]" type="number"
                                                        value="<?= $val->m_leave_limit ?>"></td>
                                                <td> <input class="form-control carriend"
                                                        placeholder="Carried Forward"
                                                        id="carried_forward" name="carried_forward[]" type="number"
                                                        value="<?= $val->carried_forward ?>"></td>
                                                <td> <select class="form-control "
                                                        placeholder="leave title.."
                                                        id="is_prorated" name="is_prorated[]">
                                                        <option value="Yes" <?= ($val->is_prorated == "Yes") ? 'selected' : '' ?>>Yes</option>
                                                        <option value="No" <?= ($val->is_prorated == "No") ? 'selected' : '' ?>>No</option>

                                                    </select></td>
                                                <td> <select class="form-control "
                                                        placeholder="leave title.."
                                                        id="is_encashable" name="is_encashable[]">
                                                        <option value="Yes" <?= ($val->is_encashable == "Yes") ? 'selected' : '' ?>>Yes</option>
                                                        <option value="No" <?= ($val->is_encashable == "No") ? 'selected' : '' ?>>No</option>
                                                    </select></td>
                                                <td><button type="button" class="btn btn-danger my-custom-btn delete-row-btn"><i class="fa fa-trash"></i></button></td>
                                            </tr>
                                    <?php endforeach;
                                    endif; ?>

                                </tbody>
                            </table>



                        </div>
                        <div class="">
                            <a href="#" class="bg-primary" id="add_row_dive">Add Row</a>
                        </div>
                        <div class="form-actions box-footer">
                            <button type="submit" class="btn btn-primary"> <i class="fa fa-check-square-o"></i>
                                Update </button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>