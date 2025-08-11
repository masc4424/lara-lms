<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use App\AwardModel as Award;
use App\DegreeTypeModel as DegreeType;
use App\AcademicStructModel;
use App\User;
use DB;
use Auth;
use App\SectionModel;

class SectionBulkDataModifyExport implements FromCollection, WithHeadings, WithEvents
{
    protected $selects;
    protected $row_count;
    protected $column_count;
    protected $department_array;
    protected $semester_details_arr;

    protected $degree_types_arr;

    public function __construct($slug)
    {
      $client_id = Auth::user()->client_id;

      $this->section = SectionModel::where('adm_mst_section.client_id', Auth::user()->client_id)
        ->join('adm_tran_academic_struct', 'adm_mst_section.academic_struct_id', '=', 'adm_tran_academic_struct.academic_struct_id')
        ->select('adm_mst_section.*', 'adm_tran_academic_struct.name as academic_struct_name')
        ->get();


        $selects=[  //selects should have column_name and options
         
            ['columns_name'=>'E','options'=>array('Yes')],
          
        ];

        $this->selects=$selects;

      // $this->row_count = 100;
      // $this->column_count = 11;
    }

    public function collection()
    {
      $formatted = [];
      foreach ($this->section as $row){
        $formatted[] = [
            $row->section_id ?? '',
            $row->name ?? '',
            $row->academic_struct_name ?? '',
            $row->erp_id ?? '',
        ];
      }

      return collect($formatted);
    }

    public function headings(): array
    {
        return [
            'Section Id',
            'Name',
            'Account',
            'Erp Id',
            'Delete',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $row_count = $this->row_count;
                $column_count = $this->column_count;

                // Add department list to a new sheet and create named range
             //   $this->addNamedRange($event->sheet->getDelegate(), 'DepartmentList', $this->department_array);

             //   $this->addNamedRange($event->sheet->getDelegate(), 'SemesterList', $this->semester_details_arr);

             //   $this->addNamedRange($event->sheet->getDelegate(), 'DereeType', $this->degree_types_arr);

                foreach ($this->selects as $select) {
                    $drop_column = $select['columns_name'];
                    $options = $select['options'];

                    // Set dropdown list for first data row
                    $validation = $event->sheet->getCell("{$drop_column}2")->getDataValidation();
                    $validation->setType(DataValidation::TYPE_LIST);
                    $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
                    $validation->setAllowBlank(false);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setShowDropDown(true);
                    $validation->setErrorTitle('Input error');
                    $validation->setError('Value is not in list.');
                    $validation->setPromptTitle('Pick from list');
                    $validation->setPrompt('Please pick a value from the drop-down list.');
                    if (is_array($options)) {
                        $validation->setFormula1(sprintf('"%s"', implode(',', $options)));
                    } else {
                        $validation->setFormula1(sprintf('=%s', $options)); // Using named range
                    }

                    // Clone validation to remaining rows
                    for ($i = 3; $i <= $row_count; $i++) {
                        $event->sheet->getCell("{$drop_column}{$i}")->setDataValidation(clone $validation);
                    }
                }

                // Set columns to autosize
                for ($i = 1; $i <= $column_count; $i++) {
                    $column = Coordinate::stringFromColumnIndex($i);
                    $event->sheet->getColumnDimension($column)->setAutoSize(true);
                }

                // ================================
                // Add dropdown to "Delete" column
                // ================================
                $deleteColumn = 'E'; // 5th column
                $startRow = 2;
                $endRow = count($this->section) + 1; // +1 for header row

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

    private function addNamedRange(Worksheet $worksheet, $name, $data)
    {
        $spreadsheet = $worksheet->getParent();
        $newSheet = $spreadsheet->createSheet();
        $newSheet->setTitle('DataLists');

        // Add data to the new sheet
        foreach ($data as $index => $item) {
            $newSheet->setCellValue('A' . ($index + 1), $item);
        }

        // Define the named range
        $spreadsheet->addNamedRange(
            new \PhpOffice\PhpSpreadsheet\NamedRange(
                $name,
                $newSheet,
                '$A$1:$A$' . count($data)
            )
        );
    }
}
