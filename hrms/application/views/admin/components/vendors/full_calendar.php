<?php
$session = $this->session->userdata('username');
$user_info = $this->Xin_model->read_user_info($session['user_id']);
$role_user = $this->Xin_model->read_user_role_info($user_info[0]->user_role_id);
if (!is_null($role_user)) {
    $role_resources_ids = explode(',', $role_user[0]->role_resources);
} else {
    $role_resources_ids = explode(',', 0);
}
?>
<?php $system = $this->Xin_model->read_setting_info(1); ?>
<style type="text/css">
    .popover-title {
        font-size: .9rem !important;
        border-color: rgba(0, 0, 0, .05) !important;
        background-color: #fff !important;
        font-weight: bold !important;
    }

    .popover-title {
        padding: .5rem .75rem !important;
        margin-bottom: 0 !important;
        color: inherit !important;
        border-bottom: 1px solid #ebebeb !important;
        border-top-left-radius: calc(.3rem - 1px) !important;
        border-top-right-radius: calc(.3rem - 1px) !important;
    }

    .popover {
        border-color: rgba(0, 0, 0, .1) !important;
    }

    .popover {
        color: rgba(70, 90, 110, .85) !important;
    }

    .popover .arrow {
        position: absolute !important;
        display: block !important;
    }

    .popover-content {
        font-size: .8rem !important;
        color: rgba(70, 90, 110, .85) !important;
    }

    .popover-content {
        padding: .5rem .75rem !important;
    }
</style>
<script>
    var selectedStart, selectedEnd;
    $(function() {

        /* initialize the external events
         -----------------------------------------------------------------*/
        function init_events(ele) {


            ele.each(function() {

                // create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
                // it doesn't need to have a start or end
                var eventObject = {
                    title: $.trim($(this).text()) // use the element's text as the event title
                }

                // store the Event Object in the DOM element so we can get to it later
                $(this).data('eventObject', eventObject)

                // make the event draggable using jQuery UI
                $(this).draggable({
                    zIndex: 1070,
                    revert: true, // will cause the event to go back to its
                    revertDuration: 0 //  original position after the drag
                })

            })
        }
        console.log($('#list_group span.hrsale-drag-option'));
        init_events($('#list_group span.hrsale-drag-option'))

        /* initialize the calendar
         -----------------------------------------------------------------*/
        //Date for the calendar events (dummy data)
        var date = new Date()
        var d = date.getDate(),
            m = date.getMonth(),
            y = date.getFullYear()
        $('#calendar_hr').fullCalendar({

            header: {
                left: 'today',
                center: 'prev, title, next',
                right: 'month,agendaWeek,agendaDay,listWeek'
            },
            views: {
                listDay: {
                    buttonText: 'list day'
                },
                listWeek: {
                    buttonText: 'list week'
                }
            },
            themeSystem: 'bootstrap4',
            bootstrapFontAwesome: {
                close: ' ion ion-md-close',
                prev: ' ion ion-ios-arrow-back scaleX--1-rtl',
                next: ' ion ion-ios-arrow-forward scaleX--1-rtl',
                prevYear: ' ion ion-ios-arrow-dropleft-circle scaleX--1-rtl',
                nextYear: ' ion ion-ios-arrow-dropright-circle scaleX--1-rtl'
            },

            /***** << KEEP your existing eventRender but sanitize colors >> *****/
            eventRender: function(event, element) {
                // --- sanitize color if server-side output includes "!important"
                if (event.color) {
                    var cleanColor = ('' + event.color).replace(/\s*!important/g, '').trim();
                    if (cleanColor) {
                        element.css({
                            'background-color': cleanColor,
                            'border-color': cleanColor,
                            'color': '#fff' // optional: ensure text visible, adjust if needed
                        });
                    }
                }

                // keep your existing tooltip + click behavior
                element.attr('title', event.title).tooltip();
                element.attr('href', 'javascript:void(0);');
                element.click(function() {
                    // <-- your long click-handler from original code (kept as-is) -->
                    if (event.unq == 1) {
                        $.ajax({
                            url: site_url + "timesheet/read_holiday_record/",
                            type: "GET",
                            data: 'jd=1&is_ajax=1&mode=modal&data=view_holiday&holiday_id=' + event.holiday_id,
                            success: function(response) {
                                if (response) {
                                    $('.payroll_template_modal').modal('show')
                                    $("#ajax_modal_payroll").html(response);
                                }
                            }
                        });
                    } else if (event.unq == 2) {
                        $.ajax({
                            url: site_url + "timesheet/read_leave_record/",
                            type: "GET",
                            data: 'jd=1&is_ajax=1&mode=modal&data=view_leave&leave_id=' + event.leave_id,
                            success: function(response) {
                                if (response) {
                                    $('.payroll_template_modal').modal('show')
                                    $("#ajax_modal_payroll").html(response);
                                }
                            }
                        });
                    } else if (event.unq == 4) {
                        $.ajax({
                            url: site_url + "travel/read/",
                            type: "GET",
                            data: 'jd=1&is_ajax=1&mode=view_modal&data=view_travel&travel_id=' + event.travel_id,
                            success: function(response) {
                                if (response) {
                                    $('.payroll_template_modal').modal('show')
                                    $("#ajax_modal_payroll").html(response);
                                }
                            }
                        });
                    } else if (event.unq == 5) {
                        $.ajax({
                            url: site_url + "training/read/",
                            type: "GET",
                            data: 'jd=1&is_ajax=1&mode=view_modal&data=view_training&training_id=' + event.training_id,
                            success: function(response) {
                                if (response) {
                                    $('.payroll_template_modal').modal('show')
                                    $("#ajax_modal_payroll").html(response);
                                }
                            }
                        });
                    } else if (event.unq == 6) {
                        $.ajax({
                            url: site_url + "project/read/",
                            type: "GET",
                            data: 'jd=1&is_ajax=1&mode=view_modal&data=view_project&project_id=' + event.project_id,
                            success: function(response) {
                                if (response) {
                                    $('.payroll_template_modal').modal('show')
                                    $("#ajax_modal_payroll").html(response);
                                }
                            }
                        });
                    } else if (event.unq == 7) {
                        $.ajax({
                            url: site_url + "timesheet/read_task_record/",
                            type: "GET",
                            data: 'jd=1&is_ajax=1&mode=view_modal&data=view_task&task_id=' + event.task_id,
                            success: function(response) {
                                if (response) {
                                    $('.payroll_template_modal').modal('show')
                                    $("#ajax_modal_payroll").html(response);
                                }
                            }
                        });
                    } else if (event.unq == 8) {
                        $.ajax({
                            url: site_url + "events/read_event_record/",
                            type: "GET",
                            data: 'jd=1&is_ajax=1&mode=modal&data=view_event&event_id=' + event.event_id,
                            success: function(response) {
                                if (response) {
                                    $('.payroll_template_modal').modal('show')
                                    $("#ajax_modal_payroll").html(response);
                                }
                            }
                        });
                    } else if (event.unq == 9) {
                        $.ajax({
                            url: site_url + "meetings/read_meeting_record/",
                            type: "GET",
                            data: 'jd=1&is_ajax=1&mode=modal&data=view_meeting&meeting_id=' + event.meeting_id,
                            success: function(response) {
                                if (response) {
                                    $('.payroll_template_modal').modal('show');
                                    $("#ajax_modal_payroll").html(response);
                                }
                            }
                        });
                    } else if (event.unq == 10) {
                        $.ajax({
                            url: site_url + 'goal_tracking/read_goal/',
                            type: "GET",
                            data: 'jd=1&is_ajax=1&mode=modal&data=view_tracking&tracking_id=' + event.tracking_id,
                            success: function(response) {
                                if (response) {
                                    $('.payroll_template_modal').modal('show');
                                    $("#ajax_modal_payroll").html(response);
                                }
                            }
                        });
                    }
                });
            },

            theme: true,
            defaultDate: '<?php echo date('Y-m-d'); ?>',
            // defaultDate: js_date_format,
            eventLimit: false,
            navLinks: true,
            displayEventTime: false,

            googleCalendarApiKey: 'AIzaSyCeF-cb9hsg3WtRIg55G3FqtsTflT9tYVs',

            // keep your existing event sources (UNCHANGED)
            events: 'en.singapore#holiday@group.v.calendar.google.com',
            eventSources: [{
                    googleCalendarId: 'en.singapore#holiday@group.v.calendar.google.com',
                },
                {
                    events: [
                        <?php if (in_array('8', $role_resources_ids)) { ?>
                            <?php foreach ($all_holidays->result() as $holiday): ?> {
                                    holiday_id: '<?php echo $holiday->holiday_id ?>',
                                    title: "<?php echo $holiday->event_name; ?>",
                                    start: '<?php echo date("Y-m-d", strtotime($holiday->start_date)) ?>',
                                    end: '<?php echo date("Y-m-d", strtotime($holiday->end_date)) ?>',
                                    color: '<?= ($holiday->by_calendar == 1) ? "#007bff" : "#00a65a" ?>', // <-- IMPORTANT: remove "!important" on server side
                                    unq: '1',
                                },
                            <?php endforeach; ?>
                        <?php } ?>
                        // ... rest of your server-generated events ...
                        {
                            googleCalendarId: 'en.singapore#holiday@group.v.calendar.google.com'
                        }
                    ],
                }

            ],

            /***** keep droppable as you had it *****/
            editable: false,
            droppable: true, // allows external items to be dropped
            selectable: true, // <-- ADDED: allow drag-select to create events (google-calendar style)
            selectHelper: true, // <-- ADDED: visual helper while selecting

            /***** select handler: create new event by dragging date range *****/


            select: function(start, end) {
                selectedStart = start.format("YYYY-MM-DD");

                // End ek din aage hota hai → isliye minus 1 din
                selectedEnd = end.clone().subtract(1, 'days').format("YYYY-MM-DD");

                $('#eventModal').modal('show');
            },




            drop: function(date, allDay) {
                var event_date = date.format();
                $('#exact_date').val(event_date);
                var this_record = $(this).data('record');
                if (this_record == 9) {
                    selectedStart = date;
                    selectedEnd = date;
                    $('#eventModal').modal('show');
                    return false;
                } else {

                    $('.view-modal-data').modal('show');
                }
                var ex_date = $('#exact_date').val();
                $.ajax({
                    url: site_url + "calendar/add_cal_record/",
                    type: "GET",
                    data: 'jd=1&is_ajax=1&mode=modal&data=event&event_date=' + ex_date +
                        "&record=" + this_record,
                    success: function(response) {
                        if (response) {
                            $("#ajax_modal_view").html(response);
                        }
                    }
                })
            },

        });



    })
</script>
<style type="text/css">
    .trumbowyg-box.trumbowyg-editor-visible {
        min-height: 90px !important;
    }

    .fc-day-grid-event {
        padding: 0px 5px !important;
    }

    .fc-events-container .fc-event {
        padding: 2px !important;
    }

    .trumbowyg-editor {
        min-height: 90px !important;
    }

    .fc-day:hover,
    .fc-day-number:hover,
    .fc-content:hover {
        cursor: pointer;
    }

    .fc-close {
        font-size: .9em !important;
        margin-top: 2px !important;
    }

    .fc-close {
        float: right !important;
    }

    .fc-close {
        color: #666 !important;
    }

    .fc-event.fc-draggable,
    .fc-event[href],
    .fc-popover .fc-header .fc-close {
        cursor: pointer;
    }

    .fc-widget-header {
        background: #E4EBF1 !important;
    }

    .fc-widget-content {
        background: #FFFFFF;
    }

    .hide-calendar .ui-datepicker-calendar {
        display: none !important;
    }

    .hide-calendar .ui-priority-secondary {
        display: none !important;
    }

    .fc-event {
        line-height: 2.0 !important;
    }

    .hrsale-drag-option {
        cursor: move !important;
    }
</style>
<script>
    $(document).on("click", "#calendar_event_id", function(e) {
        e.preventDefault();


        let title = $("#event_name").val();
        let festive_reason_type = $("#festive_reason_type").val();

        if (!title) {
            alert("Please enter event name");
            return;
        }

        $.ajax({
            url: site_url + "calendar/add_calendar_events/",
            type: "POST",
            data: {
                event_name: title,
                company_id: 1,
                description: "",
                start_date: selectedStart,
                end_date: selectedEnd,
                is_publish: 1,
                festival_season: festive_reason_type,
                add_type: "holiday"
            },
            success: function(response) {
                
                     toastr.success("Event added successfully");
                // calendar pe dikhane ke liye
                $('#calendar_hr').fullCalendar('renderEvent', {
                    title: title,
                    start: selectedStart,
                    end: selectedEnd,
                    color: "#007bff"
                }, true);
                $("#event_name").val("");
                $('#eventModal').modal('hide');
            },
            error: function(err) {
                console.error("Save event error", err);
            }
        });
    });
</script>
<?php


$constant = $this->Xin_model->get_festive_season_type();
?>
<div id="eventModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Add Event</h5>
            </div>
            <div class="modal-body">
                <form action="#">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="Type">Festive Season Type</label>
                            <select id="festive_reason_type" class="form-control" name="festive_reason_type">
                                <?php

                                foreach ($constant->result() as $festive): ?>
                                    <option value="<?= $festive->id ?>"><?= $festive->name ?></option>
                                <?php endforeach; ?>


                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="Event name">Event Name</label>
                            <input type="text" class="form-control" name="event_name" id="event_name" placeholder="Event Name...">
                        </div>
                    </div>

                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-dismiss="modal"><?php echo $this->lang->line('xin_close'); ?></button>
                <button class="btn btn-primary" id="calendar_event_id" type="button">Save</button>
            </div>
        </div>
    </div>
</div>