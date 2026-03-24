@extends('theme.default')

@section('custom_css')
    <style>
        .invoice-box .title {
            font-size: 2rem;
            color: #000;
            font-weight: bolder;
        }

        .footer-logo .img img {
            width: 80px;
        }

        .company-logo {
            width: 90%;
            height: 90%;
            background-color: black;
        }

        .invoice-table {
            height: 450px;
            border-bottom: 2px solid #000;
        }

        .invoice-table thead th {
            background-color: transparent;
            font-size: 0.8rem;
            font-weight: bold !important;
            color: #000;
            border-bottom: 2px solid #000;
        }

        .invoice-table tbody tr td {
            border-bottom: none !important;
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
                            View Sales Order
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

                                        <form class="row text-left">
                                            <div id="smartwizard" style="border: none; height: auto;">
                                                <ul class="nav">
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="#step-1">
                                                            <div class="num">1</div>
                                                            Customer-Details
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="#step-2">
                                                            <span class="num">2</span>
                                                            Services
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content mt-3" style="border: none;">
                                                    <div id="step-1" class="tab-pane" role="tabpanel"
                                                        aria-labelledby="step-1">
                                                        <div class="row">
                                                            <div class="col-md-9">
                                                                <div class="d-flex"
                                                                    style="justify-content: space-between; align-items: center;">
                                                                    <h5 class="modal-title mb-0">Customer Details</h5>
                                                                </div>
                                                                <div class="card mt-3 card-active">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="col-md-3 mb-3">
                                                                                <label class="mb-0" for="">
                                                                                    <b>Customer Type
                                                                                    </b>
                                                                                </label>
                                                                                @if ($salesOrder->customer_type == 'residential_customer_type')
                                                                                    <p class="m-0"><span
                                                                                            class="badge bg-blue">
                                                                                            Residential </span>
                                                                                    </p>
                                                                                @else
                                                                                    <p class="m-0"><span
                                                                                            class="badge bg-warning">
                                                                                            Commercial </span>
                                                                                    </p>
                                                                                @endif
                                                                            </div>
                                                                            <div class="col-md-3 mb-3">
                                                                                <label class="mb-0" for="">
                                                                                    <b>Customer Name</b>
                                                                                </label>
                                                                                <p class="m-0">
                                                                                    @if ($salesOrder->customer_type == 'residential_customer_type')
                                                                                        {{ $salesOrder->customer_name }}
                                                                                    @else
                                                                                        {{ $salesOrder->individual_company_name }}
                                                                                    @endif
                                                                                </p>
                                                                            </div>
                                                                            <div class="col-md-3 mb-3">
                                                                                <label class="mb-0"
                                                                                    for=""><b>Contact No.</b>
                                                                                </label>
                                                                                <p class="m-0">
                                                                                    +65-{{ $salesOrder->mobile_number }}</p>
                                                                            </div>
                                                                            <div class="col-md-3 mb-3">
                                                                                <label class="mb-0" for="">
                                                                                    <b>Email</b></label>
                                                                                <p class="m-0">{{ $salesOrder->email }}
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-3">
                                                                                <label class="mb-0" for="">
                                                                                    <b>Language Spoken</b>
                                                                                </label>
                                                                                <p class="m-0">
                                                                                    {{ $salesOrder->language_name }}</p>
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                                <label class="mb-0"
                                                                                    for=""><b>Status</b>
                                                                                </label>
                                                                                @if ($salesOrder->customer_status == 1)
                                                                                    <p><span
                                                                                            class="badge bg-success">Active</span>
                                                                                    </p>
                                                                                @elseif ($salesOrder->customer_status == 2)
                                                                                    <p><span class="badge bg-secondary">In
                                                                                            Active</span></p>
                                                                                @else
                                                                                    <p><span
                                                                                            class="badge bg-red">Block</span>
                                                                                    </p>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                @if (!empty($salesOrder->renewal_remarks))
                                                                    <div class="mt-3">
                                                                        <div class="card-body">
                                                                            <label class="form-label">Renewal
                                                                                Remarks</label>
                                                                            <textarea class="form-control" cols="30" rows="5" readonly>{{ $salesOrder->renewal_remarks }}</textarea>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div class="col-md-3">
                                                                <h5 class="modal-title mb-0">Address</h5>
                                                                <ul class="nav nav-pills nav-pills-primary mt-3"
                                                                    data-bs-toggle="tabs" role="tablist">
                                                                    <li class="nav-item me-2" role="presentation">
                                                                        <a href="#tab-one" class="nav-link active"
                                                                            data-bs-toggle="tab" aria-selected="true"
                                                                            role="tab">Service Address</a>
                                                                    </li>
                                                                    <li class="nav-item me-2" role="presentation">
                                                                        <a href="#tab-two" class="nav-link"
                                                                            data-bs-toggle="tab" aria-selected="false"
                                                                            role="tab" tabindex="-1">Billing
                                                                            Address</a>
                                                                    </li>
                                                                </ul>
                                                                <div class="tab-content">
                                                                    <div class="tab-pane active show" id="tab-one"
                                                                        role="tabpanel">
                                                                        <div class="row my-3">
                                                                            <div class="col-lg-12">
                                                                                <label for="service_address_radio_card"
                                                                                    class="radio-card">

                                                                                    <div class="card-content-wrapper">
                                                                                        <div class="card-content">
                                                                                            <h4>{{ $service_address->address ?? '' }}
                                                                                            </h4>
                                                                                            <p class="mb-1">
                                                                                                <strong>Contact
                                                                                                    No:</strong>{{ $service_address->contact_no ?? '' }}
                                                                                            </p>
                                                                                            <p class="mb-1">
                                                                                                <strong>Email
                                                                                                    ID:</strong>{{ $service_address->email_id ?? '' }}
                                                                                            </p>
                                                                                            <p class="mb-1">
                                                                                                <strong>Address:</strong>{{ $service_address->address ?? '' }}
                                                                                            </p>
                                                                                            <p class="mb-1"><strong>Unit
                                                                                                    No:</strong>{{ $service_address->unit_number ?? '' }}
                                                                                            </p>
                                                                                            <p class="mb-1">
                                                                                                <strong>Zone:</strong>{{ $service_address->zone ?? '' }}
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="tab-pane" id="tab-two" role="tabpanel">
                                                                        <div class="row my-3">
                                                                            <div class="col-lg-12">
                                                                                <label for="billing_address_radio_card"
                                                                                    class="radio-card">

                                                                                    <div class="card-content-wrapper">
                                                                                        <div class="card-content">
                                                                                            <h4>{{ $salesOrder->customer_name ?? '' }}
                                                                                            </h4>
                                                                                            <p class="mb-1">
                                                                                                <strong>Email
                                                                                                    ID:</strong>{{ $billing_address->email ?? '' }}
                                                                                            </p>
                                                                                            <p class="mb-1">
                                                                                                <strong>Address:</strong>
                                                                                                {{ $billing_address->address ?? '' }}
                                                                                            </p>
                                                                                            <p class="mb-1"><strong>Unit
                                                                                                    No:</strong>{{ $billing_address->unit_number ?? '' }}
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div id="step-2" class="tab-pane" role="tabpanel"
                                                        aria-labelledby="step-2">
                                                        <div class="row">
                                                            <div class="col-md-12 pe-0">
                                                                <div id="service-table">
                                                                    <div class="card">
                                                                        <div class="card-body p-0">
                                                                            <div class="table-responsive">
                                                                                <table
                                                                                    class="table card-table table-vcenter text-center text-nowrap"
                                                                                    id="" style="width:100%">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th>SL NO</th>
                                                                                            <th>Item</th>
                                                                                            <th>Unit Price</th>
                                                                                            <th>Qty</th>
                                                                                            <th>Discount (%)</th>
                                                                                            <th>Gross Amt ($)</th>
                                                                                            <th>Total Session</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        @foreach ($serviceDetails as $key => $service)
                                                                                            <tr>
                                                                                                <td>{{ $key + 1 }}
                                                                                                </td>
                                                                                                <td>{{ $service->name }}
                                                                                                </td>
                                                                                                <td class="p-0"><input
                                                                                                        type="number"
                                                                                                        class="form-control"
                                                                                                        value="{{ $service->unit_price }}"
                                                                                                        disabled>
                                                                                                </td>
                                                                                                <td class="p-0"><input
                                                                                                        type="number"
                                                                                                        class="form-control"
                                                                                                        value="{{ $service->quantity }}"
                                                                                                        disabled>
                                                                                                </td>
                                                                                                <td>{{ $service->discount }}
                                                                                                </td>
                                                                                                <td>${{ $service->gross_amount }}
                                                                                                </td>
                                                                                                <td>{{ $service->total_session }}
                                                                                                </td>

                                                                                            </tr>
                                                                                        @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id="package-table" style="display: none;">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="mb-3">
                                                                                <label class="form-label">Package
                                                                                    Name</label>
                                                                                <input type="text" value=""
                                                                                    class="form-control w-50"
                                                                                    placeholder="Enter Package Name">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="card">
                                                                        <div class="card-body p-0">
                                                                            <div class="table-responsive">
                                                                                <table
                                                                                    class="table card-table table-vcenter text-center text-nowrap"
                                                                                    id="" style="width:100%">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th>SL NO</th>
                                                                                            <th>Item</th>
                                                                                            <th>Item Discription</th>
                                                                                            <th>Categoery</th>
                                                                                            <th>Unit Price</th>
                                                                                            <th>Qty</th>
                                                                                            <th>Discount (%)</th>
                                                                                            <th>Gross Amt ($)</th>
                                                                                            <th>Action</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>Floor Cleaning</td>
                                                                                            <td>Floor-1</td>
                                                                                            <td>
                                                                                                <textarea class="form-control" name="example-textarea-input" rows="3" placeholder="Enter Descrption"></textarea>
                                                                                            </td>
                                                                                            <td><input type="number"
                                                                                                    class="form-control">
                                                                                            </td>
                                                                                            <td class="p-0"><input
                                                                                                    type="number"
                                                                                                    class="form-control">
                                                                                            </td>
                                                                                            <td>0</td>
                                                                                            <td>$308.00</td>
                                                                                            <td>
                                                                                                <button
                                                                                                    class="btn btn-danger ripple"
                                                                                                    type="button">
                                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                                        class="icon icon-tabler icon-tabler-playstation-x m-0"
                                                                                                        width="24"
                                                                                                        height="24"
                                                                                                        viewBox="0 0 24 24"
                                                                                                        stroke-width="2"
                                                                                                        stroke="currentColor"
                                                                                                        fill="none"
                                                                                                        stroke-linecap="round"
                                                                                                        stroke-linejoin="round">
                                                                                                        <path
                                                                                                            stroke="none"
                                                                                                            d="M0 0h24v24H0z"
                                                                                                            fill="none">
                                                                                                        </path>
                                                                                                        <path
                                                                                                            d="M12 21a9 9 0 0 0 9 -9a9 9 0 0 0 -9 -9a9 9 0 0 0 -9 9a9 9 0 0 0 9 9z">
                                                                                                        </path>
                                                                                                        <path
                                                                                                            d="M8.5 8.5l7 7">
                                                                                                        </path>
                                                                                                        <path
                                                                                                            d="M8.5 15.5l7 -7">
                                                                                                        </path>
                                                                                                    </svg>
                                                                                                </button>
                                                                                            </td>
                                                                                        </tr>
                                                                                    </tbody>
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th colspan="7"
                                                                                                style="text-align: end;">
                                                                                                TOTAL
                                                                                                DISCOUNT
                                                                                            </th>
                                                                                            <th colspan="2">$ 616.00
                                                                                            </th>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th colspan="7"
                                                                                                style="text-align: end;">
                                                                                                Total
                                                                                                tax
                                                                                            </th>
                                                                                            <th colspan="2">18%</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th colspan="7"
                                                                                                style="text-align: end;">
                                                                                                Package Amount
                                                                                            </th>
                                                                                            <th colspan="2"><input
                                                                                                    type="text"
                                                                                                    class="form-control">
                                                                                            </th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Include optional progressbar HTML -->
                                                <div class="progress">
                                                    <div class="progress-bar" role="progressbar" style="width: 0%"
                                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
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
    </div>
@endsection

@section('javascript')
    <script>
        $(document).ready(function() {

            $('#smartwizard').smartWizard({
                transition: {
                    animation: 'slideHorizontal', // Effect on navigation, none|fade|slideHorizontal|slideVertical|slideSwing|css(Animation CSS class also need to specify)
                }
            });

        });
    </script>
@endsection
