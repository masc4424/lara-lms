<?php
namespace App\Imports;

use DB;
use App\Bulkimportdetail;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class Bulkimport implements ToModel,WithHeadingRow
{
    public function model(array $row)
    { 
        $per_info=DB::table('adm_tran_bulk_import_header')->orderBy('bulk_import_header_id','DESC')->first();
        $bulk_import_header_id=$per_info->bulk_import_header_id;


        if($per_info->module_name == 'staff')
        {

            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['first_name']),
                'c2' => trim($row['middle_name']),
                'c3' => trim($row['last_name']),
                'c4' => trim($row['gender']),
                'c5' => trim($row['email']),
                'c6' => trim($row['mobile']),
                'c7' => date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date_of_birth']),'Y-m-d'),
                'c8' => trim($row['role']),
                'c9' => trim($row['employee_id']),
                //'rand_upload_lock'=> rand()
                // Add more columns as needed
            ]);

        }
        else if($per_info->module_name == 'teacher')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['first_name']),
            'c2' => trim($row['middle_name']),
            'c3' => trim($row['last_name']),
            'c4' => trim($row['gender']),
            'c5' => trim($row['email']),
            'c6' => trim($row['mobile']),
            'c7' => date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date_of_birth']),'Y-m-d'),
            
            'c9' => trim($row['employee_id']),
            //'rand_upload_lock'=> rand()
            // Add more columns as needed
            ]);


        }

        else if($per_info->module_name == 'student')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['first_name']),
            'c2' => trim($row['middle_name']),
            'c3' => trim($row['last_name']),
            'c4' => trim($row['gender']),
            'c5' => trim($row['email']),
            'c6' => trim($row['mobile']),
            'c7' => date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date_of_birth']),'Y-m-d'),
            
            'c8' => trim($row['program']),
            'c9' => trim($row['admission_term']),
            //'rand_upload_lock'=> rand()
            // Add more columns as needed
            ]);


        }

        else if($per_info->module_name == 'program')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['program_name']),
            'c2' => trim($row['description']),
            
            //'rand_upload_lock'=> rand()
            // Add more columns as needed
            ]);


        }

        else if($per_info->module_name == 'course_master')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['course_title']),
            'c2' => trim($row['course_code']),
            'c3' => trim($row['course_credits']),
            'c4' => trim($row['acadamic_structure']),
            'c5' => trim($row['level']),
            'c6' => trim($row['template']),
            
            //'rand_upload_lock'=> rand()
            // Add more columns as needed
            ]);


        }

        

        
        
    }



}
