@extends('theme.default')

@section('custom_css')
    <style>

        .select2-container {
            width: 100% !important;
        }

    </style>
@endsection

@section('content')
    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">
                            Assign Cleaner
                        </h2>
                    </div>
                </div>
                <!-- Page body -->
                <div class="page-body">
                    <div class="container-xl">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">

                                        <form action="{{ route('schedule.create') }}" method="POST" id="detailsForm"
                                            name="detailsForm">
                                            @csrf
                                            <input type="hidden" class="hidden_schedule_flag" name="hidden_schedule_flag"
                                                id="hidden_schedule_flag" value="add">
                                            <input type="hidden" class="sales_order_id" name="sales_order_id" id="sales_order_id" value="{{$sales_order_id ?? ''}}">
                                            <input type="hidden" class="sales_order_no" name="sales_order_no" id="sales_order_no" value="{{$sales_order_no ?? ''}}">
                                            <input type="hidden" name="customer_id" id="customer_id" value="{{$customer_id ?? ''}}">

                                            <input type="hidden" name="db_get_hour" id="db_get_hour" class="db_get_hour" value="{{$get_hour ?? 0}}">

                                            <div class="mb-3">
                                                <label for="">Invoice No:</label>
                                                <input type="text" class="form-control" id="invoice_no" name="invoice_no" value="{{$invoice_no ?? ''}}"
                                                    readonly>
                                            </div>

                                            <div class="mb-3">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input cleaner_type" type="radio" name="cleaner_type"
                                                        id="team" value="team" required>
                                                    <label class="form-check-label" for="team">Team</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input cleaner_type" type="radio" name="cleaner_type"
                                                        id="individual" value="individual" required checked>
                                                    <label class="form-check-label" for="individual">Individual</label>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <!-- Start Date and End Date in the same row -->
                                                <div class="col-md-6">
                                                    <label for="startDate">Start Date:</label>
                                                    <input type="date" class="form-control" id="startDate" name="startDate" value="{{$schedule_date ?? ''}}"
                                                        required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for ="endDate">End Date:</label>
                                                    <input type="date" class="form-control" id="endDate" name="endDate"
                                                        required>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <!-- Postal Code and Unit No in the same row -->
                                                <div class="col-md-6">
                                                    <label for="postalCode">Postal Code:</label>
                                                    <input type="text" class="form-control" id="postalCode" name="postalCode"
                                                        required value="{{$postal_code ?? ''}}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="unitNo">Unit No:</label>
                                                    <input type="text" class="form-control" id="unitNo" name="unitNo" value="{{$unit_number ?? ''}}">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="address">Address:</label>
                                                <input type="text" class="form-control" id="address" name="address" value="{{$address ?? ''}}" required>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label for="total_session">Total Session:</label>
                                                    <input type="text" class="form-control" id="total_session"
                                                        name="total_session" value="{{$get_total_session ?? ''}}">
                                                    <input type="hidden" id="get_hour" name="get_hour" value="{{$get_hour ?? ''}}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="weekly_freq">Weekly Freq:</label>
                                                    <input type="text" class="form-control" id="weekly_freq"
                                                        name="weekly_freq" value="{{$weekly_freq ?? ''}}">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-12">
                                                    <label for="man_power">Man Power Required:</label>
                                                    <input type="text" class="form-control man_power" id="man_power"
                                                        name="man_power" value="{{$man_power ?? ''}}">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label for="startTime">Start Time:</label>
                                                    <input type="time" class="form-control startTime" id="startTime"
                                                        name="startTime" value="{{$time_of_cleaning ?? ''}}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="endTime">End Time:</label>
                                                    <input type="time" class="form-control endTime" id="endTime"
                                                        name="endTime" value="{{$endTime ?? ''}}" required>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label for="invoice_amount">Total Invoice Amount:</label>
                                                    <input type="number" class="form-control" id="invoice_amount"
                                                        name="invoice_amount" step="0.01" min="0" value="{{ round((float)$invoice_amount, 2) }}" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="total_pay_amount">Total Payable Amount:</label>
                                                    <input type="number" class="form-control total_pay_amount"
                                                        id="total_pay_amount" name="total_pay_amount" step="0.01"
                                                        min="0" value="{{ round((float)$balance_amount, 2) }}" required>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input dayslist" type="checkbox" id="dayMonday"
                                                        name="days[]" value="Monday">
                                                    <label class="form-check-label" for="dayMonday">Mon</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input dayslist" type="checkbox" id="dayTuesday"
                                                        name="days[]" value="Tuesday">
                                                    <label class="form-check-label" for="dayTuesday">Tue</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input dayslist" type="checkbox" id="dayWednesday"
                                                        name="days[]" value="Wednesday">
                                                    <label class="form-check-label" for="dayWednesday">Wed</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input dayslist" type="checkbox" id="dayThursday"
                                                        name="days[]" value="Thursday">
                                                    <label class="form-check-label" for="dayThursday">Thu</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input dayslist" type="checkbox" id="dayFriday"
                                                        name="days[]" value="Friday">
                                                    <label class="form-check-label" for="dayFriday">Fri</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input dayslist" type="checkbox" id="daySaturday"
                                                        name="days[]" value="Saturday">
                                                    <label class="form-check-label" for="daySaturday">Sat</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input dayslist" type="checkbox" id="daySunday"
                                                        name="days[]" value="Sunday">
                                                    <label class="form-check-label" for="daySunday">Sun</label>
                                                </div>
                                            </div>

                                            <div class="calender" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <input type="text" name="datepick" id="datePick"
                                                            class="form-control" />
                                                    </div>
                                                </div>
                                            </div>

                                            <br>

                                            <div class="row" id="set_details_row_group" style="display: none;">

                                            </div>

                                            <div class="mb-3">
                                                <label for="remarks">Remark:</label>
                                                <input type="text" class="form-control" id="remarks" name="remarks" value="{{$remarks ?? ''}}">
                                            </div>

                                            <div class="mb-3">
                                                <button type="submit" class="btn btn-primary" id="saveButton">Save</button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- confirm assign --}}
    <div class="modal modal-blur fade" id="confirmation_assign_modal" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-status bg-danger"></div>
                <div class="modal-body text-center py-4">
                    <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
                    <svg  xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-success icon-lg" width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-circle-check"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg>
                    <h3>Are you sure?</h3>
                    <div class="text-muted">Do you really want to assign?</div>
                </div>
                <div class="modal-footer">
                    <div class="w-100">
                        <div class="row">
                            <div class="col">
                                <a href="#" class="btn w-100" data-bs-dismiss="modal" data-bs-dismiss="modal">
                                    Cancel
                                </a>
                            </div>
                            <div class="col">
                                <a href="#" class="btn btn-success w-100" id="confirmation_assign_modal_btn">
                                    Confirm
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                iziToast.error({
                    message: "{{$error}}",
                    position: 'topRight'
                });
            @endforeach
        @endif

        @if(Session::has('status'))
            @if (Session::get('status') == 'success')
                iziToast.success({
                    message: "{{Session::get('message')}}",
                    position: 'topRight'
                });
            @elseif (Session::get('status') == 'failed')
                iziToast.error({
                    message: "{{Session::get('message')}}",
                    position: 'topRight'
                });
            @endif
        @endif

        $(document).ready(function () {
            var successMessage = localStorage.getItem('successMessage');
            if (successMessage) {
                iziToast.success({
                    message: successMessage,
                    position: 'topRight',
                    timeout: false,   // disables auto-close
                    close: true       // adds a close (×) button
                });

                // Remove the message so it doesn't show again on the next refresh
                localStorage.removeItem('successMessage');
            }
        });

        function updateCheckboxState() {
            var frequency = parseInt($('#weekly_freq').val());
            var checkedCheckboxes = $('.dayslist:checked');

            // console.log(frequency);

            if (checkedCheckboxes.length >= frequency) 
            {
                $('.dayslist:not(:checked)').prop('disabled', true);
            } 
            else 
            {
                $('.dayslist').prop('disabled', false);
            }

            setEndDates();
        }

        function setEndDates()
        {
            if($('#startDate').val() && $('#startTime').val() && $('#endTime').val())
            {
                var startDate = new Date($('#startDate').val());
                var totalSession = parseInt($('#total_session').val());

                var endDates = [];
                var checkedCheckboxes = [];

                $('.dayslist:checked').each(function() {
                    var checkbox = $(this);
                    checkedCheckboxes.push(checkbox.val());
                });

                for (var i = 0; i < totalSession; i++) {
                    for (var j = 0; j < checkedCheckboxes.length; j++) {
                        var currentDay = getDayNumber(checkedCheckboxes[j]);
                        var currentDate = new Date(startDate.getTime());


                        currentDate.setDate(currentDate.getDate() + (7 * i));

                        while (currentDate.getDay() !== currentDay) {
                            currentDate.setDate(currentDate.getDate() + 1);
                        }


                        if (currentDate >= startDate) {
                            endDates.push(currentDate);
                        }


                        if (endDates.length >= totalSession) {
                            break;
                        }
                    }


                    if (endDates.length >= totalSession) {
                        break;
                    }
                }


                endDates.sort(function(a, b) {
                    return a - b;
                });


                if(endDates.length > 0)
                {
                    $('#datePick').val(endDates.map(date => formatDateForDisplay(date)).join(', '));          

                    var lastDate = endDates[endDates.length - 1];

                    $('#endDate').val(formatDateForInput(lastDate));
                }

                // console.log(endDates);

                set_date_details_table(endDates);
            }
            else
            {
                iziToast.error({
                    message: 'Select Start Date or Time',
                    position: 'topRight'
                });
            }
        }

        function getDayNumber(dayName) {
            var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            return days.indexOf(dayName);
        }

        function formatDateForDisplay(date) {
            var month = (date.getMonth() + 1).toString().padStart(2, '0');
            var day = date.getDate().toString().padStart(2, '0');
            var year = date.getFullYear();
            return day + '/' + month + '/' + year;
        }

        function formatDateForInput(date) {
            var month = (date.getMonth() + 1).toString().padStart(2, '0');
            var day = date.getDate().toString().padStart(2, '0');
            var year = date.getFullYear();
            return year + '-' + month + '-' + day;
        }

        function setEndTime(startTime, get_hour)
        {
            var startTime = new Date('1970-01-01T' + startTime);
            var getHourInSeconds = get_hour * 60 * 60;
            var endTime = new Date(startTime.getTime() + getHourInSeconds * 1000);

            var formattedEndTime = endTime.toTimeString().substring(0, 5);

            return formattedEndTime;
        }

        // set schedule date details in table

        function set_date_details_table(endDates)
        {
            // console.log(endDates);

            if(endDates.length > 0)
            {
                $("#set_details_table").html("");

                var sch_date = [];

                $.each(endDates, function (key, value) { 
                    sch_date.push(formatDateForInput(value));               
                });

                var sales_order_id = $("#sales_order_id").val();
                var sales_order_no = $("#sales_order_no").val();
                var cleaner_type = $('#detailsForm input[name="cleaner_type"]:checked').val();
                var startTime = $('#startTime').val();
                var endTime = $('#endTime').val();

                $.ajax({
                    type: "get",
                    url: "{{route('sales-order.schedule-date-table-details')}}",
                    data: {
                        sch_date: sch_date,
                        sales_order_id: sales_order_id,
                        sales_order_no: sales_order_no,
                        cleaner_type: cleaner_type,
                        startTime: startTime,
                        endTime: endTime
                    },
                    success: function (result) {
                        // console.log(result);

                        $("#set_details_row_group").html(result);                    
                    },
                    error: function (result) {
                        console.log(result);
                    }
                });

                $("#set_details_row_group").show();
            }
            else
            {
                $("#set_details_table").html("");
                $("#set_details_row_group").hide();
            }
        }

        // check cleaner exists for each schedule date

        function check_cleaner_exists(el)
        {
            var table_startTime = el.parents('tr').find('.table_startTime').val();
            var table_endTime = el.parents('tr').find('.table_endTime').val();
            var table_schedule_date = el.parents('tr').find('.table_schedule_date').val();
            var sales_order_id = el.parents('form').find(".sales_order_id").val();
            var sales_order_no = el.parents('form').find(".sales_order_no").val();
            var cleaner_type = el.parents('form').find('input[name="cleaner_type"]:checked').val();

            $.ajax({
                type: "get",
                url: "{{route('schedule-date-check-cleaner-exists')}}",
                data: {
                    table_schedule_date: table_schedule_date,
                    sales_order_id: sales_order_id,
                    sales_order_no: sales_order_no,
                    cleaner_type: cleaner_type,
                    table_startTime: table_startTime,
                    table_endTime: table_endTime
                },
                success: function (result) {
                    console.log(result);    
                    
                    if(result.cleaner_type == "individual")
                    {
                        el.parents('tr').find('.table_cleaner_id').html("");                      
                        el.parents('tr').find(".table_superviser_emp_id").html("");
                        el.parents('tr').find(".table_superviser_emp_id").html("<option value=''>Select</option>");

                        $.each(result.users, function (key, value) { 
                            if(result.sch_indv_emp.includes(value.user_id) == false)
                            {                          
                                var html = `<option value="${value.user_id}" style="background-color: ${value.zone_color}" data-color="${value.zone_color}">${value.full_name}</option>`;                        
                            }
                            
                            el.parents('tr').find(".table_cleaner_id").append(html);
                        });
                    }
                    else if(result.cleaner_type == "team")
                    {
                        el.parents('tr').find(".table_team_id").html("");
                        el.parents('tr').find(".table_team_id").html("<option value=''>Select Team</option>");                     
                        el.parents('tr').find(".table_employee_names").val("");

                        $.each(result.get_team, function (key, value) { 
                            if(result.sch_team_emp.includes(value.team_id) == false)
                            {                          
                                var html = `<option value="${value.team_id}">${value.team_name}</option>`;                        
                            }
                            
                            el.parents('tr').find(".table_team_id").append(html);
                        });
                    }
                },
                error: function (result) {
                    console.log(result);
                }
            });
        }

        // check cleaner exists for whole table

        function set_change_full_cleaner_table(el, table_id)
        {
            var sales_order_id = el.parents('form').find(".sales_order_id").val();
            var sales_order_no = el.parents('form').find(".sales_order_no").val();
            var cleaner_type = el.parents('form').find('input[name="cleaner_type"]:checked').val();

            $('#'+table_id+' tbody tr').each(function() {
                var table_startTime = $(this).find('.table_startTime').val();
                var table_endTime = $(this).find('.table_endTime').val();
                var table_schedule_date = $(this).find('.table_schedule_date').val();

                var el_2 = $(this);

                $.ajax({
                    type: "get",
                    url: "{{route('schedule-date-check-cleaner-exists')}}",
                    data: {
                        table_schedule_date: table_schedule_date,
                        sales_order_id: sales_order_id,
                        sales_order_no: sales_order_no,
                        cleaner_type: cleaner_type,
                        table_startTime: table_startTime,
                        table_endTime: table_endTime
                    },
                    success: function (result) {
                        console.log(result);    
                        
                        if(result.cleaner_type == "individual")
                        {
                            el_2.find('.table_cleaner_id').html("");
                            el_2.find(".table_superviser_emp_id").html("");
                            el_2.find(".table_superviser_emp_id").html("<option value=''>Select</option>");

                            $.each(result.users, function (key, value) { 
                                if(result.sch_indv_emp.includes(value.user_id) == false)
                                {                          
                                    var html = `<option value="${value.user_id}" style="background-color: ${value.zone_color}" data-color="${value.zone_color}">${value.full_name}</option>`;                        
                                }
                                
                                el_2.find(".table_cleaner_id").append(html);
                            });
                        }
                        else if(result.cleaner_type == "team")
                        {
                            el_2.find(".table_team_id").html("");
                            el_2.find(".table_team_id").html("<option value=''>Select Team</option>");
                            el_2.find(".table_employee_names").val("");

                            $.each(result.get_team, function (key, value) { 
                                if(result.sch_team_emp.includes(value.team_id) == false)
                                {                          
                                    var html = `<option value="${value.team_id}">${value.team_name}</option>`;                        
                                }
                                
                                el_2.find(".table_team_id").append(html);
                            });
                        }
                    },
                    error: function (result) {
                        console.log(result);
                    }
                });
            });
        }

        // check driver exists for each delivery date

        function check_driver_exists(el)
        {
            var table_delivery_time = el.parents('tr').find('.table_delivery_time').val();
            var table_delivery_date = el.parents('tr').find('.table_delivery_date').val();
            var sales_order_id = el.parents('form').find(".sales_order_id").val();
            var sales_order_no = el.parents('form').find(".sales_order_no").val();

            $.ajax({
                type: "get",
                url: "{{route('delivery-date-check-driver-exists')}}",
                data: {
                    table_delivery_date: table_delivery_date,
                    table_delivery_time: table_delivery_time,
                    sales_order_id: sales_order_id,
                    sales_order_no: sales_order_no             
                },
                success: function (result) {
                    console.log(result);    
                    
                    el.parents('tr').find('.table_driver_emp_id').html("");                      

                    $.each(result.users, function (key, value) { 
                        if(result.driver_emp.includes(value.user_id) == false)
                        {                          
                            var html = `<option value="${value.user_id}" style="background-color: ${value.zone_color}" data-color="${value.zone_color}">${value.full_name}</option>`;                        
                        }
                        else
                        {
                            var html = `<option value="${value.user_id}" style="background-color: ${value.zone_color}" data-color="${value.zone_color}" disabled>${value.full_name}</option>`;                        
                        }
                        
                        el.parents('tr').find(".table_driver_emp_id").append(html);
                    });
                },
                error: function (result) {
                    console.log(result);
                }
            });
        }

        $(document).ready(function () {
            
            $('.dayslist').on('click', function() {
                updateCheckboxState();
            });

            $('#weekly_freq').on('input', function() {
                updateCheckboxState();
            });

            // setEndDates();

            // start

            $('body').on('click', '.cleaner_type', function(){

                // console.log($(this).val());

                // form
                var hidden_schedule_flag = $(this).parents('form').find('#hidden_schedule_flag').val();

                if ($(this).val() == "team") 
                {
                    $(this).parents('form').find(".table_individual").hide();
                    $(this).parents('form').find('.table_superviser').hide(); 
                    $(this).parents('form').find(".table_team").show();
                    $(this).parents('form').find(".table_employee").show();     
                    
                    // css
                    $(this).parents('form').find(".table_delivery_date_group").css({"margin-top": "133px"});
                    $(this).parents('form').find(".table_delivery_time_group").css({"margin-top": "133px"});

                    if(hidden_schedule_flag == "edit")
                    {
                        $(this).parents('form').find(".table_delivery_remarks_group").css({"margin-top": "60px"});
                    } 
                    else
                    {
                        $(this).parents('form').find(".table_delivery_remarks_group").css({"margin-top": "100px"});
                    } 
                } 
                else 
                {
                    $(this).parents('form').find(".table_individual").show();
                    $(this).parents('form').find('.table_superviser').show(); 
                    $(this).parents('form').find(".table_team").hide();
                    $(this).parents('form').find(".table_employee").hide();   
                    
                    // css
                    $(this).parents('form').find(".table_delivery_date_group").css({"margin-top": "70px"});
                    $(this).parents('form').find(".table_delivery_time_group").css({"margin-top": "70px"});

                    if(hidden_schedule_flag == "edit")
                    {
                        $(this).parents('form').find(".table_delivery_remarks_group").css({"margin-top": "0px"});
                    } 
                    else
                    {
                        $(this).parents('form').find(".table_delivery_remarks_group").css({"margin-top": "35px"});
                    } 
                }

            });

            $('body').on('change', '.table_team_id', function(){

                var selectedTeamId = $(this).find(':selected').val();

                var employeeNames = @php echo json_encode($employeeNames); @endphp;

                var temp = "";

                if (employeeNames[selectedTeamId]) 
                {
                    var temp_employeeNames = employeeNames[selectedTeamId];

                    temp_employeeNames.forEach(function(employeeName) {
                        temp += employeeName + '\n';
                    });
                }

                $(this).parents('tr').find(".table_employee_names").val(temp);

            });

            $('body').on('change', '.startTime', function(){

                var start_time = $(this).val();
                var db_get_hour = $(this).parents('form').find('.db_get_hour').val();

                var end_time = setEndTime(start_time, db_get_hour);

                $(this).parents('form').find('.endTime').val(end_time);
                $(this).parents('form').find('.table_startTime').val(start_time);
                $(this).parents('form').find('.table_endTime').val(end_time);

                var modal_flag = $(this).parents('.modal').data('flag');

                if(modal_flag == "edit")
                {
                    set_change_full_cleaner_table($(this), 'edit_set_details_table');
                }
                else
                {
                    // setEndDates();
                    set_change_full_cleaner_table($(this), 'set_details_table');
                }             

            });

            $('body').on('change', '.endTime', function(){

                var end_time = $(this).val();

                $(this).parents('form').find('.table_endTime').val(end_time);

                var modal_flag = $(this).parents('.modal').data('flag');

                if(modal_flag == "edit")
                {
                    set_change_full_cleaner_table($(this), 'edit_set_details_table');
                }
                else
                {
                    // setEndDates();
                    set_change_full_cleaner_table($(this), 'set_details_table');
                }    

            });

            $('body').on('change', '.table_startTime', function(){

                var start_time = $(this).val();
                var db_get_hour =  $(this).parents('form').find('.db_get_hour').val();

                var end_time = setEndTime(start_time, db_get_hour);

                $(this).parents('tr').find('.table_endTime').val(end_time);

                check_cleaner_exists($(this));

            });

            $('body').on('change', '.table_endTime', function(){

                check_cleaner_exists($(this));

            });

            $('body').on('change', '.table_schedule_date', function(){

                check_cleaner_exists($(this));

            });

            // end

            // save assign cleaner

            $('body').on('submit', '#detailsForm', function(e){

                e.preventDefault();

                var assign_confirm = true;

                // check start time start

                var table_startTime_arr = $(this).find('.table_startTime').map(function(){
                    return $(this).val()
                }).get();                

                // console.log(table_startTime_arr);

                $.each(table_startTime_arr, function (key, value) { 
                     
                    var timeComponents = value.split(":");
                    var hours = parseInt(timeComponents[0], 10);
                    // console.log(hours);

                    if (hours >= 21 || hours < 7) 
                    {
                        console.log("start-time");
                        assign_confirm = false;
                    }

                });

                // check start time end

                // check end time start

                var table_endTime_arr = $(this).find('.table_endTime').map(function(){
                    return $(this).val()
                }).get();                

                // console.log(table_startTime_arr);

                $.each(table_endTime_arr, function (key, value) { 
                     
                    var timeComponents = value.split(":");
                    var hours = parseInt(timeComponents[0], 10);
                    // console.log(hours);

                    if (hours >= 21 || hours < 7) 
                    {
                        console.log("end-time");
                        assign_confirm = false;                       
                    }

                });

                // check end time end

                if(assign_confirm == true)
                {
                    $.ajax({
                        type: "post",
                        url: $(this).attr('action'),
                        data: $(this).serialize(),
                        success: function (result) {
                            console.log(result);

                            if(result.status == "error")
                            {
                                $.each(result.errors, function (key, value) { 
                                    
                                    iziToast.error({
                                        message: value,
                                        position: 'topRight'
                                    });

                                });
                            }
                            else if(result.status == "success")
                            {
                                iziToast.success({
                                    message: result.message,
                                    position: 'topRight'
                                });
                            
                                location.href = "{{route('salesOrder')}}";
                            }
                            else
                            {
                                iziToast.error({
                                    message: result.message,
                                    position: 'topRight'
                                });
                            }
                        },
                        error: function (result) {
                            console.log(result);
                        }
                    });
                }
                else
                {
                    $("#confirmation_assign_modal_btn").data('form_data', $(this).serialize());
                    $("#confirmation_assign_modal_btn").data('form_action', $(this).attr('action'));
                    $("#confirmation_assign_modal").modal('show');
                }

            });           

            // confirmation assign / edit cleaner

            $('body').on('click', '#confirmation_assign_modal_btn', function(){

                var form_data = $(this).data('form_data');
                var form_action = $(this).data('form_action');

                $.ajax({
                    type: "post",
                    url: form_action,
                    data: form_data,
                    success: function (result) {
                        console.log(result);

                        if(result.status == "error")
                        {
                            $.each(result.errors, function (key, value) { 
                                
                                iziToast.error({
                                    message: value,
                                    position: 'topRight'
                                });

                            });
                        }
                        else if(result.status == "success")
                        {
                            iziToast.success({
                                message: result.message,
                                position: 'topRight'
                            });
                        
                            $("#confirmation_assign_modal").modal('hide');
                            location.href = "{{route('salesOrder')}}";
                        }
                        else
                        {
                            iziToast.error({
                                message: result.message,
                                position: 'topRight'
                            });
                        }
                    },
                    error: function (result) {
                        console.log(result);
                    }
                });

            });        

            // superviser start

            $('body').on('change', '.table_cleaner_id', function () {
                var el = $(this);
                var emp_id = el.val();

                $.ajax({
                    type: "get",
                    url: "{{route('team.get-superviser')}}",
                    data: {emp_id: emp_id},
                    success: function (result) {
                        // console.log(result);

                        if(result.xin_employees.length > 0)
                        {
                            el.parents('tr').find(".table_superviser_emp_id").html("");

                            $.each(result.xin_employees, function (key, value) { 
                                var html = `<option value="${value.user_id}">${value.first_name} ${value.last_name} (${value.zipcode})</option>`;
                            
                                el.parents('tr').find(".table_superviser_emp_id").append(html);
                            });                       
                        }
                        else
                        {
                            el.parents('tr').find(".table_superviser_emp_id").html("<option value=''>Select</option>");
                        }
                    },
                    error: function (result) {
                        console.log(result);
                    },
                });
            });

            // superviser end       
            
            // driver start

            $('body').on('click', '.table_add_driver_btn', function () {

                var el = $(this);

                el.parents('tr').find(".table_delivery_date_group").show();
                el.parents('tr').find(".table_delivery_time_group").show();
                el.parents('tr').find(".table_driver").show();  
                el.parents('tr').find(".table_delivery_remarks_group").show();                            
                el.parents('tr').find(".table_remove_driver_btn").show();
                el.parents('tr').find(".table_add_driver_btn").hide();

                // cleaner type
                var cleaner_type = el.parents('form').find('input[name="cleaner_type"]:checked').val();

                // form
                var hidden_schedule_flag = el.parents('form').find('#hidden_schedule_flag').val();

                if(cleaner_type == "team")
                {
                    // css
                    el.parents('tr').find(".table_delivery_date_group").css({"margin-top": "133px"});
                    el.parents('tr').find(".table_delivery_time_group").css({"margin-top": "133px"});

                    if(hidden_schedule_flag == "edit")
                    {
                        el.parents('tr').find(".table_delivery_remarks_group").css({"margin-top": "60px"});
                    }   
                    else
                    {
                        el.parents('tr').find(".table_delivery_remarks_group").css({"margin-top": "100px"});
                    }          
                }
                else if(cleaner_type == "individual")
                {
                    // css
                    el.parents('tr').find(".table_delivery_date_group").css({"margin-top": "70px"});
                    el.parents('tr').find(".table_delivery_time_group").css({"margin-top": "70px"});

                    if(hidden_schedule_flag == "edit")
                    {
                        el.parents('tr').find(".table_delivery_remarks_group").css({"margin-top": "0px"});
                    } 
                    else
                    {
                        el.parents('tr').find(".table_delivery_remarks_group").css({"margin-top": "35px"});
                    } 
                }

            });

            $('body').on('click', '.table_remove_driver_btn', function () {

                var el = $(this);

                el.parents('tr').find(".table_delivery_date_group").hide();
                el.parents('tr').find(".table_delivery_date").val("");
         
                el.parents('tr').find(".table_delivery_time_group").hide();
                el.parents('tr').find(".table_delivery_time").val("08:00");

                el.parents('tr').find(".table_driver").hide();   
                el.parents('tr').find(".table_driver_emp_id").val("");                 

                el.parents('tr').find(".table_delivery_remarks_group").hide(); 
                el.parents('tr').find(".table_delivery_remarks").val(""); 
                          
                el.parents('tr').find(".table_remove_driver_btn").hide();
                el.parents('tr').find(".table_add_driver_btn").show();

            });

            $('body').on('change', '.table_delivery_time', function(){

                check_driver_exists($(this));

            });

            $('body').on('change', '.table_delivery_date', function(){

                check_driver_exists($(this));

            });

            // driver end
            
        });

    </script>
@endsection
