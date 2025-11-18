<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\ExamScheduleDetailsModel;

class ExamRoutineExport implements FromArray, WithHeadings, WithEvents
{
    protected $data;
    protected $rowCount;

    public function __construct($role_id, $examinationschedule_id,$university_program_id = null, $term_id = null, $program_id = null, $exclude_existing_data = null)
    {
        $client_id = Auth::user()->client_id;

        $this->data = ExamScheduleDetailsModel::join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'adm_tran_examination_schedule_details.examination_schedule_id')
            ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'adm_tran_examination_schedule_details.mst_courses_id')
            ->join('adm_mst_university_program_course as uc', 'uc.mst_courses_id', '=', 'mc.mst_courses_id')
            ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'uc.university_program_id')
            ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'uc.university_program_course_id')
            ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
            ->leftJoin('adm_tran_examination_schedule_slot as exs', 'exs.examination_schedule_details_id', '=', 'adm_tran_examination_schedule_details.examination_schedule_details_id')
            
            
            ->where('adm_tran_examination_schedule_details.examination_schedule_id', $examinationschedule_id);

            if($exclude_existing_data == 'y'){
                $this->data = $this->data->where(function ($query) {
                $query->whereNull('exs.examination_schedule_slot_id')
                      ->orWhere('exs.is_deleted', 'y');
                });
            }

            if($university_program_id){
                $this->data = $this->data->where('up.university_program_id', $university_program_id);
            }
            if($term_id){
                $this->data = $this->data->where('es.term_id', $term_id);
            }
            if($program_id){
                $this->data = $this->data->where('p.program_id', $program_id);
            }
            $this->data = $this->data->select(
                'es.schedule_title as schedule',
                DB::raw("GROUP_CONCAT(up.name SEPARATOR ', ') AS program"),
                'p.name as semester',
                'mc.course_name as course_name',
                'mc.course_code',
                't.term_name',
                'exs.examination_schedule_details_id'
            )
            ->groupBy('mc.mst_courses_id', 'es.schedule_title')
            ->get()
            ->map(function ($item) {
                return [
                    'schedule' => $item->schedule,
                    'program' => $item->program,
                    'semester' => $item->semester,
                    'course_name' => $item->course_name,
                    'course_code' => $item->course_code,
                    'term_name' => $item->term_name,
                    'start_date' => '',
                    'start_time' => '',
                    'duration' => '',
                ];
            })
            ->toArray();

            //dd($this->data);

        $this->rowCount = count($this->data) + 1;
    }

    public function array(): array
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Schedule',
            'Program',
            'Semester',
            'Paper',
            'Paper Code',
            'Term',
            'Start Date',
            'Start Time',
            'Duration (Minutes)',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $rowCount = $this->rowCount;

                //  Adjust column widths
                $sheet->getColumnDimension('A')->setWidth(20); // Schedule
                $sheet->getColumnDimension('B')->setWidth(25); // Program (reduced width)
                $sheet->getColumnDimension('C')->setAutoSize(true); // Semester
                $sheet->getColumnDimension('D')->setAutoSize(true); // Paper
                $sheet->getColumnDimension('E')->setAutoSize(true); // Paper code
                $sheet->getColumnDimension('F')->setAutoSize(true); // Term
                $sheet->getColumnDimension('G')->setWidth(15); // Start Date
                $sheet->getColumnDimension('H')->setWidth(15); // Start Time
                $sheet->getColumnDimension('I')->setWidth(15); // Duration

                //  Apply formats
                // Date format (E column)
                $sheet->getStyle("G2:G{$rowCount}")
                    ->getNumberFormat()
                    ->setFormatCode('dd-mm-yyyy');

                // Time format (F column)
                $sheet->getStyle("H2:H{$rowCount}")
                    ->getNumberFormat()
                    ->setFormatCode('hh:mm AM/PM');

                // Numeric format (G column)
                $sheet->getStyle("I2:I{$rowCount}")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_NUMBER);

                // Add numeric validation for Duration
                for ($i = 2; $i <= $rowCount; $i++) {
                    $cell = "I{$i}";
                    $validation = $sheet->getCell($cell)->getDataValidation();
                    $validation->setType(DataValidation::TYPE_DECIMAL);
                    $validation->setErrorStyle(DataValidation::STYLE_STOP);
                    $validation->setAllowBlank(true);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setErrorTitle('Invalid input');
                    $validation->setError('Please enter numeric value only.');
                    $validation->setPromptTitle('Allowed input');
                    $validation->setPrompt('Please enter duration in minutes.');
                }
            },
        ];
    }
}
