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

    public function __construct($examination_schedule_id,$semester_id,$program_id,$course_id,$exam_venue_id,$venue_foil_id)
    {
 
        $client_id=Auth::user()->client_id;

        $result = DB::table('adm_tran_foil_registration_question_papper AS rqp')
        ->join('adm_tran_exam_schedule_foil AS esf', 'esf.exam_schedule_foil_id', '=', 'rqp.exam_schedule_foil_id')
        ->join('adm_tran_examination_schedule_details AS esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
        ->join('adm_tran_examination_schedule AS es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
        ->join('courses AS c', 'c.id', '=', 'esd.courses_id')
        ->join('adm_mst_university_program_course AS upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_mst_university_program AS up', 'up.university_program_id', '=', 'upc.university_program_id')
        ->join('adm_tran_exam_schedule_venue AS sv', 'sv.examination_schedule_details_id', '=', 'esd.examination_schedule_id')

        ->leftjoin('adm_tran_examination AS te', 'te.examination_id', '=', 'rqp.examination_id')

        ->select('rqp.*','te.name as exam_paper_name')
        ->where('es.examination_schedule_id', $examination_schedule_id);

        if (!empty($semester_id)) {
            $result->where('c.program_id', $semester_id);
        }
        if (!empty($program_id)) {
            $result->where('up.university_program_id', $program_id);
        }
        if (!empty($exam_venue_id)) {
            $result->where('sv.venue_id', $exam_venue_id);
        }
        if (!empty($venue_foil_id)) {
            $result->where('esf.exam_schedule_foil_id', $venue_foil_id);
        }

        $result = $result->get();

        $selects = array();
        if(!empty($result))
        {
            foreach($result as $data)
            { 
               $selects[]=[$data->registration_no, $data->exam_paper_name];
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
            'Registration No',
            'Exam Paper'         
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