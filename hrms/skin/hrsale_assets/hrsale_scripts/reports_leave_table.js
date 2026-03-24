$(document).ready(function () {


    var xin_table = $('#xin_tablee').dataTable({
        "bDestroy": true,
        "ajax": {
            url: site_url + "reports/leave_table_list/",
            type: 'GET'
        },
        dom: 'lBfrtip',
        "buttons": ['csv', 'excel', 'pdf', 'print'], // colvis > if needed
        "fnDrawCallback": function (settings) {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });

    $('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
    $('[data-plugin="select_hrm"]').select2({ width: '100%' });
    jQuery("#aj_company").change(function () {
        jQuery.get(base_url + "/get_employees_att/" + jQuery(this).val(), function (data, status) {
            jQuery('#employee_ajax').html(data);
        });
    });
    // Month & Year
    $('.training_date').datepicker({
        changeMonth: true,
        changeYear: true,
        //maxDate: '0',
        dateFormat: js_date_format,
        altField: "#date_format",
        altFormat: js_date_format,
        yearRange: '1970:' + (new Date().getFullYear() + 1),
        beforeShow: function (input) {
            $(input).datepicker("widget").show();
        }
    });


    //    Year
    $('.year').datepicker({
        changeMonth: true,
        changeYear: true,
        showButtonPanel: true,
        dateFormat: 'yy',
        yearRange: '1970:' + (new Date().getFullYear() + 1),
        beforeShow: function (input) {
            $(input).datepicker("widget").addClass('hide-calendar');
        },
        onClose: function (dateText, inst) {
            var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
            var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
            $(this).datepicker('setDate', new Date(year, month, 1));
            $(this).datepicker('widget').removeClass('hide-calendar');
            $(this).datepicker('widget').hide();
        }

    });
    $("body").on("click", ".delete", function (e) {
        var tk_type = $('#token_type').val();
        var id = $(this).data('record-id');
        let conf = confirm("Are You Sure")

        e.preventDefault();
        if (conf) {

            $.ajax({
                url: base_url + "/delete_leave_table",
                type: "post",
                data: { id: id },
                success: function (JSON) {
                    xin_table.dataTable().api().ajax.reload(function () {
                        toastr.success(JSON.result);
                    }, true);


                }
            });
        }
    });
    $("body").on("input", ".anual_encrement", function (e) {

        var tk_type = $('#token_type').val();
        var id = $(this).data('record-id');
        let row = $(this).closest(".row");
        let from = parseInt(row.find('.leave_from').val())
        let to = parseInt(row.find('.leave_to').val())
        let anual_encrement = parseInt(row.find('.anual_encrement').val())
        // if ((from + to) >= anual_encrement) {
        //     row.find('.anual_encrement').val(anual_encrement)
        // } else {
        //     row.find('.anual_encrement').val(0)
        // }


        e.preventDefault();


    });
    $("body").on("input", ".entitlement", function (e) {

        let row = $(this).closest(".row");
        // let entitlement = parseInt(row.find('.entitlement').val())
        // if (entitlement >= 15) {

        //     row.find('.entitlement').val(0)
        // } else {
        // }


        // e.preventDefault();


    });
    $("body").on("input", ".max_limit", function (e) {

        // let row = $(this).closest(".row");
        // let entitlement = parseInt(row.find('.max_limit').val())
        // if (entitlement >= 19) {

        //     row.find('.max_limit').val(0)
        // } else {
        // }


        // e.preventDefault();


    });
    $("body").on("input", ".carriend", function (e) {

        let row = $(this).closest(".row");
        // let entitlement = parseInt(row.find('.carriend').val())
        // if (entitlement >= 7) {

        //     row.find('.carriend').val(0)
        // } else {
        // }


        e.preventDefault();


    });
    jQuery("#add_leave_table").submit(function (e) {
        /*Form Submit*/
        e.preventDefault();
        var obj = jQuery(this),
            action = obj.attr('name');
        jQuery('.save').prop('disabled', true);
        //$('#hrload-img').show();
        //toastr.info(processing_request);
        jQuery.ajax({
            type: "POST",
            url: e.target.action,
            data: obj.serialize() + "&is_ajax=4&data=contact_info&type=contact_info&form=" + action,
            cache: false,
            success: function (JSON) {

                toastr.success(JSON.result);

                window.location.href = base_url + "/leave_Policy";
            }
        });
    });
    jQuery("#add_leave_table_update").submit(function (e) {
        /*Form Submit*/
        e.preventDefault();
        console.log("gg")
        var obj = jQuery(this),
            action = obj.attr('name');
        jQuery('.save').prop('disabled', true);
        //$('#hrload-img').show();
        //toastr.info(processing_request);
        jQuery.ajax({
            type: "POST",
            url: e.target.action,
            data: obj.serialize() + "&is_ajax=4&data=contact_info&type=contact_info&form=" + action,
            cache: false,
            success: function (JSON) {

                toastr.success(JSON.result);

                window.location.href = base_url + "/leave_Policy";
            }
        });
    });
    $("#add_row_dive").on("click", function (e) {
        e.preventDefault();
        let len = $("#main_dive tbody>tr").length + 1;
        var leave_type_options = $("#leave_type_template").html(); // Hidden select ka HTML le liya



        var htmlContent = (` <tr>
                                    
                                    <td>         <select name="leave_type[]" class="form-control">
                                                  ${leave_type_options}
                                                </select>
                                  </td>
                                    <td><input class="form-control "
                                            placeholder="Leave Entitlement"
                                            id="entitlement" name="entitlement[]" type="number"
                                            value=""></td>
                                    <td> <input class="form-control anual_encrement"
                                            placeholder="Annual Increment"
                                            id="anual_encrement" name="anual_encrement[]" type="number"
                                            value=""></td>
                                    <td> <input class="form-control max_limit"
                                            placeholder="Max Leave Limit"
                                            id="m_leave_limit" name="m_leave_limit[]" type="number"
                                            value=""></td>
                                    <td> <input class="form-control carriend"
                                            placeholder="Carried Forward"
                                            id="carried_forward" name="carried_forward[]" type="number"
                                            value=""></td>
                                    <td> <select class="form-control "
                                            placeholder="Is Prorated"
                                            id="is_prorated" name="is_prorated[]" type="text">
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>

                                        </select></td>
                                    <td> <select class="form-control "
                                            placeholder="Is Encashable"
                                            id="is_encashable" name="is_encashable[]" type="text">
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select></td>
                                    <td><button type="button" class="btn btn-danger my-custom-btn delete-row-btn"><i class="fa fa-trash"></i></button></td>
                                </tr>`);


        // Append the copied HTML as a new row with a delete button

        $("#main_dive tbody").append(htmlContent);
    });
    // Delete appended row when .delete-row-btn is clicked
    $("#main_dive").on("click", ".delete-row-btn", function () {
        $(this).closest("tr").remove();
    });








});