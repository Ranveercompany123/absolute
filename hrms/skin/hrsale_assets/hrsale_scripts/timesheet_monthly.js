$(document).ready(function () {
	$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
	$('[data-plugin="select_hrm"]').select2({ width: '100%' });
});
$(document).ready(function () {
	var table = $('#xin_table').DataTable({
		scrollX: true,
		scrollCollapse: false,
		autoWidth: true,
		paging: true,
		"bSort": false,
		columnDefs: [
			{ "width": "240px", "targets": [0] },
		],
		dom: 'lBfrtip',
		"buttons": ['csv', 'excel', 'print']
	});
	jQuery("#aj_company").change(function () {
		jQuery.get(base_url + "/get_timesheet_employees/" + jQuery(this).val(), function (data, status) {
			jQuery('#employee_ajax').html(data);
		});
	});
	$('.d_month_year').datepicker({
		changeMonth: true,
		changeYear: true,
		showButtonPanel: true,
		dateFormat: 'yy-mm',
		yearRange: '2019:' + (new Date().getFullYear() + 10),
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
});
$(document).on('click', '#xin_table td.add-modal-data', function () {
	let dataId = $(this).data('employee_id');
	let dataDate = $(this).data('date');
	// console.log('Clicked TD data-id:', dataDate);

	$('.edit-modal').modal('show');
	$.ajax({
		url: site_url + "timesheet/update_attendance_add_edit/",
		type: "GET",
		data: {
			jd: 1,
			is_ajax: 9,
			mode: 'modal',
			data: 'add_attendance_edit',
			type: 'add_attendance_edit',
			employee_id: dataId,
			attendance_date: dataDate
		},
		success: function (response) {
			if (response) {

				// 1️⃣ Inject response content inside modal
				$("#ajax_modal_view").html(response);

				// 2️⃣ Open modal AFTER injecting content
			}
		},
		error: function (xhr, status, error) {
			console.error('Error:', error);
		}
	});
});
