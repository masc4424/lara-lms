<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Models\ExamScheduleDetailsModel;
use App\Models\VenueModel;

class SeatMatrixExport implements FromArray, WithHeadings, WithEvents
{
    protected $data;
    protected $rowCount;
    protected $venues;
    protected $roomCount;

    public function __construct(
        $role_id,
        $examinationschedule_id,
        $university_program_id = null,
        $term_id = null,
        $program_id = null,
        $roomCount = null
    ) {
        $client_id = Auth::user()->client_id;

        // Room count dynamic max limit 1–50
        $this->roomCount = min(max((int)$roomCount, 1), 50);

        // Venues
        $this->venues = VenueModel::from('adm_tran_venue as v')
            ->join('adm_mst_venue_type as vt', function ($join) {
                $join->on('vt.venue_type_id', '=', 'v.venue_type_id')
                    ->where('vt.is_room', '=', 'y');
            })
            ->where('v.client_id', $client_id)
            ->pluck('v.name')
            ->toArray();

        // Main data
        $query = ExamScheduleDetailsModel::join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'adm_tran_examination_schedule_details.examination_schedule_id')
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
                'mc.course_name',
                'mc.course_code',
                't.term_name'
            );

        if ($university_program_id) {
            $query->where('up.university_program_id', $university_program_id);
        }
        if ($term_id) {
            $query->where('es.term_id', $term_id);
        }
        if ($program_id) {
            $query->where('p.program_id', $program_id);
        }

        $this->data = $query
            ->groupBy('mc.mst_courses_id', 'es.schedule_title', 'p.name')
            ->get()
            ->map(function ($item) {
                $row = [
                    'schedule'    => $item->schedule,
                    'program'     => $item->program,
                    'semester'    => $item->semester,
                    'course_name' => $item->course_name,
                    'course_code' => $item->course_code,
                    'term_name'   => $item->term_name,
                ];

                // Dynamic room + student fields
                for ($i = 1; $i <= $this->roomCount; $i++) {
                    $row["room_$i"] = '';
                    $row["student_$i"] = '';
                }

                return $row;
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
        $headings = [
            'Schedule',
            'Program',
            'Semester',
            'Paper',
            'Paper Code',
            'Term',
        ];

        // Dynamic heading generation
        for ($i = 1; $i <= $this->roomCount; $i++) {
            $headings[] = "Room Allocation {$i}";
            $headings[] = "Number Of Student (Room {$i})";
        }

        return $headings;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                $spreadsheet = $sheet->getParent();
                $venues = $this->venues;
                $venueCount = count($venues);
                $rowCount = $this->rowCount;

                // Remove old Venues sheet if exists
                if ($spreadsheet->sheetNameExists('Venues')) {
                    $index = $spreadsheet->getIndex($spreadsheet->getSheetByName('Venues'));
                    $spreadsheet->removeSheetByIndex($index);
                }

                // Create Venues sheet
                $venueSheet = new Worksheet($spreadsheet, 'Venues');
                $spreadsheet->addSheet($venueSheet);

                $r = 1;
                foreach ($venues as $v) {
                    $venueSheet->setCellValue("A{$r}", $v);
                    $r++;
                }

                // Hide venue sheet
                $venueSheet->setSheetState(Worksheet::SHEETSTATE_HIDDEN);

                // Range for dropdown
                $rangeRef = $venueCount > 0
                    ? "='Venues'!\$A\$1:\$A\${$venueCount}"
                    : "''";

                // Start dynamic columns at G (index 7)
                $startColIndex = 7;

                for ($i = 1; $i <= $this->roomCount; $i++) {

                    $roomCol = Coordinate::stringFromColumnIndex($startColIndex);
                    $studCol = Coordinate::stringFromColumnIndex($startColIndex + 1);

                    // ROOM DROPDOWN
                    if ($venueCount > 0) {
                        for ($r = 2; $r <= $rowCount; $r++) {
                            $validation = $sheet->getCell("{$roomCol}{$r}")->getDataValidation();
                            $validation->setType(DataValidation::TYPE_LIST);
                            $validation->setFormula1($rangeRef);
                            $validation->setAllowBlank(true);
                            $validation->setShowDropDown(true);
                            $validation->setErrorTitle('Invalid Room');
                            $validation->setError('Select a valid room from the dropdown.');
                        }
                    }

                    // NUMERIC VALIDATION FOR STUDENT COUNT
                    for ($r = 2; $r <= $rowCount; $r++) {

                        $cell = "{$studCol}{$r}";
                        $validation = $sheet->getCell($cell)->getDataValidation();

                        $validation->setType(DataValidation::TYPE_WHOLE);
                        $validation->setErrorStyle(DataValidation::STYLE_STOP);
                        $validation->setAllowBlank(true);

                        $validation->setShowInputMessage(true);
                        $validation->setShowErrorMessage(true);
                        $validation->setErrorTitle('Invalid Number');
                        $validation->setError('Only numeric values are allowed.');
                        $validation->setPromptTitle('Numeric Required');
                        $validation->setPrompt('Please enter only whole numbers.');

                        // Limit range (0–1000)
                        $validation->setFormula1(0);
                        $validation->setFormula2(1000);
                    }

                    // Move to next pair of columns
                    $startColIndex += 2;
                }

                $sheet->freezePane('A2');
                $spreadsheet->setActiveSheetIndex(0);
            },
        ];
    }
}
