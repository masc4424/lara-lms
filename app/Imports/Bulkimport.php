<?php
namespace App\Imports;

use DB;
use Auth;
use App\Bulkimportdetail;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeSheet;
use Maatwebsite\Excel\Events\AfterSheet;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class Bulkimport implements ToModel, WithHeadingRow, WithMultipleSheets, WithEvents
{

    public function model(array $row)
    { 
        $per_info=DB::table('adm_tran_bulk_import_header')->orderBy('bulk_import_header_id','DESC')->first();
        $bulk_import_header_id=$per_info->bulk_import_header_id;
        $createdBy = Auth::User()->id;


        if($per_info->module_name == 'staff')
        {
            // dd($row);
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['first_name']),
                'c2' => trim($row['middle_name']),
                'c3' => trim($row['last_name']),
                'c4' => trim($row['gender']),
                'c5' => trim($row['email']),
                'c6' => trim($row['mobile']),
                'c7' => is_numeric($row['date_of_birth_dd_mm_yyyy']) ? date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date_of_birth_dd_mm_yyyy']),'Y-m-d') : ($row['date_of_birth_dd_mm_yyyy'] ? Carbon::createFromFormat('d-m-Y',trim($row['date_of_birth_dd_mm_yyyy']))->format('Y-m-d') : ''),
                
                'c8' => trim($row['role']),
                'c9' => trim($row['employee_id']),
                'c10' => trim($row['account']),
                'c11' => trim($row['erp_id']),
                //'rand_upload_lock'=> rand()
                // Add more columns as needed
                'created_by' => $createdBy,
            ]);

        }
        else if($per_info->module_name == 'staff_bulk_data_modify')
        {
            // dd($row);
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['user_id']),
                'c2' => trim($row['first_name']),
                'c3' => trim($row['middle_name']),
                'c4' => trim($row['last_name']),
                'c5' => trim($row['gender']),
                'c6' => trim($row['email']),
                'c7' => trim($row['mobile']),
                'c8' => is_numeric($row['date_of_birth_dd_mm_yyyy']) ? date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date_of_birth_dd_mm_yyyy']),'Y-m-d') : ($row['date_of_birth_dd_mm_yyyy'] ? Carbon::createFromFormat('d-m-Y',trim($row['date_of_birth_dd_mm_yyyy']))->format('Y-m-d') : ''),
                
                'c9' => trim($row['role']),
                'c10' => trim($row['employee_id']),
                'c11' => trim($row['account']),
                'c12' => trim($row['erp_id']),
                'c13'=> trim($row['delete']),
                //'rand_upload_lock'=> rand()
                // Add more columns as needed
                'created_by' => $createdBy,
            ]);

        }
        else if($per_info->module_name == 'teacher')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['first_name']),
            'c2' => trim($row['middle_name']),
            'c3' => trim($row['last_name']),
            'c4' => trim($row['gender']),
            'c5' => trim($row['email']),
            'c6' => trim($row['mobile']),
            'c7' => is_numeric($row['date_of_birth_dd_mm_yyyy']) ? date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date_of_birth_dd_mm_yyyy']),'Y-m-d') : ($row['date_of_birth_dd_mm_yyyy'] ? Carbon::createFromFormat('d-m-Y',trim($row['date_of_birth_dd_mm_yyyy']))->format('Y-m-d') : ''),
            'c8' => trim($row['employee_id']),
            'c9' => trim($row['role']),
            'c10' => trim($row['account']),
            'c11' => trim($row['erp_id']),
            //'rand_upload_lock'=> rand()
            // Add more columns as needed
            'created_by' => $createdBy,
            ]);


        }
        else if($per_info->module_name == 'teacher_bulk_data_modify')
        {
            // dd($row);
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['user_id']),
                'c2' => trim($row['first_name']),
                'c3' => trim($row['middle_name']),
                'c4' => trim($row['last_name']),
                'c5' => trim($row['gender']),
                'c6' => trim($row['email']),
                'c7' => trim($row['mobile']),
                'c8' => is_numeric($row['date_of_birth_dd_mm_yyyy']) ? date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date_of_birth_dd_mm_yyyy']),'Y-m-d') : ($row['date_of_birth_dd_mm_yyyy'] ? Carbon::createFromFormat('d-m-Y',trim($row['date_of_birth_dd_mm_yyyy']))->format('Y-m-d') : ''),
                'c9' => trim($row['employee_id']),
                'c10' => trim($row['role']),
                'c11' => trim($row['account']),
                'c12' => trim($row['erp_id']),
                'c13'=> trim($row['delete']),
                //'rand_upload_lock'=> rand()
                // Add more columns as needed
                'created_by' => $createdBy,
            ]);

        }

        else if($per_info->module_name == 'student')
        {
            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['first_name']),
            'c2' => trim($row['middle_name']),
            'c3' => trim($row['last_name']),
            'c4' => trim($row['gender']),
            'c5' => trim($row['email']),
            'c6' => trim($row['mobile']),
            'c7' => is_numeric($row['date_of_birth_dd_mm_yyyy']) ? date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date_of_birth_dd_mm_yyyy']),'Y-m-d') : ($row['date_of_birth_dd_mm_yyyy'] ? Carbon::createFromFormat('d-m-Y',trim($row['date_of_birth_dd_mm_yyyy']))->format('Y-m-d') : ''),
            
            'c8' => trim($row['program']),
            'c9' => trim($row['admission_term']),
            'c10' => trim($row['semester']),
            'c11' => trim($row['section']),
            'c12'=> trim($row['identification_number']),
            'c13'=> trim($row['account']),
            'c14'=> trim($row['erp_id']),
            'c15'=> trim($row['custom_value_1']),
            'c16'=> trim($row['custom_value_2']),
            //'rand_upload_lock'=> rand()
            // Add more columns as needed
            'created_by' => $createdBy,
            ]);


        }

        else if($per_info->module_name == 'student_bulk_data_modify')
        {
            // dd($row);
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['user_id']),
                'c2' => trim($row['first_name']),
                'c3' => trim($row['middle_name']),
                'c4' => trim($row['last_name']),
                'c5' => trim($row['gender']),
                'c6' => trim($row['email']),
                'c7' => trim($row['mobile']),
                'c8' => is_numeric($row['date_of_birth_dd_mm_yyyy']) ? date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date_of_birth_dd_mm_yyyy']),'Y-m-d') : ($row['date_of_birth_dd_mm_yyyy'] ? Carbon::createFromFormat('d-m-Y',trim($row['date_of_birth_dd_mm_yyyy']))->format('Y-m-d') : ''),
             //   'c9' => trim($row['program']),
             //   'c10' => trim($row['admission_term']),
             //   'c11' => trim($row['semester']),
             //   'c12' => trim($row['section']),
                'c9'=> trim($row['identification_number']),
                'c10' => trim($row['erp_id']),
                'c11'=> trim($row['delete']),
                //'rand_upload_lock'=> rand()
                // Add more columns as needed
                'created_by' => $createdBy,
            ]);

        }

        else if($per_info->module_name == 'program')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['program_name']),

            'c2' => trim($row['level_of_study']),
            'c3' => trim($row['degree_type']),

            'c4' => trim($row['code']),
            'c5' => trim($row['duration']),


            'c6' => trim($row['description']),
            'c7' => trim($row['department']),
            'c8' => trim($row['erp_id']),
            
            //'rand_upload_lock'=> rand()
            // Add more columns as needed
            'created_by' => $createdBy,
            ]);


        }
        else if($per_info->module_name == 'gender')
        {
            
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['gender_type']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'examination')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'question_difficulty')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'question_categories')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'grading_scheme')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'course_type')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'degree_type')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'course_category')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'award')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'semester_nature')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'holiday_type')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'routine_categories')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'camera')
        {  
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'rfid')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'course_master')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['course_title']),
            'c2' => trim($row['course_code']),
            'c3' => trim($row['course_credits']),
            'c4' => trim($row['template']),
            'c5' => trim($row['level_of_study']),
            'c6' => trim($row['course_type']),
            'c7' => trim($row['is_elective_course']),
            // 'c8' => trim($row['theory_marks']),
            // 'c9' => trim($row['practical_marks']),
            // 'c10' => trim($row['viva_marks']),
            // 'c11' => trim($row['internal_marks']),
            'c8' => trim($row['l']),
            'c9' => trim($row['t']),
            'c10' => trim($row['p']),
            'c11' => trim($row['account']),
            'c12' => trim($row['department']),
            'c13' => trim($row['erp_id']),
            
            //'rand_upload_lock'=> rand()
            // Add more columns as needed
            'created_by' => $createdBy,
            ]);


        }

        else if($per_info->module_name == 'active_course')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['term']),
            'c2' => trim($row['program']),
            'c3' => trim($row['course_name']),
            'created_by' => $createdBy,
            ]);

        }

        else if($per_info->module_name == 'holiday')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['title']),
            'c2' => trim($row['holiday_type']),
            'c3' => date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['starts_on_dd_mm_yyyy']),'Y-m-d'),
            'c4' => date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['ends_on_dd_mm_yyyy']),'Y-m-d'),
            'c5' => trim($row['term_id']),
            'c6' => trim($row['is_multiple_days']),
            'created_by' => $createdBy,
            ]);

        }

        else if($per_info->module_name == 'out_side_data')
        {
            
            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['c1']),
            'c2' => trim($row['c2']),
            'c3' => trim($row['c3']),
            'c4' => trim($row['c4']),
            'c5' => trim($row['c5']),
            'c6' => trim($row['c6']),
            'c7' => trim($row['c7']),
            'c8' => trim($row['c8']),
            'c9' => trim($row['c9']),
            'c10' => trim($row['c10']),
            'c11' => trim($row['c11']),
            'c12' => trim($row['c12']),
            'c13' => trim($row['c13']),
            'c14' => trim($row['c14']),
            'c15' => trim($row['c15']),
           
            'created_by' => $createdBy,
            ]);

        }

        else if($per_info->module_name == 'question')
        {

            $per_info=DB::table('adm_tran_bulk_question_tagging')->where('bulk_import_header_id',$per_info->bulk_import_header_id)->first();


            $question_type_info_data = DB::table('adm_mst_question_type_label')->where('question_type_label_id',$per_info->question_type_id)->first();


            if($question_type_info_data->question_type_id == 1)
            {

                return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['question']),

                'c2' => trim($row['option_1']),
                'c3' => trim($row['option_2']),
                'c4' => trim($row['option_3']),
                'c5' => trim($row['option_4']),

                'c6' => trim($row['answer']),

                'c10' => trim($row['question_type']),
                'c11' => trim($row['marks']),
                'c12' => trim($row['erp_id']),

                'created_by' => $createdBy,
                ]);

            }
            else if($question_type_info_data->question_type_id == 2)
            {

                return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['question']),

                'c2' => trim($row['option_1']),
                'c3' => trim($row['option_2']),
                'c4' => trim($row['option_3']),
                'c5' => trim($row['option_4']),

                'c6' => trim($row['answer_1']),
                'c7' => trim($row['answer_2']),
                'c8' => trim($row['answer_3']),
                'c9' => trim($row['answer_4']),

                'c10' => trim($row['question_type']),
                'c11' => trim($row['marks']),
                'c12' => trim($row['erp_id']),

                'created_by' => $createdBy,
                ]);

            }
           
            else if($question_type_info_data->question_type_id == 5)
            {

                return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['question']),

                'c2' => trim($row['answer_1']),
                'c3' => trim($row['answer_2']),
                'c4' => trim($row['answer_3']),
                'c5' => trim($row['answer_4']),

                'c10' => trim($row['question_type']),
                'c11' => trim($row['marks']),
                'c12' => trim($row['erp_id']),

                'created_by' => $createdBy,
                ]);

            }
            else if($question_type_info_data->question_type_id == 6)
            {

                return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['question']),

                'c10' => trim($row['question_type']),
                'c11' => trim($row['marks']),
                'c12' => trim($row['erp_id']),

                'created_by' => $createdBy,
                ]);

            }
            else if($question_type_info_data->question_type_id == 7)
            {

                return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['question']),

              

                'c2' => trim($row['answer']),
                'c10' => trim($row['question_type']),
                'c11' => trim($row['marks']),
                'c12' => trim($row['erp_id']),

                'created_by' => $createdBy,
                ]);

            }
            else 
            {

               return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['question']),

                'c2' => trim($row['answer_1']),
                'c3' => trim($row['answer_2']),
                'c4' => trim($row['answer_3']),
                'c5' => trim($row['answer_4']),

                'c10' => trim($row['question_type']),
                'c11' => trim($row['marks']),
                'c12' => trim($row['erp_id']),

                'created_by' => $createdBy,
                ]);

            }



        }
    
        else if($per_info->module_name == 'question_wise_marks_entry')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['student_roll_number']),
            'c2' => trim($row['student_mail_id']),
            'c3' => trim($row['student_name']),
            'c4' => trim($row['marks']),
            'created_by' => $createdBy,
            ]);

        }
        else if($per_info->module_name == 'overall_marks_entry')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['student_roll_number']),
            'c2' => trim($row['student_mail_id']),
            'c3' => trim($row['student_name']),
            'c4' => trim($row['marks']),
            'created_by' => $createdBy,
            ]);

        }
        else if($per_info->module_name == 'section_wise_marks_entry')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['student_roll_number']),
            'c2' => trim($row['student_mail_id']),
            'c3' => trim($row['student_name']),
            'c4' => trim($row['marks']),
            'created_by' => $createdBy,
            ]);

        }
        else if($per_info->module_name == 'exam_application')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['student_roll_number']),
            'c2' => trim($row['student_mail_id']),
            'c3' => trim($row['student_name']),
            'c4' => trim($row['marks']),
            'created_by' => $createdBy,
            ]);

        }
        else if($per_info->module_name == 'schedule_student')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['registration_no']),
            'c2' => trim($row['full_name']),
            'c3' => trim($row['father_name']),
            'c4' => trim($row['mother_name']),
            'c5' => trim($row['phone_no']),
            'c6' => trim($row['pin']),
            'c7' => trim($row['state']),
            'c8' => trim($row['district']),
            'c9' => trim($row['city']),
            'c10' => trim($row['semester']),
            'c11' => trim($row['program']),
            'c12' => trim($row['sub_1']),
            'c13' => trim($row['sub_2']),
            'c14' => trim($row['sub_3']),
            'c15' => trim($row['sub_4']),
            'c16' => trim($row['sub_5']),
            'c17' => trim($row['sub_6']),
            'c18' => trim($row['sub_7']),

            'created_by' => $createdBy,
            ]);

        }
        else if($per_info->module_name == 'exam_attendance_upload')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['registration_no']),
                'c2' => trim($row['exam_paper']),
                'created_by' => $createdBy,
            ]);

        }
        else if($per_info->module_name == 'answer_sheet_upload')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['registration_no']),
            'c2' => trim($row['full_name']),
            'c3' => trim($row['father_name']),
            'c10' => trim($row['semester']),
            'c11' => trim($row['program']),
            'c12' => trim($row['scan_copy_name']),
            'created_by' => $createdBy,
            ]);

        }
        else if($per_info->module_name == 'question_paper_upload')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['registration_no']),
                'c2' => trim($row['exam_paper']),
                'created_by' => $createdBy,
            ]);

        }

        else if($per_info->module_name == 'course_student')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['studentname']),
                'c2' => trim($row['email']),
                'c3' => trim($row['roll']),
                'c4' => trim($row['course']),
                'c5' => trim($row['section']),
                'c6' => trim($row['unique_id']),
                'c7' => trim($row['is_allocate']),
                'created_by' => $createdBy,
            ]);
        }

        else if($per_info->module_name == 'student_register')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['student_name']),
                'c2' => trim($row['email']),
                'c3' => trim($row['program']),
                'c4' => trim($row['promote_from']),
                'c5' => trim($row['promote_to']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'course_criteria')
        {

            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['program']),
            'c2' => trim($row['no_of_optional_subjects']),
            'c3' => trim($row['no_of_compulsory_subjects']),
            'c4' => trim($row['total_subjects']),
            'created_by' => $createdBy,
            ]);


        }
        else if($per_info->module_name == 'student_profile_data')
        {
           // dd($row);
            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['classrollno']),
            'c2' => trim($row['name']),
            'c3' => trim($row['enrollmentno']),
            'c4' => trim($row['rank']),
            'c5' => trim($row['entranceexam']),
            'c6' => trim($row['registration_no']),
            'c7' => trim($row['university_roll']),            
            'c8' => trim($row['lateralentry']),
            'c9' => trim($row['castename']),
            'c10' => trim($row['pwd']),
            'c11' => trim($row['coursename']),
            'c12'=> trim($row['coresubjectname']),

            'c13'=> trim($row['semester']),
            'c14'=> trim($row['mobile']),
            'c15'=> trim($row['email']),
            'c16'=> trim($row['classrollyear']),
            'c17'=> is_numeric($row['dob']) ? date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['dob']),'d-m-Y') : ($row['dob'] ? Carbon::createFromFormat('d-m-Y',trim($row['dob']))->format('d-m-Y') : ''),
            'c18'=> trim($row['fathersname']),
            'c19'=> trim($row['fathersoccupation']),
            'c20'=> trim($row['mothersname']),

            'c21'=> trim($row['mothersoccupation']),
            'c22'=> trim($row['parentsname']),
            'c23'=> trim($row['parentsmobile']),
            'c24'=> trim($row['parentsemail']),
            'c25'=> trim($row['familyincome']),
            'c26'=> trim($row['gender']),
            'c27'=> trim($row['gendername']),
            'c28'=> trim($row['nationalityname']),
            'c29'=> trim($row['aadharcardno']),
            'c30'=> trim($row['religionname']),
            'c31'=> trim($row['bloodgroup']),
            'c32'=> trim($row['domiclestatename']),
            'c33'=> trim($row['permaddress']),
            'c34'=> trim($row['permcountryname']),
            'c35'=> trim($row['permstate']),
            'c36'=> trim($row['permdistrict']),
            'c37'=> trim($row['permps']),
            'c38'=> trim($row['permpo']),
            'c39'=> trim($row['permpincode']),
            'c40'=> trim($row['mailaspermanent']),
            'c41'=> trim($row['mailaddress']),
            'c42'=> trim($row['mailcountryname']),
            'c43'=> trim($row['mailstate']),
            'c44'=> trim($row['maildistrict']),
            'c45'=> trim($row['mailpo']),
            'c46'=> trim($row['mailps']),
            'c47'=> trim($row['mailpincode']),
            'c48'=> trim($row['breakinstudies']),
            'c49'=> trim($row['breakinstudiesreason']),

            'c50'=> trim($row['makautregistered']),
         //   'c51'=> trim($row['registrationo']),
            'c51'=> trim($row['otheruniversityname']),
            'c52'=> trim($row['coursetype']),
            'c53'=> trim($row['allottedbranch']),
            'c54'=> trim($row['allottedcategory']),
            'c55'=> trim($row['isapproved']),
            'c56'=> trim($row['isformsubmitted']),
            'c57'=> trim($row['hsregnno']),
            'c58'=> trim($row['applicationid1']),
            'c59'=> trim($row['total_marks_ug']),
            'c60'=> trim($row['total_marks_class_10']),
            'c61'=> trim($row['total_marks_class_12']),
            'c62'=> trim($row['total_marks_diploma']),
            'c63'=> trim($row['marks_obtained_ug']),
            'c64'=> trim($row['marks_obtained_class_10']),
            'c65'=> trim($row['marks_obtained_class_12']),
            'c66'=> trim($row['marks_obtained_diploma']),
            'c67'=> trim($row['percentage_ug']),
            'c68'=> trim($row['percentage_class_10']),
            'c69'=> trim($row['percentage_class_12']),
            'c70'=> trim($row['percentage_diploma']),
            'created_by' => $createdBy,
            ]);


        }
        else if($per_info->module_name == 'student_profile_bulk_data_modify')
        {
            //dd($row);
            return new Bulkimportdetail([
            'bulk_import_header_id'=>$bulk_import_header_id,
            'c1' => trim($row['classrollno']),
            'c2' => trim($row['name']),
            'c3' => trim($row['enrollmentno']),
            'c4' => trim($row['rank']),
            'c5' => trim($row['entranceexam']),
            'c6' => trim($row['registration_no']),
            'c7' => trim($row['university_roll']),            
            'c8' => trim($row['lateralentry']),
            'c9' => trim($row['castename']),
            'c10' => trim($row['pwd']),
            'c11' => trim($row['coursename']),
            'c12'=> trim($row['coresubjectname']),

            'c13'=> trim($row['semester']),
            'c14'=> trim($row['mobile']),
            'c15'=> trim($row['email']),
            'c16'=> trim($row['classrollyear']),
            'c17'=> is_numeric($row['dob']) ? date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['dob']),'d-m-Y') : ($row['dob'] ? Carbon::createFromFormat('d-m-Y',trim($row['dob']))->format('d-m-Y') : ''),
            'c18'=> trim($row['fathersname']),
            'c19'=> trim($row['fathersoccupation']),
            'c20'=> trim($row['mothersname']),

            'c21'=> trim($row['mothersoccupation']),
            'c22'=> trim($row['parentsname']),
            'c23'=> trim($row['parentsmobile']),
            'c24'=> trim($row['parentsemail']),
            'c25'=> trim($row['familyincome']),
            'c26'=> trim($row['gender']),
            'c27'=> trim($row['gendername']),
            'c28'=> trim($row['nationalityname']),
            'c29'=> trim($row['aadharcardno']),
            'c30'=> trim($row['religionname']),
            'c31'=> trim($row['bloodgroup']),
            'c32'=> trim($row['domiclestatename']),
            'c33'=> trim($row['permaddress']),
            'c34'=> trim($row['permcountryname']),
            'c35'=> trim($row['permstate']),
            'c36'=> trim($row['permdistrict']),
            'c37'=> trim($row['permps']),
            'c38'=> trim($row['permpo']),
            'c39'=> trim($row['permpincode']),
            'c40'=> trim($row['mailaspermanent']),
            'c41'=> trim($row['mailaddress']),
            'c42'=> trim($row['mailcountryname']),
            'c43'=> trim($row['mailstate']),
            'c44'=> trim($row['maildistrict']),
            'c45'=> trim($row['mailpo']),
            'c46'=> trim($row['mailps']),
            'c47'=> trim($row['mailpincode']),
            'c48'=> trim($row['breakinstudies']),
            'c49'=> trim($row['breakinstudiesreason']),

            'c50'=> trim($row['makautregistered']),
         //   'c51'=> trim($row['registrationo']),
            'c51'=> trim($row['otheruniversityname']),
            'c52'=> trim($row['coursetype']),
            'c53'=> trim($row['allottedbranch']),
            'c54'=> trim($row['allottedcategory']),
            'c55'=> trim($row['isapproved']),
            'c56'=> trim($row['isformsubmitted']),
            'c57'=> trim($row['hsregnno']),
            'c58'=> trim($row['applicationid1']),
            'c59'=> trim($row['total_marks_ug']),
            'c60'=> trim($row['total_marks_class_10']),
            'c61'=> trim($row['total_marks_class_12']),
            'c62'=> trim($row['total_marks_diploma']),
            'c63'=> trim($row['marks_obtained_ug']),
            'c64'=> trim($row['marks_obtained_class_10']),
            'c65'=> trim($row['marks_obtained_class_12']),
            'c66'=> trim($row['marks_obtained_diploma']),
            'c67'=> trim($row['percentage_ug']),
            'c68'=> trim($row['percentage_class_10']),
            'c69'=> trim($row['percentage_class_12']),
            'c70'=> trim($row['percentage_diploma']),
            'c71'=> trim($row['student_profile_data_id']),
            'c72'=> trim($row['delete']),
            'created_by' => $createdBy,
            ]);


        }
        else if($per_info->module_name == 'course_master_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,                
                'c1' => trim($row['course_title']),
                'c2' => trim($row['course_code']),
                'c3' => trim($row['course_credits']),
                'c4' => trim($row['template']),
                'c5' => trim($row['level_of_study']),
                'c6' => trim($row['course_type']),                
                'c7' => trim($row['is_elective_course']),
                'c8' => trim($row['l']),
                'c9' => trim($row['t']),
                'c10' => trim($row['p']),
                'c11' => trim($row['account']),
                'c12' => trim($row['department']),
                'c13' => trim($row['erp_id']),
                'c14' => trim($row['course_master_id']),
                'c15'=> trim($row['delete']),
                'created_by' => $createdBy,
            ]);

        }
        else if($per_info->module_name == 'programs_bulk_data_modify')
        {

            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,                
                'c1' => trim($row['department']),
                'c2' => trim($row['program_name']),
                'c3' => trim($row['level_of_study']),
                'c4' => trim($row['degree_type']),
                'c5' => trim($row['code']),
                'c6' => trim($row['duration']),
                'c7' => trim($row['description']), 
                'c8' => trim($row['erp_id']),
                'c9' => trim($row['program_id']),
                'c10' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);

        }
        else if($per_info->module_name == 'gender_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['gender_type']),
                'c2' => trim($row['erp_id']),
                'c3' => trim($row['gender_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'examination_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'c3' => trim($row['examination_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,

            ]);
        }
        else if($per_info->module_name == 'question_difficulty_bulk_data_modify')
        {
            // dd($row);
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'c3' => trim($row['question_difficulty_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'question_categories_bulk_data_modify')
        {
            // dd($row);
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['erp_id']),
                'c3' => trim($row['question_categories_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'grading_scheme_bulk_data_modify')
        {
            // dd($row);
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['result_formate_header_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['erp_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'course_type_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['course_type_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['erp_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'degree_type_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['degree_type_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['erp_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'course_category_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['course_category_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['erp_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'award_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['award_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['erp_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'semester_nature_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['semester_nature_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['erp_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'holiday_type_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['holy_type_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['erp_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'routine_categories_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['category_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['erp_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'camera_bulk_data_modify')
        {
            // dd($row);
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['camera_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['erp_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'rfid_bulk_data_modify')
        {
            // dd($row);
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['result_formate_header_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['erp_id']),
                'c4' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'question_type')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['question_type_group']),
                'c3' => trim($row['is_numeric_or_single_word']),
                'c4' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'question_type_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['question_type_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['question_type_group']),
                'c4' => trim($row['description']),
                'c5' => trim($row['hint_text']),
                'c6' => trim($row['is_numeric_or_single_word']),
                'c7' => trim($row['erp_id']),
                'c8' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'section')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['account']),
                'c3' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'section_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['section_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['account']),
                'c4' => trim($row['erp_id']),
                'c5' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'term_type')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['name']),
                'c2' => trim($row['term_category_nature']),
                'c3' => trim($row['erp_id']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'term_type_bulk_data_modify')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['semester_type_id']),
                'c2' => trim($row['name']),
                'c3' => trim($row['term_category_nature']),
                'c4' => trim($row['erp_id']),
                'c5' => trim($row['delete']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'backlog_student_data_result_entry')
        {
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['studentname']),
                'c2' => trim($row['email']),
                'c3' => trim($row['roll']),
                'c4' => trim($row['course']),
                'c5' => trim($row['marks']),
                'created_by' => $createdBy,
            ]);
        }

        else if($per_info->module_name == 'exam_routine')
        {
            //dd($row);
            
            return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['schedule']),
                'c2' => trim($row['program']),
                'c3' => trim($row['semester']),
                'c4' => trim($row['paper']),
                'c5' => Carbon::instance(Date::excelToDateTimeObject($row['start_date']))
                     ->format('Y-m-d'),
                'c6' => Carbon::instance(Date::excelToDateTimeObject($row['start_time']))
                     ->format('H:i:s'),
                'c7' => trim($row['duration_minutes']),
                'c8' => trim($row['paper_code']),
                'c9' => trim($row['term']),
                'created_by' => $createdBy,
            ]);
        }
        else if($per_info->module_name == 'seat_matrix')
        {
           
            $data = [
                'bulk_import_header_id' => $bulk_import_header_id,
                'c1'  => trim($row['schedule']),
                'c2'  => trim($row['program']),
                'c3'  => trim($row['semester']),
                'c4'  => trim($row['paper']),
                'created_by' => $createdBy,
            ];            
            $col = 5;
            for ($i = 1; $i <= 20; $i++) {
                if ($col == 15 || $col == 16) {
                    $col = 17;
                }
                $data['c' . $col] = isset($row["room_allocation_$i"])
                                    ? trim($row["room_allocation_$i"])
                                    : null;
                $col++;

                if ($col == 15 || $col == 16) {
                    $col = 17;
                }

                $data['c' . $col] = isset($row["number_of_student_room_$i"])
                                    ? trim($row["number_of_student_room_$i"])
                                    : null;
                $col++;
            }

            // ----------------------------------------------
            $data['c15'] = trim($row['paper_code']);
            $data['c16'] = trim($row['term']);

            return new Bulkimportdetail($data);

            
            /*return new Bulkimportdetail([
                'bulk_import_header_id'=>$bulk_import_header_id,
                'c1' => trim($row['schedule']),
                'c2' => trim($row['program']),
                'c3' => trim($row['semester']),
                'c4' => trim($row['paper']),

                'c5' => isset($row['room_allocation_1']) ? trim($row['room_allocation_1']) : null,
                'c6' => isset($row['room_allocation_1']) ? trim($row['number_of_student_room_1']) : null,

                'c7' => isset($row['room_allocation_2']) ? trim($row['room_allocation_2']) : null,
                'c8' => isset($row['number_of_student_room_2']) ? trim($row['number_of_student_room_2']) : null,

                'c9' => trim($row['room_allocation_3']),
                'c10' => trim($row['number_of_student_room_3']),

                'c11' => trim($row['room_allocation_4']),
                'c12' => trim($row['number_of_student_room_4']),

                'c13' => trim($row['room_allocation_5']),
                'c14' => trim($row['number_of_student_room_5']),

                'c17' => trim($row['room_allocation_6']),
                'c18' => trim($row['number_of_student_room_6']),

                'c19' => trim($row['room_allocation_7']),
                'c20' => trim($row['number_of_student_room_7']),

                'c21' => trim($row['room_allocation_8']),
                'c22' => trim($row['number_of_student_room_8']),

                'c23' => trim($row['room_allocation_9']),
                'c24' => trim($row['number_of_student_room_9']),

                'c25' => trim($row['room_allocation_10']),
                'c26' => trim($row['number_of_student_room_10']),

                'c27' => trim($row['room_allocation_11']),
                'c28' => trim($row['number_of_student_room_12']),

                'c29' => trim($row['room_allocation_13']),
                'c30' => trim($row['number_of_student_room_14']),

                'c31' => trim($row['room_allocation_15']),
                'c32' => trim($row['number_of_student_room_15']),

                'c33' => trim($row['room_allocation_16']),
                'c34' => trim($row['number_of_student_room_16']),

                'c35' => trim($row['room_allocation_17']),
                'c36' => trim($row['number_of_student_room_17']),

                'c37' => trim($row['room_allocation_18']),
                'c38' => trim($row['number_of_student_room_18']),

                'c39' => trim($row['room_allocation_19']),
                'c40' => trim($row['number_of_student_room_19']),

                'c41' => trim($row['room_allocation_20']),
                'c42' => trim($row['number_of_student_room_20']),


                'c15' => trim($row['paper_code']),
                'c16' => trim($row['term'])
            ]);*/

        }
    }

   // To handle the multiple sheets
    public function sheets(): array
    {
        return [
            0 => new class implements ToModel, WithHeadingRow {
                public function model(array $row)
                {
                    return (new Bulkimport)->model($row);
                }
            }
        ];
    }

    // Register events for before sheet import
    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => function (BeforeSheet $event) {
                // Check if it's not the first sheet
                if ($event->sheet->getIndex() > 0) {
                    // Skip processing this sheet
                    $event->sheet->getDelegate()->setActiveSheetIndex(0);
                }
            },
            // Optionally handle after sheet events if needed
            AfterSheet::class => function (AfterSheet $event) {
                // Any post-import logic can be placed here
            }
        ];
    }
}
