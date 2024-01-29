<?php
namespace App\Imports;

use DB;
use App\Bulkimportdetail;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class Bulkimport implements ToModel,WithHeadingRow
{
    public function model(array $row)
    { 
        $bulk_import_header_id=DB::table('adm_tran_bulk_import_header')->max('bulk_import_header_id');
        $bulk_import_header_id=$bulk_import_header_id;
        return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => $row['first_name'],
            'c2' => $row['middle_name'],
            'c3' => $row['last_name'],
            'c4' => $row['gender'],
            'c5' => $row['email'],
            'c6' => $row['mobile'],
            'c7' => $row['date_of_birth'],
            'c8' => $row['role'],
            'c9' => $row['employee_id'],
            // Add more columns as needed
        ]);
    }



}
