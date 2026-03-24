$(document).ready(function () {
	if ($.fn.DataTable.isDataTable('#xin_table')) {
		$('#xin_table').DataTable().clear().destroy();
	}
	var xin_table = $('#xin_table').DataTable({
		bDestroy: true,
		ajax: {
			url: site_url + "reports/report_employees_list/",
			type: 'GET',
			data: function (d) {
				d.company_id = $('#aj_company').val() || 0;
				d.department_id = $('#aj_department').val() || 0;
				d.designation_id = $('#designation_id').val() || 0;

			}
		},
		scrollX: false,
		responsive: false,
		autoWidth: true,
		dom: 'lBfrtip',
		buttons: [
			{
				text: 'PDF',
				action: function () {

					const { jsPDF } = window.jspdf;

					var doc = new jsPDF({
						orientation: 'landscape',
						unit: 'pt',
						format: 'a3' // ✅ A0 removed
					});

					xin_table.one('draw', function () {

						let header = [];
						$('#xin_table thead th').each(function () {
							header.push($(this).text().trim());
						});

						let data = [];
						$('#xin_table tbody tr').each(function () {
							let rowData = [];
							$(this).find('td').each(function () {
								rowData.push($(this).text().trim());
							});
							data.push(rowData);
						});

						doc.autoTable({
							head: [header],
							body: data,
							startY: 30,
							pageBreak: 'auto',
							tableWidth: 'wrap',
							styles: {
								fontSize: 7,
								cellPadding: 3,
								overflow: 'linebreak',
								halign: 'left',
								valign: 'middle'
							},
							headStyles: {
								fillColor: [240, 240, 240],
								textColor: 0,
								fontStyle: 'bold'
							},
							margin: { left: 20, right: 20 }
						});

						doc.save('employee-report.pdf');
					});

					xin_table.draw();
				}
			},
			'excel', 'csv', 'print'
		]
	});

	$("#filter_btn").on("click", function (e) {
		e.preventDefault();
		xin_table.ajax.reload(); // 🔥 reload with new params



	});


	$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
	$('[data-plugin="select_hrm"]').select2({ width: '100%' });
	// get departments
	jQuery("#aj_company").change(function () {
		var c_id = jQuery(this).val();
		jQuery.get(base_url + "/get_departments/" + c_id, function (data, status) {
			jQuery('#department_ajax').html(data);
		});
		if (c_id == 0) {
			jQuery.get(base_url + "/designation/" + jQuery(this).val(), function (data, status) {
				jQuery('#designation_ajax').html(data);
			});
		}
	});

	jQuery('.aj_department_id').change(function () {
		jQuery.get(base_url + "/designation/" + jQuery(this).val(), function (data, status) {
			jQuery('#designation_ajax').html(data);
		});
	});
});