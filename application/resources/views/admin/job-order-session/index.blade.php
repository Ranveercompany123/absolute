@extends('theme.default')

@section('custom_css')

@endsection

@section('content')
    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">
                            Job Order Session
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
                                <div class="table table-responsive">
                                    <table class="table card-table table-vcenter text-left text-nowrap datatable" id="job_order_session_table" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th class="w-1 ">Sr No.</th>
                                                <th class="">Invoice No.</th>
                                                <th class="">Sales Order No.</th>
                                                <th class="">Customer</th>
                                                <th class="">Schedule Date</th>
                                                <th class="">Schedule Time</th>
                                                <th class="">Helper Type</th>          
                                                <th class="">Helper Name</th>   
                                                <th class="">Status</th>  
                                                <th>Delivery Date</th>
                                                <th>Delivery Time</th>
                                                <th>Driver Name</th>
                                                <th>Delivery Status</th>     
                                                <th class="">Action</th>                                         
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                        </tbody>
                                    </table>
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

    <script type="text/javascript">

        $(document).ready(function () {

            var job_order_session_table = $('#job_order_session_table').DataTable({
                "lengthChange": false,
                "pageLength": 30,
                ajax: {
                    url: "{{ route('job-order.get-job-order-session-table-data') }}",
                    type: 'GET',
                }
            });

        });
        
    </script>

@endsection
