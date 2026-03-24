<?php
function tableTypeLabel($type)
{
    $map = [
        'FULL' => 'Singapore Citizen / PR (3rd Year Onwards)',
        'GG1' => 'Singapore Permanent Resident – 1st Year (Graduated Employer/Employee)',
        'GG2' => 'Singapore Permanent Resident – 2nd Year (Graduated Employer/Employee)',
        'FG1' => 'Singapore Permanent Resident – 1st Year (Full Employer / Graduated Employee)',
        'FG2' => 'Singapore Permanent Resident – 2nd Year (Full Employer / Graduated Employee)',
    ];

    return $map[$type] ?? $type;
}
function formatAgeBand($from, $to)
{
    if ($from == 0) {
        return "≤ {$to}";
    }

    if ($to >= 200) {
        return "≥ {$from}";
    }

    return "{$from} – {$to}";
}

function formatWageRange($from, $to)
{
    if ($to >= 900000) {
        return 'Above $'.number_format($from, 2);
    }

    return '$'.number_format($from, 2).' – $'.number_format($to, 2);
}

?>

    <h2 style="margin-bottom: 20px;">CPF Contribution Rates</h2>

    <!-- <form method="get" style="margin-bottom: 20px;" id="update_ceiling">
        <label style="font-weight: bold;">OW CEILING:</label>
        <input type="number" name="ow" value="<?php echo $setting->OW_CEILING; ?>">

        <label style="font-weight: bold;">AW ANNUAL CEILING:</label>
        <input type="number" name="aw" value="<?php echo $setting->AW_ANNUAL_CEILING; ?>"
            style="padding: 6px; width: 100px; border: 1px solid #ccc; border-radius: 4px;">
        <button style="padding: 7px 15px; background:#007bff; color:#fff; border:none; border-radius:4px; cursor:pointer;">
            Update
        </button>
    </form> -->




    <form id="cloneForm" style="margin-bottom:20px; padding:10px; border:1px solid #ddd; border-radius:6px;">
        <label style="font-weight:bold;">Clone CPF Rates</label><br><br>

        <label>From Year:</label>
        <input type="number" name="from_year" value="<?php echo $year; ?>"
            style="padding:6px; width:100px;" required>

        <label style="margin-left:10px;">To Year:</label>
        <input type="number" name="to_year"
            placeholder="e.g. 2026"
            style="padding:6px; width:100px;" required>

        <button type="submit"
            style="padding:7px 15px; background:#17a2b8; color:white; border:none; border-radius:4px; cursor:pointer;">
            Clone
        </button>
    </form>



    <!-- Year Filter -->
    <form method="get" style="margin-bottom: 20px;">
        <label style="font-weight: bold;">Year:</label>
        <input type="number" name="year" value="<?php echo htmlspecialchars($year ?? ''); ?>" id="year"
            style="padding: 6px; width: 100px; border: 1px solid #ccc; border-radius: 4px;">
        <button style="padding: 7px 15px; background:#007bff; color:#fff; border:none; border-radius:4px; cursor:pointer;">
            Load
        </button>
    </form>

    <form id="update_ceiling" style="margin-bottom: 20px;">
        <label>OW Ceiling</label>
        <input type="number" name="ow" value="<?php echo $setting->ow_ceiling ?? ''; ?>" required>

        <label>AW Annual Ceiling</label>
        <input type="number" name="aw" value="<?php echo $setting->aw_annual_ceiling ?? ''; ?>" required>

        <button style="padding: 7px 15px; background:#007bff; color:#fff; border:none; border-radius:4px; cursor:pointer;">Update</button>
    </form>

    <form method="get" style="margin-bottom: 20px;">
        <input type="hidden" name="year" value="<?php echo htmlspecialchars($year ?? ''); ?>">

        <label style="font-weight: bold;">Employee Type:</label>
        <select name="type"
            style="padding: 6px; border: 1px solid #ccc; border-radius: 4px;"
            onchange="this.form.submit()">

            <option value="FULL" <?php echo ($type ?? '') === 'FULL' ? 'selected' : ''; ?>>
                Singapore Citizen / PR (3rd Year Onwards)
            </option>

            <option value="GG1" <?php echo ($type ?? '') === 'GG1' ? 'selected' : ''; ?>>
                SPR – 1st Year (Graduated GG)
            </option>

            <option value="GG2" <?php echo ($type ?? '') === 'GG2' ? 'selected' : ''; ?>>
                SPR – 2nd Year (Graduated GG)
            </option>

            <option value="FG1" <?php echo ($type ?? '') === 'FG1' ? 'selected' : ''; ?>>
                SPR – 1st Year (Full ER / Graduated EE)
            </option>

            <option value="FG2" <?php echo ($type ?? '') === 'FG2' ? 'selected' : ''; ?>>
                SPR – 2nd Year (Full ER / Graduated EE)
            </option>

        </select>
    </form>








    <div style="overflow-x: auto; border:1px solid #ccc; border-radius:6px;">
        <table style="width:100%; border-collapse: collapse; font-size: 14px;">

            <thead>
                <tr style="background:#333; color:white; text-align:center;">
                    <th style="padding:10px; border:1px solid #555;">Age Band</th>
                    <th style="padding:10px; border:1px solid #555;">Scheme</th>
                    <th style="padding:10px; border:1px solid #555;">Wage Range</th>
                    <th style="padding:10px; border:1px solid #555;">Total Formula</th>
                    <th style="padding:10px; border:1px solid #555;">Employee Formula</th>
                    <!-- <th style="padding:10px; border:1px solid #555;">OW Cap</th> -->
                    <th style="padding:10px; border:1px solid #555;">Max Total ($)</th>
                    <th style="padding:10px; border:1px solid #555;">Max Employee ($)</th>
                    <th style="padding:10px; border:1px solid #555;">Edit</th>
                </tr>
            </thead>

            <tbody>
                <?php
                if (!empty($rates)) {
                    foreach ($rates as $r) { ?>
                        <tr style="text-align:center;">

                            <td style="padding:10px; border:1px solid #ddd;">
                                <!-- <?php echo $r->age_from; ?> – <?php echo $r->age_to; ?> -->
                                <?php echo formatAgeBand($r->age_from, $r->age_to); ?>
                            </td>

                            <td style="padding:10px; border:1px solid #ddd;">
                                <?php echo tableTypeLabel($r->table_type); ?>
                            </td>

                            <td style="padding:10px; border:1px solid #ddd;">
                                <!-- <?php echo number_format($r->wage_from, 2); ?> – <?php echo number_format($r->wage_to, 2); ?> -->
                                <?php echo formatWageRange($r->wage_from, $r->wage_to); ?>

                            </td>

                            <td style="padding:10px; border:1px solid #ddd;">
                                <?php echo $r->total_formula; ?>
                            </td>

                            <td style="padding:10px; border:1px solid #ddd;">
                                <?php echo $r->employee_formula; ?>
                            </td>

                            <!-- <td style="padding:10px; border:1px solid #ddd;">
                                <?php echo $r->ow_cap; ?>
                            </td> -->

                            <td style="padding:10px; border:1px solid #ddd;">
                                <?php echo $r->max_total; ?>
                            </td>

                            <td style="padding:10px; border:1px solid #ddd;">
                                <?php echo $r->max_employee; ?>
                            </td>

                            <td style="padding:10px; border:1px solid #ddd;">
                                <button class="editBtn"
                                    data-row='<?php echo json_encode($r); ?>'
                                    style="padding:5px 10px; background:#ffc107; border:none; border-radius:4px; cursor:pointer;">
                                    Edit
                                </button>
                            </td>

                        </tr>
                    <?php }
                    } else { ?>
                    <tr>
                        <td colspan="9" style="padding:15px; text-align:center;">No data available</td>
                    </tr>
                <?php } ?>
            </tbody>

        </table>
    </div>


    <!-- MODAL -->
    <div id="editModal"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
        background:rgba(0,0,0,0.6); padding-top:60px; z-index:9999; overflow:auto;">

        <div style="background:#fff; width:95%; max-width:900px; margin:auto; padding:20px; border-radius:10px;">

            <h3>Edit CPF Rate</h3>
            <span onclick="closeModal()" style="position:absolute; top:10px; right:20px; font-size:24px; cursor:pointer;">&times;</span>

            <form id="editForm">

                <input type="hidden" name="id">

                <!-- GENERAL -->
                <div style="margin-bottom:15px; font-weight:bold;">General</div>

                <!-- <label>Scheme Type (FULL, GG1, GG2, FG1, FG2)</label> -->
                <!-- <input type="text" name="table_type" style="width:100%; padding:8px;"> -->

                <label>CPF Year</label>
                <input type="number" name="cpf_year" style="width:100%; padding:8px;">

                <div style="display:flex; gap:10px; margin-top:15px;">
                    <div style="flex:1;">
                        <label>Age From</label>
                        <input type="number" name="age_from" style="width:100%; padding:8px;">
                    </div>
                    <div style="flex:1;">
                        <label>Age To</label>
                        <input type="number" name="age_to" style="width:100%; padding:8px;">
                    </div>
                </div>

                <div style="display:flex; gap:10px; margin-top:15px;">
                    <div style="flex:1;">
                        <label>Wage From</label>
                        <input type="text" name="wage_from" style="width:100%; padding:8px;">
                    </div>
                    <div style="flex:1;">
                        <label>Wage To</label>
                        <input type="text" name="wage_to" style="width:100%; padding:8px;">
                    </div>
                </div>

                <!-- FORMULAS -->
                <div style="margin-top:20px; font-weight:bold;">Formulas (Exact PDF Text)</div>

                <label>Total Formula</label>
                <textarea name="total_formula" style="width:100%; padding:8px; height:70px;"></textarea>

                <label style="margin-top:10px;">Employee Formula</label>
                <textarea name="employee_formula" style="width:100%; padding:8px; height:70px;"></textarea>

                <!-- CAPS -->
                <div style="margin-top:20px; font-weight:bold;">Caps</div>

                <div style="display:flex; gap:10px;">
                    <!-- <div style="flex:1;">
                        <label>OW Cap</label>
                        <input type="number" name="ow_cap" style="width:100%; padding:8px;">
                    </div> -->

                    <div style="flex:1;">
                        <label>Max Total</label>
                        <input type="number" name="max_total" style="width:100%; padding:8px;">
                    </div>

                    <div style="flex:1;">
                        <label>Max Employee</label>
                        <input type="number" name="max_employee" style="width:100%; padding:8px;">
                    </div>
                </div>

                <div style="margin-top:20px; text-align:right;">
                    <button type="button" onclick="closeModal()" style="padding:8px 15px; background:#ccc;">Cancel</button>
                    <button type="submit" style="padding:8px 15px; background:#28a745; color:white;">Save</button>
                </div>

            </form>
        </div>
    </div>


    <script>
        document.querySelectorAll('.editBtn').forEach(btn => {
            btn.onclick = () => {
                let row = JSON.parse(btn.getAttribute('data-row'));

                // populate modal fields 
                for (let key in row) {
                    let input = document.querySelector(`#editModal [name="${key}"]`);
                    if (input) input.value = row[key] ?? '';
                }

                document.getElementById('editModal').style.display = 'block';
            };
        });

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Save
        document.getElementById("update_ceiling").addEventListener("submit", function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            fetch("<?php echo site_url('admin/CpfPdfImport/update_ceiling'); ?>", {
                    method: "POST",
                    body: formData
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        alert("Saved successfully");
                        location.reload();
                    } else {
                        alert("Save failed");
                    }
                });
        });

        document.getElementById("editForm").addEventListener("submit", function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            fetch("<?php echo site_url('admin/CpfPdfImport/save'); ?>", {
                    method: "POST",
                    body: formData
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        alert("Saved successfully");
                        location.reload();
                    } else {
                        alert("Save failed");
                    }
                });
        });


        document.getElementById("cloneForm").addEventListener("submit", function(e) {
            e.preventDefault();

            if (!confirm("Are you sure you want to clone CPF rates?")) return;

            let formData = new FormData(this);
            

            fetch("<?php echo site_url('admin/CpfPdfImport/clone_year'); ?>", {
                    method: "POST",
                    body: formData
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        alert("CPF rates cloned successfully");
                        location.href = "?year=" + formData.get('to_year');
                    } else {
                        alert(res.message || "Clone failed");
                    }
                });
        });



        document.getElementById("update_ceiling").addEventListener("submit", function(e) {
            e.preventDefault();

            let formData = new FormData(this);
            formData.append('year', $('#year').val());
            fetch("<?php echo site_url('admin/CpfPdfImport/save_ceiling'); ?>", {
                    method: "POST",
                    body: formData
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        alert(res.message);
                    } else {
                        alert(res.message || "Failed to save ceiling");
                    }
                })
                .catch(() => alert("Server error"));
        });
    </script>


