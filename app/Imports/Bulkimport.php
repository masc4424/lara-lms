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
        $bulk_import_header_id=DB::table('adm_tran_bulk_import_header')->max('bulk_import_header_id');
        $bulk_import_header_id=$bulk_import_header_id;
        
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
            'rand_upload_lock'=> rand()
            // Add more columns as needed
        ]);
    }



}
