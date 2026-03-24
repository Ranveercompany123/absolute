<form method="post" action="<?= base_url('service/save') ?>">
<input type="hidden" name="service_id" value="<?= $service_id ?>">

<?php foreach($questions as $q): ?>

<label><?= $q->question ?></label><br>

<?php if($q->type == 'boolean'): ?>
    <select name="answers[<?= $q->id ?>]">
        <option value="Yes">Yes</option>
        <option value="No">No</option>
    </select>

<?php elseif($q->type == 'select'): ?>
    <select name="answers[<?= $q->id ?>]">
        <?php 
        $options = $this->Capability_model->get_options($q->id);
        foreach($options as $opt): ?>
            <option value="<?= $opt->option_value ?>">
                <?= $opt->option_value ?>
            </option>
        <?php endforeach; ?>
    </select>

<?php else: ?>
    <input type="text" name="answers[<?= $q->id ?>]">
<?php endif; ?>

<br><br>

<?php endforeach; ?>

<button type="submit">Save</button>
</form>
