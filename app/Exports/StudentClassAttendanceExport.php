<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class StudentClassAttendanceExport implements FromArray, WithHeadings, WithEvents
{
    protected $users;
    protected $dates;


    public function __construct($slug, $term_id, $university_program_id, $program_id, $course_id, $section_d, $group_id, $dates)
    {
        // Convert dates string to array if needed
        if (is_string($dates)) {
            $dates = explode(',', $dates);
        }

        $this->dates = $dates ?? [];

        // your original query (keep your logic)
       $this->users = User::limit(10)->get(['full_name', 'email']);
    }

   

    public function headings(): array
    {
        $headings = ['Name', 'Email'];

        for ($i = 1; $i <= 40; $i++) {
            $headings[] = "R$i";
        }

        return $headings;
    }

    public function array(): array
    {
        $data = [];

        // ✅ Row 2 — only date/time values in R columns
        $row2 = ['', '']; // empty Name & Email
        for ($i = 0; $i < 40; $i++) {
            $row2[] = $this->dates[$i] ?? '';
        }
        $data[] = $row2;

        // ✅ Student rows (no date, only dropdown blanks)
        foreach ($this->users as $user) {
            $row = [
                $user->full_name,
                $user->email,
            ];

            // empty 40 R columns
            for ($i = 1; $i <= 40; $i++) {
                $row[] = '';
            }

            $data[] = $row;
        }

        return $data;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $startRow = 3;  // dropdown starts from student rows
                $endRow = $startRow + count($this->users) - 1;

                // ✅ Apply dropdown "Present / Absent" only on student rows
                for ($col = 3; $col <= 42; $col++) {
                    $columnLetter = Coordinate::stringFromColumnIndex($col);

                    for ($row = $startRow; $row <= $endRow; $row++) {
                        $validation = $sheet->getCell("$columnLetter$row")->getDataValidation();
                        $validation->setType(DataValidation::TYPE_LIST);
                        $validation->setAllowBlank(true);
                        $validation->setShowDropDown(true);
                        $validation->setErrorStyle(DataValidation::STYLE_STOP);
                        $validation->setShowInputMessage(true);
                        $validation->setShowErrorMessage(true);
                        $validation->setFormula1('"Present,Absent"');
                    }
                }

                // Auto size columns
                for ($i = 1; $i <= 42; $i++) {
                    $event->sheet->getColumnDimension(
                        Coordinate::stringFromColumnIndex($i)
                    )->setAutoSize(true);
                }
            },
        ];
    }
}
