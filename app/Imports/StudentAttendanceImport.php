<?php
namespace App\Imports;

use App\Bulkimportdetail;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentAttendanceImport implements ToCollection, WithHeadingRow
{
    protected $bulk_import_header_id;

    public function __construct($bulk_import_header_id)
    {
        $this->bulk_import_header_id = $bulk_import_header_id;
    }

    public function collection(Collection $rows)
    {
        $dataset = [];

        // Step 1: Row 2 = dates
        $dateRow = $rows[0]->toArray(); // Excel row 2, keys: r1,r2,...

        // Step 2: From row 3 onward = students
        foreach ($rows->skip(1) as $row) {
            $row = $row->toArray();

            $name  = trim($row['name'] ?? '');
            $email = trim($row['email'] ?? '');

            if (!$name || !$email) continue; // skip empty rows

            // Loop through R1-R40
            for ($i = 1; $i <= 40; $i++) {
                $col = 'r'.$i;

                $date   = $dateRow[$col] ?? null;
                $status = $row[$col] ?? null;

                // Skip if no date
                if (!$date) continue;

                $dataset[] = [
                    'bulk_import_header_id'=> $this->bulk_import_header_id,
                    'c1' => $name,
                    'c2' => $email,
                    'c3' => $date,
                    'c4' => $status
                ];

                // return new Bulkimportdetail([
                //     'bulk_import_header_id'=> $this->bulk_import_header_id,
                //     'c1' => $name,
                //     'c2' => $email,
                //     'c3' => $date,
                //     'c4' => $status
                // ]);

            }
        }
        
        //dd($dataset);
        // Optional: Insert into DB
         Bulkimportdetail::insert($dataset);

        //return $dataset; // for debugging or further processing
    }

}

?>