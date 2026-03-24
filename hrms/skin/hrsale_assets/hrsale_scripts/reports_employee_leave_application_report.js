$(document).ready(function () {
    var xin_table = $('#employee_leave_application_balance_report_table').DataTable({
        "bDestroy": true,
        "ajax": {
            url: site_url + "reports/leave_application_balance_report/",
            type: 'GET',
            data: function (d) {
                d.company_id = $('#aj_company').val() || 0;
                d.year = $('#year_date_id').val() || 0;
            }
        },
        dom: 'lBfrtip',
        "buttons": ['csv', 'excel', 'pdf', 'print'], // colvis > if needed
        "fnDrawCallback": function (settings) {
            $('[data-toggle="tooltip"]').tooltip();
        }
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




    $("#xin-form").submit(function (e) {
        /*Form Submit*/
        e.preventDefault();


        e.preventDefault();
        xin_table.ajax.reload(); // ✅ correct

    });








});