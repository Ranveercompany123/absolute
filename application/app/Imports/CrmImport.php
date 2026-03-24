<?php

namespace App\Imports;

use App\Models\AdditionalContact;
use App\Models\AdditionalInfo;
use App\Models\BillingAddress;
use App\Models\CompanyInfo;
use App\Models\ConstantSetting;
use App\Models\Crm;
use App\Models\LanguageSpoken;
use App\Models\Payment;
use App\Models\PaymentTerms;
use App\Models\ServiceAddress;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CrmImport implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $collection
    */

    protected $errorLogPath = null;

    public function collection(Collection $rows)
    {
        // dd($rows);

        $user_id = Auth::user()->id;

        $errors = [];

        foreach ($rows as $key => $row) 
        {
            try 
            {
                if (!empty($row['customer_type']) && !empty($row['saluation']) && !empty($row['customer_name']) && !empty($row['contact_number']) && !empty($row['language_spoken']) && !empty($row['pi_name']) && !empty($row['pi_contact_no']) && !empty($row['postal_code']) && !empty($row['address']) && !empty($row['unit_no']) && !empty($row['zone']) && !empty($row['territory']))
                {
                    $ConstantSetting = ConstantSetting::where('salutation_name', trim($row['saluation']))->first();               
                    $LanguageSpoken = LanguageSpoken::where('language_name', trim($row['language_spoken']))->first();
                    $PaymentTerms = PaymentTerms::where('payment_terms', 'cash on delivery')->first();
                    
                    if(trim($row['customer_type']) == "commercial_customer_type")
                    {
                        if (!empty($row['company_name']))
                        {      
                            $crm_exist = Crm::where('mobile_number', trim($row['contact_number']))->first();

                            if ($crm_exist) 
                            {
                                // If the customer already exists, update the existing record
                                $customer = $crm_exist;
                                $update_status = true;
                            } 
                            else 
                            {
                                // If the customer does not exist, create a new record
                                $customer = new Crm();
                                $update_status = false;
                            }                          

                            // Set or update the customer details
                            $customer->customer_type = trim($row['customer_type']) ?? '';
                            $customer->customer_name = trim($row['customer_name']) ?? '';
                            $customer->saluation = $ConstantSetting->id ?? '';
                            $customer->individual_company_name = trim($row['company_name']) ?? '';
                            $customer->mobile_number = trim($row['contact_number']);
                            $customer->created_by = $user_id;
                            $customer->email = trim($row['email']);
                            $customer->status = 1;
                            $customer->language_spoken = $LanguageSpoken->id ?? '';
                            $customer->payment_terms = $PaymentTerms->id ?? '';
                            $customer->pending_invoice_limit = 4;

                            $customer->save();

                            // company info start

                            if(CompanyInfo::where('customer_id', $customer->id)->exists())
                            {
                                $companyInfo = CompanyInfo::where('customer_id', $customer->id)->first();
                            }
                            else
                            {
                                $companyInfo = new CompanyInfo();
                            }

                            $companyInfo->customer_id = $customer->id;
                            $companyInfo->mobile_no = trim($row['contact_number']);
                            $companyInfo->email = trim($row['email']);
                            $companyInfo->contact_name = trim($row['customer_name']) ?? '';
                            $companyInfo->created_at = Carbon::now();
                            $companyInfo->updated_at = Carbon::now();
                            $companyInfo->save();

                            // company info end

                            // additional info start

                            if(AdditionalInfo::where('customer_id', $customer->id)->exists())
                            {
                                $additionalInfo = AdditionalInfo::where('customer_id', $customer->id)->first();
                            }
                            else
                            {
                                $additionalInfo = new AdditionalInfo();
                            }

                            $additionalInfo->customer_id = $customer->id;
                            $additionalInfo->payment_terms = $PaymentTerms->id ?? '';
                            $additionalInfo->created_at = Carbon::now();
                            $additionalInfo->updated_at = Carbon::now();
                            $additionalInfo->save();

                            // additional info end

                            // additional contact start

                            if($update_status == false)
                            {
                                AdditionalContact::insert([
                                    'customer_id' => $customer->id,
                                    'created_at' => Carbon::now(),
                                    'updated_at' => Carbon::now(),
                                ]);
                            }                

                            // additional contact end

                            // billing address start

                            BillingAddress::insert([
                                'customer_id' => $customer->id,
                                'postal_code' => trim($row['postal_code']) ?? '',
                                'person_incharge_name' => trim($row['pi_name']) ?? '',
                                'contact_no' => trim($row['pi_contact_no']) ?? '',
                                'address' => trim($row['address']) ?? '',
                                'unit_number' => trim($row['unit_no']) ?? '',
                                'zone' => trim($row['zone']) ?? '',
                                'email' => trim($row['pi_email']) ?? '',
                            ]);

                            // billing address end

                            // service address start
        
                            ServiceAddress::insert([
                                'customer_id' => $customer->id,
                                'postal_code' => trim($row['postal_code']) ?? '',
                                'address' => trim($row['address']) ?? '',
                                'unit_number' => trim($row['unit_no']) ?? '',
                                'contact_no' => trim($row['pi_contact_no']) ?? '',
                                'email_id' => trim($row['pi_email']) ?? '',
                                'person_incharge_name' => trim($row['pi_name']) ?? '',
                                'territory' => trim($row['territory']) ?? '',
                                'zone' => trim($row['zone']) ?? '',
                                'default_address' => 1,
                            ]);

                            // service address end
                        }
                    }
                    else if(trim($row['customer_type']) == "residential_customer_type")
                    {                       
                        $crm_exist = Crm::where('mobile_number', trim($row['contact_number']))->first();

                        if ($crm_exist) 
                        {
                            // If the customer already exists, update the existing record
                            $customer = $crm_exist;
                            $update_status = true;
                        } 
                        else 
                        {
                            // If the customer does not exist, create a new record
                            $customer = new Crm();
                            $update_status = false;
                        }                          

                        // Set or update the customer details
                        $customer->customer_type = trim($row['customer_type']) ?? '';
                        $customer->customer_name = trim($row['customer_name']) ?? '';
                        $customer->saluation = $ConstantSetting->id ?? '';
                        $customer->mobile_number = trim($row['contact_number']);
                        $customer->created_by = $user_id;
                        $customer->email = trim($row['email']);
                        $customer->status = 1;
                        $customer->language_spoken = $LanguageSpoken->id ?? '';
                        $customer->payment_terms = $PaymentTerms->id ?? '';

                        $customer->save();

                        // additional info start

                        if(AdditionalInfo::where('customer_id', $customer->id)->exists())
                        {
                            $additionalInfo = AdditionalInfo::where('customer_id', $customer->id)->first();
                        }
                        else
                        {
                            $additionalInfo = new AdditionalInfo();
                        }

                        $additionalInfo->customer_id = $customer->id;
                        $additionalInfo->payment_terms = $PaymentTerms->id ?? '';
                        $additionalInfo->created_at = Carbon::now();
                        $additionalInfo->updated_at = Carbon::now();
                        $additionalInfo->save();

                        // additional info end

                        // additional contact start

                        if($update_status == false)
                        {
                            AdditionalContact::insert([
                                'customer_id' => $customer->id,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                            ]);
                        }    

                        // additional contact end

                        // billing address start

                        BillingAddress::insert([
                            'customer_id' => $customer->id,
                            'postal_code' => trim($row['postal_code']) ?? '',
                            'person_incharge_name' => trim($row['pi_name']) ?? '',
                            'contact_no' => trim($row['pi_contact_no']) ?? '',
                            'address' => trim($row['address']) ?? '',
                            'unit_number' => trim($row['unit_no']) ?? '',
                            'zone' => trim($row['zone']) ?? '',
                            'email' => trim($row['pi_email']) ?? '',
                        ]);

                        // billing address end

                        // service address start

                        ServiceAddress::insert([
                            'customer_id' => $customer->id,
                            'postal_code' => trim($row['postal_code']) ?? '',
                            'address' => trim($row['address']) ?? '',
                            'unit_number' => trim($row['unit_no']) ?? '',
                            'contact_no' => trim($row['pi_contact_no']) ?? '',
                            'email_id' => trim($row['pi_email']) ?? '',
                            'person_incharge_name' => trim($row['pi_name']) ?? '',
                            'territory' => trim($row['territory']) ?? '',
                            'zone' => trim($row['zone']) ?? '',
                            'default_address' => 1,
                        ]);

                        // service address end
                    }
                }
                else
                {
                    $errors[] = "Row " . ($key + 1) . " (Name: {$row['customer_name']}, Contact: {$row['contact_number']}) is Missing required fields.";
                }
            } 
            catch (\Exception $e) 
            {
                $errors[] = "Row " . ($key + 1) . " (Name: {$row['customer_name']}, Contact: {$row['contact_number']}) failed: " . $e->getMessage();
            }
        }

        // dd($errors);

        // If errors exist, save to file
        if (count($errors) > 0) 
        {
            $directory = public_path('error_logs');

            if (!file_exists($directory)) 
            {
                mkdir($directory, 0755, true);
            }

            $filename = 'customer_upload_errors_' . Carbon::now()->format('Y-m-d_H-i-s') . '.txt';
            $path = $directory . '/' . $filename;

            file_put_contents($path, implode("\n", $errors));

            $this->errorLogPath = asset('application/public/error_logs/' . $filename);
        }
    }

    public function getErrorLog()
    {
        return $this->errorLogPath;
    }
}
