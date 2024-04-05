<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

use App\Exports\DataForExport;

use App\RoleModel;
use DB;
use Auth;

class ExamAttendanceUploadExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;
    protected  $row_count;
    protected  $column_count;

    public function __construct($program_id)
    {
     
        $client_id=Auth::user()->client_id;

        $gender_rs = DB::table('adm_mst_gender as t1')
        ->select('t1.name','t1.gender_id','t1.client_id','t1.is_active')
        ->where('t1.client_id',$client_id)
        ->get();

        if(!empty($gender_rs))
        {
            foreach($gender_rs as $data)
            { 
               $selects[]=[$data->gender_id, $data->name, $data->client_id, $data->is_active];
            }
        }

        $this->selects=$selects;
    }

    public function collection()
    {
        return collect([]);
    }


    public function headings(): array
    {
        return [
            'Student Roll Number',
            'Student Mail ID',
            'Student Name',
            'Absent status',           
        ];
    }


    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            // handle by a closure.
            AfterSheet::class => function(AfterSheet $event) {
                $dataForExport = new DataForExport($this->selects);
                // Add data to the sheet
                $event->sheet->fromArray($dataForExport, null, 'A1', true);
            },
        ];
    }
}