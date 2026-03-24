<h2>Cleaner List</h2>
<a href="<?= base_url('cleaner/create') ?>">Add Cleaner</a>

<table border="1">
<tr>
    <th>Name</th>
    <th>Skill</th>
    <th>Experience</th>
    <th>Workload</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php foreach($cleaners as $c){ ?>
<tr>
    <td><?= $c->name ?></td>
    <td><?= $c->skill_type ?></td>
    <td><?= $c->experience_years ?></td>
    <td><?= $c->workload ?></td>
    <td><?= $c->status ?></td>
    <td>
        <a href="<?= base_url('cleaner/delete/'.$c->id) ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
