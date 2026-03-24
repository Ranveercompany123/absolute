$(document).ready(function () {
    var filter_year = $('#filter_year').val() || 0;
    var month_year = $('#month_year').val() || 0;

    if (month_year != 0) {

        $(document).attr("title", "Payroll Summary Monthly");
    } else {
        $(document).attr("title", "Payroll Summary Yearly  ");
    }

    var xin_table = $('#xin_table').dataTable({
        "bDestroy": true,
        "ajax": {
            url: site_url + "reports/summary_report_list/" + $('#aj_company').val() + "/" + $('#employee_id').val() + "/" + $('#month_year').val() + "/" + filter_year,
            type: 'GET'
        },
        dom: 'lBfrtip',
        "buttons": [{
            extend: 'csv',

        }, {
            extend: 'excel',

        },], // colvis > if needed
        "fnDrawCallback": function (settings) {
            $('[data-toggle="tooltip"]').tooltip();
        },
    });


    $('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
    $('[data-plugin="select_hrm"]').select2({ width: '100%' });
    jQuery("#aj_company").change(function () {
        jQuery.get(base_url + "/get_employees/" + jQuery(this).val(), function (data, status) {
            jQuery('#employee_ajax').html(data);
        });
    });

    $('.r_month_year').datepicker({
        changeMonth: true,
        changeYear: true,
        showButtonPanel: true,
        dateFormat: 'mm-yy',
        yearRange: '1900:' + (new Date().getFullYear() + 15),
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
    $('.r_year').datepicker({
        changeMonth: true,
        changeYear: true,
        showButtonPanel: true,
        dateFormat: 'yy',
        yearRange: '1900:' + (new Date().getFullYear() + 15),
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

    /* Add data */
    /*Form Submit*/
    $("#xin-form").submit(function (e) {
        e.preventDefault();
        var aj_company = $('#aj_company').val();
        var employee_id = $('#employee_id').val() || 0;
        var month_year = $('#month_year').val() || 0;
        var filter_year = $('#filter_year').val() || 0;
        if (filter_year != 0) {
            $(document).attr("title", "Payroll Summary Yearly - " + filter_year);

        } else {
            $(document).attr("title", "Payroll Summary Monthly - " + month_year);
        }
        var xin_table2 = $('#xin_table').dataTable({
            "bDestroy": true,
            "ajax": {
                url: site_url + "reports/summary_report_list/" + aj_company + "/" + employee_id + "/" + month_year + "/" + filter_year,
                type: 'GET'
            },
            dom: 'lBfrtip',
            "buttons": [{
                extend: 'csv',

            }, {
                extend: 'excel',

            },], // colvis > if needed
            "fnDrawCallback": function (settings) {
                $('[data-toggle="tooltip"]').tooltip();
            },
        });
        xin_table2.api().ajax.reload(function () {
            toastr.success("Updated");
            console.log("jj");


        }, true);
    });
});