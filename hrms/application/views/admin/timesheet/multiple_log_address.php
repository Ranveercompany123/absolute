<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (isset($_GET['jd']) && isset($_GET['is_ajax']) && $_GET['data'] == 'attendance') {
    $session = $this->session->userdata('username');

?>
    <?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>

    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span>
        </button>
        <h4 class="modal-title" id="edit-modal-data">
            Clock In Address</h4>
    </div>
    <?php $attributes = array('name' => 'add_holiday', 'id' => 'xin-form', 'autocomplete' => 'off', 'class' => 'm-b-1'); ?>
    <?php $hidden = array('user_id' => $session['user_id']); ?>
    <?php echo form_open('admin/timesheet/add_holiday', $attributes, $hidden); ?>
    <div class="modal-body">

        <div class="row">
            <div class="col-md-12">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Clock in Time</th>
                            <th>Clock in Location</th>
                            <th>Clock Out Time</th>
                            <th>Clock Out Location</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data_multi as $key => $d) { ?>
                            <tr>
                                <td><?php echo $key + 1; ?></td>
                                <td><?php echo date("H:i:s", strtotime($d->clock_in)); ?></td>
                                <td><a target='_blank' href='https://www.google.com/maps?q=<?php echo $d->clock_in_latitude; ?>,<?php echo $d->clock_in_longitude; ?>'>Clock in Location</a></td>
                                <td> <?php echo date("H:i:s", strtotime($d->clock_out)); ?></td>
                                <td> <a target='_blank' href='https://www.google.com/maps?q=<?php echo $d->clock_out_latitude; ?>,<?php echo $d->clock_out_longitude; ?>'>Clock Out Location</a></td>

                            </tr>
                        <?php } ?>

                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <div class="modal-footer">
        
    </div>
    <?php echo form_close(); ?>

<?php } ?>