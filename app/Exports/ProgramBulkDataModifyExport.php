<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

use App\RoleModel;
use App\Course;
use App\User;
use App\SectionModel;
use App\Terms;
use DB;
use Auth;

use App\ProgramModel;
use App\UniversityProgramModel;


class ProgramBulkDataModifyExport implements FromCollection,WithHeadings,WithEvents
{
    protected  $users;
    protected  $selects;

    protected $prefield;
    protected  $row_count;
    protected  $column_count;

    protected $courses_id;

    protected $section_name;



    public function __construct($slug)
    {
        //dd($academic_struct_id);
        $client_id=Auth::user()->client_id; 

        $programs = UniversityProgramModel::leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->leftJoin('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
        ->leftJoin('adm_mst_program as amp', 'amp.program_id', 'adm_mst_university_program.duration')
        ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id', 'adm_mst_university_program.degree_type_id')
          ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id);

          $programs = $programs->select(['adm_mst_university_program.university_program_id','adm_mst_university_program.name', 'adm_mst_university_program.code', 'adm_mst_university_program.description', 'adm_mst_university_program.erp_id','as.name as department', 'adm_mst_university_program.is_active','a.name as award_name','amp.name as duration', 'dt.name as degree_type_name']);


        $programs = $programs->get();
        $this->programs=$programs;

        $selects=[  //selects should have column_name and options
         
         ['columns_name'=>'J','options'=>array('Yes')],
          
        ];

        $this->selects=$selects;

        // dd($programs);

        //$this->row_count=100;//number of rows that will have the dropdown
        //$this->column_count=8;//number of columns to be auto sized
    }

    public function collection()
    {
        
        $formatted = [];
        foreach ($this->programs as $row){
            $formatted[] = [                
                $row->department ?? '',
                $row->name ?? '',
                $row->award_name ?? '',
                $row->degree_type_name ?? '',
                $row->code ?? '',
                $row->duration ?? '',
                $row->description ?? '',
                $row->erp_id ?? '',
                $row->university_program_id ?? '',
            ];
        }

        return collect($formatted);
    }

    public function headings(): array
    {
        return [            
            'Department',
            'Program Name',
            'Level Of Study',
            'Degree Type',
            'Code',
            'Duration',
            'Description',
            'erp_id',
            'Program Id',
            'Delete',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // Auto-size columns
                $column_count = 10;
                for ($i = 1; $i <= $column_count; $i++) {
                    $column = Coordinate::stringFromColumnIndex($i);
                    $event->sheet->getColumnDimension($column)->setAutoSize(true);
                }

                // Format DOB column
                $dateColumn = 'G'; // 7th column
                $event->sheet->getStyle("{$dateColumn}2")
                    ->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                $event->sheet->getStyle("{$dateColumn}2")
                    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);


                // ================================
                // Add dropdown to "Delete" column
                // ================================
                $deleteColumn = 'J'; // 10 column
                $startRow = 2;
                $endRow = count($this->programs) + 1; // +1 for header row

                for ($row = $startRow; $row <= $endRow; $row++) {
                    $validation = $sheet->getCell("{$deleteColumn}{$row}")->getDataValidation();
                    $validation->setType(DataValidation::TYPE_LIST);
                    $validation->setErrorStyle(DataValidation::STYLE_STOP);
                    $validation->setAllowBlank(true);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setShowDropDown(true);
                    $validation->setFormula1('"Yes"');
                }
            },
        ];
    }

    
}