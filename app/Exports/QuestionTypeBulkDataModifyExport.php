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

class QuestionTypeBulkDataModifyExport implements FromCollection, WithHeadings, WithEvents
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


       $this->mst_question_type = DB::table('adm_mst_question_type_label as qtl')
       ->join('adm_mst_question_type as qt','qt.question_type_id','qtl.question_type_id')
       ->where('qtl.client_id',$client_id)
       ->orderBy('qtl.question_type_label_id')
       ->get([
                'qtl.question_type_label_id',
                'qtl.name as question_type_label_name',
                'qt.name as question_type_name',
                'qtl.description as question_type_label_description',
                'qtl.hint_text as question_type_label_hint_text',
                'qtl.is_numeric_or_single_word as question_type_label_is_numeric_or_single_word',
                'qtl.erp_id as question_type_label_erp_id',
            ]);
        
       

        $selects=[  //selects should have column_name and options
         
            ['columns_name'=>'H','options'=>array('Yes')],
          
        ];

        $this->selects=$selects;

        $this->row_count = 100;
        $this->column_count = 11;
    }

    public function collection()
    {
        $formatted = [];
      foreach ($this->mst_question_type as $row){
        $formatted[] = [
            $row->question_type_label_id ?? '',
            $row->question_type_label_name ?? '',
            $row->question_type_name ?? '',
            $row->question_type_label_description ?? '',
            $row->question_type_label_hint_text ?? '',
            $row->question_type_label_is_numeric_or_single_word ?? '',
            $row->question_type_label_erp_id ?? '',
        ];
      }

      return collect($formatted);
    }

    public function headings(): array
    {
      return [
        'Question Type Id',
        'Name',
        'Question Type Group',
        'Description',
        'Hint Text',
        'Is Numeric or Single Word',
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
                $deleteColumn = 'H'; // 8th column
                $startRow = 2;
                $endRow = count($this->mst_question_type) + 1; // +1 for header row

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
