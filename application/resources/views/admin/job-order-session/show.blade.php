@extends('theme.default')

@section('custom_css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
@endsection

@section('content')
    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">
                            View Job Order Session Details
                        </h2>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page body -->
        <div class="page-body">
            <div class="container-xl">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">

                                    {{-- invoice details --}}
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="">Invoice No.</label>
                                            <input type="text" id="session_details_invoice_no" class="form-control" value="{{$sales_order->invoice_no ?? ''}}" readonly>                                           
                                        </div>                                      
                                    </div>

                                    {{-- customer details --}}
                                    <div class="col-lg-12">
                                        <h3>Customer Details</h3>

                                        <div class="mb-3">
                                            <label for="">Name</label>
                                            <input type="text" name="customer_name" id="session_details_customer_name" class="form-control" value="{{ $customer->customer_type == "residential_customer_type" ? $customer->customer_name : $customer->individual_company_name}}" readonly>                                           
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Email</label>
                                            <input type="email" name="customer_email" id="session_details_customer_email" class="form-control" value="{{$customer->email ?? ''}}" readonly>                                           
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Phone</label>
                                            <input type="text" name="customer_phone" id="session_details_customer_phone" class="form-control" value="{{$customer->mobile_number ?? ''}}" readonly>                                           
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Service Address</label>
                                            <textarea name="customer_service_address" id="session_details_customer_service_address" class="form-control" cols="30"
                                                rows="4" readonly>{{ $customer_service_address->address ?? '' }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Postal Code</label>
                                            <input type="text" name="customer_postal_code" id="session_details_customer_postal_code" class="form-control" value="{{$customer_service_address->postal_code ?? ''}}" readonly>                                           
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Unit No</label>
                                            <input type="text" name="customer_unit_no" id="session_details_customer_unit_no" class="form-control" value="{{$customer_service_address->unit_number ?? ''}}" readonly>                                           
                                        </div>
                                    </div>

                                    {{-- service details--}}
                                    <div class="col-lg-12">

                                        <h3>Service Details</h3>

                                        <div class="table-responsive">
                                            <table class="table table-bordered mb-3">
                                                <thead></thead>
                                                    <tr>
                                                        <th>Service Name</th>
                                                        <th>Service Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($quotation_service_details as $service_detail)
                                                        <tr>
                                                            <td>{{ $service_detail->name ?? '' }}</td>
                                                            <td>{{ $service_detail->quantity ?? '' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    {{-- schedule details --}}
                                    <div class="col-lg-12">
                                        <h3>Schedule Details</h3>

                                        <div class="mb-3">
                                            <label for="">Schedule Date</label>
                                            <input type="date" name="schedule_date" id="session_details_schedule_date" class="form-control" value="{{$job_details->schedule_date ?? $schedule_details->schedule_date}}" readonly>                                           
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Schedule Time</label>
                                            <input type="text" name="schedule_time" id="session_details_schedule_time" class="form-control" value="{{ date('h:i A', strtotime(($schedule_details->startTime))) . " - " . date('h:i A', strtotime(($schedule_details->endTime))) }}" readonly>                                           
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Helper Type</label>
                                            <input type="text" class="form-control" value="{{ucfirst($schedule_details->cleaner_type ?? '')}}" readonly>                                           
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Helper Name</label>
                                            <textarea class="form-control" cols="30"
                                                rows="4" readonly>{{ $schedule_details->employee_name ?? '' }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Supervisor Name</label>
                                            <input class="form-control" type="text" readonly value="{{ $schedule_details->supervisor_name ?? '' }}">    
                                        </div>
                                    </div>

                                    {{-- job details --}}
                                    <div class="col-lg-12">

                                        <h3>Job Details</h3>                                     

                                        <div class="mb-3">
                                            <label for="">Start Task Time</label>
                                            <input type="time" name="start_task_time" id="session_details_start_task_time" class="form-control" value="{{$job_details->start_task_time ?? ''}}" readonly>                                           
                                        </div>

                                        <div class="mb-3">
                                            <label for="">End Task Time</label>
                                            <input type="time" name="end_task_time" id="session_details_end_task_time" class="form-control" value="{{$job_details->end_task_time ?? ''}}" readonly>                                           
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Before Cleaning Media</label>
                                            <div id="session_details_modal_before_media">
                                                @if ($job_details && $job_details->before_cleaning_photos)
                                                    @foreach ($job_details->before_cleaning_photos as $item)
                                                        <a data-fancybox="gallery" href="{{ $item->before_photos_url }}">
                                                            <img src="{{ $item->before_photos_url }}" alt=""
                                                                width="100px;" style="margin-right: 10px;">
                                                        </a>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Before Cleaning Remarks</label>
                                            <textarea name="before_remarks" id="session_details_modal_before_remarks" class="form-control" cols="30"
                                                rows="4" readonly>{{ $job_details->before_remarks ?? '' }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="">After Cleaning Media</label>
                                            <div id="session_details_modal_after_media">
                                                @if ($job_details && $job_details->after_cleaning_photos)
                                                    @foreach ($job_details->after_cleaning_photos as $item)
                                                        <a data-fancybox="gallery" href="{{ $item->after_photos_url }}">
                                                            <img src="{{ $item->after_photos_url }}" alt=""
                                                                width="100px;" style="margin-right: 10px;">
                                                        </a>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="">After Cleaning Remarks</label>
                                            <textarea name="after_remarks" id="session_details_modal_after_remarks" class="form-control" cols="30"
                                                rows="4" readonly>{{ $job_details->after_remarks ?? '' }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Damage</label>
                                            <input type="text" name="damage" id="session_details_modal_damage"
                                                class="form-control" readonly value="{{ $job_details->damage ?? '' }}">
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Damage Photos</label>
                                            <div id="session_details_modal_damage_photos">
                                                @if ($job_details && $job_details->damage_photos)
                                                    @foreach ($job_details->damage_photos as $item)
                                                        <a data-fancybox="gallery" href="{{ $item->damage_photos_url }}">
                                                            <img src="{{ $item->damage_photos_url }}" alt=""
                                                                width="100px;" style="margin-right: 10px;">
                                                        </a>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Remarks</label>
                                            <textarea name="remarks" id="session_details_modal_remarks" class="form-control" cols="30" rows="4" readonly>{{ $job_details->remarks ?? '' }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Rating</label>

                                            <span style="color: #FFC700;" id="session_details_modal_rating">
                                                @if ($job_details && $job_details->rating)
                                                    @for ($i = 1; $i <= $job_details->rating; $i++)
                                                        <i class="fa-solid fa-star"></i>
                                                    @endfor
                                                @endif
                                            </span>
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Comment</label>
                                            <textarea name="comment" id="session_details_modal_comment" class="form-control" cols="30" rows="4" readonly>{{ $job_details->comment ?? '' }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="">Signature</label>
                                            <div id="session_details_modal_signature">
                                                @if ($job_details && $job_details->signature)
                                                    <img src="{{ $job_details->signature_url ?? '' }}" alt=""
                                                        width="100px;" style="margin-right: 10px;">
                                                @endif
                                            </div>
                                        </div>

                                    </div>

                                    @if ($delivery_details || !empty($schedule_details->delivery_date))
                                        {{-- delivery details --}}
                                        <div class="col-lg-12">

                                            <h3>Delivery/Collect Details</h3>

                                            <div class="mb-3">
                                                <label for="">Driver Name</label>
                                                <input class="form-control" type="text" readonly value="{{ $schedule_details->driver_name ?? '' }}">    
                                            </div>
                                          
                                            <div class="mb-3">
                                                <label for="">Delivery/Collect Date</label>
                                                <input type="date" id="session_details_modal_delivery_date" class="form-control" value="{{$delivery_details->delivery_date ?? $schedule_details->delivery_date}}" readonly>                                           
                                            </div>

                                            <div class="mb-3">
                                                <label for="">Delivery Time</label>
                                                <input type="text" id="session_details_modal_delivery_time" class="form-control" value="{{ $schedule_details->delivery_time ? (date('h:i A', strtotime(($schedule_details->delivery_time)))) : '' }}" readonly>                                           
                                            </div>

                                            <div class="mb-3">
                                                <label for="">Remarks</label>
                                                <textarea name="remarks" id="session_details_modal_delivery_remarks" class="form-control" cols="30" rows="4"
                                                    readonly>{{ $delivery_details->remarks ?? '' }}</textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label for="">Delivery/Collect Photos</label>
                                                <div id="session_details_modal_delivery_photos">
                                                    @if ($delivery_details && $delivery_details->delivery_photos)
                                                        @foreach ($delivery_details->delivery_photos as $item)
                                                            <a data-fancybox="gallery"
                                                                href="{{ $item->delivery_photos_url }}">
                                                                <img src="{{ $item->delivery_photos_url }}" alt=""
                                                                    width="100px;" style="margin-right: 10px;">
                                                            </a>
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>

                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
@endsection
