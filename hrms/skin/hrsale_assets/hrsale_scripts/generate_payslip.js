let array_advance = [];
$("body").on("click", ".user_check_box_adavance", function (e) {
  let id = $(this).data("id");

  if ($(this).prop("checked") == true) {
    array_advance.push({ id: id, adavnce_value: 0 });
  } else {
    var index = array_advance.findIndex((item) => item.id === id);
    if (index !== -1) {
      array_advance.splice(index, 1);
    }
  }
});

$("body").on("input change", ".advance_class", function (e) {
  e.preventDefault();
  let id = $(this).data("id");
  let value = $(this).val();
  array_advance.forEach((obj) => {
    if (obj.id == id) {
      obj.adavnce_value = value;
    }
  });
});

let array = [];

$("body").on("click", ".bulk_check_id_input", function (e) {
  let id = $(this).data("id");

  var closestRow = $(this).closest("tr");
  if ($(this).prop("checked") == true) {
    array.push({
      id: id,
      basic_salary: false,
      share_options_amount: false,
      motivation_amount: false,
      General_amount: false,
      allowance_amount: false,
      commission: false,
      restday_pay: false,
      total_deduction: false,
      all_overtime_P: false,
      statutory_deductions_amount: false,
      loan_de_amount: false,
      other_payments_amount: false,
      unpaid_leave_amount: false,
      balance_amount: 0,
    });
    closestRow.find(".column_checkbox").map(function () {
      let type = $(this).data("type");

      array.forEach((obj) => {
        if (obj.id == id) {
          obj[type] = true;
        }
      });
    });
    closestRow.find(".column_checkbox_paid").map(function () {
      let type = $(this).data("type");

      array.forEach((obj) => {
        if (obj.id == id) {
          obj[type] = "done";
        }
      });
    });
    closestRow.find(".column_checkbox").prop("checked", true);
  } else {
    var index = array.findIndex((item) => item.id === id);
    if (index !== -1) {
      array.splice(index, 1);
    }
    closestRow.find(".column_checkbox").prop("checked", false);
  }
});
// $(document).on("click", ".header_input_bulk", function (e) {
//   // e.preventDefault()
//   console.log("header_input_bulk");

//   let type = $(this).data("type");
//   let balance_amount = "balance_amount";

//   var columnIndex = $(this).closest("th").index() + 1;
//   var isChecked = $(this).prop("checked");

//   array.forEach((obj) => {
//     if (isChecked) {
//       obj[type] = true;
//       $(this).prop("checked", true);
//     } else {
//       obj[type] = false;
//       $(this).prop("checked", false);
//     }
//   });

//   $("#xin_table_bulk tbody tr").each(function () {
//     let tr = $(this).closest("tr");
//     let id = tr.find(".bulk_check_id_input").data("id");

//     let tdValue = parseFloat(
//       $(this)
//         .find("td:nth-child(" + columnIndex + ")")
//         .text()
//         .trim()
//     );
//     let balance = parseFloat(tr.find(".b_am").val());
//     if (isChecked) {
//       tr.find(".b_am").val(balance - tdValue);
//       array.forEach((obj) => {
//         if (obj.id == id) {
//           obj[balance_amount] = balance - tdValue;
//         }
//       });
//     } else {
//       tr.find(".b_am").val(balance + tdValue);
//       array.forEach((obj) => {
//         if (obj.id == id) {
//           obj[balance_amount] = balance + tdValue;
//         }
//       });
//     }
//     $(this)
//       .find("td:nth-child(" + columnIndex + ") .column_checkbox")
//       .prop("checked", isChecked);
//   });
// });
$("body").on("click", ".column_checkbox", function (e) {
  let tr = $(this).closest("tr");
  let td = $(this).closest("td");
  let tdValue = parseFloat(td.text());
  console.log("gg column_checkbox");


  let balance_amount = parseFloat(tr.find(".b_am").val());
  if ($(this).prop("checked") == true) {
    tr.find(".b_am").val(balance_amount - tdValue);
  } else {
    tr.find(".b_am").val(balance_amount + tdValue);
  }
  let id = $(this).data("id");
  let type = $(this).data("type");
  let obj = array.find((item) => item.id === id);
  if (obj) {
    if ($(this).prop("checked") == true) {
      obj[type] = true;
      obj.balance_amount = balance_amount - tdValue;
    } else {
      obj[type] = false;
      obj.balance_amount = balance_amount + tdValue;
    }
  }
});

$(document).ready(function () {
  var employee_id = jQuery("#employee_id").val();
  var month_year = jQuery("#month_year").val();
  var company_id = jQuery("#aj_company").val();
  var department_ajax_payroll_id = jQuery("#department_ajax_payroll_id").val();
  var designation_idd = jQuery("#designation_idd").val();

  var xin_table = $("#xin_table").dataTable({
    "bDestroy": true,
    rowReorder: false,
    paging: true,

    order: [[1, 'asc']], // 👈 FIX: 1 se start


    ajax: {
      url:
        site_url +
        "payroll/payslip_list/?employee_id=" +
        employee_id +
        "&company_id=" +
        company_id +
        "&month_year=" +
        month_year +
        "&department_id=" +
        department_ajax_payroll_id +
        "&designation_id=" +
        designation_idd,
      type: "GET",


    },
    fnDrawCallback: function (settings) {
      $('[data-toggle="tooltip"]').tooltip();
    },
  });

  $('[data-plugin="select_hrm"]').select2($(this).attr("data-options"));
  $('[data-plugin="select_hrm"]').select2({ width: "100%" });
  jQuery("#aj_company").change(function () {
    jQuery.get(
      base_url + "/get_employees/" + jQuery(this).val(),
      function (data, status) {
        jQuery("#employee_ajax").html(data);
      }
    );
    jQuery.get(
      base_url + "/get_location_departments/" + jQuery(this).val(),
      function (data, status) {
        jQuery("#department_ajax_payroll_idddd").html(data);
      }
    );
  });
  jQuery("#aj_companyx").change(function () {
    jQuery.get(
      escapeHtmlSecure(
        base_url + "/get_company_plocations/" + jQuery(this).val()
      ),
      function (data, status) {
        jQuery("#location_ajax").html(data);
      }
    );
  });
  jQuery("#department_ajax_payroll_id").change(function () {
    jQuery.get(
      base_url + "/is_designation/" + jQuery(this).val(),
      function (data, status) {
        jQuery("#subdepartment_ajax").html(data);
      }
    );
  });
  // Month & Year
  $(".month_year").datepicker({
    changeMonth: true,
    changeYear: true,
    showButtonPanel: true,
    dateFormat: "mm-yy",
    yearRange: "1970:" + (new Date().getFullYear() + 1),
    beforeShow: function (input) {
      $(input).datepicker("widget").addClass("hide-calendar");
    },
    onClose: function (dateText, inst) {
      var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
      var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
      $(this).datepicker("setDate", new Date(year, month, 1));
      $(this).datepicker("widget").removeClass("hide-calendar");
      $(this).datepicker("widget").hide();
    },
  });
  $(".payment_datgge").datepicker({
    changeMonth: true,
    changeYear: true,
    showButtonPanel: true,
    dateFormat: "dd-mm-yy",
    yearRange: "1970:" + (new Date().getFullYear() + 1)
  });
  $(".payment_date").datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: js_date_format,
    yearRange: "1940:" + (new Date().getFullYear() + 1)
  });
  // delete
  /* Delete data */
  $("#delete_record").submit(function (e) {
    /*Form Submit*/
    e.preventDefault();
    var obj = $(this),
      action = obj.attr("name");
    $.ajax({
      type: "POST",
      url: e.target.action,
      data: obj.serialize() + "&is_ajax=2&form=" + action,
      cache: false,
      success: function (JSON) {
        if (JSON.error != "") {
          toastr.error(JSON.error);
        } else {
          $(".delete-modal").modal("toggle");
          xin_table.api().ajax.reload(function () {
            toastr.success(JSON.result);
          }, true);
        }
      },
    });
  });

  // detail modal data payroll
  $(".payroll_template_modal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var employee_id = button.data("employee_id");
    var modal = $(this);
    $.ajax({
      url: site_url + "payroll/payroll_template_read/",
      type: "GET",
      data:
        "jd=1&is_ajax=11&mode=not_paid&data=payroll_template&type=payroll_template&employee_id=" +
        employee_id,
      success: function (response) {
        if (response) {
          $("#ajax_modal_payroll").html(response);
        }
      },
    });
  });

  // detail modal data  hourlywages
  $(".hourlywages_template_modal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var employee_id = button.data("employee_id");
    var payment_date = $("#month_year").val();
    var company_id = button.data("company_id");
    var modal = $(this);
    $.ajax({
      url: site_url + "payroll/hourlywage_template_read/",
      type: "GET",
      data:
        "jd=1&is_ajax=11&mode=not_paid&data=hourly_payslip&type=read_hourly_payment&employee_id=" +
        employee_id +
        "&pay_date=" +
        payment_date +
        "&company_id=" +
        company_id,
      success: function (response) {
        if (response) {
          $("#ajax_modal_hourlywages").html(response);
        }
      },
    });
  });

  $(".view-modal-data").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var employee_id = button.data("employee_id");
    var payment_date = $("#month_year").val();
    var company_id = button.data("company_id");
    var modal = $(this);
    $.ajax({
      url: site_url + "payroll/pay_salary_again/",
      type: "GET",
      data:
        "jd=1&is_ajax=11&data=payment&type=monthly_payment&employee_id=" +
        employee_id +
        "&pay_date=" +
        payment_date +
        "&company_id=" +
        company_id,
      success: function (response) {
        if (response) {
          $("#ajax_modal_view").html(response);
        }
      },
    });
  });

  // detail modal data
  $(".detail_modal_data").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var employee_id = button.data("employee_id");
    var pay_id = button.data("pay_id");
    var company_id = button.data("company_id");
    var modal = $(this);
    $.ajax({
      url: site_url + "payroll/make_payment_view/",
      type: "GET",
      data:
        "jd=1&is_ajax=11&mode=modal&data=pay_payment&type=pay_payment&emp_id=" +
        employee_id +
        "&pay_id=" +
        pay_id +
        "&company_id=" +
        company_id,
      success: function (response) {
        if (response) {
          $("#ajax_modal_details").html(response);
        }
      },
    });
  });

  // detail modal data
  $(".emo_monthly_pay").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var employee_id = button.data("employee_id");
    var payment_date = $("#month_year").val();
    var company_id = button.data("company_id");
    var modal = $(this);

    // $('#xin_table_bulk_advance').empty();
    $("#xin_table_bulk tbody").empty();

    $.ajax({
      url: site_url + "payroll/pay_salary/",
      type: "GET",
      data:
        "jd=1&is_ajax=11&data=payment&type=monthly_payment&employee_id=" +
        employee_id +
        "&pay_date=" +
        payment_date +
        "&company_id=" +
        company_id,
      success: function (response) {
        if (response) {
          $("#emo_monthly_pay_aj").html(response);
        }
      },
    });
  });

  $(".emo_hourly_pay_again").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var employee_id = button.data("employee_id");
    var payment_date = $("#month_year").val();
    var company_id = button.data("company_id");
    var modal = $(this);
    $.ajax({
      url: site_url + "payroll/pay_hourly/",
      type: "GET",
      data:
        "jd=1&is_ajax=11&data=hourly_payment&type=emo_hourly_pay_again&employee_id=" +
        employee_id +
        "&pay_date=" +
        payment_date +
        "&company_id=" +
        company_id,
      success: function (response) {
        if (response) {
          $("#emo_hourly_pay_aj_again").html(response);
        }
      },
    });
  });
  $(".emo_hourly_pay").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var employee_id = button.data("employee_id");
    var payment_date = $("#month_year").val();
    var company_id = button.data("company_id");
    var modal = $(this);

    $.ajax({
      url: site_url + "payroll/pay_hourly/",
      type: "GET",
      data:
        "jd=1&is_ajax=11&data=hourly_payment&type=fhourly_payment&employee_id=" +
        employee_id +
        "&pay_date=" +
        payment_date +
        "&company_id=" +
        company_id,
      success: function (response) {
        if (response) {
          $("#emo_hourly_pay_aj").html(response);
        }
      },
    });
  });

  $("#bulk_pyment_advance").click(function (e) {
    e.preventDefault();
    var employee_id = jQuery("#employee_id").val();
    var bmonth_year = jQuery("#bmonth_year").val();
    var company_id = jQuery("#aj_company").val();
    var client_type = $("#client_type").val();
    var payment_mode = $("#payment_mode").val();
    array = [];
    $("#payslip_list_tBLW").css("display", "none");
    $("#payslip_list_bulk").css("display", "none");
    $("#bulk_submit_div_id").css("display", "none");
    $("#bulk_submit_div_id_advance").css("display", "block");
    $("#payslip_list_bulk_advance").css("display", "block");
    $("#xin_table_bulk").DataTable().destroy();
    $("#xin_table_bulk_advance").DataTable().destroy();
    var xin_table1 = $("#xin_table_bulk_advance").dataTable({
      ordering: false,
      order: [[1, 'asc']], // 👈 FIX: 1 se start

      ajax: {
        url:
          site_url +
          "payroll/payslip_list_bulk_advance/?employee_id=" +
          employee_id +
          "&company_id=" +
          company_id +
          "&month_year=" +
          bmonth_year,
        type: "GET",
      },
      fnDrawCallback: function (settings) {
        $('[data-toggle="tooltip"]').tooltip();
      },
    });
    xin_table1.api().ajax.reload(function () {
      toastr.success(JSON.result);
    }, true);
    $(".icon-spinner3").hide();
    $(".save").prop("disabled", false);
  });

  $("#bulk_submit_btn_id_ad").on("click", function (e) {
    e.preventDefault();
    var bmonth_year = jQuery("#bmonth_year").val();
    $.ajax({
      type: "POST",
      url: base_url + "/add_advance_salary",
      data: { id: array_advance, month: bmonth_year },

      success: function (JSON) {
        window.location.reload(1);
      },
    });
  });
  /* Add data */
  /*Form Submit*/
  $("#user_salary_template").submit(function (e) {
    e.preventDefault();
    var obj = $(this),
      action = obj.attr("name");
    $(".save").prop("disabled", true);
    $(".icon-spinner3").show();
    $.ajax({
      type: "POST",
      url: e.target.action,
      data: obj.serialize() + "&is_ajax=1&edit_type=payroll&form=" + action,
      cache: false,
      success: function (JSON) {
        if (JSON.error != "") {
          toastr.error(JSON.error);
          $(".save").prop("disabled", false);
          $(".icon-spinner3").hide();
        } else {
          xin_table.api().ajax.reload(function () {
            toastr.success(JSON.result);
          }, true);
          $(".icon-spinner3").hide();
          $(".save").prop("disabled", false);
        }
      },
    });
  });

  /* Set Salary Details*/
  $("#set_salary_details").submit(function (e) {
    /*Form Submit*/
    e.preventDefault();
    var obj = $(this),
      action = obj.attr("name");
    var department_ajax_payroll_id = jQuery("#aj_subdepartments").val();
    var designation_idd = jQuery("#designation_idd").val();
    var employee_id = jQuery("#employee_id").val();
    var month_year = jQuery("#month_year").val();
    var company_id = jQuery("#aj_company").val();
    $("#payslip_list_bulk").css("display", "none");
    $("#payslip_list_tBLW").css("display", "block");
    $("#bulk_submit_div_id").css("display", "none");
    $("#bulk_submit_div_id_advance").css("display", "none");
    $("#payslip_list_bulk_advance").css("display", "none");
    // On page load: datatable
    $("#p_month").html(month_year);
    var xin_table2 = $("#xin_table").dataTable({
      bDestroy: true,
      paging: true,
      order: [[1, 'asc']], // 👈 FIX: 1 se start

      ajax: {
        url:
          site_url +
          "payroll/payslip_list/?employee_id=" +
          employee_id +
          "&company_id=" +
          company_id +
          "&month_year=" +
          month_year +
          "&department_id=" +
          department_ajax_payroll_id +
          "&designation_id=" +
          designation_idd,
        type: "GET",
      },
      fnDrawCallback: function (settings) {
        $('[data-toggle="tooltip"]').tooltip();
      },
    });
    xin_table2.api().ajax.reload(function () { }, true);
  });

  // bulk payment listing
  $("#bulk_payment").submit(function (e) {
    e.preventDefault();
    var employee_id = jQuery("#employee_id").val();
    var bmonth_year = jQuery("#bmonth_year").val();
    var company_id = jQuery("#aj_companyx").val();
    var aj_subdepartments = jQuery("#aj_subdepartments").val();
    var employee_type = jQuery("#employee_type").val();
    $("#p_month").html(bmonth_year);
    var client_type = $("#client_type").val();
    var payment_mode = $("#payment_mode").val();
    array = [];

    $("#payslip_list_tBLW").css("display", "none");
    $("#payslip_list_bulk").css("display", "block");
    $("#bulk_submit_div_id_advance").css("display", "none");
    $("#payslip_list_bulk_advance").css("display", "none");
    $("#xin_table_bulk").DataTable().destroy();
    $("#xin_table tbody").empty();

    var xin_table1 = $("#xin_table_bulk").DataTable({

      bDestroy: true,
      scrollX: true,
      scrollY: "600px",
      fixedHeader: true,

      lengthMenu: [
        [10, 25, 50, 100, 200],
        [10, 25, 50, 100, 200]
      ],
      ordering: false,
      dom: 'lBfrtip',   // ✅ SINGLE dom

      ajax: {
        url:
          site_url +
          "payroll/payslip_list_bulk/?employee_id=" +
          employee_id +
          "&company_id=" +
          company_id +
          "&month_year=" +
          bmonth_year +
          "&employee_type=" +
          employee_type +
          "&department_id=" +
          aj_subdepartments,
        type: "GET",
      },
      fnDrawCallback: function (settings) {
        $('[data-toggle="tooltip"]').tooltip();
      },
      buttons: [
        {
          text: "Export to Excel",
          action: function (e, dt, button, config) {
            var columnsToExport = [];

            // Step 1: collect only non-empty/non-zero columns
            dt.columns().every(function (colIdx) {
              var allEmptyOrZero = true;
              var hasPayslipText = false;

              this.nodes().each(function (cell) {
                var value =
                  $(cell).find("input").val() ||
                  $(cell).find("select option:selected").text() ||
                  $(cell).text();

                value = (value || "").toString().trim();

                // Check for "Hourly" or "Monthly Payslip"
                if (
                  value.includes("Hourly Payslip") ||
                  value.includes("Monthly Payslip")
                ) {
                  hasPayslipText = true;
                }

                if (value !== "" && value !== "0") {
                  allEmptyOrZero = false;
                }
              });

              // Always include column if it has Payslip text
              if (hasPayslipText || !allEmptyOrZero) {
                columnsToExport.push(colIdx);
              }
            });

            // Ensure first column (Sr No) always included
            if (!columnsToExport.includes(0)) {
              columnsToExport.unshift(0);
            }

            // Export
            new $.fn.dataTable.Buttons(dt, {
              buttons: [
                {
                  extend: "excelHtml5",
                  title: "Payslip Bulk List",
                  exportOptions: {
                    columns: columnsToExport,
                    format: {
                      body: function (data, row, column, node) {
                        // Sr No column
                        let textVal = node.textContent || "";
                        // console.log(textVal.includes("Hourly Payslip"));
                        // return false;

                        if (column === 0) {
                          return row + 1;
                        }
                        if (textVal.includes("Hourly Payslip")) {
                          return "Hourly Payslip";
                        }
                        if (textVal.includes("Monthly Payslip")) {
                          return "Monthly Payslip";
                        }

                        // If select → selected option text
                        if ($(node).find("select").length) {
                          return $(node)
                            .find("select option:selected")
                            .text()
                            .trim();
                        }

                        // If input → value
                        if ($(node).find("input").length) {
                          return $(node).find("input").val().trim();
                        }

                        return textVal;
                      },
                    },
                  },
                  customizeData: function (data) {
                    if (data.header.length > 0) {
                      data.header[0] = "Sr No";
                    }
                  },
                },
              ],
            });

            dt.button(".buttons-excel").trigger();
          },
        },
      ],
    });
    // xin_table1.on('length.dt', function (e, settings, len) {

    //   let rowHeight = 45;
    //   let newHeight = len * rowHeight;

    //   $('.dataTables_scrollBody').css({
    //     'height': newHeight + 'px',
    //     'max-height': newHeight + 'px'
    //   });

    // });
    xin_table1.ajax.reload(function () {
      toastr.success(JSON.result);
      $("#bulk_submit_div_id").css("display", "block");

      $(document).on('change', '.main_check_box', function () {

        const isChecked = $(this).is(":checked");

        $(this).closest("tr").find(".row-item").prop("checked", isChecked);
      });

      $(".header_input_bulk").click(function () {
        var columnClass = $(this).data("column");
        var isChecked = $(this).is(":checked");

        // Check all checkboxes in the same column
        $("." + columnClass).prop("checked", isChecked);
      });
      $(document).on("click", ".row-item", function () {

        let isChecked = false;

        $(this).closest("tr").find(".row-item").each(function () {
          if ($(this).is(":checked")) {
            isChecked = true;
          }
        });

        $(this).closest("tr").find(".main_check_box").prop("checked", isChecked);

      });

      $(document).off("input", ".on_change_data")
        .on("input", ".on_change_data", function (e) {
          e.preventDefault();

          let check_id = [];
          let check_value = {};
          let uncheck_value = {};
          let uncheck_id = [];

          let bc_checked_class = $(this);
          let tr = $(this).closest("tr");


          tr.find(".main_check_box").each(function (index, data) {
            if ($(this).prop("checked")) {
              if ($(this).prop("checked") && $(this).prop("disabled") == false) {
                $(this)
                  .closest("tr")
                  .find(".bc_checked_class")
                  .each(function (index, data) {
                    if ($(this).prop("checked")) {
                      check_id.push($(this).prop("id"));
                      let val = $(this).siblings('input[type="text"]').val(); // Adjust selector if needed

                      check_value[$(this).prop("id")] = val;
                    } else {
                      let val = $(this).siblings('input[type="text"]').val(); // Adjust selector if needed

                      uncheck_id.push($(this).prop("id"));
                      uncheck_value[$(this).prop("id")] = val;
                    }
                  });
              }
            }
          });

          let user_id = $(this).closest("tr").find(".main_check_box").val();
          var bmonth_year = jQuery("#bmonth_year").val();

          $.ajax({
            url: site_url + "payroll/check_payment",
            type: "post",
            contentType: "application/json",
            dataType: "json",
            data: JSON.stringify({
              user_id: user_id,
              pay_date: bmonth_year,
              check_id: check_id,
              uncheck_id: uncheck_id,
              uncheck_value: uncheck_value,
              check_value: check_value,
            }),
            success: function (data) {
              bc_checked_class
              // .closest("tr")
              // .find(".leave_deductions")
              // .val(data.unpaid_leave_amount);
              bc_checked_class
                .closest("tr")
                .find(".total_employee_deduction")
                .val(data.total_deduction);
              bc_checked_class
                .closest("tr")
                .find(".total_cpf_employee")
                .val(data.total_cpf_employee);
              bc_checked_class
                .closest("tr")
                .find(".total_cpf_employer")
                .val(data.total_cpf_employer);
              bc_checked_class
                .closest("tr")
                .find(".total_cpf")
                .val(data.cpf_total);
              bc_checked_class
                .closest("tr")
                .find(".total_fund_contribution")
                .val(data.contribution);
              bc_checked_class
                .closest("tr")
                .find(".payment_amount_s")
                .val(data.net_salary);
              bc_checked_class
                .closest("tr")
                .find(".net_salary_s")
                .val(data.net_salary);
              bc_checked_class
                .closest("tr")
                .find(".balance_amount")
                .val(data.balance);
              // bc_checked_class
              //   .closest("tr")
              //   .find(".statutory_deductions")
              //   .val(data.statutory_deductions);
            },
            error: function (error) {
              console.log(error);
            },
          });
        });

      $(document).off("click", ".bc_checked_class")
        .on("click", ".bc_checked_class", function () {
          let check_id = [];
          let check_value = {};
          let uncheck_value = {};
          let uncheck_id = [];


          let bc_checked_class = $(this);

          let tr = $(this).closest("tr");
          tr.find(".main_check_box").each(function (index, data) {
            if ($(this).prop("checked")) {
              if ($(this).prop("checked") && $(this).prop("disabled") == false) {
                $(this)
                  .closest("tr")
                  .find(".bc_checked_class")
                  .each(function (index, data) {
                    if ($(this).prop("checked")) {
                      check_id.push($(this).prop("id"));
                      let val = $(this).siblings('input[type="text"]').val(); // Adjust selector if needed

                      check_value[$(this).prop("id")] = val;
                    } else {
                      let val = $(this).siblings('input[type="text"]').val(); // Adjust selector if needed

                      uncheck_id.push($(this).prop("id"));
                      uncheck_value[$(this).prop("id")] = val;
                    }
                  });
              }
            }
          });

          let user_id = $(this).closest("tr").find(".main_check_box").val();
          var bmonth_year = jQuery("#bmonth_year").val();

          $.ajax({
            url: site_url + "payroll/check_payment",
            type: "post",
            contentType: "application/json",

            dataType: "json",
            data: JSON.stringify({
              user_id: user_id,
              pay_date: bmonth_year,
              check_id: check_id,
              uncheck_id: uncheck_id,
              uncheck_value: uncheck_value,
              check_value: check_value,
            }),

            success: function (data) {
              // bc_checked_class
              //   .closest("tr")
              //   .find(".leave_deductions")
              //   .val(data.unpaid_leave_amount);
              bc_checked_class
                .closest("tr")
                .find(".total_employee_deduction")
                .val(data.total_deduction);
              bc_checked_class
                .closest("tr")
                .find(".total_cpf_employee")
                .val(data.total_cpf_employee);
              bc_checked_class
                .closest("tr")
                .find(".total_cpf_employer")
                .val(data.total_cpf_employer);
              bc_checked_class
                .closest("tr")
                .find(".total_cpf")
                .val(data.cpf_total);
              bc_checked_class
                .closest("tr")
                .find(".total_fund_contribution")
                .val(data.contribution);
              bc_checked_class
                .closest("tr")
                .find(".payment_amount_s")
                .val(data.net_salary);
              bc_checked_class
                .closest("tr")
                .find(".net_salary_s")
                .val(data.net_salary);
              bc_checked_class
                .closest("tr")
                .find(".balance_amount")
                .val(data.balance);
              // bc_checked_class
              //   .closest("tr")
              //   .find(".statutory_deductions")
              //   .val(data.statutory_deductions);
            },
            error: function (error) {
              console.log(error);
            },
          });
        });
    }, true);
    $(".icon-spinner3").hide();
    $(".save").prop("disabled", false);
  });

  // Form submission handling
  $("#add_pay_bulk").submit(function (e) {
    e.preventDefault();

    let check_id = [];
    let uncheck_id = [];
    let partial_status = {};
    $(".main_check_box").each(function (index, data) {
      if ($(this).prop("checked") && $(this).prop("disabled") == false) {
        let check_id_val = $(this).val();
        partial_status[check_id_val] = [];
        $(this)
          .closest("tr")
          .find(".bc_checked_class")
          .each(function (index, data) {
            if ($(this).prop("checked") && $(this).prop("disabled") == false) {
              check_id.push($(this).prop("id"));
            } else {
              uncheck_id.push($(this).prop("id"));
              if ($(this).prop("checked") == false && $(this).prop("disabled") == false) {

                partial_status[check_id_val].push($(this).prop("id"));
              }
            }
          });
      }
    });

    var fd = new FormData(this);

    var obj = $(this),
      action = obj.attr("name");
    fd.append("is_ajax", 11);
    fd.append("add_type", "add_monthly_payment");
    fd.append("data", "monthly");
    fd.append("form", action);
    fd.append("check_id", check_id);
    fd.append("uncheck_id", uncheck_id);
    fd.append("partial_status", JSON.stringify(partial_status));
    fd.append("payment_mode", $("#payment_mode").val());
    fd.append("payment_year", $("#payment_date").val());
    fd.append("pay_date", $("#bmonth_year").val());

    $.ajax({
      type: "POST",
      url: e.target.action,
      data: fd,
      contentType: false,
      cache: false,
      processData: false,
      dataType: "json",
      success: function (JSON) {
        if (JSON.status != "success") {
          toastr.error(JSON.error);
          $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
          $(".save").prop("disabled", false);
        } else {
          $("#payslip_list_tBLW").css("display", "block");
          $("#payslip_list_bulk").css("display", "none");
          $("#bulk_submit_div_id_advance").css("display", "none");
          $("#payslip_list_bulk_advance").css("display", "none");
          $("#xin_table").DataTable().destroy();

          var employee_id = jQuery("#employee_id").val();
          var month_year = jQuery("#month_year").val();
          var company_id = jQuery("#aj_company").val();
          var xin_table = $("#xin_table").dataTable({
            bDestroy: true,
             paging: true,
            order: [[1, 'asc']], // 👈 FIX: 1 se start

            ajax: {
              url:
                site_url +
                "payroll/payslip_list/?employee_id=" +
                employee_id +
                "&company_id=" +
                company_id +
                "&month_year=" +
                month_year,
              type: "GET",
            },
            fnDrawCallback: function (settings) {
              $('[data-toggle="tooltip"]').tooltip();
            },
          });
          xin_table.api().ajax.reload(function () {
            toastr.success("Payment Complete");
          }, true);
          $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
          $(".save").prop("disabled", false);

          if (JSON.bank == "DBS") {
            var content = JSON.data.join("\n");
            var blob = new Blob([content], { type: "text/plain;charset=utf-8" });

            var link = document.createElement("a");
            link.href = window.URL.createObjectURL(blob);
            link.download = "GIRO-" + JSON.date + ".txt";

            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            // window.location.reload(1)
          }
        }
      },
      error: function (eData) {
        console.log(eData);
      },
    });
  });

  // for advance make payment
  $("#add_pay_bulk_advance").submit(function (e) {
    e.preventDefault();
    var fd = new FormData(this);
    var obj = $(this),
      action = obj.attr("name");

    fd.append("is_ajax", 11);
    fd.append("add_type", "add_monthly_payment");
    fd.append("data", "monthly");
    fd.append("form", action);
    fd.append("pay_date", $("#bmonth_year").val());

    $.ajax({
      type: "POST",
      url: e.target.action,
      data: fd,
      contentType: false,
      cache: false,
      processData: false,
      success: function (JSON) {
        if (JSON.error != undefined) {
          toastr.error(JSON.error);
          $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
          $(".save").prop("disabled", false);
        } else {
          $("#payslip_list_tBLW").css("display", "block");
          $("#payslip_list_bulk").css("display", "none");
          $("#bulk_submit_div_id_advance").css("display", "none");
          $("#payslip_list_bulk_advance").css("display", "none");
          $("#xin_table").DataTable().destroy();

          var employee_id = jQuery("#employee_id").val();
          var month_year = jQuery("#month_year").val();
          var company_id = jQuery("#aj_company").val();
          var xin_table = $("#xin_table").dataTable({
            bDestroy: true,
            ajax: {
              url:
                site_url +
                "payroll/payslip_list/?employee_id=" +
                employee_id +
                "&company_id=" +
                company_id +
                "&month_year=" +
                month_year,
              type: "GET",
            },
            fnDrawCallback: function (settings) {
              $('[data-toggle="tooltip"]').tooltip();
            },
          });
          xin_table.api().ajax.reload(function () {
            toastr.success(JSON.result);
          }, true);
          $('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
          $(".save").prop("disabled", false);
        }
      },
      error: function (eData) {
        console.log(eData);
      },
    });
  });

  $("#aj_companyx").change(function () {
    let company_id = $(this).val();
    $.ajax({
      url: "get_bank_details",
      type: "get",
      dataType: "json",
      data: {
        company_id: company_id,
      },
      success: function (data) {
        console.log(data);
        let len = data.length;
        $("#payment_mode").empty();
        $("#payment_mode").append(`<option value="Cash">Cash</option>`);
        data.forEach((element) => {
          console.log(element);
          $("#payment_mode").append(
            `<option value="${element["bank_name"]}">${element["bank_name"]}</option>`
          );
        });
      },
      error: function (error) {
        console.log(error);
      },
    });
  });


  $(document).on("click", "#selectUsersCheckbox", function (e) {
    var isChecked = $(this).is(":checked");

    if (isChecked) {
      $(this).prop("checked", true);
      $(".column_checkbox").prop("checked", true);
      $(".header_input_bulk").prop("checked", true);
      $(".bulk_check_id_input").prop("checked", true);
      $(".main_check_box").prop("checked", true);
      $(".row-item").prop("checked", true);

    } else {
      $(this).prop("checked", false);
      $(".column_checkbox").prop("checked", false);
      $(".header_input_bulk").prop("checked", false);
      $(".bulk_check_id_input").prop("checked", false);
      $(".main_check_box").prop("checked", false);
      $(".row-item").prop("checked", false);
    }

  });
});

$(document).on("click", ".delete", function () {
  $("input[name=_token]").val($(this).data("record-id"));
  $("#delete_record").attr(
    "action",
    base_url + "/payslip_delete/" + $(this).data("record-id")
  ) + "/";
});
// delete function

$(document).on('click', '#selectUsersCheckboxx', function (e) {
  var isChecked = $(this).is(':checked');

  if (isChecked) {
    $(this).prop('checked', true);
    all_employee_class_bulk_delete();
    $(".bulk_check_id_input").prop('checked', true);
    $('#delete_bulk').prop('disabled', false);


  } else {
    $(this).prop('checked', false);
    uncheck_all_employee_class_bulk_delete();
  }


  e.stopPropagation();
});
function all_employee_class_bulk_delete() {


  $('#xin_table tr').each(function () {
    var row = $(this);
    $(".column_checkbox").prop('checked', true);
    $(".header_input_bulk").prop('checked', true);

    row.find('.bulk_check_id_input').each(function (re, ii) {
      var dataId = $(ii).data('id');
      array.push({ id: dataId });


    });
  });

}

function uncheck_all_employee_class_bulk_delete() {


  $('#xin_table .bulk_check_id_input').each(function () {
    if ($(this).is(':checked')) {
      $(this).prop('checked', false);
      $('#delete_bulk').prop('disabled', false);

      var id = $(this).data('id');
      var index = array.findIndex(item => item.id === id);


      if (index !== -1) {
        array.splice(index, 1);
      }
    }
  });


}

$("#delete_bulk").click(function (e) {
  /*Form Submit*/
  e.preventDefault();
  let config = confirm("Are you sure you want to delete this record?");
  if (config) {
    $.ajax({
      url: site_url + 'payroll/payslip_bulk_delete/',
      type: "POST",
      data: { id: array },
      cache: false,
      success: function (JSON) {
        window.location.reload(1)
        if (JSON.error != '') {
          toastr.error(JSON.error);

        } else {

          xin_table.api().ajax.reload(function () {
            toastr.success(JSON.result);
            $("#selectUsersCheckboxx").prop('checked', false);
          }, true);
        }
      }
    });
  }
});
// header checkbox functionality
$(document).on("click", ".header_input_bulk", function (e) {
  console.log("heade check box");

  let employees = [];
  var bmonth_year = $("#bmonth_year").val();

  $("#xin_table_bulk tbody tr").each(function () {

    let tr = $(this);
    let user_id = tr.find(".main_check_box").val();

    if (tr.find(".main_check_box").prop("checked") && tr.find(".main_check_box").prop("disabled") == false) {

      let check_id = [];
      let uncheck_id = [];
      let check_value = {};
      let uncheck_value = {};

      tr.find(".bc_checked_class").each(function () {

        let id = $(this).prop("id");
        let val = $(this).siblings('input[type="text"]').val();

        if ($(this).prop("checked")) {

          check_id.push(id);
          check_value[id] = val;

        } else {

          uncheck_id.push(id);
          uncheck_value[id] = val;

        }

      });

      employees.push({
        user_id: user_id,
        check_id: check_id,
        uncheck_id: uncheck_id,
        check_value: check_value,
        uncheck_value: uncheck_value,
        pay_date: bmonth_year
      });

    }

  });

  // 🔹 SINGLE AJAX CALL
  $.ajax({
    url: site_url + "payroll/check_payment_header_bulk",
    type: "post",
    contentType: "application/json",
    dataType: "json",
    data: JSON.stringify({
      pay_date: bmonth_year,
      employees: employees
    }),

    success: function (response) {
      console.log(response);

      response.forEach(function (data) {

        let tr = $("#xin_table_bulk tbody tr").filter(function () {
          return $(this).find(".main_check_box").val() == data.user_id;
        });

        tr.find(".total_employee_deduction").val(data.total_deduction);
        tr.find(".total_cpf_employee").val(data.total_cpf_employee);
        tr.find(".total_cpf_employer").val(data.total_cpf_employer);
        tr.find(".total_cpf").val(data.cpf_total);
        tr.find(".total_fund_contribution").val(data.contribution);
        tr.find(".payment_amount_s").val(data.net_salary);
        tr.find(".net_salary_s").val(data.net_salary);
        tr.find(".balance_amount").val(data.balance);

      });

    }

  });

});