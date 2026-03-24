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
                            Edit Job Order Session Details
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

                                    <form action="{{route('job-order.update')}}" method="POST" id="job_details_form" enctype="multipart/form-data">

                                        @csrf

                                        <input type="hidden" name="schedule_details_id" value="{{$schedule_details->id ?? null}}">

                                        {{-- job details --}}
                                        <div class="col-lg-12">
                                    
                                            <h3>Job Details</h3>                                     

                                            <div class="mb-3">
                                                <label for="">Start Task Time</label>
                                                <input type="time" name="start_task_time" id="session_details_start_task_time" class="form-control" value="{{$job_details->start_task_time ?? ''}}">                                           
                                            </div>

                                            <div class="mb-3">
                                                <label for="">End Task Time</label>
                                                <input type="time" name="end_task_time" id="session_details_end_task_time" class="form-control" value="{{$job_details->end_task_time ?? ''}}">                                           
                                            </div>

                                            {{-- <div class="mb-3">
                                                <label for="">Before Cleaning Media</label>
                                                <input type="file" name="before_photos[]" class="form-control mb-3" multiple>
                                                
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
                                            </div> --}}

                                            <div class="mb-3">
                                                <label>Before Cleaning Media</label>
                                                <input type="file" name="before_photos[]" class="form-control mb-3" multiple>

                                                <div id="session_details_modal_before_media" style="display:flex; flex-wrap:wrap;">
                                                    @if ($job_details && $job_details->before_cleaning_photos)
                                                        @foreach ($job_details->before_cleaning_photos as $item)
                                                            <div style="position: relative; margin-right:10px; margin-bottom:10px;">
                                                                
                                                                <!-- Image -->
                                                                <a data-fancybox="gallery" href="{{ $item->before_photos_url }}">
                                                                    <img src="{{ $item->before_photos_url }}" width="100px">
                                                                </a>

                                                                <!-- Delete Icon -->
                                                                <button 
                                                                    type="button" 
                                                                    class="btn btn-danger btn-sm delete-photo"
                                                                    data-id="{{ $item->id }}" data-image_type="before"
                                                                    style="position:absolute; top:0; right:0; padding:2px 6px;">
                                                                    ✕
                                                                </button>

                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="">Before Cleaning Remarks</label>
                                                <textarea name="before_remarks" id="session_details_modal_before_remarks" class="form-control" cols="30"
                                                    rows="4">{{ $job_details->before_remarks ?? '' }}</textarea>
                                            </div>

                                            {{-- <div class="mb-3">
                                                <label for="">After Cleaning Media</label>
                                                <input type="file" name="after_photos[]" class="form-control mb-3" multiple>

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
                                            </div> --}}

                                            <div class="mb-3">
                                                <label>After Cleaning Media</label>
                                                <input type="file" name="after_photos[]" class="form-control mb-3" multiple>

                                                <div id="session_details_modal_after_media" style="display:flex; flex-wrap:wrap;">
                                                    @if ($job_details && $job_details->after_cleaning_photos)
                                                        @foreach ($job_details->after_cleaning_photos as $item)
                                                            <div style="position: relative; margin-right:10px; margin-bottom:10px;">
                                                                
                                                                <!-- Image -->
                                                                <a data-fancybox="gallery" href="{{ $item->after_photos_url }}">
                                                                    <img src="{{ $item->after_photos_url }}" width="100px">
                                                                </a>

                                                                <!-- Delete Icon -->
                                                                <button 
                                                                    type="button" 
                                                                    class="btn btn-danger btn-sm delete-photo"
                                                                    data-id="{{ $item->id }}" data-image_type="after"
                                                                    style="position:absolute; top:0; right:0; padding:2px 6px;">
                                                                    ✕
                                                                </button>

                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="">After Cleaning Remarks</label>
                                                <textarea name="after_remarks" id="session_details_modal_after_remarks" class="form-control" cols="30"
                                                    rows="4">{{ $job_details->after_remarks ?? '' }}</textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label for="">Damage</label>
                                                <select name="damage" id="session_details_modal_damage" class="form-control">
                                                    <option value="yes" {{ ($job_details->damage ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                                                    <option value="no" {{ ($job_details->damage ?? '') == 'no' ? 'selected' : '' }}>No</option>
                                                </select>
                                            </div>

                                            {{-- <div class="mb-3">
                                                <label for="">Damage Photos</label>
                                                <input type="file" name="damage_photos[]" class="form-control mb-3" multiple>
                                                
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
                                            </div> --}}

                                            <div class="mb-3">
                                                <label>Damage Photos</label>
                                                <input type="file" name="damage_photos[]" class="form-control mb-3" multiple>

                                                <div id="session_details_modal_damage_photos" style="display:flex; flex-wrap:wrap;">
                                                    @if ($job_details && $job_details->damage_photos)
                                                        @foreach ($job_details->damage_photos as $item)
                                                            <div style="position: relative; margin-right:10px; margin-bottom:10px;">
                                                                
                                                                <!-- Image -->
                                                                <a data-fancybox="gallery" href="{{ $item->damage_photos_url }}">
                                                                    <img src="{{ $item->damage_photos_url }}" width="100px">
                                                                </a>

                                                                <!-- Delete Icon -->
                                                                <button 
                                                                    type="button" 
                                                                    class="btn btn-danger btn-sm delete-photo"
                                                                    data-id="{{ $item->id }}" data-image_type="damage"
                                                                    style="position:absolute; top:0; right:0; padding:2px 6px;">
                                                                    ✕
                                                                </button>

                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="">Remarks</label>
                                                <textarea name="remarks" id="session_details_modal_remarks" class="form-control" cols="30" rows="4">{{ $job_details->remarks ?? '' }}</textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label>Rating</label>

                                                <div id="star-rating" style="color: #FFC700; cursor: pointer;">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i class="fa-star fa-lg {{ $job_details && $job_details->rating >= $i ? 'fa-solid' : 'fa-regular' }}"
                                                        data-value="{{ $i }}"></i>
                                                    @endfor
                                                </div>

                                                <input type="hidden" name="rating" id="rating-value"
                                                    value="{{ $job_details->rating ?? 0 }}">
                                            </div>

                                            {{-- <div class="mb-3">
                                                <label for="">Rating</label>

                                                <span style="color: #FFC700;" id="session_details_modal_rating">
                                                    @if ($job_details && $job_details->rating)
                                                        @for ($i = 1; $i <= $job_details->rating; $i++)
                                                            <i class="fa-solid fa-star"></i>
                                                        @endfor
                                                    @endif
                                                </span>
                                            </div> --}}

                                            <div class="mb-3">
                                                <label for="">Comment</label>
                                                <textarea name="comment" id="session_details_modal_comment" class="form-control" cols="30" rows="4">{{ $job_details->comment ?? '' }}</textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label for="">Signature</label>
                                                <input type="file" name="customer_signature" class="form-control mb-3">

                                                <div id="session_details_modal_signature">
                                                    @if ($job_details && $job_details->signature)
                                                        <img src="{{ $job_details->signature_url ?? '' }}" alt=""
                                                            width="100px;" style="margin-right: 10px;">
                                                    @endif
                                                </div>
                                            </div>                                       

                                            <div class="mb-3">
                                                <label>Job Status</label>
                                                <select name="job_status" class="form-control">
                                                    <option value="">Select</option>
                                                    {{-- <option value="0" {{ ($schedule_details->job_status ?? '') == 0 ? 'selected' : '' }}>Pending</option> --}}
                                                    <option value="1" {{ ($schedule_details->job_status ?? '') == 1 ? 'selected' : '' }}>Work in progress</option>
                                                    <option value="2" {{ ($schedule_details->job_status ?? '') == 2 ? 'selected' : '' }}>Completed</option>                                                    
                                                    {{-- <option value="3" {{ ($schedule_details->job_status ?? '') == 3 ? 'selected' : '' }}>Cancelled</option>                                                                       --}}
                                                </select>
                                            </div>

                                        </div>
                                  
                                        @if ($delivery_details || !empty($schedule_details->delivery_date))
                                            {{-- delivery details --}}
                                            <div class="col-lg-12">

                                                <h3>Delivery/Collect Details</h3>

                                                {{-- <div class="mb-3">
                                                    <label for="">Delivery Type</label>
                                                    <select name="delivery_type" class="form-control">
                                                        <option value="1" {{ ($delivery_details->delivery_type ?? '') == 1 ? 'selected' : 'disabled' }}>Delivery</option>
                                                        <option value="2" {{ ($delivery_details->delivery_type ?? '') == 2 ? 'selected' : 'disabled' }}>Collection</option>
                                                    </select>    
                                                </div> --}}

                                                <div class="mb-3">
                                                    <label for="">Delivery Type</label>

                                                    @php
                                                        $selectedType = $delivery_details->delivery_type ?? null;
                                                        $isLocked = !is_null($selectedType);
                                                    @endphp

                                                    <select name="delivery_type" class="form-control" {{ $isLocked ? 'disabled' : '' }}>
                                                        <option value="">Select Type</option>
                                                        <option value="1" {{ $selectedType == 1 ? 'selected' : '' }}>Delivery</option>
                                                        <option value="2" {{ $selectedType == 2 ? 'selected' : '' }}>Collection</option>
                                                    </select>

                                                    {{-- Important: send value even if disabled --}}
                                                    @if($isLocked)
                                                        <input type="hidden" name="delivery_type" value="{{ $selectedType }}">
                                                    @endif
                                                </div>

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
                                                    <input type="time" id="session_details_modal_delivery_time" class="form-control" value="{{ $schedule_details->delivery_time ?? '' }}" readonly>                                           
                                                </div>

                                                <div class="mb-3">
                                                    <label for="">Remarks</label>
                                                    <textarea name="delivery_remarks" id="session_details_modal_delivery_remarks" class="form-control" cols="30" rows="4">{{ $delivery_details->remarks ?? '' }}</textarea>
                                                </div>

                                                {{-- <div class="mb-3">
                                                    <label for="">Delivery/Collect Photos</label>
                                                    <input type="file" name="delivery_photos[]" class="form-control mb-3" multiple>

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
                                                </div> --}}

                                                <div class="mb-3">
                                                    <label for="">Delivery/Collect Photos</label>
                                                    <input type="file" name="delivery_photos[]" class="form-control mb-3" multiple>

                                                    <div id="session_details_modal_delivery_photos" style="display:flex; flex-wrap:wrap;">
                                                        @if ($delivery_details && $delivery_details->delivery_photos)
                                                            @foreach ($delivery_details->delivery_photos as $item)
                                                                <div style="position: relative; margin-right:10px; margin-bottom:10px;">
                                                                    
                                                                    <!-- Image -->
                                                                    <a data-fancybox="gallery" href="{{ $item->delivery_photos_url }}">
                                                                        <img src="{{ $item->delivery_photos_url }}" width="100px">
                                                                    </a>

                                                                    <!-- Delete Icon -->
                                                                    <button 
                                                                        type="button" 
                                                                        class="btn btn-danger btn-sm delete-photo"
                                                                        data-id="{{ $item->id }}" data-image_type="delivery"
                                                                        style="position:absolute; top:0; right:0; padding:2px 6px;">
                                                                        ✕
                                                                    </button>

                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Delivery Status</label>
                                                    <select name="delivery_status" class="form-control">
                                                        <option value="">Select</option>
                                                        {{-- <option value="1" {{ ($schedule_details->delivery_status ?? '') == 1 ? 'selected' : '' }}>Pending</option> --}}
                                                        <option value="2" {{ ($schedule_details->delivery_status ?? '') == 2 ? 'selected' : '' }}>Delivery Completed</option>                                                    
                                                        <option value="3" {{ ($schedule_details->delivery_status ?? '') == 3 ? 'selected' : '' }}>Collection Completed</option>                                                                      
                                                    </select>
                                                </div>

                                            </div>
                                        @endif

                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <button type="submit" class="btn btn-primary" id="job_order_submit_btn">Update</button>
                                            </div>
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
@endsection

@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const stars = document.querySelectorAll('#star-rating i');
        const ratingInput = document.getElementById('rating-value');

        stars.forEach(star => {
            star.addEventListener('click', function () {
                let rating = this.getAttribute('data-value');
                ratingInput.value = rating;

                stars.forEach(s => {
                    s.classList.remove('fa-solid');
                    s.classList.add('fa-regular');
                });

                for (let i = 0; i < rating; i++) {
                    stars[i].classList.remove('fa-regular');
                    stars[i].classList.add('fa-solid');
                }
            });
        });

        stars.forEach((star, index) => {
            star.addEventListener('mouseover', () => {
                stars.forEach((s, i) => {
                    s.classList.toggle('fa-solid', i <= index);
                    s.classList.toggle('fa-regular', i > index);
                });
            });

            star.addEventListener('mouseout', () => {
                let rating = ratingInput.value;
                stars.forEach((s, i) => {
                    s.classList.toggle('fa-solid', i < rating);
                    s.classList.toggle('fa-regular', i >= rating);
                });
            });
        });


        $(document).ready(function () {
                     
            /* ================= FORM SUBMIT ================= */
            $('body').on('submit', '#job_details_form', function(e) {

                e.preventDefault();

                let form = $(this);
                let submitBtn = form.find("button[type='submit']");
                let originalText = submitBtn.text(); // store original text

                let data = new FormData(this);

                $.ajax({
                    url: $(this).attr('action'),
                    type: "POST",
                    data: data,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        submitBtn.prop('disabled', true).text('Saving...');
                    },
                    success: function(response) {

                        if(response.status == "error")
                        {
                            $.each(response.error, function (key, value) { 
                                iziToast.error({
                                    message: value,
                                    position: 'topRight'
                                });
                            });                     
                        }
                        else if (response.status == "success")
                        {
                            iziToast.success({
                                message: response.message,
                                position: 'topRight'
                            });

                            location.reload();
                        }
                        else
                        {
                            iziToast.error({
                                message: response.message,
                                position: 'topRight'
                            });
                        }
                    },
                    error: function(response) {
                        console.log(response);
                        iziToast.error({
                            message: "Something went wrong!",
                            position: 'topRight'
                        });
                        submitBtn.prop('disabled', false).text(originalText);
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).text(originalText);
                    }
                });
            });

            // image delete
            $('body').on('click', '.delete-photo', function(){

                var image_id = $(this).data('id');
                var image_type = $(this).data('image_type');
                let element = $(this).closest('div');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to delete this image!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {

                    if (result.isConfirmed) {

                        $.ajax({
                            type: "POST",
                            url: "{{route('job-order.image-delete')}}",
                            data: {
                                _token: "{{ csrf_token() }}",
                                image_id: image_id,
                                image_type: image_type
                            },
                            success: function(response) {

                                if (response.status == 'success') 
                                {
                                    iziToast.success({
                                        message: response.message,
                                        position: 'topRight',
                                    });

                                    element.remove(); // remove image from UI
                                } 
                                else 
                                {
                                    iziToast.error({
                                        message: response.message,
                                        position: 'topRight',
                                    });
                                }
                            },
                            error: function(response) {
                                console.log(response);

                                iziToast.error({
                                    message: "Something went wrong!",
                                    position: 'topRight',
                                });
                            }
                        });

                    }
                });

            });

        });
    </script>
@endsection
