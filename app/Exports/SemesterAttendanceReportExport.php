<?php

namespace App\Exports;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Events\AfterSheet;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SemesterAttendanceReportExport implements 
    FromCollection, 
    WithHeadings, 
    WithEvents, 
    WithStyles, 
    ShouldAutoSize, 
    WithCustomCsvSettings,
    WithCustomStartCell
{
    protected $inputs;

    public function __construct($request)
    {
        $this->inputs = $request;
    }

    /**
     * ✅ Data for the report
     */
    public function collection()
    {
        return collect([
            ['John Doe', 'Mathematics', 28, '93%'],
            ['Jane Smith', 'Physics', 25, '84%'],
            ['Arjun Mehta', 'Chemistry', 30, '100%'],
            ['Sara Ali', 'Biology', 22, '73%'],
        ]);
    }

    /**
     * ✅ Actual column headers (this row will appear at row 4)
     */
    public function headings(): array
    {
        return ['Student Name', 'Courses', 'Classes Attended', 'Attendance %'];
    }

    /**
     * ✅ Start data at row 4 to keep header visible
     */
    public function startCell(): string
    {
        return 'A4';
    }

    /**
     * ✅ Custom merged headers
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // ==== 1️⃣ Main Title ====
                $sheet->mergeCells('A1:D1');
                $sheet->setCellValue('A1', 'Semester Attendance Report');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // ==== 2️⃣ Header Group ====
                $sheet->mergeCells('A2:A3');
                $sheet->setCellValue('A2', 'Student Info');

                $sheet->mergeCells('B2:C2');
                $sheet->setCellValue('B2', 'Attendance Info');

                $sheet->mergeCells('D2:D3');
                $sheet->setCellValue('D2', 'Summary');

                // ==== 3️⃣ Sub-headers ====
                $sheet->setCellValue('B3', 'Courses');
                $sheet->setCellValue('C3', 'Classes Attended');

                // ==== 4️⃣ Styling ====
                $sheet->getStyle('A1:D3')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb' => 'D9E1F2'],
                    ],
                ]);

                $sheet->freezePane('A5');

                $sheet->getRowDimension(1)->setRowHeight(25);
                $sheet->getRowDimension(2)->setRowHeight(20);
                $sheet->getRowDimension(3)->setRowHeight(20);
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [];
    }

    public function getCsvSettings(): array
    {
        return ['enclosure' => ''];
    }
}
