<?php
namespace App\Imports;

use App\Bulkimportdetail;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class Bulkimport implements ToModel,WithHeadingRow
{
    public function model(array $row)
    { //echo '<pre>';print_r($row);echo '</pre>';die;
        return new Bulkimportdetail([
            'bulk_import_header_id'=>99,
            'c1' => $row['c1'],
            'c2' => $row['c2'],
            'c3' => $row['c3'],
            'c4' => $row['c4'],
            'c5' => $row['c5'],
            'c6' => $row['c6'],
            'c7' => $row['c7'],
            'c8' => $row['c8'],
            'c9' => $row['c9'],
            // Add more columns as needed
        ]);
    }
}
