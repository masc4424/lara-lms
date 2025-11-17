<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\NamedRange;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\ExamScheduleDetailsModel;
use App\Models\VenueModel;

class SeatMatrixExport implements FromArray, WithHeadings, WithEvents
{
    protected $data;
    protected $rowCount;
    protected $venues;

    public function __construct($role_id, $examinationschedule_id, $university_program_id = null, $term_id = null, $program_id = null)
    {
        $client_id = Auth::user()->client_id;

        // ✅ Get Venue List
        $this->venues = VenueModel::from('adm_tran_venue as v')
            ->join('adm_mst_venue_type as vt', function ($join) {
                $join->on('vt.venue_type_id', '=', 'v.venue_type_id')
                    ->where('vt.is_room', '=', 'y');
            })
            ->where('v.client_id', $client_id)
            ->pluck('v.name')
            ->toArray();

        // ✅ Main data
        $this->data = ExamScheduleDetailsModel::join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'adm_tran_examination_schedule_details.examination_schedule_id')
            ->join('adm_trn_term as t', 't.term_id', '=', 'es.term_id')
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'adm_tran_examination_schedule_details.mst_courses_id')
            ->join('adm_mst_university_program_course as uc', 'uc.mst_courses_id', '=', 'mc.mst_courses_id')
            ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'uc.university_program_id')
            ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'uc.university_program_course_id')
            ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
            ->select(
                'es.schedule_title as schedule',
                DB::raw("GROUP_CONCAT(up.name SEPARATOR ', ') AS program"),
                'p.name as semester',
                'mc.course_name as course_name',
                'mc.course_code',
                't.term_name'
            )
            ->where('adm_tran_examination_schedule_details.examination_schedule_id', $examinationschedule_id);

            if($university_program_id){
                $this->data = $this->data->where('up.university_program_id', $university_program_id);
            }
            if($term_id){
                $this->data = $this->data->where('es.term_id', $term_id);
            }
            if($program_id){
                $this->data = $this->data->where('p.program_id', $program_id);
            }

            $this->data = $this->data->groupBy('mc.mst_courses_id', 'es.schedule_title', 'p.name')
            ->get()
            ->map(function ($item) {
                return [
                    'schedule' => $item->schedule,
                    'program' => $item->program,
                    'semester' => $item->semester,
                    'course_name' => $item->course_name,
                    'course_code' => $item->course_code,
                    'term_name' => $item->term_name,
                    'room_1' => '',
                    'student_1' => '',
                    'room_2' => '',
                    'student_2' => '',
                    'room_3' => '',
                    'student_3' => '',
                    'room_4' => '',
                    'student_4' => '',
                    'room_5' => '',
                    'student_5' => '',
                ];
            })
            ->toArray();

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
            'Room Allocation 1',
            'Number Of Student (Room 1)',
            'Room Allocation 2',
            'Number Of Student (Room 2)',
            'Room Allocation 3',
            'Number Of Student (Room 3)',
            'Room Allocation 4',
            'Number Of Student (Room 4)',
            'Room Allocation 5',
            'Number Of Student (Room 5)',
        ];
    }

    public function registerEvents(): array
{
    return [
        AfterSheet::class => function (AfterSheet $event) {

            $sheet = $event->sheet->getDelegate();
            $spreadsheet = $sheet->getParent();
            $rowCount = $this->rowCount;
            $venues = $this->venues; // array of names

            // Create (or reuse) Venues sheet and populate A1:A{n} ---
            // Remove existing sheet named 'Venues' if exists to avoid duplicates
            if ($spreadsheet->sheetNameExists('Venues')) {
                $index = $spreadsheet->getIndex($spreadsheet->getSheetByName('Venues'));
                $spreadsheet->removeSheetByIndex($index);
            }

            $venueSheet = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($spreadsheet, 'Venues');
            $spreadsheet->addSheet($venueSheet);

            $r = 1;
            foreach ($venues as $vname) {
                $venueSheet->setCellValue("A{$r}", $vname);
                $r++;
            }

            $venueCount = count($venues);
            if ($venueCount === 0) {
                // Avoid invalid range if no venues
                $rangeRef = "''"; // empty invalid reference - will effectively disable lists
            } else {
                // build explicit sheet range like 'Venues'!$A$1:$A$61
                // use single quotes around sheet name (safe if sheet name has spaces or special chars)
                $rangeRef = "='Venues'!\$A\$1:\$A\${$venueCount}";
            }

            // Hide the Venues sheet
            $venueSheet->setSheetState(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet::SHEETSTATE_HIDDEN);

            // Make sure main sheet (index 0) is active
            $spreadsheet->setActiveSheetIndex(0);

            //  Apply validations ---
            //$roomColumns = ['E', 'G', 'I', 'K', 'M']; // Room Allocation columns
            //$studentColumns = ['F', 'H', 'J', 'L', 'N'];

            //$roomColumns = ['F', 'H', 'J', 'L', 'N']; // Room Allocation columns
            //$studentColumns = ['G', 'I', 'K', 'M', 'O'];

            $roomColumns = ['G', 'I', 'K', 'M', 'O']; // Room Allocation columns
            $studentColumns = ['H', 'J', 'L', 'N', 'P'];

            // Set column widths (optional)
            $sheet->getColumnDimension('A')->setWidth(20);
            $sheet->getColumnDimension('B')->setWidth(25);
            $sheet->getColumnDimension('C')->setWidth(15);
            $sheet->getColumnDimension('D')->setWidth(40);
            $sheet->getColumnDimension('E')->setWidth(15);
            $sheet->getColumnDimension('F')->setWidth(15);
            foreach (['G','H','I','J','K','L','M','N','O','P'] as $c) {
                $sheet->getColumnDimension($c)->setWidth(18);
            }

            
            if ($venueCount > 0) {
                foreach ($roomColumns as $col) {
                    for ($i = 2; $i <= $rowCount; $i++) {
                        $validation = $sheet->getCell("{$col}{$i}")->getDataValidation();
                        $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
                        $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
                        $validation->setAllowBlank(true);
                        $validation->setShowInputMessage(true);
                        $validation->setShowErrorMessage(true);
                        $validation->setErrorTitle('Invalid selection');
                        $validation->setError('Please select a valid Venue.');
                        $validation->setPromptTitle('Select Venue');
                        $validation->setPrompt('Choose from the dropdown list.');
                        $validation->setShowDropDown(true);
                        $validation->setFormula1($rangeRef);
                    }
                }
            }

            // Numeric validation for student count columns
            foreach ($studentColumns as $col) {
                for ($i = 2; $i <= $rowCount; $i++) {
                    $validation = $sheet->getCell("{$col}{$i}")->getDataValidation();
                    $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_WHOLE);
                    $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
                    $validation->setAllowBlank(true);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setErrorTitle('Invalid input');
                    $validation->setError('Please enter a valid integer.');
                    $validation->setPromptTitle('Allowed input');
                    $validation->setPrompt('Enter number of students only.');
                }
            }

            // Header style and freeze ---
            $sheet->getStyle('A1:P1')->getFont()->setBold(true);
            $sheet->freezePane('A2');

            // ensure main sheet is still active when saving
            $spreadsheet->setActiveSheetIndex(0);
        },
    ];
}

}
