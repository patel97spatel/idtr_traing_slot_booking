<?php
namespace App\Http\Controllers\ImportController;
  
use App\Http\Controllers\Controller;
use App\Models\Wing;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Models\Retailer;
use App\Models\Distributor;
use App\Models\RetailerDetails;

use App\Mail\sendEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Storage;
use DB;
class MasterImportController extends Controller
{  
    private $rows = [];
    private $status_code= 200;
    
    public function importmasterdata(Request $request)
    {
        $aa=ucfirst($request->master);
        $model = "App\Models\\{$aa}";
        $path = $request->file('file')->getRealPath();
        $records = array_map('str_getcsv', file($path));
        //print_r($records);exit;
        if (! count($records) > 0) {
            return back()->with(["status" => $this->status_code,"code" => 1, "success" => false, "msg" => "No Records Found!"]);
        }
        // Get field names from header column
        $fields = array_map('strtolower', $records[0]);
//echo count($fields); exit;
        // Remove the header column
        array_shift($records);

        foreach ($records as $record) {
            if (count($fields) != count($record)) {
                return back()->with(["status" => $this->status_code,"code" => 1, "success" => false, "msg" => "Invalid data!"]);
            }

            // Decode unwanted html entities
            $record =  array_map("html_entity_decode", $record);

            // Set the field name as key
            $record = array_combine($fields, $record);
            // Get the clean data
            $this->rows[] = $this->clear_encoding_str($record);
        }
        
        foreach ($this->rows as $data) {
           // print_r($data); exit;
            $model::create($data);
        }

        return back()->with(["status" => $this->status_code,"code" => 1, "success" => true, "msg" => "$aa list uploaded successfully!"]);
    }
    
    private function clear_encoding_str($value)
    {
        if (is_array($value)) {
            $clean = [];
            foreach ($value as $key => $val) {
                $clean[$key] = mb_convert_encoding($val, 'UTF-8', 'UTF-8');
            }
            return $clean;
        }
        return mb_convert_encoding($value, 'UTF-8', 'UTF-8');
    }
    
    public function importUpdateMasterData(Request $request)
    {
        $aa=ucfirst($request->master);
        $model = "App\Models\\{$aa}";
        $path = $request->file('file')->getRealPath();
        $records = array_map('str_getcsv', file($path));
        //print_r($records);exit;
        if (! count($records) > 0) {
            return back()->with(["status" => $this->status_code,"code" => 1, "success" => false, "msg" => "No Records Found!"]);
        }
        // Get field names from header column
        $fields = array_map('strtolower', $records[0]);

        // Remove the header column
        array_shift($records);

        foreach ($records as $record) {
            if (count($fields) != count($record)) {
                return back()->with(["status" => $this->status_code,"code" => 1, "success" => false, "msg" => "Invalid data!"]);
            }

            // Decode unwanted html entities
            $record =  array_map("html_entity_decode", $record);

            // Set the field name as key
            $record = array_combine($fields, $record);
            
            // Get the clean data
            $this->rows[] = $this->clear_encoding_str($record);
        }
        if(!empty($this->rows))
            {
                foreach($this->rows as $kk=>$rec)
                {
                    $wing=Wing::where("wing_name",$rec['wing'])->pluck("id")->first();
                    $wings[$rec['id']]=$wing;
                }
            }
            
        foreach ($wings as $k=>$data) {
            $model::where("id",$k)->update(array("wing"=>$data));
        }

        return back()->with(["status" => $this->status_code,"code" => 1, "success" => true, "msg" => "$aa list uploaded successfully!"]);
    }
    
    
    /*approved retailer import*/
    public function importRetailer(Request $request)
    {
        $aa=ucfirst($request->master);
        $model = "App\Models\\{$aa}";
        $path = $request->file('file')->getRealPath();
        
        //$file = public_path('file/test.csv');
        $customerArr = $this->csvToArray($path);
        if(!empty($customerArr))
        {
            foreach($customerArr as $k=>$val)
            {
                $retailer[$k]["requested_by"]=$val['requested_by'];
                if(isset($val['retailer_photo']))
                $retailer[$k]["retailer_photo"]=$val['retailer_photo'];
                if(isset($val['retail_store_photo']))
                $retailer[$k]["retail_store_photo"]=$val['retail_store_photo'];
                $retailer[$k]["distributor"]=$val['distributor'];
                $retailer[$k]["sub-distributor"]=$val['sub-distributor'];
                $retailer[$k]["retailer_shop_name"]=$val['retailer_shop_name'];
                $retailer[$k]["retailer_name"]=$val['retailer_name'];
                $retailer[$k]["retailer_type"]=$val['retailer_type'];
                $retailer[$k]["whatsapp"]=$val['whatsapp'];
                $retailer[$k]["mobile_phone"]=$val['mobile_phone'];
                $retailer[$k]["aadhar"]=encryptIt($val['aadhar']);
                if(isset($val['upload_aadhar_card']))
                $retailer[$k]["upload_aadhar_card"]=$val['upload_aadhar_card'];
                else
                $retailer[$k]["upload_aadhar_card"]="";
                $retailer[$k]["created_at"]=date("Y-m-d H:i:s",strtotime($val['created_at']));
                $retailer[$k]["updated_at"]=date("Y-m-d H:i:s");
                $retailer[$k]["type"]='uploaded';
                $retailer[$k]["status"]=2;
                $retailer[$k]["approved_by_asm"]=$val['approved_by_asm'];
                $retailer[$k]["approved_by_asm_date"]=date("Y-m-d H:i:s",strtotime($val['approved_by_asm_date']));
                $retailer[$k]["approved_by_zsm"]=$val['approved_by_zsm'];
                $retailer[$k]["approved_by_zsm_date"]=date("Y-m-d H:i:s",strtotime($val['approved_by_zsm_date']));
                $retailer[$k]["approved_by_manager"]=$val['approved_by_manager'];
                $retailer[$k]["approved_by_manager_date"]=date("Y-m-d H:i:s",strtotime($val['approved_by_manager_date']));
               $retailerDetail[$k]["building"]=$val['building'];
               $retailerDetail[$k]["room"]=$val['room'];
               $retailerDetail[$k]["floor"]=$val['floor'];
               $retailerDetail[$k]["street_2"]=$val['street_2'];
               $retailerDetail[$k]["street_3"]=$val['street_3'];
               $retailerDetail[$k]["street_house_no"]=$val['street_house_no'];
               $retailerDetail[$k]["street_4"]=$val['street_4'];
               $retailerDetail[$k]["land_mark"]=$val['land_mark'];
               $retailerDetail[$k]["police_station"]=$val['police_station'];
               $retailerDetail[$k]["district"]=$val['district'];
               $retailerDetail[$k]["postal_code"]=$val['postal_code'];
               $retailerDetail[$k]["city"]=$val['city'];
               $retailerDetail[$k]["state"]=$val['state'];
               $retailerDetail[$k]["e-mail"]=$val['e-mail'];
               $retailerDetail[$k]["pan"]=encryptIt($val['pan']);
               $retailerDetail[$k]["gstn"]=encryptIt($val['gstn']);
               $retailerDetail[$k]["bank_name"]=$val['bank_name'];
               $retailerDetail[$k]["bank_acct_no"]=encryptIt($val['bank_acct_no']);
               $retailerDetail[$k]["ifsc_code"]=$val['ifsc_code'];
               $retailerDetail[$k]["branch_name"]=$val['branch_name'];
               if(isset($val['upload_bank_passbook']))
               $retailerDetail[$k]["upload_bank_passbook"]=$val['upload_bank_passbook'];
               if(isset($val['upload_inspection_data']))
               $retailerDetail[$k]["upload_inspection_data"]=$val['upload_inspection_data'];
            }
        }
        if(!empty($retailer))
        {
            foreach($retailer as $i=>$ret)
            {
                 $ret["retailer_code"]=retailerCode();
                $retailerDetail[$i]['retailer_id'] = Retailer::insertGetId($ret);
                $create=RetailerDetails::insertGetId($retailerDetail[$i]);
            }
        }
        if($create)
         return back()->with(["status" => $this->status_code,"code" => 1, "success" => true, "msg" => "$aa list uploaded successfully!"]); 
         else
         return back()->with(["status" => $this->status_code,"code" => 0, "success" => false, "msg" => "$aa list upload failed!"]); 
    }
    /*convert csv to array */
    function csvToArray($filename = '', $delimiter = ',')
    {
        if (!file_exists($filename) || !is_readable($filename))
            return false;
    
        $header = null;
        $data = array();
        if (($handle = fopen($filename, 'r')) !== false)
        {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false)
            {
                if (!$header)
                    $header = $row;
                else
                    $data[] = array_combine($header, $row);
            }
            fclose($handle);
        }
    
        return $data;
    }

}
?>