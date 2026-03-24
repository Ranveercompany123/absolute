<?php

namespace App\Http\Controllers;

use App\Models\Crm;
use App\Models\DeliveryDetail;
use App\Models\JobDetail;
use App\Models\Quotation;
use App\Models\QuotationServiceDetail;
use App\Models\SalesOrder;
use App\Models\ScheduleDetails;
use App\Models\ScheduleModel;
use App\Models\ServiceAddress;
use Carbon\Carbon;
use Google\Service\CCAIPlatform\Quota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class JobOrderController extends Controller
{
    // view page

    public function index()
    {
        return view('admin.job-order-session.index');
    }

    public function get_job_order_session_table_data(Request $request)
    {
        $Schedule_details = ScheduleModel::leftJoin('customers', 'customers.id', '=', 'tble_schedule.customer_id')         
                        ->leftJoin('tble_schedule_details', 'tble_schedule_details.tble_schedule_id', '=', 'tble_schedule.id')    
                        ->leftJoin('sales_order', 'sales_order.id', '=', 'tble_schedule.sales_order_id')                                     
                        ->select('tble_schedule_details.*', 
                                'tble_schedule.customer_id', 
                                'sales_order.invoice_no',                          
                                'customers.customer_type', 
                                'customers.customer_name', 
                                'customers.individual_company_name')
                        // ->where('tble_schedule_details.job_status', 2)
                        ->orderBy('tble_schedule_details.schedule_date', 'asc')
                        ->get();

        $new_data = [];

        foreach($Schedule_details as $key => $item)
        {
            // cleaner name

            if($item->cleaner_type == "team")
            {
                // $tble_schedule_employee = DB::table('tble_schedule_employee')
                //                                 ->where('tble_schedule_details_id', $item->id)
                //                                 ->first();
              
                // $team = DB::table('xin_team')->where('team_id', $tble_schedule_employee->employee_id)->first();

                $team = DB::table('xin_team')->where('team_id', $item->employee_id)->first();

                $emp_name = "";

                if($team)
                {
                    $temp_emp = explode(",", $team->employee_id);

                    $name_arr = [];

                    foreach($temp_emp as $list)
                    {
                        $xin_employees = DB::table('xin_employees')->where('user_id', $list)->first();

                        if($xin_employees)
                        {
                            $name = $xin_employees->first_name . " " . $xin_employees->last_name;
                        }
                        else
                        {
                            $name = "";
                        }

                        $name_arr[] = $name;
                    }

                    if(isset($name_arr))
                    {
                        $emp_name = implode(", ", $name_arr);
                    }
                }

                $item->employee_name = $emp_name;
            }
            elseif($item->cleaner_type == "individual")
            {        
                $emp_arr = explode(',', $item->employee_id);

                // $emp_arr = DB::table('tble_schedule_employee')
                //                 ->where('tble_schedule_details_id', $item->id)
                //                 ->pluck('employee_id')
                //                 ->toarray();

                $xin_employees = DB::table('xin_employees')
                                    ->whereIn('xin_employees.user_id', $emp_arr)
                                    ->get();

                $emp_name_arr = [];

                foreach($xin_employees as $loop_emp)
                {                  
                    $name = $loop_emp->first_name . " " . $loop_emp->last_name;

                    $emp_name_arr[] = $name;                                    
                }
                
                $item->employee_name = implode(',', $emp_name_arr);
            }

            // job status

            if ($item->job_status == 2)
            {
                $status = '<span class="badge bg-success">Completed</span>';
            }
            else if ($item->job_status == 0)
            {
                $status = '<span class="badge bg-blue">Pending</span>';
            }
            else if ($item->job_status == 1)
            {
                $status = '<span class="badge bg-warning">Work In progress</span>';
            }
            else if ($item->job_status == 3)
            {
                $status = '<span class="badge bg-red">Cancelled</span>';
            }
            else {
                $status = '';
            }

            // delivery status
            if ($item->delivery_status == 1)
            {
                $delivery_status = '<span class="badge bg-blue">Pending</span>';
            }
            else if ($item->delivery_status == 2)
            {
                $delivery_status = '<span class="badge bg-success">Completed</span>';
            }
            else if ($item->delivery_status == 3)
            {
                $delivery_status = '<span class="badge bg-success">Collected</span>';
            }

            // driver name
            $driver_xin_employees = DB::table('xin_employees')
                                        ->where('xin_employees.user_id', $item->driver_emp_id)
                                        ->first();
                   
            if($driver_xin_employees)
            {
                $item->driver_name = ($driver_xin_employees->first_name ?? '') . " " . ($driver_xin_employees->last_name ?? '');
            }
            else
            {
                $item->driver_name = '';
            }

            // action
            $action = '<a href="'.route("job-order.show", $item->id).'" class="view_session_details_btn" data-sales_order_id="'.$item->sales_order_id.'" data-schedule_date="'.$item->schedule_date.'" style="margin-right: 10px;" title="view"><i class="fa-solid fa-eye me-2 text-blue"></i></a>';
            
            if(!empty($item->employee_id))
            {
                $action .= '<a href="'.route("job-order.edit", $item->id).'" class="edit_session_details_btn" style="margin-right: 10px;" title="Edit"><i class="fa-solid fa-pencil me-2 text-yellow"></i></a>';
            }

            $new_data[] = [
                $key + 1,
                $item->invoice_no ?? "",
                $item->sales_order_no,
                ($item->customer_type == "residential_customer_type") ? $item->customer_name : $item->individual_company_name,
                date('d-m-Y', strtotime($item->schedule_date)),
                date('h:i A', strtotime(($item->startTime))) . " - " . date('h:i A', strtotime(($item->endTime))),
                ucfirst($item->cleaner_type),
                $item->employee_name,
                $status,
                $item->delivery_date ? date('d-m-Y', strtotime($item->delivery_date)) : '',
                $item->delivery_time ? date('h:i A', strtotime(($item->delivery_time))) : '',
                $item->driver_name,
                $delivery_status,
                $action
            ];
        }

        $output = [
            "draw" => request()->draw,
            "recordsTotal" => $Schedule_details->count(),
            "recordsFiltered" => $Schedule_details->count(),
            "data" => $new_data
        ];

        echo json_encode($output);
    }

    public function show($schedule_details_id)
    {
        $schedule_details = ScheduleDetails::find($schedule_details_id);

        if($schedule_details)
        {    
            // job details
            $sales_order_id = $schedule_details->sales_order_id;
            $schedule_date = $schedule_details->schedule_date;

            $job_details = JobDetail::where('sales_order_id', $sales_order_id)
                                    ->whereDate('schedule_date', $schedule_date)
                                    ->first();

            if($job_details)
            {
                // before cleaning photos
                $before_cleaning_photos = DB::table('before_cleaning_photos')
                                            ->where('sales_order_id', $sales_order_id)
                                            ->whereDate('schedule_date', $schedule_date)
                                            ->get();

                foreach($before_cleaning_photos as $item)
                {
                    $item->before_photos_url = asset('application/public/uploads/before_photos/'.$item->before_photos);
                }

                $job_details->before_cleaning_photos = $before_cleaning_photos;
                            
                // after cleaning photos
                $after_cleaning_photos = DB::table('after_cleaning_photos')
                                            ->where('sales_order_id', $sales_order_id)
                                            ->whereDate('schedule_date', $schedule_date)
                                            ->get();

                foreach($after_cleaning_photos as $item)
                {
                    $item->after_photos_url = asset('application/public/uploads/after_photos/'.$item->after_photos);
                }

                $job_details->after_cleaning_photos = $after_cleaning_photos;

                // damage photos                   
                $damage_photos = DB::table('damage_photos')
                                    ->where('sales_order_id', $sales_order_id)
                                    ->whereDate('schedule_date', $schedule_date)
                                    ->get();

                foreach($damage_photos as $item)
                {
                    $item->damage_photos_url = asset('application/public/uploads/damage_photos/'.$item->damage_photos);
                }

                $job_details->damage_photos = $damage_photos;

                // signature
                $job_details->signature_url = asset('application/public/uploads/customer_signature/'.$job_details->signature);
            }           

            // delivery details
            $delivery_date = $schedule_details->delivery_date;

            $delivery_details = DeliveryDetail::where('sales_order_id', $sales_order_id)
                                    ->whereDate('delivery_date', $delivery_date)
                                    ->first();

            if($delivery_details)
            {
                // delivery photos
                $delivery_photos = DB::table('delivery_photos')
                                            ->where('sales_order_id', $sales_order_id)
                                            ->whereDate('delivery_date', $delivery_date)
                                            ->get();

                foreach($delivery_photos as $item)
                {
                    if($item->delivery_type == 1)
                    {
                        $item->delivery_photos_url = asset('application/public/uploads/delivery_photos/'.$item->delivery_photos);
                    }
                    else if($item->delivery_type == 2)
                    {
                        $item->delivery_photos_url = asset('application/public/uploads/collect_photos/'.$item->delivery_photos);
                    }
                    else
                    {
                        $item->delivery_photos_url = "";
                    }
                }

                $delivery_details->delivery_photos = $delivery_photos;
            }

            // cleaner name
            if($schedule_details->cleaner_type == "team")
            {
                $team = DB::table('xin_team')->where('team_id', $schedule_details->employee_id)->first();

                $emp_name = "";

                if($team)
                {
                    $temp_emp = explode(",", $team->employee_id);

                    $name_arr = [];

                    foreach($temp_emp as $list)
                    {
                        $xin_employees = DB::table('xin_employees')->where('user_id', $list)->first();

                        if($xin_employees)
                        {
                            $name = $xin_employees->first_name . " " . $xin_employees->last_name;
                        }
                        else
                        {
                            $name = "";
                        }

                        $name_arr[] = $name;
                    }

                    if(isset($name_arr))
                    {
                        $emp_name = implode(", ", $name_arr);
                    }
                }

                $schedule_details->employee_name = $emp_name;
            }
            elseif($schedule_details->cleaner_type == "individual")
            {        
                $emp_arr = explode(',', $schedule_details->employee_id);

                // $emp_arr = DB::table('tble_schedule_employee')
                //                 ->where('tble_schedule_details_id', $schedule_details->id)
                //                 ->pluck('employee_id')
                //                 ->toarray();

                $xin_employees = DB::table('xin_employees')
                                    ->whereIn('xin_employees.user_id', $emp_arr)
                                    ->get();

                $emp_name_arr = [];

                foreach($xin_employees as $loop_emp)
                {                  
                    $name = $loop_emp->first_name . " " . $loop_emp->last_name;

                    $emp_name_arr[] = $name;                                    
                }
                
                $schedule_details->employee_name = implode(', ', $emp_name_arr);
            }

            // supervisor name
            $supervisor_xin_employees = DB::table('xin_employees')
                                            ->where('xin_employees.user_id', $schedule_details->superviser_emp_id)
                                            ->first();

            if($supervisor_xin_employees)
            {
                $schedule_details->supervisor_name = ($supervisor_xin_employees->first_name ?? '') . " " . ($supervisor_xin_employees->last_name ?? '');
            }
            else
            {
                $schedule_details->supervisor_name = '';
            }
             
            // driver name
            $driver_xin_employees = DB::table('xin_employees')
                                        ->where('xin_employees.user_id', $schedule_details->driver_emp_id)
                                        ->first();
                   
            if($driver_xin_employees)
            {
                $schedule_details->driver_name = ($driver_xin_employees->first_name ?? '') . " " . ($driver_xin_employees->last_name ?? '');
            }
            else
            {
                $schedule_details->driver_name = '';
            }

            // sales order
            $sales_order = SalesOrder::find($sales_order_id);
            $quotation_id = $sales_order->quotation_id ?? null;
            $quotation = Quotation::find($quotation_id);

            // customer details
            $customer_id = $sales_order->customer_id ?? null;
            $customer = Crm::find($customer_id);

            // customer service address           
            $customer_service_address = ServiceAddress::find($quotation->service_address ?? null);

            // service details
            $quotation_service_details = QuotationServiceDetail::where('quotation_id', $quotation_id)->get();

            $data['schedule_details'] = $schedule_details;
            $data['job_details'] = $job_details;
            $data['delivery_details'] = $delivery_details;
            $data['customer'] = $customer;
            $data['customer_service_address'] = $customer_service_address;
            $data['quotation_service_details'] = $quotation_service_details;
            $data['sales_order'] = $sales_order;

            // return $data;

            return view('admin.job-order-session.show', $data);
        }
        else
        {
            return abort(404);
        }
    }

    public function edit($schedule_details_id)
    {
        $schedule_details = ScheduleDetails::find($schedule_details_id);

        if($schedule_details)
        {    
            // job details
            $sales_order_id = $schedule_details->sales_order_id;
            $schedule_date = $schedule_details->schedule_date;

            $job_details = JobDetail::where('sales_order_id', $sales_order_id)
                                    ->whereDate('schedule_date', $schedule_date)
                                    ->first();

            if($job_details)
            {
                // before cleaning photos
                $before_cleaning_photos = DB::table('before_cleaning_photos')
                                            ->where('sales_order_id', $sales_order_id)
                                            ->whereDate('schedule_date', $schedule_date)
                                            ->get();

                foreach($before_cleaning_photos as $item)
                {
                    $item->before_photos_url = asset('application/public/uploads/before_photos/'.$item->before_photos);
                }

                $job_details->before_cleaning_photos = $before_cleaning_photos;
                            
                // after cleaning photos
                $after_cleaning_photos = DB::table('after_cleaning_photos')
                                            ->where('sales_order_id', $sales_order_id)
                                            ->whereDate('schedule_date', $schedule_date)
                                            ->get();

                foreach($after_cleaning_photos as $item)
                {
                    $item->after_photos_url = asset('application/public/uploads/after_photos/'.$item->after_photos);
                }

                $job_details->after_cleaning_photos = $after_cleaning_photos;

                // damage photos                   
                $damage_photos = DB::table('damage_photos')
                                    ->where('sales_order_id', $sales_order_id)
                                    ->whereDate('schedule_date', $schedule_date)
                                    ->get();

                foreach($damage_photos as $item)
                {
                    $item->damage_photos_url = asset('application/public/uploads/damage_photos/'.$item->damage_photos);
                }

                $job_details->damage_photos = $damage_photos;

                // signature
                $job_details->signature_url = asset('application/public/uploads/customer_signature/'.$job_details->signature);
            }           

            // delivery details
            $delivery_date = $schedule_details->delivery_date;

            $delivery_details = DeliveryDetail::where('sales_order_id', $sales_order_id)
                                    ->whereDate('delivery_date', $delivery_date)
                                    ->first();

            if($delivery_details)
            {
                // delivery photos
                $delivery_photos = DB::table('delivery_photos')
                                            ->where('sales_order_id', $sales_order_id)
                                            ->whereDate('delivery_date', $delivery_date)
                                            ->get();

                foreach($delivery_photos as $item)
                {
                    if($item->delivery_type == 1)
                    {
                        $item->delivery_photos_url = asset('application/public/uploads/delivery_photos/'.$item->delivery_photos);
                    }
                    else if($item->delivery_type == 2)
                    {
                        $item->delivery_photos_url = asset('application/public/uploads/collect_photos/'.$item->delivery_photos);
                    }
                    else
                    {
                        $item->delivery_photos_url = "";
                    }
                }

                $delivery_details->delivery_photos = $delivery_photos;
            }

            // cleaner name
            if($schedule_details->cleaner_type == "team")
            {
                $team = DB::table('xin_team')->where('team_id', $schedule_details->employee_id)->first();

                $emp_name = "";

                if($team)
                {
                    $temp_emp = explode(",", $team->employee_id);

                    $name_arr = [];

                    foreach($temp_emp as $list)
                    {
                        $xin_employees = DB::table('xin_employees')->where('user_id', $list)->first();

                        if($xin_employees)
                        {
                            $name = $xin_employees->first_name . " " . $xin_employees->last_name;
                        }
                        else
                        {
                            $name = "";
                        }

                        $name_arr[] = $name;
                    }

                    if(isset($name_arr))
                    {
                        $emp_name = implode(", ", $name_arr);
                    }
                }

                $schedule_details->employee_name = $emp_name;
            }
            elseif($schedule_details->cleaner_type == "individual")
            {        
                $emp_arr = explode(',', $schedule_details->employee_id);

                // $emp_arr = DB::table('tble_schedule_employee')
                //                 ->where('tble_schedule_details_id', $schedule_details->id)
                //                 ->pluck('employee_id')
                //                 ->toarray();

                $xin_employees = DB::table('xin_employees')
                                    ->whereIn('xin_employees.user_id', $emp_arr)
                                    ->get();

                $emp_name_arr = [];

                foreach($xin_employees as $loop_emp)
                {                  
                    $name = $loop_emp->first_name . " " . $loop_emp->last_name;

                    $emp_name_arr[] = $name;                                    
                }
                
                $schedule_details->employee_name = implode(', ', $emp_name_arr);
            }

            // supervisor name
            $supervisor_xin_employees = DB::table('xin_employees')
                                            ->where('xin_employees.user_id', $schedule_details->superviser_emp_id)
                                            ->first();

            if($supervisor_xin_employees)
            {
                $schedule_details->supervisor_name = ($supervisor_xin_employees->first_name ?? '') . " " . ($supervisor_xin_employees->last_name ?? '');
            }
            else
            {
                $schedule_details->supervisor_name = '';
            }
             
            // driver name
            $driver_xin_employees = DB::table('xin_employees')
                                        ->where('xin_employees.user_id', $schedule_details->driver_emp_id)
                                        ->first();
                   
            if($driver_xin_employees)
            {
                $schedule_details->driver_name = ($driver_xin_employees->first_name ?? '') . " " . ($driver_xin_employees->last_name ?? '');
            }
            else
            {
                $schedule_details->driver_name = '';
            }

            // sales order
            $sales_order = SalesOrder::find($sales_order_id);
            $quotation_id = $sales_order->quotation_id ?? null;
            $quotation = Quotation::find($quotation_id);

            // customer details
            $customer_id = $sales_order->customer_id ?? null;
            $customer = Crm::find($customer_id);

            // customer service address           
            $customer_service_address = ServiceAddress::find($quotation->service_address ?? null);

            // service details
            $quotation_service_details = QuotationServiceDetail::where('quotation_id', $quotation_id)->get();

            $data['schedule_details'] = $schedule_details;
            $data['job_details'] = $job_details;
            $data['delivery_details'] = $delivery_details;
            $data['customer'] = $customer;
            $data['customer_service_address'] = $customer_service_address;
            $data['quotation_service_details'] = $quotation_service_details;
            $data['sales_order'] = $sales_order;

            // return $data;

            return view('admin.job-order-session.edit', $data);
        }
        else
        {
            return abort(404);
        }
    }

    public function update(Request $request)
    {
        // return $request->all();

        $validator = Validator::make(
            $request->all(), 
            [
                'schedule_details_id' => 'required|exists:tble_schedule_details,id',
                'before_photos' => 'nullable',
                'before_remarks' => 'nullable|string',
                'after_photos' => 'nullable',
                'after_remarks' => 'nullable|string',
                'start_task_time' => 'required',
                'end_task_time' => 'required',
                'damage' => 'required',
                'damage_photos' => 'nullable',
                'remarks' => 'nullable|string',
                'rating' => 'nullable',
                'comment' => 'nullable|string',
                'customer_signature' => 'nullable',
                'job_status' => 'required',
            ]
        );

        if($validator->fails())
        {
            $error = $validator->errors();

            return response()->json(['status' => "error", 'error'=>$error]);
        }

        DB::beginTransaction(); // START TRANSACTION

        try {

            $user = Auth::user();

            $schedule_details_id = $request->schedule_details_id;
            $schedule_details = ScheduleDetails::find($schedule_details_id);           

            if (!$schedule_details) 
            {
                DB::rollBack();

                return response()->json([
                    'status' => 'failed',
                    'message' => 'Schedule details not found'
                ]);
            }

            $sales_order_id = $schedule_details->sales_order_id;
            $schedule_date = $schedule_details->schedule_date;
            $schedule_id = $schedule_details->tble_schedule_id;

            $schedule = ScheduleModel::find($schedule_id);

            // latitude & longitude
            $get_data = self::get_latlong_api($schedule->postalCode);

            $latitude = $get_data->results[0]->LATITUDE;
            $longitude = $get_data->results[0]->LONGITUDE;

            // delivery details start

            if($request->filled('delivery_type'))
            {
                $db_delivery_details = DeliveryDetail::where('sales_order_id', $sales_order_id)
                    ->where('delivery_date', $schedule_details->delivery_date);

                if ($db_delivery_details->exists()) {
                    $delivery_details = $db_delivery_details->first();
                } else {
                    $delivery_details = new DeliveryDetail();
                    $delivery_details->created_by = $user->id;
                }

                $delivery_details->schedule_id = $schedule_id;
                $delivery_details->schedule_details_id = $schedule_details_id;
                $delivery_details->sales_order_id = $sales_order_id;
                $delivery_details->delivery_date = $schedule_details->delivery_date;                       
                $delivery_details->remarks = $request->delivery_remarks;
                $delivery_details->delivery_type = $request->delivery_type;
                $delivery_details->updated_by = $user->id;

                $result2 = $delivery_details->save();

                // delivery/collect photos start

                $delivery_photos_data = [];

                if ($request->hasFile('delivery_photos')) 
                {
                    // $db_delivery_photos = DB::table('delivery_photos')
                    //     ->where('sales_order_id', $schedule_details->sales_order_id)
                    //     ->where('delivery_date', $schedule_details->delivery_date);

                    // if ($db_delivery_photos->exists()) 
                    // {
                    //     $db_delivery_photos->delete();
                    // }

                    // return $request->file('delivery_photos');

                    foreach ($request->file('delivery_photos') as $item_image) 
                    {
                        $ext = $item_image->extension();
                        $delivery_photos_file_name = rand(100000000, 99999999999) . date("YmdHis") . "." . $ext;

                        if($request->delivery_type == 1)
                        {
                            $item_image->move(public_path('uploads/delivery_photos'), $delivery_photos_file_name);
                        }
                        else
                        {
                            $item_image->move(public_path('uploads/collect_photos'), $delivery_photos_file_name);                       
                        }

                        $delivery_photos_data[] = [
                            'schedule_id' => $schedule_details->tble_schedule_id,
                            'schedule_details_id' => $schedule_details_id,
                            'sales_order_id' => $schedule_details->sales_order_id,
                            'delivery_date' => $schedule_details->delivery_date,
                            'delivery_photos' => $delivery_photos_file_name,
                            'original_filename' => $item_image->getClientOriginalName(),
                            'delivery_type' => $request->delivery_type,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now()
                        ];
                    }

                    DB::table('delivery_photos')->insert($delivery_photos_data);
                }

                // delivery/collect photos end  
                
                if($result2)
                {
                    $schedule_details->delivery_status = $request->delivery_status ?? 1;
                    $schedule_details->save();

                    // Log Entry
                    LogController::store('job_order', 'Delivery updated', $schedule_details_id);
                }
            }

            // delivery details end

            // job details start

            $db_job_details = JobDetail::where('sales_order_id', $sales_order_id)
                                    ->whereDate('schedule_date', $schedule_date);

            if ($db_job_details->exists()) {
                $job_details = $db_job_details->first();                
            } else {
                $job_details = new JobDetail();
                $job_details->created_by = $user->id;
                $job_details->latitude = $latitude;
                $job_details->longitude = $longitude;
            }

            $job_details->schedule_id = $schedule_id;
            $job_details->schedule_details_id = $schedule_details_id;
            $job_details->sales_order_id = $sales_order_id;
            $job_details->schedule_date = $schedule_date;
            $job_details->start_task_time = date('H:i:s', strtotime($request->start_task_time)) ?? date('H:i:s');
            $job_details->before_remarks = $request->before_remarks ?? null;
            $job_details->after_remarks = $request->after_remarks ?? null;
            $job_details->end_task = 1;
            $job_details->end_task_time = date('H:i:s', strtotime($request->end_task_time)) ?? date('H:i:s');
            $job_details->damage = $request->damage;
            $job_details->remarks = $request->remarks;
            $job_details->rating = $request->rating;
            $job_details->comment = $request->comment;
            $job_details->updated_by = $user->id;

            // customer signature start

            if ($request->hasFile('customer_signature')) 
            {
                if(!empty($job_details->signature))
                {
                    $filePath = public_path('/uploads/customer_signature/' . $job_details->signature);
                    if (!empty($filePath) && file_exists($filePath)) {
                        unlink($filePath);
                    }
                }

                $customer_signature = $request->file('customer_signature');

                $ext = $customer_signature->extension();
                $customer_signature_file = rand(100000000, 99999999999) . date("YmdHis") . "." . $ext;

                $customer_signature->move(public_path('uploads/customer_signature'), $customer_signature_file);
            
                $job_details->signature = $customer_signature_file;
            } 

            // customer signature end

            $result = $job_details->save();

            // before cleaning photos start            

            $before_cleaning_photos_data = [];

            if ($request->hasFile('before_photos')) {

                // $db_before_photos_sql = DB::table('before_cleaning_photos')
                //                         ->where('sales_order_id', $sales_order_id)
                //                         ->where('schedule_date', $schedule_date);

                // if ($db_before_photos_sql->exists()) {
                //     // Delete file
                //     $db_before_photos = $db_before_photos_sql->get();
                //     foreach ($db_before_photos as $photo) 
                //     {
                //         $filePath = public_path('/uploads/before_photos/' . $photo->before_photos);
                //         if (!empty($filePath) && file_exists($filePath)) {
                //             unlink($filePath);
                //         }
                //     }

                //     // Delete DB record
                //     $db_before_photos_sql->delete();
                // }

                // return $request->file('before_photos');

                foreach ($request->file('before_photos') as $before_image) {
                    $ext = $before_image->extension();
                    $before_photos_file_name = rand(100000000, 99999999999) . date("YmdHis") . "." . $ext;

                    $before_image->move(public_path('uploads/before_photos'), $before_photos_file_name);

                    $before_cleaning_photos_data[] = [
                        'schedule_id' => $schedule_id,
                        'schedule_details_id' => $schedule_details_id,
                        'sales_order_id' => $sales_order_id,
                        'schedule_date' => $schedule_date,
                        'before_photos' => $before_photos_file_name,
                        'original_filename' => $before_image->getClientOriginalName(),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                }

                DB::table('before_cleaning_photos')->insert($before_cleaning_photos_data);
            }

            // before cleaning photos end

            // after cleaning photos start           

            $after_cleaning_photos_data = [];

            if ($request->hasFile('after_photos')) {

                // $db_after_photos_sql = DB::table('after_cleaning_photos')
                //                         ->where('sales_order_id', $sales_order_id)
                //                         ->where('schedule_date', $schedule_date);

                // if ($db_after_photos_sql->exists()) {
                //     // Delete file
                //     $db_after_photos = $db_after_photos_sql->get();
                //     foreach ($db_after_photos as $photo) 
                //     {
                //         $filePath = public_path('/uploads/after_photos/' . $photo->after_photos);
                //         if (!empty($filePath) && file_exists($filePath)) {
                //             unlink($filePath);
                //         }
                //     }

                //     // Delete DB record
                //     $db_after_photos_sql->delete();
                // }
            
                // return $request->file('after_photos');

                foreach ($request->file('after_photos') as $after_image) {
                    $ext = $after_image->extension();
                    $after_photos_file_name = rand(100000000, 99999999999) . date("YmdHis") . "." . $ext;

                    $after_image->move(public_path('uploads/after_photos'), $after_photos_file_name);

                    $after_cleaning_photos_data[] = [
                        'schedule_id' => $schedule_id,
                        'schedule_details_id' => $schedule_details_id,
                        'sales_order_id' => $sales_order_id,
                        'schedule_date' => $schedule_date,
                        'after_photos' => $after_photos_file_name,
                        'original_filename' => $after_image->getClientOriginalName(),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                }

                DB::table('after_cleaning_photos')->insert($after_cleaning_photos_data);
            }

            // after cleaning photos end

            // damage photos start            

            $damage_photos_data = [];

            if ($request->hasFile('damage_photos')) {

                // $db_damage_photos_sql = DB::table('damage_photos')
                //                         ->where('sales_order_id', $sales_order_id)
                //                         ->where('schedule_date', $schedule_date);

                // if ($db_damage_photos_sql->exists()) {
                //     // Delete file
                //     $db_damage_photos = $db_damage_photos_sql->get();
                //     foreach ($db_damage_photos as $photo) 
                //     {
                //         $filePath = public_path('/uploads/damage_photos/' . $photo->damage_photos);
                //         if (!empty($filePath) && file_exists($filePath)) {
                //             unlink($filePath);
                //         }
                //     }

                //     // Delete DB record
                //     $db_damage_photos_sql->delete();
                // }

                // return $request->file('before_photos');

                foreach ($request->file('damage_photos') as $damage_image) {
                    $ext = $damage_image->extension();
                    $damage_photos_file_name = rand(100000000, 99999999999) . date("YmdHis") . "." . $ext;

                    $damage_image->move(public_path('uploads/damage_photos'), $damage_photos_file_name);

                    $damage_photos_data[] = [
                        'schedule_id' => $schedule_id,
                        'schedule_details_id' => $schedule_details_id,
                        'sales_order_id' => $sales_order_id,
                        'schedule_date' => $schedule_date,
                        'damage_photos' => $damage_photos_file_name,
                        'original_filename' => $damage_image->getClientOriginalName(),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                }

                DB::table('damage_photos')->insert($damage_photos_data);
            }

            // damage photos end

            if ($result) 
            {
                $schedule_details->job_status = $request->job_status;                
                $schedule_details->save();

                $update_data = [
                    'job_status' => ScheduleConteroller::check_job_status($schedule_id, $sales_order_id)
                ];

                ScheduleModel::where('id', $schedule_id)
                    ->where('sales_order_id', $sales_order_id)
                    ->update($update_data);

                SalesOrder::where('id', $sales_order_id)
                    ->update($update_data);   
                    
                // Log Entry
                LogController::store('job_order', 'Job details updated', $schedule_details_id);

                DB::commit(); // COMMIT EVERYTHING

                // hrms start
                $request_array = [
                   'attendance_date_m'=> date('d-m-Y', strtotime($schedule_date)),
                   'clock_in_m'=> date('H:i:s', strtotime($request->start_task_time)) ?? date('H:i:s'),
                   'clock_out_m'=> date('H:i:s', strtotime($request->end_task_time)) ?? date('H:i:s'),
                   'employee_id_m'=> explode(',', $schedule_details->employee_id),
                   'job_order_id' => $job_details->id,
                   'sales_order_id' => $sales_order_id,
                   'schedule_date' => $schedule_date,
                   'latitude' => $job_details->latitude,
                   'longitude' => $job_details->longitude,
                ];

                $this->addAttendance($request_array);
                // hrms end               

                return response()->json([
                    'status' => 'success',
                    'message' => 'Job updated successfully'
                ]);
            }
            else
            {
                DB::rollBack();

                return response()->json([
                    'status' => 'failed',
                    'message' => 'Job updated failed'
                ]);
            }

            // job details end

        } catch (\Exception $e) {

            DB::rollBack(); // ROLLBACK EVERYTHING

            Log::error('Job details update failed', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'failed',
                'message' => 'Something went wrong!',
                'error' => $e->getMessage() // remove in production
            ]);
        }
    }

    public static function addAttendance($request_array)
    {
        // ✅ Validation
        if (!$request_array['attendance_date_m']) {
            return response()->json(['error' => 'Attendance date is required']);
        }

        if (!$request_array['clock_in_m']) {
            return response()->json(['error' => 'Clock in time is required']);
        }

        if (!$request_array['clock_out_m']) {
            return response()->json(['error' => 'Clock out time is required']);
        }

        $job_order_id = $request_array['job_order_id'];
        $sales_order_id = $request_array['sales_order_id'];
        $schedule_date = $request_array['schedule_date'];

        // ✅ Format date
        $attendance_date = Carbon::parse($request_array['attendance_date_m'])->format('d-m-Y');

        $clock_in_time = $request_array['clock_in_m'];
        $clock_out_time = $request_array['clock_out_m'];

        // ✅ Create DateTime using Carbon
        $clock_in = Carbon::parse($attendance_date.' '.$clock_in_time);
        $clock_out = Carbon::parse($attendance_date.' '.$clock_out_time);

        // Overnight shift support
        if ($clock_out->lessThanOrEqualTo($clock_in)) {
            $clock_out->addDay();
        }

        // ✅ Worked minutes
        $worked_minutes = $clock_in->diffInMinutes($clock_out);

        // Convert minutes to HH:MM
        $minutesToHi = function ($minutes) {
            return sprintf('%02d:%02d', floor($minutes / 60), $minutes % 60);
        };

        $total_work = $minutesToHi($worked_minutes);

        foreach($request_array['employee_id_m'] as $emp_item)
        {
            // ✅ Get Employee
            $user = DB::table('xin_employees')->where('user_id',$emp_item)->first();

            if (!$user) {
                return response()->json(['error' => 'Invalid employee']);
            }

            // ✅ Get Shift
            $office_shift = DB::table('xin_office_shift')->where('office_shift_id',$user->office_shift_id)->first();

            $weekday = strtolower(Carbon::parse($attendance_date)->format('l'));
            $shift_in_field = $weekday.'_in_time';
            $shift_out_field = $weekday.'_out_time';

            $shift_in = $office_shift->$shift_in_field ?? null;
            $shift_out = $office_shift->$shift_out_field ?? null;

            // Convert HH:MM to minutes
            $HM_to_minutes = function ($time) {
                if (!$time) {
                    return null;
                }
                $time = substr($time, 0, 5);
                [$h, $m] = explode(':', $time);

                return ($h * 60) + $m;
            };

            $overtime_minutes = 0;
            $overtime_str = '00:00';

            if ($shift_in && $shift_out) {
                $shift_in_min = $HM_to_minutes($shift_in);
                $shift_out_min = $HM_to_minutes($shift_out);

                if ($shift_out_min <= $shift_in_min) {
                    $shift_out_min += 1440;
                }

                $shift_duration = $shift_out_min - $shift_in_min;

                if ($worked_minutes > $shift_duration) {
                    $overtime_minutes = $worked_minutes - $shift_duration;
                    $overtime_str = $minutesToHi($overtime_minutes);
                }
            } else {
                if ($worked_minutes) {
                    $overtime_minutes = $worked_minutes;
                    $overtime_str = $minutesToHi($overtime_minutes);
                }
            }

            $db_xin_attendance_time = DB::table('xin_attendance_time')
                                            ->where('employee_id', $emp_item)
                                            ->where('sales_order_id', $sales_order_id)
                                            ->where('schedule_date', $schedule_date)
                                            ->first();

            if($db_xin_attendance_time)
            {
                // ✅ update Attendance
                $attendance = DB::table('xin_attendance_time')
                                    ->where('employee_id', $emp_item)
                                    ->where('sales_order_id', $sales_order_id)
                                    ->where('schedule_date', $schedule_date)
                                    ->update([
                                        'employee_id' => $emp_item,
                                        'attendance_date' => $attendance_date,
                                        'clock_in' => $clock_in,
                                        'clock_out' => $clock_out,
                                        'time_late' => $clock_in,
                                        'total_work' => $total_work,
                                        'total_rest' => null,
                                        'early_leaving' => $clock_out,
                                        'overtime' => $overtime_str,
                                        'attendance_status' => 'Present',
                                        'clock_in_out' => 0,
                                        'clock_in_latitude' => $request_array['latitude'],
                                        'clock_in_longitude' => $request_array['longitude'],
                                        'clock_out_latitude' => $request_array['latitude'],
                                        'clock_out_longitude' => $request_array['longitude'],
                                    ]);

                if ($attendance) {
                    // ✅ update Overtime
                    if ($overtime_minutes > 0) {
                        // Optional: delete existing OT
                        DB::table('xin_employee_overtime')->where([
                            'sales_order_id' =>  $sales_order_id,
                            'schedule_date' => $schedule_date,
                            'employee_id' => $emp_item,
                        ])->delete();

                        DB::table('xin_employee_overtime')->insert([
                            'company_id' => $user->company_id,
                            'employee_id' => $emp_item,
                            'overtime_date' => $attendance_date,
                            'in_time' => $clock_in,
                            'out_time' => $clock_out,
                            'total_hours' => $overtime_str,
                            'status' => 1,
                            'job_order_id' => $job_order_id,
                            'sales_order_id' =>  $sales_order_id,
                            'schedule_date' => $schedule_date
                        ]);
                    }
                }
            }
            else
            {
                // ✅ Save Attendance
                $attendance = DB::table('xin_attendance_time')->insert([
                    'employee_id' => $emp_item,
                    'attendance_date' => $attendance_date,
                    'clock_in' => $clock_in,
                    'clock_out' => $clock_out,
                    'time_late' => $clock_in,
                    'total_work' => $total_work,
                    'total_rest' => null,
                    'early_leaving' => $clock_out,
                    'overtime' => $overtime_str,
                    'attendance_status' => 'Present',
                    'clock_in_out' => 0,
                    'job_order_id' => $job_order_id,
                    'sales_order_id' =>  $sales_order_id,
                    'schedule_date' => $schedule_date,
                    'clock_in_latitude' => $request_array['latitude'],
                    'clock_in_longitude' => $request_array['longitude'],
                    'clock_out_latitude' => $request_array['latitude'],
                    'clock_out_longitude' => $request_array['longitude'],
                ]);
                    
                if ($attendance) {
                    // ✅ Insert Overtime
                    if ($overtime_minutes > 0) {
                        // Optional: delete existing OT
                        DB::table('xin_employee_overtime')->where([
                            'employee_id' => $emp_item,
                            'sales_order_id' =>  $sales_order_id,
                            'schedule_date' => $schedule_date
                        ])->delete();

                        DB::table('xin_employee_overtime')->insert([
                            'company_id' => $user->company_id,
                            'employee_id' => $emp_item,
                            'overtime_date' => $attendance_date,
                            'in_time' => $clock_in,
                            'out_time' => $clock_out,
                            'total_hours' => $overtime_str,
                            'status' => 1,
                            'job_order_id' => $job_order_id,
                            'sales_order_id' =>  $sales_order_id,
                            'schedule_date' => $schedule_date
                        ]);
                    }
                }
            }
        }

        return 1;
    }

    public static function get_latlong_api($postalcode)
    {
        $url = "https://www.onemap.gov.sg/api/common/elastic/search?searchVal=$postalcode&returnGeom=Y&getAddrDetails=Y&pageNum=1";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($ch);
        curl_close($ch);

        return json_decode($result);
    }

    public function image_delete(Request $request)
    {
        DB::beginTransaction();

        try {
            $image_id = $request->image_id;
            $image_type = $request->image_type;

            $photo = null;
            $filePath = null;
            $table = null;

            if ($image_type == "before") {
                $photo = DB::table('before_cleaning_photos')->where('id', $image_id)->first();
                $table = 'before_cleaning_photos';

                if ($photo) {
                    $filePath = public_path('/uploads/before_photos/' . $photo->before_photos);
                }
            } 
            elseif ($image_type == "after") {
                $photo = DB::table('after_cleaning_photos')->where('id', $image_id)->first();
                $table = 'after_cleaning_photos';

                if ($photo) {
                    $filePath = public_path('/uploads/after_photos/' . $photo->after_photos);
                }
            } 
            elseif ($image_type == "damage") {
                $photo = DB::table('damage_photos')->where('id', $image_id)->first();
                $table = 'damage_photos';

                if ($photo) {
                    $filePath = public_path('/uploads/damage_photos/' . $photo->damage_photos);
                }
            } 
            elseif ($image_type == "delivery") {
                $photo = DB::table('delivery_photos')->where('id', $image_id)->first();
                $table = 'delivery_photos';

                if ($photo) {
                    $filePath = public_path('/uploads/delivery_photos/' . $photo->delivery_photos);
                }
            }
            else {
                DB::rollBack();

                return response()->json([
                    'status' => 'failed',
                    'message' => 'Image type is required'
                ]);
            }

            if ($photo) {

                // Delete file
                if (!empty($filePath) && file_exists($filePath)) {
                    unlink($filePath);
                }

                // Delete DB record
                DB::table($table)->where('id', $image_id)->delete();

                // Log Entry
                LogController::store('job_order', $image_type . ' Image deleted', $image_id);

                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Image deleted successfully'
                ]);
            }
            else {
                DB::rollBack();
                
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Image not found'
                ]);
            }

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Image delete from edit Job details failed', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong',
                'error' => $e->getMessage() // optional (remove in production)
            ]);
        }
    }
}
