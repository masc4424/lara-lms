<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Avatar;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

use App\User;
use App\QuestionModel;
use App\QuestionTypeModel;
use App\QuestionDifficultyModel;
use App\QuestionTaggingModel;
use App\Course;
use App\SubjectModel;
use App\ModuleModel;
use App\ChapterModel;
use App\TopicModel;
use App\HierarchTaggingModel;
use App\PaperStructureDetailsModel;
use App\QuestionPaperIntegrateQuestionModel;
use App\ParagraphContainModel;
use App\ExaminationConfigurationModel;
use App\ExaminationNameModel;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\QuestionCategoriesModel;
use App\SectionModel;
use App\CourseStructureContentSessionModel;
use App\AcademicStructModel;
use App\ProgramModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleDetailsModel;
use App\UniversityProgramModel;
use App\CommonModel;
use App\AcademicStructureUserRoleModel;
use App\Terms;
use App\MstCourse;
use App\Models\MarkingSchemeCourse;
use App\Models\MarkingSchemeHeader;
use App\Models\MarkingScheme;
use App\Models\BloomsTaxonomyLevel;
use App\Models\ResultFormateMarksDivision;
use App\Models\ExamScheduleVenueModel;
use App\Models\ExamScheduleDetailsReviewModel;
use App\Models\ExamScheduleReviewModel;
use App\AssignExamStudentModel;
use App\ExaminationModel;
use App\ExaminationQuestionModel;
use App\StudentExaminationFinalModel;
use App\StudentExaminationModel;
use App\GroupModel;
use App\CoModel;
use App\CourseUser;
use App\CourseStudentModel;
use Illuminate\Support\Str;


use App\Helpers\ImageHelper;

class AjaxController extends Controller
{
    /* Add Question */
    public function getQuestionTemplate(Request $request)
    {

        $q_type = '';
        $question_type = QuestionTypeModel::where('question_type_label_id',$request->input('question_type_id'))->first()->question_type_id;
        $new_qua = '';
        //dd($question_type);
        $this->data['question_header'] = NULL;
        $this->data['question_array'] = NULL;
        $this->data['question_type_details'] = QuestionTypeModel::where('question_type_id', $question_type)->select('hint_text')->first();

        $this->data['question_difficulty_option'] = QuestionDifficultyModel::getInfo();

        $this->data['question_type_level'] = QuestionTypeModel::where('question_type_label_id', $request->input('question_type_id'))->select('is_numeric_or_single_word')->first();

        //dd($this->data['question_difficulty_option']);

        $this->data['course_list'] = Course::getInfo();
        $this->data['course_difficulty_count'] = 1;
        $this->data['course_difficulty'] = NULL;

        $this->data['examination_name_list'] = ExaminationNameModel::getClientExaminationName();
        $this->data['question_categories_list'] = QuestionCategoriesModel::getCategoriesName();



        $this->data['course_question_difficulty_html'] = '';
        switch($question_type)
        {
            /*MCQ*/
            case(1):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.mcq', $this->data)->render();
            break;

            /* MSQ */        
            case(2):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.msq', $this->data)->render();
            break;

            /* Matching */
            case(3):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.matching', $this->data)->render();
            break;    

            /* Group MCQ */
            case(4):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.group_mcq', $this->data)->render();
            break;    

            /*Fill in the blanks*/
            case (5):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.fitb_single', $this->data)->render();
            break;       


            /*Name the Following*/
            case (9):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.fitb_single', $this->data)->render();
            break;           


            /*Correct the sentence*/
            case (10):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.fitb_single', $this->data)->render();
            break;           

            
        
                    
                    
            break;    

            /*Subjective Question*/
            case(6):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.subjective', $this->data)->render();
            break;    

            /*True or False*/
            case(7):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.true_false', $this->data)->render();       
            break; 

            /*Speaking*/
            case(12):   
                $q_type = "Audio Based";        
                $new_qua = view(view_admin.'.question.question_type.speaking', $this->data)->render();       
            break; 

            /*costom type*/
            default:
                $q_type = "Chose Question Type"; 
               $new_qua = view(view_admin.'.question.question_type.fitb_single', $this->data)->render();
            break;  

        }
        //echo $new_qua;
        return response()->json(['html' => $new_qua, 'q_type' => $q_type]);
    }

    /* Edit Question */
    public function getQuestionEditTemplate(Request $request, $question_id)
    {
        $question_type = QuestionTypeModel::where('question_type_label_id',$request->input('question_type_label_id'))->first()->question_type_id;


        $this->data['question_type_level'] = QuestionTypeModel::where('question_type_label_id', $request->input('question_type_label_id'))->select('is_numeric_or_single_word')->first();

        $question_header = QuestionModel::getInfo($question_id);



        $new_qua = '';

        $this->data['question_header'] = $question_header;

        //dd(QuestionModel::getQuestionDetails($question_id,$question_header->question_type_id));


        $this->data['question_array'] = QuestionModel::getQuestionDetails($question_id,$question_header->question_type_id)[0];
        //dd($this->data['question_array']);



        
        $this->data['question_type_details'] = QuestionTypeModel::where('question_type_id', $question_type)->select('hint_text')->first();
        $this->data['question_difficulty_option'] = QuestionDifficultyModel::getInfo();
        $this->data['course_list'] = Course::getInfo();


        $this->data['course_difficulty_count'] = QuestionTaggingModel::where('question_id',$question_id)->count();

        $this->data['course_difficulty'] = QuestionTaggingModel::where('question_id',$question_id)->get();


        /*course structure data*/
        

        foreach ($this->data['course_difficulty'] as $key => $value)
        {


            $course = Course::find($value->courses_id);
            //dd($course);

            $this->data['course_structure'][$key] = CourseTemplateModel::leftJoin('adm_tran_course_template as ct','ct.parent_course_template_id','adm_tran_course_template.course_template_id')
            ->where('adm_tran_course_template.course_template_header_id',$course->course_template_header_id)
            ->orderBy('adm_tran_course_template.parent_course_template_id')
            ->select('adm_tran_course_template.*')
            ->selectRaw('COALESCE(ct.course_template_id,0) as child_id')

            ->get(); 

            $label = 0;
            foreach ($this->data['course_structure'][$key] as $key1 => $value1) {
              
                $lavel_option = CourseStructureModel::where('course_id',$value->courses_id)
                ->where('course_template_id',$value1->course_template_id);

                if($value1->parent_course_template_id!=0)
                {
                  $label_col='label-'.$label;
                  $lavel_option = $lavel_option->where('parent_course_structure_id',$value->$label_col);
                  $label =$label+1;   
                }
                


                $lavel_option = $lavel_option->get();

                $this->data['course_structure_opt'][$key][$key1] = $lavel_option;
            }
        }

        //dd($this->data['course_structure_opt']);
        /*End*/
        //dd($this->data['course_structure']);
 
    

        
        $position_pf_correct_ans = '';

        $this->data['examination_name_list'] = ExaminationNameModel::getClientExaminationName();

        $this->data['question_categories_list'] = QuestionCategoriesModel::getCategoriesName();


        //$this->data['course_question_difficulty_html'] = view(view_admin.'.question.course_question_difficulty', $this->data)->render();

        $this->data['course_question_difficulty_html'] = '';


        switch($question_type)
        {
            /*MCQ*/
            case(1):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.mcq', $this->data)->render();
            break;

            /* MSQ */        
            case(2):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.msq', $this->data)->render();
            break;

            /* Matching */
            case(3):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.matching', $this->data)->render();
            break;    

            /* Group MCQ */
            case(4):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.group_mcq', $this->data)->render();
            break;    

            /*Fill in the blanks*/
            case(5):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.fitb_single', $this->data)->render();
            break;


            /*Name the Following*/
            case (9):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.fitb_single', $this->data)->render();
            break;        


            /*Correct the sentence*/
            case (10):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.fitb_single', $this->data)->render();
            break;


            /*Subjective Question*/
            case(6):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.subjective', $this->data)->render();
            break;    

            /*True or False*/
            case(7):
                $q_type = "Chose Question Type"; 
                $new_qua = view(view_admin.'.question.question_type.true_false', $this->data)->render();       
            break; 

            /*Speaking*/
            case(12): 
                $q_type = "Audio Based";           
                $new_qua = view(view_admin.'.question.question_type.speaking', $this->data)->render();       
            break; 

            /*costom type*/
            default:
                $q_type = "Chose Question Type"; 
               $new_qua = view(view_admin.'.question.question_type.fitb_single', $this->data)->render();
            break;  
        }
        //echo $new_qua;
        return response()->json(['html' => $new_qua, 'q_type' => $q_type]);
    }

    /* difficulty row add */

    public function getDefficultyRow(Request $request)
    {
        $this->data['i'] = $request->input('i');
        $this->data['question_difficulty_option'] = QuestionDifficultyModel::getInfo();
        //$this->data['course_list'] = Course::getInfo();
        $this->data['course_list'] = Course::getClientCourse();
        $this->data['terms'] = Terms::getClientTerms();

        $this->data['examination_name_list'] = ExaminationNameModel::getClientExaminationName();
        $this->data['question_categories_list'] = QuestionCategoriesModel::getCategoriesName();

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

        $this->data['program_list'] = ProgramModel::getActiveTermProgram();



        $new_qua = view('admin.question.course_question_difficulty_row', $this->data)->render();
        echo $new_qua;
    }


    // public function imgConvertWord(Request $request)
    // {
    //     // Base64 encoded image data string
    //     $base64_string = $_REQUEST['imgageData'];


    //     $base64_image_size = preg_replace('#^data:image/\w+;base64,#i', '', $base64_string);

    //     // Decode the base64 string
    //     $image_data = base64_decode($base64_image_size);

    //     // Get image size
    //     $size_info = getimagesizefromstring($image_data);

    //     if ($size_info !== false) {
    //     $width = $size_info[0]; // Width of the image
    //     $height = $size_info[1]; // Height of the image


    //     } else {
    //     $width = 200; // Width of the image
    //     $height =300; // Height of the image
    //     }




    //     // Extract base64 image data
    //     $data = explode(',', $base64_string);
    //     //print_r($data);
    //     // Extract file extension
    //     $extension = pathinfo($data[0], PATHINFO_EXTENSION);
    //     // Decode base64 image data
    //     $img_data = base64_decode($data[1]);
    //     //echo $img_data;
    //     // Save image to file
    //     $img_name = 'con_'.rand();
    //     $location = AWS_PATH.'/equation_save/';
    //     file_put_contents($location.''.$img_name.'.png', $img_data);

    //     //AWS_PATH_SHOW.'/profile_img/'.$row->user_img

    //     //echo url().'/profile_img/'.$img_name.'.png';

    //     echo '<img src="'.url("/lms_media/equation_save/").'/'.$img_name.'.png' .'" width="'.$width.'" height="'.$height.'">';

      
    //     die;

    // }

    public function imgConvertWord_forAIS(Request $request)
    {
        // Base64 encoded image data string
        $base64_string = $_REQUEST['imgageData'];


        $base64_image_size = preg_replace('#^data:image/\w+;base64,#i', '', $base64_string);

        // Decode the base64 string
        $image_data = base64_decode($base64_image_size);

        // Get image size
        $size_info = getimagesizefromstring($image_data);

        if ($size_info !== false) {
        $width = $size_info[0]; // Width of the image
        $height = $size_info[1]; // Height of the image


        } else {
        $width = 200; // Width of the image
        $height =300; // Height of the image
        }




        // Extract base64 image data
        $data = explode(',', $base64_string);
        //print_r($data);
        // Extract file extension
        $extension = pathinfo($data[0], PATHINFO_EXTENSION);
        // Decode base64 image data
        $img_data = base64_decode($data[1]);
        //echo $img_data;
        // Save image to file
        $img_name = 'con_'.rand();
        $location = AWS_PATH.'/equation_save/';
        file_put_contents($location.''.$img_name.'.png', $img_data);

        //AWS_PATH_SHOW.'/profile_img/'.$row->user_img

        //echo url().'/profile_img/'.$img_name.'.png';

        echo '<img src="'.url("/lms_media/equation_save/").'/'.$img_name.'.png' .'" width="'.$width.'" height="'.$height.'">';

      
        die;

    }

    public function imgConvertWord(Request $request)
    {
        // Base64 encoded image data string
        $base64_string = $_REQUEST['imgageData'];

        // Remove data:image prefix to extract base64 string
        $base64_image_size = preg_replace('#^data:image/\w+;base64,#i', '', $base64_string);

        // Decode the base64 string
        $image_data = base64_decode($base64_image_size);

        // Get image size
        $size_info = getimagesizefromstring($image_data);

        if ($size_info !== false) {
            $width = $size_info[0]; // Width of the image
            $height = $size_info[1]; // Height of the image
        } else {
            $width = 200; // Default width
            $height = 300; // Default height
        }

        // Extract base64 image data
        // $data = explode(',', $base64_string);
        
        // // Decode base64 image data
        // $img_data = base64_decode($data[1]);

        // // Generate image name
        // $img_name = 'con_'.time().'.png';
        $folder = 'equation_save';
        $img_name = ImageHelper::ckeditorfile_upload($base64_string, $folder);
        $img_url = ImageHelper::file_get_path($folder.'/'.$img_name);
        //AWS_PATH_SHOW . '/' . $folder . '/' . $img_name

        // Check if S3 is enabled
        // $use_s3 = checkMailConfiguration('enable_s3_configuration');

        // if ($use_s3 == 'y') {
        //     // Store in S3
        //     Storage::disk('s3')->put('equation_save/'.$img_name, $img_data);
        //     $img_url = Storage::disk('s3')->url('equation_save/'.$img_name);
        // } else {
        //     // Store locally
        //     $location = public_path('lms_media/equation_save/');
        //     file_put_contents($location.$img_name, $img_data);
        //     $img_url = url('/lms_media/equation_save/'.$img_name);
        // }

        // Output image
        echo '<img src="'.$img_url.'" width="'.$width.'" height="'.$height.'">';

        die;
    }


    public function getQuestionRowTemplate(Request $request)
    {
        $i = $request->input('i');
        $question_type = QuestionTypeModel::where('question_type_label_id',$request->input('question_type_label_id'))->first()->question_type_id;
        $new_qua = '';
        $question_type_level = QuestionTypeModel::where('question_type_label_id', $request->input('question_type_label_id'))->select('is_numeric_or_single_word')->first();
        switch($question_type)
        {
            /* MCQ */
            case(1):
                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><div class="wizerd-input"><textarea required name="option[]" id="editor'.($i+2).'" class="form-control text-editor clear_txt height-34" placeholder="Enter option '.$i.'"/></textarea></div></td>';
                $new_qua .='<td><div class="wizerd-input"><input class="form-check-input" type="radio" name="is_correct" id="inlineRadio1" value="'.$i.'"/> Mark as correct</div></td>';
                $new_qua .='</tr>';
            break;

            /* MSQ */    
            case(2):
                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><div class="wizerd-input"><textarea required name="option[]" id="editor'.($i+2).'" class="form-control text-editor clear_txt height-34" placeholder="Enter option '.$i.'"/></textarea></div></td>';
                $new_qua .='<td><div class="wizerd-input"><input type="checkbox" name="is_correct[]" value="'.$i.'" class="form-check-input clear_opt"></div></td>';
                $new_qua .='</tr>';
            break;

            /* Matching */ 
            case(3):
                $new_qua .='<tr>';
                $new_qua .='<td>'.($i).'</td>';
                $new_qua .='<td><div class="wizerd-input"><textarea required name="loption[]" id="editor'.($i+2).'1" class="form-control text-editor clear_txt height-34" placeholder=""/></textarea></div></td>';
                $new_qua .='<td>'.(NUMTOALPHACAP[$i]).'</td>';
                $new_qua .='<td><div class="wizerd-input"><textarea required name="roption[]" id="editor'.($i+2).'2" class="form-control text-editor clear_txt height-34" placeholder=""/></textarea></div></td>';
                $new_qua .='</tr>';
            break;

            /* Group MCQ */
            case(4):
                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><div class="wizerd-input"><textarea required name="option[]" id="editor'.($i+2).'" class="form-control text-editor clear_txt height-34" placeholder="Enter option '.$i.'"/></textarea></div></td>';
                $new_qua .='<td class="text-center1"><div class="wizerd-input radio"><input class="form-check-input minimal" type="radio" name="is_correct" value="'.$i.'"> Mark as correct</div></td>';
                $new_qua .='</tr>';
            break;    

            /* Fill in the blanks Single */
            case(5):
                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                if($question_type_level->is_numeric_or_single_word == 'n'){
                    $new_qua .='<td><div class="wizerd-input"><textarea required name="option[]" id="editor'.($i+2).'" class="form-control text-editor clear_txt height-34" placeholder="Enter option '.$i.'"/></textarea></div></td>';
                } else {
                    $new_qua .='<td><div class="wizerd-input"><input name="option[]" id="number'.($i+2).'" type="number" class="form-control clear_txt height-34" step="any" placeholder="Enter option '.$i.'" /></div></td>';
                }
                
                $new_qua .='</tr>';
            break;

             /* Fill in the blanks Single */
            case(9):
                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><div class="wizerd-input"><textarea required name="option[]" id="editor'.($i+2).'" class="form-control text-editor clear_txt height-34" placeholder="Enter option '.$i.'"/></textarea></div></td>';
                $new_qua .='</tr>';
            break;

             /* Fill in the blanks Single */
            case(10):
                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><div class="wizerd-input"><textarea required name="option[]" id="editor'.($i+2).'" class="form-control text-editor clear_txt height-34" placeholder="Enter option '.$i.'"/></textarea></div></td>';
                $new_qua .='</tr>';
            break;

            default:

            $new_qua .='<tr>';
            $new_qua .='<td>'.$i.'</td>';
            $new_qua .='<td><div class="wizerd-input"><textarea required name="option[]" id="editor'.($i+2).'" class="form-control text-editor clear_txt height-34" placeholder="Enter option '.$i.'"/></textarea></div></td>';
            $new_qua .='</tr>';
                

            break;
                     
        }        
        echo $new_qua;

    }

    public function getMatchingQuestionRowTemplateAnswerOption(Request $request)
    {

        $i = $request->input('i');
        $question_type = $request->input('question_type');
        $new_qua = '';

        $new_qua .='<tr>';
        $new_qua .='<td>'.$i.'</td>';
        $new_qua .='<td><div class="wizerd-input"><textarea required name="option[]" id="editor'.($i).'" class="form-control text-editor clear_txt height-34" placeholder="Enter Answer Option '.$i.'"/></textarea></div></td>';
        $new_qua .='<td class="text-center"><div class="radio"><label><input class="minimal" type="radio" name="is_correct" value="'.$i.'">Mark as correct</label></div></td>';
        $new_qua .='</tr>';

        echo $new_qua;
    }

    public function getMatchingOptionRowTemplate(Request $request)
    {

        $i = $request->input('i');
        $question_type = $request->input('question_type');
        $new_qua = '';

        switch($question_type)
        {

            /* Matching */ 
            
            case(3):

                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><input value="" required name="loption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';

                $new_qua .='<td>'.NUMTOALPHACAP[$i].'</td>';

                $new_qua .='<td><input value="" required name="roption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';


                $new_qua .='</tr>';
                break;

                 
        }        

        echo $new_qua;

    }

    public function todayAddQuestion(Request $request)
    {


        $question_type_id =  QuestionTypeModel::where('question_type_label_id',$request->input('question_type_id'))->first()->question_type_id;

    
        $this->data['question_header'] = [];

       $today = $date = date('Y-m-d 00:00:01');

       //dd($today);
       

        $this->data['question_array'] = QuestionModel::getQuestionDetails(null,$request->input('question_type_id'));

        //dd($this->data['question_array']);

   

        switch ($question_type_id) {
            case(1):


                $formHtml = view('admin.question.view_qution',$this->data)->render();

                break;

            case(2):
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;

            case(3):
                $formHtml = view('admin.question.view_qution_matching',$this->data)->render();
                break;

            case(4):
                $formHtml = view('admin.question.view_qution_paragraph',$this->data)->render();
                break; 

            case(5):
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;


            case(9):
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;

            case(10):
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;    
                    

            case(6):
                $formHtml = view('admin.question.view_qution_descriptive',$this->data)->render();
                break;

            case(7):
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;                    

            
            default:
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;

        }

        return \Response::json(['html'=>$formHtml, 'action'=>'']);
        
    }

    public function getQuestion(Request $request,$question_id)
    {
        $this->data = QuestionModel::getInfo($question_id);
        return \Response::json($this->data);
    }

    public function getQuestionforevaluation(Request $request,$question_id)
    {
        $this->data['getquestion'] = QuestionModel::getInfoforevaluation($question_id);
        $this->data['co_array'] = CoModel::leftJoin('adm_tran_question_co_tagging as qct','qct.co_id','adm_mst_co.co_id')
                          ->where('qct.question_id',$question_id)
                          ->orderBy('adm_mst_co.co_order')
                          ->select(['qct.question_co_tagging_id','adm_mst_co.co_id','adm_mst_co.co_order'])->groupBy('adm_mst_co.co_order')->get();

        $this->data['btl_array'] = BloomsTaxonomyLevel::leftJoin('adm_tran_question_btl_tagging as qbt','adm_mst_blooms_taxonomy_level.blooms_taxonomy_level_id','qbt.blooms_taxonomy_level_id')
                          ->where('qbt.question_id',$question_id)
                          ->orderBy('adm_mst_blooms_taxonomy_level.blooms_taxonomy_level_id')
                          ->select(['qbt.question_btl_tagging_id','adm_mst_blooms_taxonomy_level.blooms_taxonomy_level_id','adm_mst_blooms_taxonomy_level.name'])->groupBy('adm_mst_blooms_taxonomy_level.blooms_taxonomy_level_id')->get();


        $formHtml = view('admin.question.view_question_for_evaluation',$this->data)->render();
        return \Response::json(['question_txt'=>$formHtml, 'action'=>'']);
        
    }

    public function viewQuestion(Request $request,$question_id=null)
    {

   

        $this->data['question_header'] = [];

        if($question_id)
        {
            $this->data['question_header'] = QuestionModel::getInfo($question_id);
         
        }

        $this->data['question_array'] = QuestionModel::getQuestionDetails($question_id,$this->data['question_header']->question_type_id);
        
        //dd($this->data['question_array']);

        //$formHtml = view(view_admin.'.terms.form', $this->data)->render();
        //return \Response::json(['html'=>$formHtml, 'action'=>route('terms.update', $id)]);

        switch ($this->data['question_header']->question_type_id) {
            case(1):


                $formHtml = view('admin.question.view_qution',$this->data)->render();

                break;

            case(2):
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;

            case(3):
                $formHtml = view('admin.question.view_qution_matching',$this->data)->render();
                break;

            case(4):
                $formHtml = view('admin.question.view_qution_paragraph',$this->data)->render();
                break; 

            case(5):
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;


            case(9):
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;

            case(10):
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;    
                    

            case(6):
                $formHtml = view('admin.question.view_qution_descriptive',$this->data)->render();
                break;

            case(12):
                $formHtml = view('admin.question.view_qution_speaking',$this->data)->render();
                break;

            case(7):
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;                    

            
            default:
                $formHtml = view('admin.question.view_qution',$this->data)->render();
                break;

             

                
        }

        return \Response::json(['html'=>$formHtml, 'action'=>'']);
    }


    public function passageView(Request $request)
    {

        $paragraph_contain_id = $request->input('paragraph_contain_id');
        $this->data['value'] = ParagraphContainModel::find($paragraph_contain_id);

       

        return view('admin.question.passage_view',$this->data);
       
    }



    public function viewExamTemplate(Request $request)
    {

        $examination_configuration_id = $request->input('examination_configuration_id');
        $this->data['per_info'] = ExaminationConfigurationModel::find($examination_configuration_id);
        return view('admin.exam_template.view',$this->data);
      
    }


    public function pragraphContain(Request $request)
    {
        $this->data['pragraph_cotain'] = ParagraphContainModel::where('status','on')->get();
        return view('admin.question.pragraph_cotain',$this->data);
    }

    public function viewIntegratedQuestionPaper(Request $request)
    {
        $question_paper_master_id = $request->question_paper_master_id;

        $this->data['question_array'] = QuestionModel::getQuestionPaperIntregateQuestion($question_paper_master_id,1);
        


        return view('admin.question_paper.view_integrated_questionpaper',$this->data);
    }


    public function getDefaultQuestionPaperFormate(Request $request)
    {

        $question_paper_master_id = $request->input('question_paper_master_id');

        $paper_structure_details_id = '';

        $group_name = '';
        $total_number_question = '';
        $pass_marks = '';
        $have_same_weightage='';
        $weightage = '';
        $have_negative_marks = '';
        $negative_marks = '';
        $have_partial_marks = '';
        $partial_marks = '';
        $details = '';



        if($question_paper_master_id)
        {
            $per_info_count = PaperStructureDetailsModel::where('question_paper_master_id',$question_paper_master_id)->count();
            if($per_info_count)
            {
                $per_info_count = PaperStructureDetailsModel::where('question_paper_master_id',$question_paper_master_id)->first();

                $paper_structure_details_id = $per_info_count->paper_structure_details_id;

                $group_name = $per_info_count->group_name;
                $total_number_question = $per_info_count->total_number_question;
                $pass_marks = $per_info_count->pass_marks;
                $have_same_weightage=$per_info_count->have_same_weightage;
                $weightage = $per_info_count->weightage;
                $have_negative_marks = $per_info_count->have_negative_marks;
                $negative_marks = $per_info_count->negative_marks;
                $have_partial_marks = $per_info_count->have_partial_marks;
                $partial_marks = $per_info_count->partial_marks;
                $details = $per_info_count->details;
            }
        }

        $new_qua = '';

        $new_qua .= '<input type="hidden" value="'.$paper_structure_details_id.'" name="paper_structure_details_id" >';


  
        $new_qua .= '<div class="row">';
            $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">' .__('adminstaticword.total_number_of').' '.__('adminstaticword.question').':</label>';
                $new_qua .= '<input value="'.$total_number_question.'" required name="total_number_question" type="text" class="form-control clear_txt" placeholder=""/>';

            $new_qua .= '</div>';


            $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.Pass').' '.__('adminstaticword.Marks').' :</label>';
                $new_qua .= '<input value="'.$pass_marks.'" name="pass_marks" type="text" class="form-control clear_txt" placeholder="" />';

            $new_qua .= '</div>';

        $new_qua .= '</div>';
        $new_qua .= '<br>';

        $new_qua .= '<div class="row">';
        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Have Same Weightage Question? :</label>';
        $new_qua .= '<select class="form-control js-example-basic-single have_same_weightage effect" name="have_same_weightage"   required>';
        $new_qua .= '<option value="on" '.($have_same_weightage == "on" ? "selected" : "").' >Yes</option>';
        $new_qua .= '<option value="off" '.($have_same_weightage == "off" ? "selected" : "").'>No</option>';

        $new_qua .= '</select>';

        $new_qua .= '</div>';


        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Weightage of Question :</label>';
        $new_qua .= '<input value="'.$weightage.'" name="weightage" type="text" class="form-control effect_on" placeholder="" '.($have_same_weightage == "off" ? "readonly" : "").' />';

        $new_qua .= '</div>';

        $new_qua .= '</div>';
        $new_qua .= '<br>';


        $new_qua .= '<div class="row">';
        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Have Negative Marks? :</label>';
        $new_qua .= '<select class="form-control js-example-basic-single have_negative_marks effect" name="have_negative_marks"  required>';
        $new_qua .= '<option value="on" '.($have_negative_marks == "on" ? "selected" : "").'>Yes</option>';
        $new_qua .= '<option value="off" '.($have_negative_marks == "off" ? "selected" : "").' >No</option>';

        $new_qua .= '</select>';

        $new_qua .= '</div>';


        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Negative Marks(%):</label>';
        $new_qua .= '<input value="'.$negative_marks.'" name="negative_marks" type="text" class="form-control effect_on" placeholder="" '.($have_negative_marks == "off" ? "readonly" : "").' />';

        $new_qua .= '</div>';

        $new_qua .= '</div>';




        $new_qua .= '<div class="row">';
        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Have Partial Marks? :</label>';
        $new_qua .= '<select class="form-control js-example-basic-single have_partial_marks effect" name="have_partial_marks"  required>';
        $new_qua .= '<option value="on"  '.($have_partial_marks == "on" ? "selected" : "").'>Yes</option>';
        $new_qua .= '<option value="off"  '.($have_partial_marks == "off" ? "selected" : "").' >No</option>';

        $new_qua .= '</select>';

        $new_qua .= '</div>';


        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Partial Marks(%):</label>';
        $new_qua .= '<input value="'.$partial_marks.'" name="partial_marks" type="text" class="form-control effect_on" placeholder="" '.($have_partial_marks == "off" ? "readonly" : "").' />';

        $new_qua .= '</div>';






        $new_qua .= '</div>';
        $new_qua .= '<br>';

        echo $new_qua;

    }

    public function getHierarchTagging(Request $request)
    {
        
        if(!$request->input('course_id'))
        {
            return '';
        }
        $course_id = $request->input('course_id');
        $this->data['row'] = $request->input('row');

        $this->data['course']=$course = Course::find($course_id);

        $this->data['templates'] = CourseTemplateModel::leftJoin('adm_tran_course_template as ct','ct.parent_course_template_id','adm_tran_course_template.course_template_id')
        ->where('adm_tran_course_template.course_template_header_id',$course->course_template_header_id)
        ->orderBy('adm_tran_course_template.parent_course_template_id')
        ->select('adm_tran_course_template.*')
        ->selectRaw('COALESCE(ct.course_template_id,0) as child_id')

        ->get();

       

        $first_templates_row = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('parent_course_template_id',0)->first();
       //$first_templates_row = CourseStructureModel

        $this->data['first_lavel_option'] = array();

       if(CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('parent_course_template_id',0)->count())
       {
        $this->data['first_lavel_option'] = CourseStructureModel::where('course_id',$course_id)->where('course_template_id',$first_templates_row->course_template_id)->get();
       }
       
       $this->data['blooms_taxonomy_levels'] = BloomsTaxonomyLevel::where('client_id',Auth::User()->client_id)->get(['blooms_taxonomy_level_id','name']);
       $this->data['co_list'] = CoModel::where('mst_courses_id',$course->mst_courses_id)->where('client_id',Auth::User()->client_id)->selectRaw('co_id, CONCAT("CO", co_order) as name,co_order')->get();

       $new_qua = view('admin.course.course_stucture_opt', $this->data)->render();
       
       echo $new_qua;
    }

    public function getCourseTagging(Request $request)
    {
        if(!$request->input('course_id') )
        {
            return '';
        }

        $mst_course_id = $request->input('course_id');

        // if(!$request->input('course_id') || !$request->input('term_id'))
        // {
            $term_id = $request->input('term_id');

            $course_id = Course::where('mst_courses_id',$mst_course_id);
            if($request->input('term_id'))
            {
                $course_id = $course_id->where('term_id',$term_id);
            }
                $course_id = $course_id->orderBy('id','DESC')->count() ? $course_id->first()->id : 0;
        // else{
        //     $course_id = '0';
        // }

        if($course_id!=0)
        {

        $this->data['row'] = '1';

        $this->data['course']=$course = Course::find($course_id);

        $this->data['templates'] = CourseTemplateModel::leftJoin('adm_tran_course_template as ct','ct.parent_course_template_id','adm_tran_course_template.course_template_id')
        ->where('adm_tran_course_template.course_template_header_id',$course->course_template_header_id)
        ->orderBy('adm_tran_course_template.parent_course_template_id')
        ->select('adm_tran_course_template.*')
        ->selectRaw('COALESCE(ct.course_template_id,0) as child_id')

        ->get();

       

        $first_templates_row = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('parent_course_template_id',0)->first();
       //$first_templates_row = CourseStructureModel

        $this->data['first_lavel_option'] = array();

       if(CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('parent_course_template_id',0)->count())
       {
        $this->data['first_lavel_option'] = CourseStructureModel::where('course_id',$course_id)->where('course_template_id',$first_templates_row->course_template_id)->get();
       }
       
       $this->data['blooms_taxonomy_levels'] = BloomsTaxonomyLevel::where('client_id',Auth::User()->client_id)->get(['blooms_taxonomy_level_id','name']);
       $this->data['co_list'] = CoModel::where('mst_courses_id',$course->mst_courses_id)->where('client_id',Auth::User()->client_id)->select(['co_id','CONCAT("CO", co_order) as name','co_order']);

        
        $new_qua = view('admin.course.course_stucture_opt', $this->data)->render();
        
       echo $new_qua;
        }
        else{
            echo '';
        }
    }

    public function getCoWithDesc(Request $request)
    {
        if(!$request->input('course_id'))
        {
            return true;
        }
        $course_id = $request->input('course_id');
        $this->data['row'] = $request->input('row');

        $this->data['course']=$course = Course::find($course_id);

        $this->data['templates'] = CourseTemplateModel::leftJoin('adm_tran_course_template as ct','ct.parent_course_template_id','adm_tran_course_template.course_template_id')
        ->where('adm_tran_course_template.course_template_header_id',$course->course_template_header_id)
        ->orderBy('adm_tran_course_template.parent_course_template_id')
        ->select('adm_tran_course_template.*')
        ->selectRaw('COALESCE(ct.course_template_id,0) as child_id')

        ->get();

       

        $first_templates_row = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('parent_course_template_id',0)->first();
       //$first_templates_row = CourseStructureModel

        $this->data['first_lavel_option'] = array();

       if(CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('parent_course_template_id',0)->count())
       {
        $this->data['first_lavel_option'] = CourseStructureModel::where('course_id',$course_id)->where('course_template_id',$first_templates_row->course_template_id)->get();
       }
       
       $this->data['blooms_taxonomy_levels'] = BloomsTaxonomyLevel::where('client_id',Auth::User()->client_id)->get(['blooms_taxonomy_level_id','name']);
       $this->data['co_list'] = CoModel::where('mst_courses_id',$course->mst_courses_id)->where('client_id',Auth::User()->client_id)->get(['co_id','co_order','description']);
       //dd($this->data['co_list']);
        
       // $new_qua = view('admin.course.co_structure', $this->data)->render();
        
     //  echo $new_qua;
        $formHtml = view('admin.course.co_structure', $this->data)->render();
        return \Response::json(['html'=>$formHtml]);
    }


    public function getCourseQuestionType(Request $request)
    {

        $course_id = $request->input('course_id');
        $lavel_option = QuestionTaggingModel::join('adm_tran_question as q','q.question_id','adm_tran_question_tagging.question_id')
        ->join('adm_mst_question_type_label as qtl','qtl.question_type_label_id','q.question_type_label_id')
        ->where('adm_tran_question_tagging.courses_id',$course_id)
        ->groupBy('q.question_type_label_id')
        ->select('qtl.question_type_label_id','qtl.name')
        ->get();

        return response()->json($lavel_option);

    }

    public function getCourseStructChildOpt(Request $request)
    {
        $course_id = $request->input('course_id');
        $course_template_id = $request->input('child');
        $parent_course_structure_id = $request->input('parent_course_structure_id');
        $lavel_option = CourseStructureModel::where('course_id',$course_id)->where('course_template_id',$course_template_id)->where('parent_course_structure_id',$parent_course_structure_id)->get();

        return response()->json($lavel_option);


    }

    public function getGroupStructure(Request $request)
    {
        $question_paper_master_id = $request->input('question_paper_master_id');
        $paper_structure_details_id = $request->input('paper_structure_details_id');
        $paper_structure_details_info = PaperStructureDetailsModel::where('paper_structure_details_id',$paper_structure_details_id)->first();
        $get_question =QuestionPaperIntegrateQuestionModel::getGroupInfo($question_paper_master_id); 


        $new_qua ='';
        $new_qua .= '<table id="group_question_table" class="table table-bordered table-striped table-responsive display nowrap">';

        $new_qua .= '<thead>';
        $new_qua .= '<tr>';
        $new_qua .= '<th>';#</th>
        $new_qua .= '<th>Select<br><input class="form-check-input" type="checkbox" value="" id=""></th>';
        $new_qua .= '<th>'. __('adminstaticword.question').'</th>';

        $new_qua .= '<th>'. __('adminstaticword.Weightage').'</th>';

        if($paper_structure_details_info->have_negative_marks == 'on')
        $new_qua .= '<th>'. __('adminstaticword.Negative_marks_p').'</th>';

        if($paper_structure_details_info->have_partial_marks == 'on')
        $new_qua .= '<th>'. __('adminstaticword.Partial_marks_p').'</th>';

        $new_qua .= '<th>'.__('adminstaticword.view').'</th>';

        $new_qua .= '</tr>';
        $new_qua .= '</thead>';

        $new_qua .= '<tbody>';

        
        foreach ($get_question as $key => $value) {
            
        
        $new_qua .= '<tr>';
        
        $new_qua .= '<td></td>';

        $new_qua .= '<td><input class="form-check-input"  type="checkbox" name="question_id[]"  value="'.$value->question_id.'"></td>';
        $new_qua .= '<td>'.strip_tags($value->question_txt).'</td>';
        $new_qua .= '<td><input value="'.$paper_structure_details_info->weightage.'" required="required" name="weightage[]" type="text" class="form-control clear_txt" placeholder=""/></td>'; 


        if($paper_structure_details_info->have_negative_marks == 'on')
        $new_qua .= '<td><input value="'.$paper_structure_details_info->negative_marks.'"  name="negative_marks[]" type="text" class="form-control clear_txt" placeholder=""/></td>';


        if($paper_structure_details_info->have_partial_marks == 'on')
        $new_qua .= '<td><input value="'.$paper_structure_details_info->partial_marks.'"  name="partial_marks[]" type="text" class="form-control clear_txt" placeholder=""/></td>';


        $new_qua .= '<td>';
        $new_qua .= '<a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion" href="#" model-data="">';
        $new_qua .= '<i class="fa fa-fw fa-eye"></i></a>';
        $new_qua .= '</td>';              

        $new_qua .= '</tr>';

        }

      

        $new_qua .= '</tbody>';
        $new_qua .= '</table>';

        echo $new_qua;  

    }

    public function getCourseSubject(Request $request)
    {



        $course_list = Course::getInfo();
        


        $i = $request->input('i');
        $new_qua = '';
     
                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id hierarch_tagging" name="courses_id[]"  required>';
                $new_qua .='<option value="" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';


             

                
            
                $new_qua .='</tr>';
                echo $new_qua;

    }

    public function getCourseSubjectEdit(Request $request)
    {



        $course_list = Course::getInfo();
   


        $i = $request->input('i');
        $new_qua = '';
     
                $new_qua .='<tr>';
                
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id hierarch_tagging" name="courses_id[]"  required>';
                $new_qua .='<option value="" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';



                $new_qua.='<td><input type="button" name="btn_rem_dificalty" value="Remove Course"  class="btn btn-danger bW remove_course"><td>';

                
            
                $new_qua .='</tr>';
                echo $new_qua;

    }

    public function image_uploader(Request $request)
    {
        $CKEditor = $request->input('CKEditor');
        $CKEditorFuncNum = $request->input('CKEditorFuncNum');
        return view('media.index',compact('CKEditor','CKEditorFuncNum'));
    }

    // public function ckeditor_upload(Request $request)
    // {
    //   $base64image = $request->input('base64image');
    // //   if(checkMailConfiguration('ckeditor_image_upload_as_base64') == 'y') {
    // //     $url = $base64image;
    // //   } else {
    // //     $fileName = "cke-".time().".png";
    // //     $path = public_path('ckeditor/' . $fileName);
    // //     Image::make(file_get_contents($base64image))->save($path);
    // //     $url = asset('ckeditor/'.$fileName);
    // //   }
    // $folder = 'ckeditor';    

    // $filename = ImageHelper::ckeditorfile_upload($base64image, $folder,);
    // $use_s3 = env('USE_S3');
    // if ($use_s3) {
    //     $url = env('AWS_URL') . '/' . $folder . '/' . $filename; 
    // } else {
    //     $url = asset($folder . '/' . $filename); 
    // }
    //   return response()->json(['status'=>1, 'url'=> $url]);
    // }

    public function ckeditor_upload(Request $request)
{
    $base64image = $request->input('base64image');
    if(checkMailConfiguration('ckeditor_image_upload_as_base64') == 'y') {
      $url = $base64image;
    }
    else {
      $folder = 'ckeditor';
      $url = ImageHelper::ckeditorfile_upload($base64image, $folder);
    }
    

    return response()->json(['status' => 1, 'url' => $url]);
}


    
    public function programTearmCourse(Request $request)
    {
        if($request->program_term_id)
        {
            $program_term = explode('###',$request['program_term_id']);

          

            $program_id = $program_term[0];
            $term_id = $program_term[1];
        }
        else
        {

            $program_id = $request['program_id'];
            $term_id = $request['term_id'];

        }

        //$term_id =$request->input('term_id');
        //$program_id =$request->input('program_id');
        $result = Course::programTearmCourse($program_id,$term_id);
        
       
        return response()->json($result);

    }

    public function programTermMstCourse(Request $request)
    {
        if($request->program_term_id)
        {
            $program_term = explode('###',$request['program_term_id']);

          

            $program_id = $program_term[0];
            $term_id = $program_term[1];
        }
        else
        {

            $program_id = $request['program_id'];
            $term_id = $request['term_id'];

        }

        //$term_id =$request->input('term_id');
        //$program_id =$request->input('program_id');
        $result = Course::programTermMstCourse($program_id,$term_id);
        
       
        return response()->json($result);

    }


    public function courseSection(Request $request)
    {

        $course_id =$request->input('course_id');
        $result = SectionModel::courseSection($course_id);
        return response()->json($result);

    }

    public function courseSectionFormatted(Request $request)
    {
        $course_id = $request->input('course_id');
        $sections = SectionModel::courseSection($course_id);
        
        // Transform array to key-value format for JavaScript
        $result = [];
        foreach($sections as $section) {
            // Handle both array and object responses
            if (is_array($section)) {
                $result[$section['section_id']] = $section['name'];
            } else {
                $result[$section->section_id] = $section->name;
            }
        }
        
        return response()->json($result);
    }

    public function sectionTeacher(Request $request)
    {
 
        $course_id =$request->input('course_id');
        $section_id =$request->input('section_id');
        $result = SectionModel::sectionTeacher($course_id,$section_id);
        return response()->json($result);

    }

    public function sectionTeacherFormatted(Request $request)
    {
        $course_id = $request->input('course_id');
        $section_id = $request->input('section_id');
        $teachers = SectionModel::sectionTeacher($course_id, $section_id);
        
        // Transform array to key-value format for JavaScript
        $result = [];
        foreach($teachers as $teacher) {
            // Handle both array and object responses
            if (is_array($teacher)) {
                $result[$teacher['id']] = $teacher['full_name'];
            } else {
                $result[$teacher->id] = $teacher->full_name;
            }
        }
        
        return response()->json($result);
    }

    public function get_teacher_bysection(Request $request)
    {
        $course_id =$request->input('course_id');
        $section_id =$request->input('section_id');

        $course_users = CourseUser::join('users','users.id','adm_trn_course_user.user_id')
        ->where('adm_trn_course_user.client_id',Auth::user()->client_id)
        ->where('adm_trn_course_user.course_id',$course_id);
        if($section_id)
        {
            $course_users = $course_users->where('adm_trn_course_user.section_id',$section_id);
        }
        $course_users = $course_users->groupBy('users.id')
        ->pluck('users.full_name','users.id')->all();

        return $course_users;
    }

    public function get_teacher_bysections(Request $request)
    {
        $course_id =$request->input('course_id');
        $section_id =$request->input('section_id');
        $section_ids = collect($section_id)
                ->map(function($item) {
                    $parts = explode(',', $item);
                    return trim($parts[0]);
                })
                ->values()
                ->toArray();
        //dd($section_ids);

        $course_users = CourseUser::join('users','users.id','adm_trn_course_user.user_id')
        ->where('adm_trn_course_user.client_id',Auth::user()->client_id)
        ->where('adm_trn_course_user.course_id',$course_id);
        if($section_ids)
        {
            $course_users = $course_users->whereIn('adm_trn_course_user.section_id',$section_ids);
        }
        $course_users = $course_users->groupBy('users.id')->pluck('users.full_name','users.id')->all();
        return $course_users;
    }

    public function getErpTeacherBySections(Request $request)
    {
        $course_id =$request->input('course_id');
        $section_id =$request->input('section_id');
        $course_users = CourseUser::from('adm_trn_course_user as cu')
                          ->join('courses as c','c.id','cu.course_id')
                          ->join('adm_mst_courses as mc','mc.mst_courses_id','c.mst_courses_id')
                          ->join('adm_mst_section as s','s.section_id','cu.section_id')
                          ->join('users','users.id','cu.user_id')
                          ->where('cu.client_id',Auth::user()->client_id)
                          ->where('mc.erp_id',$course_id);
        if($section_id)
        {
          $course_users = $course_users->whereIn('s.erp_id',$section_id);
        }
        $course_users = $course_users->groupBy('users.id')->pluck('users.full_name','users.email')->all();
        return $course_users;
    }

    public function getCourseByProgramTerm(Request $request)
    {

        if($request->program_term_id)
        {
            $program_term = explode('###',$request['program_term_id']);



            $program_id = $program_term[0];
            $term_id = $program_term[1];
        }
        else
        {

            $program_id = $request['program_id'];
            $term_id = $request['term_id'];

        }

        

      
        if($program_id || $term_id)
        {
            $course = Course::join('adm_tran_course_student as cs','cs.course_id','courses.id')
                                            ->join('users as u','cs.user_id','u.id');
            if($program_id && $term_id) {
                $course = $course->where('courses.program_id', $program_id);
                $course = $course->where('courses.term_id', $term_id);
            }
            else if($program_id && !$term_id) {
                $course = $course->where('courses.program_id', $program_id);
            }
            else {
                $course = $course->where('courses.term_id', $term_id);
            }
            $course = $course->where('courses.client_id', Auth::User()->client_id)
                                            ->where('courses.is_active', 'y')
                                            ->where('cs.user_id', Auth::User()->id)
                                            ->select('courses.id', DB::raw("CONCAT(courses.title, ' (', courses.course_code, ')') as title"))
                                            ->pluck('title','id')->all();
        }
        return response()->json($course);
    }

    public function getCourseByUnivProgram(Request $request)
    {
        $courses = [];

        if ($request->has('university_program')) {
            $university_program_id = $request->input('university_program');

            $courses = Course::join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'courses.mst_courses_id')
                ->where('upc.university_program_id', $university_program_id)
                ->where('courses.client_id', Auth::User()->client_id)
                ->where('courses.is_active', 'y')
                ->select('courses.id', DB::raw("CONCAT(courses.title, ' (', courses.course_code, ')') as title"))
                ->pluck('title', 'id')
                ->all();
        }

        return response()->json($courses);
    }

    public function getNewAssignCourseByProgramTerm(Request $request)
    {


        $program_id = $request->program_term_id;
        $term_id = $request->term_id;
     
        if($program_id || $term_id)
        {
            $course = Course::join('adm_tran_course_student as cs','cs.course_id','courses.id')
                                            ->join('users as u','cs.user_id','u.id');
            if($program_id && $term_id) {
                $course = $course->where('courses.program_id', $program_id);
                $course = $course->where('courses.term_id', $term_id);
            }
            else if($program_id && !$term_id) {
                $course = $course->where('courses.program_id', $program_id);
            }
            else {
                $course = $course->where('courses.term_id', $term_id);
            }
            $course = $course->where('courses.client_id', Auth::User()->client_id)
                                            ->where('courses.is_active', 'y')
                                            ->where('cs.user_id', Auth::User()->id)
                                            ->pluck('courses.title','courses.id')->all();
        }
        return response()->json($course);
    }

    public function getCourseByProgramTermUser(Request $request)
    {

        $program_id = $request['program_id'];
        $term_id = $request['term_id'];
        //dd($program_id);
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        if($program_id || $term_id)
        {
            $course = Course::join('adm_trn_course_user as cs','cs.course_id','courses.id')
                    ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                    ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')
                    ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                    ->leftjoin('users as u','cs.user_id','u.id');

            if(!empty($parentChildAccount))
            {
            $course = $course->whereIn('up.academic_struct_id',$parentChildAccount);
            }  

            if($program_id) {
                $course = $course->where('upcs.program_id', $program_id);
                //$course = $course->where('courses.term_id', $term_id);
            }
            if($term_id) {
                //$course = $course->where('courses.program_id', $program_id);
                $course = $course->where('courses.term_id', $term_id);
            }
           
            $course = $course->where('courses.client_id', Auth::User()->client_id)
            ->where('courses.is_active', 'y');
            if(Auth::User()->user_type == 't')
            {
            $course = $course->where('cs.user_id', Auth::User()->id);
            }


            // $course = $course->pluck('courses.title','courses.mst_courses_id')->all();
            $course = $course->select('courses.id', DB::raw("CONCAT(courses.title, ' (', courses.course_code, ')') as title"));

            $course = $course->pluck('title','id')->all();
        }
        return response()->json($course);
    }

    public function getCourseByProgramTermExamSchedule(Request $request)
    {
        $university_program_id = $request['university_program_id'];

        $program_id = $request['program_id'];
        $term_id = $request['term_id'];
        //dd($program_id);
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        if($program_id || $term_id)
        {
            /*
            $course = Course::join('adm_trn_course_user as cs','cs.course_id','courses.id')
                    ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                    ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')
                    ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                    ->leftjoin('users as u','cs.user_id','u.id');

            if(!empty($parentChildAccount))
            {
            $course = $course->whereIn('up.academic_struct_id',$parentChildAccount);
            }  

            if($program_id) {
                $course = $course->where('upcs.program_id', $program_id);
                //$course = $course->where('courses.term_id', $term_id);
            }
            if($term_id) {
                //$course = $course->where('courses.program_id', $program_id);
                $course = $course->where('courses.term_id', $term_id);
            }
           
            $course = $course->where('courses.client_id', Auth::User()->client_id)
            ->where('courses.is_active', 'y');
            if(Auth::User()->user_type == 't')
            {
            $course = $course->where('cs.user_id', Auth::User()->id);
            }


            $course = $course->pluck('courses.title','courses.mst_courses_id')->all();
            */

            $course = Course::join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'courses.mst_courses_id')
            ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
            ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id');

            if($university_program_id) {
                $course = $course->where('upc.university_program_id', $university_program_id);
            }

            if(!empty($parentChildAccount))
            {
                $course = $course->whereIn('up.academic_struct_id',$parentChildAccount);
            }

            if($program_id) {
                $course = $course->where('upcs.program_id', $program_id);
            }

            if($term_id) {
                //$course = $course->where('courses.program_id', $program_id);
                $course = $course->where('courses.term_id', $term_id);
            }

            $course = $course->where('courses.client_id', Auth::User()->client_id)
            ->where('courses.is_active', 'y');

            $course = $course->groupBy('courses.id');

            $course = $course->select('courses.mst_courses_id', DB::raw("CONCAT(courses.title, ' (', courses.course_code, ')') as title"));

            $course = $course->pluck('title','mst_courses_id')->all();
        }
        return response()->json($course);
    }

    public function getErpCourseListByTermProgram(Request $request)
    {

        $program_id = $request['program_id'];
        $term_id = $request['term_id'];
        //dd($program_id);
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        if($program_id || $term_id)
        {
            $course = Course::join('adm_mst_courses as mc','mc.mst_courses_id','courses.mst_courses_id')
                    ->join('adm_trn_course_user as cs','cs.course_id','courses.id')
                    ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                    ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')
                    ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                    ->join('adm_mst_program as p','p.program_id','upcs.program_id')
                    ->join('adm_trn_term as t','t.term_id','courses.term_id')
                    ->leftjoin('users as u','cs.user_id','u.id');

            if(!empty($parentChildAccount))
            {
            $course = $course->whereIn('up.academic_struct_id',$parentChildAccount);
            }  

            if($program_id) {
                $course = $course->where('p.erp_id', $program_id);
                //$course = $course->where('courses.term_id', $term_id);
            }
            if($term_id) {
                //$course = $course->where('courses.program_id', $program_id);
                $course = $course->where('t.erp_id', $term_id);
            }
           
            $course = $course->where('courses.client_id', Auth::User()->client_id)
            ->where('courses.is_active', 'y');
            if(Auth::User()->user_type == 't')
            {
            $course = $course->where('cs.user_id', Auth::User()->id);
            }


            $course = $course->pluck('courses.title','mc.erp_id')->all();
        }
        return response()->json($course);
    }

    public function getExamByCourse(Request $request)
    {
        $id = $request['course_id'];
        $exams = ExaminationModel::from('adm_tran_examination as e')
                    ->join('adm_mst_examination_configuration_details as ed','ed.examination_configuration_id','e.exam_configuration_id')
                    ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'ed.examination_configuration_id')
                    ->join('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
                    ->join('users as u','aes.student_id','u.id')
                    ->where('ed.course_id', $id)
                    ->whereNull('ec.examination_schedule_id')
                    ->whereNull('ec.examination_schedule_details_id')
                    ->where('e.client_id', Auth::User()->client_id)
                    ->where('e.is_active', 'y');

                    if(Auth::User()->user_type == 's')
                    {
                        $exams =  $exams->where('aes.student_id', Auth::User()->id);
                    }
        $exams =  $exams->pluck('e.name','e.examination_id')->all();
        return response()->json($exams);
    }


    public function getExamByProgramTermCourseUser(Request $request)
    {
        
        $exams = ExaminationModel::from('adm_tran_examination as e')
        ->join('adm_mst_examination_configuration_details as ed','ed.examination_configuration_id','e.exam_configuration_id')

        ->join('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
        ->join('users as u','aes.student_id','u.id')
        ->leftJoin('courses as c','c.id','ed.course_id')
        //->where('ed.course_id', $id)


        ->where('e.client_id', Auth::User()->client_id)
        ->where('e.is_active', 'y');

        if(Auth::User()->user_type == 's')
        {
            $exams =  $exams->where('aes.student_id', Auth::User()->id);
        }
        if($request->program_id)
        {
            $exams =  $exams->where('c.program_id',$request->program_id);
        }
        if($request->term_id)
        {
            $exams =  $exams->where('c.term_id',$request->term_id);
        }
        if($request->course_id)
        {
            $exams =  $exams->where('c.id',$request->course_id);
        }

        $exams =  $exams->groupby('e.examination_id');
        $exams =  $exams->pluck('e.name','e.examination_id')->all();
        return response()->json($exams);
    }



    public function getCourseByTerm(Request $request)
    {

        $term_id = $request['id'];
        $course = Course::join('adm_trn_course_user as cs','cs.course_id','courses.id')
                ->where('cs.term_id', $term_id)
                ->where('courses.client_id', Auth::User()->client_id);
                //->where('courses.is_active', 'y');

                if(Auth::User()->user_type != 's')
                {
                    $course = $course->where('cs.user_id', Auth::User()->id);
                }
                
                $course = $course
                ->selectRaw("courses.id, CONCAT(courses.title, ' (', courses.course_code, ')') AS course_name")
                ->pluck('course_name', 'courses.id');
                // $course = $course->pluck('courses.title','courses.id')->all();
                
        return response()->json($course);
    }

    public function getSectionByCourse(Request $request)
    {
        $course_id = !empty($request['id']) ? $request['id'] : $request['course_id'];
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        
        $course = SectionModel::join('adm_trn_course_user as cs','cs.section_id','adm_mst_section.section_id')
                              ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','adm_mst_section.academic_struct_id')
                              ->where('adm_mst_section.is_program_section','n')
                              ->where('adm_mst_section.client_id', Auth::user()->client_id)
                              ->where('cs.course_id', $course_id)
                              ->where('cs.client_id', Auth::User()->client_id)
                              ->where('adm_mst_section.is_active', 'y');
                              if(!empty($parentChildAccount))
                              {
                                $course = $course->where(function($con) use($parentChildAccount){
                                  $con->whereIn('ast.academic_struct_id',$parentChildAccount)
                                                   ->orWhereNull('ast.academic_struct_id');
                                });
                              }
                              if( Auth::User()->user_type == 't')
                              {
                                $course =  $course->where('cs.user_id', Auth::User()->id);  
                              }

                                            
        $course =  $course->pluck('adm_mst_section.name','adm_mst_section.section_id')->all();
        return response()->json($course);
    }

    public function getSectionByCourseAndAcademicStructure(Request $request)
    {
        $course_id = !empty($request['id']) ? $request['id'] : $request['course_id'];
        $academic_struct_id = $request['academic_struct_id'];
        
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        
        $query = SectionModel::join('adm_trn_course_user as cs', 'cs.section_id', 'adm_mst_section.section_id')
                            ->leftJoin('adm_tran_academic_struct as ast', 'ast.academic_struct_id', 'adm_mst_section.academic_struct_id')
                            ->where('adm_mst_section.is_program_section', 'n')
                            ->where('adm_mst_section.client_id', Auth::user()->client_id)
                            ->where('cs.course_id', $course_id)
                            ->where('cs.client_id', Auth::User()->client_id)
                            ->where('adm_mst_section.is_active', 'y')
                            ->where('adm_mst_section.academic_struct_id', $academic_struct_id);
        
        // Apply parent-child account structure filter
        if (!empty($parentChildAccount)) {
            $query->where(function($con) use($parentChildAccount) {
                $con->whereIn('ast.academic_struct_id', $parentChildAccount)
                    ->orWhereNull('ast.academic_struct_id');
            });
        }
        
        // Filter by teacher if user is a teacher
        if (Auth::User()->user_type == 't') {
            $query->where('cs.user_id', Auth::User()->id);
        }
        
        $sections = $query->pluck('adm_mst_section.name', 'adm_mst_section.section_id')->all();
        
        return response()->json($sections);
    }

    public function getAllSectionByCourse(Request $request)
    {
        $course_id = !empty($request['id']) ? $request['id'] : $request['course_id'];
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        
        $course = SectionModel::join('adm_trn_course_user as cs','cs.section_id','adm_mst_section.section_id')
                              ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','adm_mst_section.academic_struct_id')
                              ->where('adm_mst_section.client_id', Auth::user()->client_id)
                              ->where('cs.course_id', $course_id)
                              ->where('cs.client_id', Auth::User()->client_id)
                              ->where('adm_mst_section.is_active', 'y');
                              if(!empty($parentChildAccount))
                              {
                                $course = $course->where(function($con) use($parentChildAccount){
                                  $con->whereIn('ast.academic_struct_id',$parentChildAccount)
                                                   ->orWhereNull('ast.academic_struct_id');
                                });
                              }
                              if( Auth::User()->user_type == 't')
                              {
                                $course =  $course->where('cs.user_id', Auth::User()->id);  
                              }

                                            
        $course =  $course->pluck('adm_mst_section.name','adm_mst_section.section_id')->all();
        return response()->json($course);
    }

    public function content_search(Request $request, $id)
    {
        $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
        ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
        ->join('adm_tran_course_structure', 'adm_tran_course_structure_content_session.course_structure_id', '=', 'adm_tran_course_structure.course_structure_id')
        ->where('adm_tran_course_structure.course_id', '=', $id)->get(
        [
        'course_structure_content_session_id',
        'adm_tran_course_content.media_title',
        'adm_mst_media_type.icon'
        ]);
        $content_array = [];
        foreach($contents as $content) {
            $url = '';
            if(Auth::User()->user_type == 's') {
                $url = route('student.course.view_content', [$id, $content->course_structure_content_session_id]);
            } elseif(Auth::User()->user_type == 't') {
                $url = route('teacher.course.view_content', [$id, $content->course_structure_content_session_id]);
            } else {
                $url = route('course.view_content', [$id, $content->course_structure_content_session_id]);
            }
            $content_array[] = array(
                'name' => $content->media_title,
                'icon' => 'ti-'.$content->icon,
                'url'  => $url
            ); 
        }
        $search_data = [
        "content" => $content_array 
        ];
        
        return response()->json($search_data);
    }

    public function content_search_teacher_student(Request $request, $id)
    {
        $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
        ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
        ->join('adm_tran_course_structure', 'adm_tran_course_structure_content_session.course_structure_id', '=', 'adm_tran_course_structure.course_structure_id')
        ->where('adm_tran_course_structure.course_id', '=', $id)->get(
        [
        'course_structure_content_session_id',
        'adm_tran_course_content.media_title',
        'adm_mst_media_type.icon'
        ]);
        $content_array = [];
        foreach($contents as $content) {
            $url = '';
            $url = route('teacher_student_view.course.view_content', [$id, $content->course_structure_content_session_id]);
            $content_array[] = array(
                'name' => $content->media_title,
                'icon' => 'ti-'.$content->icon,
                'url'  => $url
            ); 
        }
        $search_data = [
        "content" => $content_array 
        ];
        return response()->json($search_data);
    }

    public function global_search(Request $request)
    {
      $searchTerm = $request->has('query') ? $request->get('query') : Null;
      $users = [];
      $courses = [];
      $modules = [ 
          ["name" => "Dashboard", "icon" => "ti-dashboard", "url" => route('admin.index')]
      ];
      if(Auth::User()->user_type == 't')
      {
          $modules[] = ["name" => "Course",                   "icon" => "ti-writing",         "url" => route('teacher.course.index')];
          $modules[] = ["name" => "Question Bank",            "icon" => "ti-clipboard-list",  "url" => route('teacher.question.index')];
          $modules[] = ["name" => "Examination",              "icon" => "ti-clipboard-list",  "url" => route('teacher.examination.index')];
          $modules[] = ["name" => "Routine",                  "icon" => "ti-calendar-stats",  "url" => route('teacher.routine.index')];
          $modules[] = ["name" => "Holiday",                  "icon" => "ti-stack-2",         "url" => route('teacher.holiday.index')];
          $modules[] = ["name" => "Announcement",             "icon" => "ti-speakerphone",    "url" => route('teacher.announcement.index')];
          $modules[] = ["name" => "Report - Course Activity", "icon" => "ti-chart-pie-3",     "url" => route('teacher.reports.course_activity')];
          $modules[] = ["name" => "Report - Course Progress", "icon" => "ti-chart-pie-3",     "url" => route('teacher.reports.course_progress')];
          $modules[] = ["name" => "Report - Attendance",      "icon" => "ti-chart-pie-3",     "url" => route('teacher.reports.attendance')];
          
          
          //Find Course
          $all_courses = Course::where('courses.client_id', '=' , Auth::User()->client_id)
                  ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
                  ->join('users as u','cu.user_id','u.id')
                  ->where('cu.user_id',Auth::User()->id)
                  ->where('courses.title', 'like', '%' . $searchTerm . '%')
                  ->groupBy('courses.id')
                  ->get(['courses.id', 'courses.course_code', 'courses.title', 'courses.preview_image']);
          foreach($all_courses as $each_course)
          {
              $shortname = strtoupper(substr($each_course->title, 0, 1));
              $courses[] = array(
                  'name' => $each_course->title,
                  'subtitle' => $each_course->course_code,
                  'src' => ($each_course->preview_image && ImageHelper::file_exists_check('course/'.$each_course->preview_image)) ? ImageHelper::file_get_path('course/'.$each_course->preview_image) : Avatar::create($shortname)->toBase64(),
                  'url'  => route('teacher.course.content',$each_course->id)
              ); 
          }
      }
      else if(Auth::User()->user_type == 's')
      {
          $modules[] = ["name" => "Course",                       "icon" => "ti-writing",         "url" => route('student.course.index')];
          $modules[] = ["name" => "Examination",                  "icon" => "ti-clipboard-list",  "url" => route('myexams.show')];
          $modules[] = ["name" => "Routine",                      "icon" => "ti-calendar-stats",  "url" => route('student.routine.index')];
          $modules[] = ["name" => "Holiday",                      "icon" => "ti-stack-2",         "url" => route('student.holiday.index')];
          $modules[] = ["name" => "Announcement",                 "icon" => "ti-speakerphone",    "url" => route('student.announcement.index')];
          $modules[] = ["name" => "Report - Examination",         "icon" => "ti-chart-pie-3",     "url" => route('student.reports.exam')];
          $modules[] = ["name" => "Report - Course Performance",  "icon" => "ti-chart-pie-3",     "url" => route('student.reports.course')];
          $modules[] = ["name" => "Report - Exam Leaderboard",    "icon" => "ti-chart-pie-3",     "url" => route('student.reports.exam_leaderboard')];
          $modules[] = ["name" => "Report - Term",                "icon" => "ti-chart-pie-3",     "url" => route('student.reports.term')];
          $modules[] = ["name" => "Report - Attendance",          "icon" => "ti-chart-pie-3",     "url" => route('student.reports.attendance')];

          //Find Course
          $all_courses = CourseStudentModel::join('users','adm_tran_course_student.user_id','users.id')
                      ->join('courses', 'adm_tran_course_student.course_id', '=', 'courses.id')
                      ->join('adm_tran_course_structure as course_structures', 'course_structures.course_id', '=', 'courses.id')
                      ->leftJoin('adm_tran_course_structure_content_session as course_structure_content_sessions', function ($join) {
                          $join->on('course_structure_content_sessions.course_structure_id', '=', 'course_structures.course_structure_id')
                              ->whereNotNull('course_structure_content_sessions.course_content_id');
                      })
                      ->leftJoin('adm_tran_course_content as course_contents', 'course_contents.course_content_id', '=', 'course_structure_content_sessions.course_content_id')
                      ->leftJoin('adm_tran_course_student_performance as course_student_performances', function ($join) {
                          $join->on('course_student_performances.course_structure_content_session_id', '=', 'course_structure_content_sessions.course_structure_content_session_id')
                              ->where('adm_tran_course_student.user_id', '=', Auth::User()->id)
                              ->on('course_student_performances.student_id', '=', 'adm_tran_course_student.user_id');
                      })
                      // -----For instructor----- // 
                      ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                      ->leftJoin('users as u','cu.user_id','u.id')
                      // -----For instructor----- // 
                      ->whereNotNull('course_contents.course_content_id')
                      ->where('courses.is_active', '=', 'y')
                      ->where('adm_tran_course_student.user_id', '=', Auth::User()->id)
                      ->where('courses.client_id', '=' , Auth::User()->client_id)
                      ->where('courses.title', 'like', '%' . $searchTerm . '%')
                      ->groupBy('adm_tran_course_student.course_student_id')
                      ->get(['courses.id', 'courses.course_code', 'courses.title', 'courses.preview_image']);
          foreach($all_courses as $each_course)
          {
              $shortname = strtoupper(substr($each_course->title, 0, 1));
              $courses[] = array(
                  'name' => $each_course->title,
                  'subtitle' => $each_course->course_code,
                  'src' => ($each_course->preview_image && ImageHelper::file_exists_check('course/'.$each_course->preview_image)) ? ImageHelper::file_get_path('course/'.$each_course->preview_image) : Avatar::create($shortname)->toBase64(),
                  'url'  => route('teacher.course.content',$each_course->id)
              ); 
          }
      }
      else
      {
          $modules[] = ["name" => "Master Setup",                 "icon" => "ti-settings",       "url" => route('master_setup.index')];
          $modules[] = ["name" => "Academic Structure",           "icon" => "ti-sitemap",        "url" => route('academic_structure.group.index')];
          $modules[] = ["name" => "User - Staffs",                "icon" => "ti-users",          "url" => route('user.index')];
          $modules[] = ["name" => "User - Teachers",              "icon" => "ti-users",          "url" => route('adminteacher.index')];
          $modules[] = ["name" => "User - Students",              "icon" => "ti-users",          "url" => route('student.index')];
          $modules[] = ["name" => "Role & Permission",            "icon" => "ti-click",          "url" => route('role.index')];
          $modules[] = ["name" => "Programs",                     "icon" => "ti-stack-2",        "url" => route('courseprogram.index')];
          $modules[] = ["name" => "Terms",                        "icon" => "ti-stack-2",        "url" => route('terms.index')];
          $modules[] = ["name" => "Holiday",                      "icon" => "ti-stack-2",        "url" => route('holiday.index')];
          $modules[] = ["name" => "Curriculum - Course Template", "icon" => "ti-writing",        "url" => route('coursetemplate.index')];
          $modules[] = ["name" => "Curriculum - Course Master",   "icon" => "ti-writing",        "url" => route('course-mst.index')];
          $modules[] = ["name" => "Curriculum - Active Course",   "icon" => "ti-writing",        "url" => route('course.index')];
          $modules[] = ["name" => "Routine - OMP",                "icon" => "ti-clipboard-list", "url" => route('omp.index')];
          $modules[] = ["name" => "Routine - Schedule",           "icon" => "ti-clipboard-list", "url" => route('routine.route_schedule')];
          $modules[] = ["name" => "Routine - Calendar",           "icon" => "ti-calendar",       "url" => route('routine.index')];

          // Find Users
          $all_users = User::where('client_id', Auth::User()->client_id)->where('fname', 'like', '%' . $searchTerm . '%')->get(['id','fname','lname','user_img','user_type']);
          foreach($all_users as $each_user)
          {
              $subtitle = 'Client';
              $route_profile = 'user.profile';
              if($each_user->user_type=='t') {
                  $subtitle = 'Teacher';
                  $route_profile = 'adminteacher.profile'; 
              } else if($each_user->user_type=='s') {
                  $subtitle = 'Student';
                  $route_profile = 'student.profile';
              } else if($each_user->user_type=='op') {
                  $subtitle = 'Admin';
                  $route_profile = 'user.profile';
              }
              $users[] = array(
                  'name' => $each_user->fname.' '.$each_user->lname,
                  'subtitle' => $subtitle,
                  'src' => ($each_user->user_img && ImageHelper::file_exists_check('profile_img/'.$each_user->user_img)) ? ImageHelper::file_get_path('profile_img/'.$each_user->user_img) : Avatar::create($each_user->short_name)->toBase64(),
                  'url'  => route($route_profile,$each_user->id)
              ); 
          }
          //Find Course
          $all_courses = Course::where('courses.client_id', '=' , Auth::User()->client_id)
                  ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                  ->where('title', 'like', '%' . $searchTerm . '%')
                  ->groupBy('id')
                  ->get(['id', 'course_code', 'title', 'preview_image']);
          foreach($all_courses as $each_course)
          {
              $shortname = strtoupper(substr($each_course->title, 0, 1));
              $courses[] = array(
                  'name' => $each_course->title,
                  'subtitle' => $each_course->course_code,
                  'src' => ($each_course->preview_image && ImageHelper::file_exists_check('course/'.$each_course->preview_image)) ? ImageHelper::file_get_path('course/'.$each_course->preview_image) : Avatar::create($shortname)->toBase64(),
                  'url'  => route('course.content',$each_course->id)
              ); 
          }
          
      }
      $search_data = [
          "modules" => $modules,
          "users" => $users,
          "courses" => $courses
      ];
      return response()->json($search_data);
    }


    public function getCourseListByTerm(Request $request)
    {
        $term_id = $request['program_term_id'];
        $course = Course::where('term_id', $term_id);
        $course = $course->select('courses.id', DB::raw("CONCAT(courses.title, ' (', courses.course_code, ')') as title"));
        $course = $course->pluck('title','id')->all();
        return response()->json($course);
    }

    public function getSectionListByCourse(Request $request)
    {
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $course_id = $request['course_id'];
      
      /*$section = DB::table('adm_trn_course_user as cu');
      $section = $section->join('adm_mst_section',function($join) use($parentChildAccount){
          $join->on('cu.section_id','adm_mst_section.section_id');
          if(!empty($parentChildAccount))
          {
              $join->where(function($con) use($parentChildAccount){
                  $con->whereIn('adm_mst_section.academic_struct_id',$parentChildAccount)
                  ->orWhereNull('adm_mst_section.academic_struct_id');
              });
          }  
      });
      $section = $section->where('cu.course_id', $course_id);
      $section = $section->groupBy('adm_mst_section.section_id');
      $section = $section->pluck('adm_mst_section.name','adm_mst_section.section_id')->all();*/


      $course_sections = CourseUser::from('adm_trn_course_user as cu')
        ->select([
            'up.university_program_id',
            //'up.name as university_name',
            'cu.course_user_id',
            'cu.section_id',
            //'sec.name as name',
            // DB::raw("CONCAT(sec.section_id, ',', up.university_program_id)  AS section_id"),
            // DB::raw("CONCAT(sec.name, ' : ', up.name)  AS name"),
            DB::raw("CONCAT(sec.section_id, ',', COALESCE(up.university_program_id, ',')) AS section_id"),
            DB::raw("CASE 
            WHEN up.name IS NULL OR up.name = '' 
            THEN sec.name 
            ELSE CONCAT(up.name, ' : ', sec.name) 
            END AS name"),
            // 't1.total_student',
        ])
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cu.section_id', '=', 'sec.section_id');

              if(!empty($parentChildAccount))
              {
                $join->where(function($con) use($parentChildAccount){
                  $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                      ->orWhereNull('sec.academic_struct_id');
                });
              } 
        })
        ->leftJoin('users', 'users.id', '=', 'cu.user_id')
        //->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')

        
        ->leftjoin('adm_mst_university_program as up', function($join) use($parentChildAccount) {
            $join->on('up.university_program_id', '=', 'cu.university_program_id');
            if(!empty($parentChildAccount))
            {
                $join->whereIn('up.academic_struct_id',$parentChildAccount);
            } 
        })

        ->leftJoin(DB::raw("(
            SELECT
                cs.course_id,
                cs.section_id,
                cs.university_program_id,
                COUNT(cs.course_student_id) AS total_student
            FROM adm_tran_course_student AS cs
            JOIN users ON users.id = cs.user_id
            GROUP BY cs.section_id, cs.university_program_id, cs.course_id
        ) AS t1"), function($join) {
            $join->on('t1.section_id', '=', 'cu.section_id')
                ->on('t1.course_id', '=', 'cu.course_id')
                ->where(function($q) {
                    $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                      ->orWhereNull('cu.university_program_id');
                });
        })
        ->where('cu.client_id', Auth::user()->client_id)
        ->where(function($con){
          $con->WhereNotNull('up.university_program_id');
          $con->orWhereNull('cu.university_program_id');
        })
        ->where(function($con){
          $con->WhereNotNull('up.university_program_id');
          $con->orWhereNull('cu.university_program_id');
        });
        if($course_id)
        {
          $course_sections = $course_sections->where('cu.course_id', $course_id);
        }
        
        $course_sections = $course_sections->where(function($q) {
        $q->where('users.status', 1)
            ->orWhereNull('cu.user_id');
        });

        
        $section = $course_sections->groupBy('cu.section_id', 'cu.university_program_id'); //->get();

        //dd($section);
        $section = $section->pluck('name','section_id')->all();

        //dd($section);

        return response()->json($section);
    }

    public function getSectionByAcademicStructureId(Request $request)
    {
      // Get hierarchy based on user's academic structure
      $academic_struct_id = Auth::user()->academic_struct_id;
      
      if (empty($academic_struct_id)) {
          return response()->json([]);
      }

      // Get all children recursively
      $children = [];
      $toProcess = [$academic_struct_id];
      $processed = [];
      
      while (!empty($toProcess)) {
          $current = array_shift($toProcess);
          
          if (in_array($current, $processed)) {
              continue;
          }
          
          $processed[] = $current;
          
          $childIds = DB::table('adm_tran_academic_struct')
              ->where('parent_academic_struct_id', $current)
              ->where('is_active', 'y')
              ->pluck('academic_struct_id')
              ->toArray();
          
          if (!empty($childIds)) {
              $children = array_merge($children, $childIds);
              $toProcess = array_merge($toProcess, $childIds);
          }
      }
      
      // If no children exist, user is at lowest level
      if (empty($children)) {
          $parentChildAccount = [$academic_struct_id];
      } else {
          // Get all parents up to root
          $parents = [];
          $current_id = $academic_struct_id;
          
          while (true) {
              $parent_id = DB::table('adm_tran_academic_struct')
                  ->where('academic_struct_id', $current_id)
                  ->value('parent_academic_struct_id');
              
              if (empty($parent_id) || $parent_id == 0) {
                  break;
              }
              
              $parents[] = $parent_id;
              $current_id = $parent_id;
          }
          
          // Combine: self + children + parents
          $parentChildAccount = array_merge([$academic_struct_id], $children, $parents);
          $parentChildAccount = array_values(array_unique($parentChildAccount));
      }
      
      $course_id = $request['course_id'];

      $course_sections = CourseUser::from('adm_trn_course_user as cu')
        ->select([
            'up.university_program_id',
            'cu.course_user_id',
            'cu.section_id',
            DB::raw("CONCAT(sec.section_id, ',', COALESCE(up.university_program_id, '')) AS section_id"),
            DB::raw("CASE 
            WHEN up.name IS NULL OR up.name = '' 
            THEN sec.name 
            ELSE CONCAT(up.name, ' : ', sec.name) 
            END AS name"),
        ])
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cu.section_id', '=', 'sec.section_id')
                 ->where('sec.is_active', 'y');

              if(!empty($parentChildAccount))
              {
                $join->where(function($con) use($parentChildAccount){
                  $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                      ->orWhereNull('sec.academic_struct_id');
                });
              } 
        })
        ->leftJoin('users', 'users.id', '=', 'cu.user_id')
        
        ->leftjoin('adm_mst_university_program as up', function($join) use($parentChildAccount) {
            $join->on('up.university_program_id', '=', 'cu.university_program_id');
            if(!empty($parentChildAccount))
            {
                $join->whereIn('up.academic_struct_id',$parentChildAccount);
            } 
        })

        ->leftJoin(DB::raw("(
            SELECT
                cs.course_id,
                cs.section_id,
                cs.university_program_id,
                COUNT(cs.course_student_id) AS total_student
            FROM adm_tran_course_student AS cs
            JOIN users ON users.id = cs.user_id
            GROUP BY cs.section_id, cs.university_program_id, cs.course_id
        ) AS t1"), function($join) {
            $join->on('t1.section_id', '=', 'cu.section_id')
                ->on('t1.course_id', '=', 'cu.course_id')
                ->where(function($q) {
                    $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                      ->orWhereNull('cu.university_program_id');
                });
        })
        ->where('cu.client_id', Auth::user()->client_id)
        ->where(function($con){
          $con->WhereNotNull('up.university_program_id');
          $con->orWhereNull('cu.university_program_id');
        })
        ->where(function($con){
          $con->WhereNotNull('up.university_program_id');
          $con->orWhereNull('cu.university_program_id');
        });
        if($course_id)
        {
          $course_sections = $course_sections->where('cu.course_id', $course_id);
        }
        
        $course_sections = $course_sections->where(function($q) {
        $q->where('users.status', 1)
            ->orWhereNull('cu.user_id');
        });

        
        $section = $course_sections->groupBy('cu.section_id', 'cu.university_program_id');

        $section = $section->pluck('name','section_id')->all();

        return response()->json($section);
    }

    public function getErpSectionListByCourse(Request $request)
    {
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $course_id = $request['course_id'];
      $section = CourseUser::from('adm_trn_course_user as cu')
                   ->join('courses as c','c.id','cu.course_id')
                   ->join('adm_mst_courses as mc','mc.mst_courses_id','c.mst_courses_id');
      $section = $section->join('adm_mst_section',function($join) use($parentChildAccount){
          $join->on('cu.section_id','adm_mst_section.section_id');
          if(!empty($parentChildAccount))
          {
              $join->where(function($con) use($parentChildAccount){
                  $con->whereIn('adm_mst_section.academic_struct_id',$parentChildAccount)
                  ->orWhereNull('adm_mst_section.academic_struct_id');
              });
          }  
      });
      $section = $section->where('mc.erp_id', $course_id);
      $section = $section->groupBy('adm_mst_section.section_id');
      $section = $section->pluck('adm_mst_section.name','adm_mst_section.erp_id')->all();
      return response()->json($section);
    }

    public function getProgramListByTerm(Request $request)
    {
        $term_id = $request['term_id'];
        $program = Course::join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')
        ->join('adm_mst_program as p','p.program_id','upcs.program_id')->where('courses.term_id', $term_id)->where('p.is_active','y');
        $program = $program->pluck('p.name','p.program_id')->all();
        return response()->json($program);
    }

    public function getRoutineProgramListByTerm(Request $request)
    {
        $term_id = $request['term_id'];

        $program = Course::join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', 'courses.mst_courses_id')
            ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', 'upc.university_program_course_id')
            ->join('adm_mst_program as p', 'p.program_id', 'upcs.program_id')
            ->where('courses.term_id', $term_id)
            ->where('p.is_active', 'y')
            ->where('upc.is_active', 'y')
            ->where('upcs.is_active', 'y')
            ->distinct('p.program_id', 'p.name')
            ->pluck('p.name', 'p.program_id')
            ->all();

        return response()->json($program);
    }

    public function getErpProgramListByTerm(Request $request)
    {
      $term_id = $request['term_id'];
      $program = Course::join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
      ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')
      ->join('adm_mst_program as p','p.program_id','upcs.program_id')
      ->join('adm_trn_term as t','t.term_id','courses.term_id')
      ->where('t.erp_id', $term_id)->where('p.is_active','y')
      ->whereNotNull('p.erp_id')->orderBy('p.program_id','asc')
      ->select('p.erp_id', 'p.name');
      $program = $program->pluck('p.name','p.erp_id')->all();
      return response()->json($program);
    }

    public function getScheduleDetailsCourseBySchedule(Request $request, $schedule_id)
    {
        $schedule_details = ExamScheduleDetailsModel::getScheduleDetailsCourseBySchedule($schedule_id);
        return response()->json($schedule_details);
    }

    public function getAcademicStructureByProgram(Request $request)
    {
        $return_array = [];
        $program_id = $request['id'];
        $program = ProgramModel::where('program_id', $program_id)->first();
        if($program->academic_group_id && $program->academic_struct_id)
        {
            $academic_struct = AcademicStructModel::where('academic_struct_id',$program->academic_struct_id)->first();
            $academic_structures = AcademicStructModel::get_structures(Auth::user()->client_id,$program->academic_group_id,$academic_struct->depth);
            foreach($academic_structures as $academic_structure)
            {
                $return_array[$academic_structure->academic_struct_id] = $academic_structure->struct_name;
            }
        }
        return response()->json($return_array); 
    }

    public function examScheduleDetailsByexamSchedule(Request $request)
    {
        $schedule_id = isset($request['id']) ? $request['id'] : $request['examination_schedule'];
        $schedule_details = ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as esd')
                              ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','esd.examination_schedule_id')
                              ->join('adm_mst_courses as mc','mc.mst_courses_id','esd.mst_courses_id')
                              ->where('esd.examination_schedule_id',$schedule_id);
        $schedule_details = $schedule_details->pluck('mc.course_name as course_name','esd.examination_schedule_details_id')->all();
        return response()->json($schedule_details);
    }

    public function examScheduleVenueByexamScheduleDetails(Request $request)
    {
        $schedule_details_id = isset($request['id']) ? $request['id'] : $request['examination_schedule_details'];
        $schedule_venue = ExamScheduleVenueModel::from('adm_tran_exam_schedule_venue as esv')
                              ->join('adm_tran_examination_schedule_details as esd','esd.examination_schedule_details_id','esv.examination_schedule_details_id')
                              ->join('adm_tran_venue as v','v.venue_id','esv.venue_id')
                              ->where('esv.examination_schedule_details_id',$schedule_details_id);
        $schedule_venue = $schedule_venue->pluck('v.name as venue_name','esv.exam_schedule_venue_id', 'esv.venue_id')->all();
        return response()->json($schedule_venue);
    }

    public function getVenueByUniversityProgram(Request $request)
    {
        $university_program_id = $request->input('university_program');

        $venues = ExamScheduleVenueModel::from('adm_tran_exam_schedule_venue as esv')
            ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esv.examination_schedule_details_id')
            ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
            ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'esd.mst_courses_id')
            ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
            ->join('adm_tran_venue as v', 'v.venue_id', '=', 'esv.venue_id')
            ->where('up.university_program_id', $university_program_id)
            ->where('esd.client_id', Auth::user()->client_id)
            ->select('v.venue_id', 'v.name as venue_name')
            ->groupBy('v.venue_id', 'v.name')
            ->pluck('venue_name', 'venue_id');

        return response()->json($venues);
    }


    
    public function getCourseByProgram(Request $request)
    {
        $university_program_id = $request['university_program_id'];

        $course = UniversityProgramModel::getCourseByProgram($university_program_id);
        $html = '<option value="">Select Course</option>';
        if($course){
            foreach($course as $key => $value){
                $html .= '<option value="'.$value->course_id.'">'.$value->course_name . ' ('.$value->course_code.')</option>';            
            }
        }
        
        return response()->json($html);
    }

    public function getSectionsListByCourse(Request $request)
    {
        $program_course_id = $request['program_course_id'];

        $section = CourseUser::from('adm_trn_course_user as cu');
        $section = $section->join('adm_mst_section','cu.section_id','adm_mst_section.section_id');
        $section = $section->where('cu.course_id', $program_course_id);
        $section = $section->groupBy('adm_mst_section.section_id');
        $section = $section->select('adm_mst_section.name','adm_mst_section.section_id');
        $section = $section->get();

        $html = '<option value="">Select Section</option>';
        if($section){
            foreach($section as $key => $value){
                $html .= '<option value="'.$value->section_id.'">'.$value->name.'</option>';  
            }
        }
        
        return response()->json($html);
        
    }


    public function getUniversityProgramByTerm(Request $request){
        $term_id = $request->input('term_id');
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $programs = UniversityProgramModel::Join('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
        ->join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id')        
        ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id)
        ->where('c.term_id', '=' , $term_id);

        if(!empty($parentChildAccount))
        {
        $programs = $programs->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
        }


        $programs = $programs ->select(
            'adm_mst_university_program.university_program_id',
            DB::raw("CONCAT(adm_mst_university_program.name, ' (', adm_mst_university_program.code, ')') as program_name")
        )
        ->groupBy('adm_mst_university_program.university_program_id')
        ->pluck('program_name','adm_mst_university_program.university_program_id')->all();
        return response()->json($programs);
    }

    public function getUniversityProgramByTermOrDepartment(Request $request)
    {
        $term_id = $request->input('term_id');
        $department_id = $request->input('department_id');
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $programs = UniversityProgramModel::Join('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
        ->join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id')        
        ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id);
        if(!empty($parentChildAccount))
        {
          $programs = $programs->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
        }
        if(!empty($term_id))
        {
          $programs = $programs->where('c.term_id', '=' , $term_id);
        }
        if(!empty($department_id))
        {
          $programs = $programs->where('as.academic_struct_id', '=' , $department_id);
        }
        $programs = $programs
        ->select(
            'adm_mst_university_program.university_program_id',
            DB::raw("CONCAT(adm_mst_university_program.name, ' (', adm_mst_university_program.code, ')') as program_name")
        )->groupBy('adm_mst_university_program.university_program_id')
        ->pluck('program_name','adm_mst_university_program.university_program_id')->all();
        return response()->json($programs);
    }

    public function getUniversityProgramByTermOrDepartmentTruncate(Request $request)
    {
        $term_id = $request->input('term_id');
        $department_id = $request->input('department_id');
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $programs = UniversityProgramModel::Join('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
        ->join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id')        
        ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id);
        if(!empty($parentChildAccount))
        {
        $programs = $programs->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
        }
        if(!empty($term_id))
        {
        $programs = $programs->where('c.term_id', '=' , $term_id);
        }
        if(!empty($department_id))
        {
        $programs = $programs->where('as.academic_struct_id', '=' , $department_id);
        }
        
        // Get the programs with both ID and name
        $programsData = $programs->groupBy('adm_mst_university_program.university_program_id')
        ->select('adm_mst_university_program.university_program_id', 'adm_mst_university_program.name')
        ->get();
        
        // Truncate names to 30 characters and create the response array
        $truncatedPrograms = [];
        foreach ($programsData as $program) {
            $truncatedPrograms[$program->university_program_id] = \Illuminate\Support\Str::limit($program->name, 30);
        }
        
        return response()->json($truncatedPrograms);
    }

    public function getCoursesByProgram(Request $request)
    {
        $program_id = $request->input('Program_id');
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $courses = Course::join('adm_mst_program as amp', 'amp.program_id', '=', 'courses.program_id')
            ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
            ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
            ->where('amp.program_id', $program_id);
        if(!empty($parentChildAccount))
        {
        $courses = $courses->whereIn('up.academic_struct_id',$parentChildAccount);
        }   
        // $courses = $courses->pluck('courses.title','courses.id');
        $courses = $courses
            ->selectRaw("CONCAT(courses.title, ' (', courses.course_code, ')') as title, courses.id")
            ->pluck('title', 'courses.id');


        return response()->json($courses);
    }

    public function getTeacherByCourse(Request $request)
    {
        $course = $request->input('course');
        $clientId = Auth::user()->client_id;
        // Check if user_type is 's'
        if (Auth::user()->user_type == 's') {
            $userId = Auth::user()->is_student_view == 'y' ? Auth::user()->student_view_id : Auth::user()->id;
            
    
            // Query to get the teacher's full names
            $teachers = CourseStudentModel::from('adm_tran_course_student as acs')
                ->join('adm_trn_course_user as acu', function($join) {
                    $join->on('acs.course_id', '=', 'acu.course_id')
                         ->on('acs.section_id', '=', 'acu.section_id');
                })
                ->join('users as u', 'acu.user_id', '=', 'u.id')
                ->where('acs.user_id', $userId)
                ->where('acs.course_id', $course)
                ->where('acu.client_id', $clientId);
            $teachers = $teachers->pluck('u.full_name', 'u.id');
    
        } else {
          // Query to get the teacher's full names
          $teachers = CourseUser::join('users as u', 'adm_trn_course_user.user_id', '=', 'u.id')
                        ->where('adm_trn_course_user.client_id', $clientId);
          $teachers = $teachers->pluck('u.full_name', 'u.id');
        }
    
        return response()->json($teachers);
    }
    // public function getCourseByAcademicGroupId(Request $request)
    // {
    //     $academic_group_id = $request['academic_group_id'];
    //     $course = Course::where('academic_group_id', $academic_group_id);
    //     $course = $course->pluck('courses.title','courses.id')->all();
    //     return response()->json($course);
    // }

    public function getTeacherByCourseId(Request $request)
    {
        $course = $request->input('course_id');
    
        // Check if user_type is 's'
        if (Auth::user()->user_type == 's') {
            $userId = Auth::user()->is_student_view == 'y' ? Auth::user()->student_view_id : Auth::user()->id;
            $clientId = Auth::user()->client_id;
    
            // Query to get the teacher's full names
            $teachers = CourseStudentModel::from('adm_tran_course_student as acs')
                ->join('adm_trn_course_user as acu', function($join) {
                    $join->on('acs.course_id', '=', 'acu.course_id')
                         ->on('acs.section_id', '=', 'acu.section_id');
                })
                ->join('users as u', 'acu.user_id', '=', 'u.id')
                ->where('acs.user_id', $userId)
                ->where('acs.course_id', $course)
                ->where('acu.client_id', $clientId);
            $teachers = $teachers->pluck('u.full_name', 'u.id');
    
        }
    
        return response()->json($teachers);
    }

    public function getSectionByCourse_for_search_student(Request $request)
    {
        $course_id = !empty($request['id']) ? $request['id'] : $request['assign_student_course_id'];
        $course = SectionModel::join('adm_trn_course_user as cs','cs.section_id','adm_mst_section.section_id')
                ->where('cs.course_id', $course_id)
                ->where('cs.client_id', Auth::User()->client_id)
                ->where('adm_mst_section.client_id', Auth::User()->client_id)
                ->where('adm_mst_section.is_active', 'y');
                if( Auth::User()->user_type == 't')
                {
                $course =  $course->where('cs.user_id', Auth::User()->id);  
                }

                                            
        $course =  $course->pluck('adm_mst_section.name','adm_mst_section.section_id')->all();
        return response()->json($course);
    }

    public function getStudentBySection(Request $request)
    {
        $up_sec = explode(',', $request->input('section_id'));
        //dd($up_sec);

        $user = User::join('adm_tran_course_student as cs', 'cs.user_id', '=', 'users.id')
        ->where('cs.client_id', Auth::user()->client_id);
        if(isset($up_sec[0]) && !empty($up_sec[0])){
            $user = $user->where('cs.section_id', $up_sec[0]);
        } 
        if(isset($up_sec[1]) && !empty($up_sec[1])){
            $user = $user->where('cs.university_program_id', $up_sec[1]);
        }
        if(isset($up_sec[2]) && !empty($up_sec[2])){
            $user = $user->where('cs.course_id', $up_sec[2]);
        }
        $user = $user->groupBy('cs.user_id');
        $user = $user->pluck('users.full_name', 'users.id')->all();
        return response()->json($user);

    }

    public function getUserByRole(Request $request){
        $role = $request->input('role_id');
        $user = User::join('adm_trn_academic_structure_user_role as sur', 'sur.user_id', '=', 'users.id')
        ->where('users.client_id', Auth::user()->client_id);
        if($role){
            $user = $user->where('sur.role_id', $role);
        }
        
        
        $user = $user->pluck('users.email', 'users.email as email1')->all();
        //dd($user);
        return response()->json($user);
    }
    

    public function getSemesterTypeSemListByProgram(Request $request)
    {
        $university_program_id = $request['university_program_id'];
        $program = UniversityProgramModel::join('adm_mst_university_program_course as upc','upc.university_program_id','adm_mst_university_program.university_program_id')
        ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')
        ->join('adm_mst_program as p','p.program_id','upcs.program_id')->where('upc.university_program_id', $university_program_id)->where('p.is_active','y');
        $program = $program->pluck('p.name','p.program_id')->all();


        return response()->json($program);
    }

    public function getFirstLoginAlert()
    {
      $data = array();
      $results = AcademicStructureUserRoleModel::getMultipleRolesWithAccountStructure();
      $success = false;
      $user = User::where('id',Auth::User()->id)->first();
      if($user->first_login=='n') {
        $success = false;
        $formHtml = '';
      }
      else if(isset($results))
      {
        User::where('id',Auth::User()->id)->where('first_login','y')->update(['first_login'=>'n']);
        if(count($results)>1) {
          $success = true;
        }
        foreach ($results as $item) {
          if($item->unique_role_name == Auth::User()->last_login_role && $item->academic_struct_id == Auth::user()->last_login_auth_struct)
          {
            $data['role_name'] = $item->role_name;
            $data['account_name'] = $item->account_name;
          }
        }
        $formHtml = view('firstloginalert', $data)->render();
      }
			return \Response::json(['html'=>$formHtml,'success' => $success]);
    }


    public function getCourseByTermOrUniversityProgram(Request $request){ 
       
        $university_program_id = $request['university_program_id'];
        $term_id = $request['term_id'];
        $course = Course::getCourseByTermOrUniversityProgram($university_program_id,$term_id);
        return response()->json($course);
    }


    public function getMarkingSchemeByAjax(Request $request)
    {
        $this->data['course_id'] = 1;
        $formHtml = view(view_admin.'.course.tabs.course_marking_scheme_ajax', $this->data)->render(); 
	    return \Response::json(['html'=>$formHtml,'success' => true]);
    }


    public function getMarkingSchemeRubrics(Request $request, $msc_id= null){
    try {
        
        $this->data['rubrics_details'] = array();
        $returnHTML = view(theme_admin.'.marking-scheme.msc_rubrics_side_modal', $this->data)->render();
        return response()->json(array('success' => true, 'html'=>$returnHTML) );
        } catch (\Throwable $e) {
            dd($e);    
            return response()->json(['errors' => "Some error occurred!"]);
        }
    }

    public function getCourseSchemes(Request $request, $cid = null, $msh_id= null){
    try {
        
        $this->data['marking_schemes'] = MarkingSchemeHeader::getMarkingScheme($msh_id);
        $this->data['grading_schemes'] = ResultFormateMarksDivision::where('client_id',Auth::User()->client_id)->where('course_id',$cid);

        $returnHTML = view(theme_admin.'.marking-scheme.msc_rubrics_side_modal', $this->data)->render();
        
        return response()->json(array('success' => true, 'html'=>$returnHTML) );
        } catch (\Throwable $e) {
            dd($e);    
            return response()->json(['errors' => "Some error occurred!"]);
        }
    }

    public function checkGrammar(Request $request, $assign_exam_student_id)
    {
        ExaminationModel::checkGrammer($assign_exam_student_id);
    }

    
    public function getCoursesBySchedule(Request $request)
    {
        $scheduleId = $request->examination_schedule_details_id;

        $courses = ExamScheduleDetailsModel::where('examination_schedule_details_id', $scheduleId)
            ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','adm_tran_examination_schedule_details.examination_schedule_id') 
            ->join('courses',function($join){
             $join->on('adm_tran_examination_schedule_details.mst_courses_id', 'courses.mst_courses_id')
             ->on('es.term_id','courses.term_id');
            })
           
            ->selectRaw("courses.id, CONCAT(courses.title, ' (', courses.course_code, ')') as title")
            ->get();

        return response()->json($courses);
    }


    public function getsc_detailsBySchedule(Request $request)
    {
        $scheduleId = $request->examination_schedule_id;

        // $courses = ExamScheduleDetailsModel::where('examination_schedule_id', $scheduleId)
         $courses = ExamScheduleDetailsModel::where('adm_tran_examination_schedule_details.examination_schedule_id', $scheduleId)
            ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','adm_tran_examination_schedule_details.examination_schedule_id') 
            ->join('courses', function($join){
             $join->on('courses.mst_courses_id','adm_tran_examination_schedule_details.mst_courses_id')
             ->on('es.term_id','courses.term_id');
            })
            ->select('adm_tran_examination_schedule_details.examination_schedule_details_id', DB::raw("CONCAT(courses.title, ' (', courses.course_code, ')') as title"))
            ->pluck('title','examination_schedule_details_id');
            // ->pluck('courses.title', 'adm_tran_examination_schedule_details.examination_schedule_details_id');

        return response()->json($courses);
    }

    // public function getsc_detailsByScheduleWithoutSlot(Request $request)
    // {
    //     $scheduleId = $request->examination_schedule_id;

    //     if($request->has('university_program_id')){
    //         $university_program_id = $request->university_program_id;
    //     }

    //     // $courses = ExamScheduleDetailsModel::where('examination_schedule_id', $scheduleId)
    //      $courses = ExamScheduleDetailsModel::where('adm_tran_examination_schedule_details.examination_schedule_id', $scheduleId)
    //         ->join('adm_tran_examination_schedule as es','es.examination_schedule_id','adm_tran_examination_schedule_details.examination_schedule_id') 
    //         ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','=','adm_tran_examination_schedule_details.mst_courses_id')
    //         ->join('adm_mst_university_program as up','up.university_program_id','=','upc.university_program_id')
    //         ->join('adm_mst_courses as mc', function($join){
    //          $join->on('mc.mst_courses_id','adm_tran_examination_schedule_details.mst_courses_id');
    //         })
    //         ->leftJoin('adm_tran_examination_schedule_slot as exs','exs.examination_schedule_details_id','adm_tran_examination_schedule_details.examination_schedule_details_id')
    //         ->whereNull('exs.examination_schedule_slot_id')
    //         ->orWhere('exs.is_deleted','y');
    //         if($request->has('university_program_id')){
    //             $courses = $courses->where('up.university_program_id', $university_program_id);
    //         }
    //         $courses= $courses->select('adm_tran_examination_schedule_details.examination_schedule_details_id', DB::raw("CONCAT(mc.course_name, ' (', mc.course_code, ')') as title"))
    //         ->pluck('title','examination_schedule_details_id');
    //        // ->pluck('mc.course_name', 'adm_tran_examination_schedule_details.examination_schedule_details_id');

    //     return response()->json($courses);
    // }

    public function getsc_detailsByScheduleWithoutSlot(Request $request)
    {
        $scheduleId = $request->examination_schedule_id;
        if ($request->has('university_program_id')) {
            $universityProgramId = $request->university_program_id;
        }
        if ($request->has('program_id')) {
            $programId = $request->program_id;
        }

        $query = ExamScheduleDetailsModel::where('adm_tran_examination_schedule_details.examination_schedule_id', $scheduleId)
            ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', 'adm_tran_examination_schedule_details.examination_schedule_id')
            ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', 'adm_tran_examination_schedule_details.mst_courses_id')
            ->join('adm_mst_university_program as up', 'up.university_program_id', 'upc.university_program_id')
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', 'adm_tran_examination_schedule_details.mst_courses_id')
            ->leftJoin('adm_tran_examination_schedule_slot as exs', 'exs.examination_schedule_details_id', 'adm_tran_examination_schedule_details.examination_schedule_details_id')
            ->where(function($query) {
                $query->whereNull('exs.examination_schedule_slot_id')
                    ->orWhere('exs.is_deleted', 'y');
            });

        if ($universityProgramId) {
            $query->where('up.university_program_id', $universityProgramId);
        }
        
        $courses = $query->select(
            'adm_tran_examination_schedule_details.examination_schedule_details_id', 
            DB::raw("CONCAT(mc.course_name, ' (', mc.course_code, ')') as title")
        )
        ->pluck('title', 'examination_schedule_details_id');

        return response()->json($courses);
    }

    // Web API for user specific secret key generate
    public function createUserSecretKey(Request $request){        
        $email = $request->email;
        try {
             // Force Laravel to use database_2
            /*config(['database.connections.mysql.database' => 'lms_arivoo_72']);
            DB::purge('mysql');
            DB::reconnect();*/
    
            $secretKey = Str::uuid()->toString();
            $update_key = User::where('email', $email)->update(['secret_key' => $secretKey]);

            if($update_key){

            return response()->json([
                'status' => true,
                'message' => 'Key generated successfully!',
                'data' => $secretKey,
                ], 200);

            } else {
                return response()->json([
            'status' => false,
            'message' => 'Forbidden',
            'data' => null,
            ], 403);
            }
        } 
      catch(Exception $e) 
      {
        return response()->json([
            'status' => false,
            'message' => 'Forbidden',
            'data' => null,
        ], 403);
        }
    }
    
    // public function getTermCategoryByProgram(Request $request)
    // {
    //     $program_id = $request->university_program_id;
    //     $program_details = UniversityProgramModel::where('client_id',Auth::User()->client_id)->where('university_program_id',$program_id)->first();
    //     $duration = $program_details->duration;
    //     $results = ProgramModel::where('client_id',Auth::User()->client_id)
    //                   ->where('program_id','<=', $duration)
    //                   ->orderBy('program_id','asc')
    //                   ->pluck('name', 'program_id');
    //     return response()->json($results);
    // }

    public function getTermCategoryByProgram(Request $request)
    {
        // Try to get university_program_id safely
        $program_id = null;

        // First, check directly
        if ($request->has('university_program_id')) {
            $program_id = $request->university_program_id;
        }

        // If not found, fallback: search any key starting with "university_program_id"
        if (!$program_id) {
            foreach ($request->all() as $key => $value) {
                if (strpos($key, 'university_program_id') === 0 && !empty($value)) {
                    $program_id = $value;
                    break;
                }
            }
        }

        // Log for debugging
        \Log::info('All request parameters (getTermCategoryByProgram): ' . json_encode($request->all()));
        \Log::info('Extracted program_id (getTermCategoryByProgram): ' . $program_id);

        // Handle missing program_id
        if (!$program_id) {
            return response()->json([
                'error' => 'Program ID not found in request',
                'debug' => $request->all()
            ], 400);
        }

        // Fetch program details
        $program_details = UniversityProgramModel::where('client_id', Auth::User()->client_id)
                                                ->where('university_program_id', $program_id)
                                                ->first();

        if (!$program_details) {
            return response()->json([
                'error' => 'Program not found',
                'message' => 'No program found with the given ID for this client'
            ], 404);
        }

        $duration = $program_details->duration;

        $results = ProgramModel::where('client_id', Auth::User()->client_id)
                            ->where('program_id', '<=', $duration)
                            ->orderBy('program_id', 'asc')
                            ->pluck('name', 'program_id');

        return response()->json($results);
    }

    public function getErpTermCategoryByProgram(Request $request)
    {
        $program_id = $request->university_program_id;
        $program_details = UniversityProgramModel::where('client_id',Auth::User()->client_id)->where('erp_id',$program_id)->first();
        if (!$program_details) {
            return response()->json([
                'error' => 'Program ID not found in request',
                'debug' => $request->all()
            ], 400);
        }
        $duration = $program_details->duration;
        $results =  ProgramModel::where('client_id',Auth::User()->client_id)
                                ->whereNotNull('erp_id')
                                ->when(!empty($duration), function ($query) use ($duration) {
                                    $query->where('program_id','<=', $duration);
                                })
                                ->orderBy('program_id','asc')
                                ->pluck('name', 'erp_id');
        return response()->json($results);
    }


    public function getScheduleByTerm(Request $request){
        $term_id = $request->input('term_id');
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $schedules = ExamScheduleModel::where('client_id',Auth::User()->client_id)->where('term_id',$term_id)
                                        ->pluck('schedule_title', 'examination_schedule_id');
        return response()->json($schedules);
    }

        public function getReviewScheduleByTerm(Request $request){
        $term_id = $request->input('term_id');
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $schedules = ExamScheduleReviewModel::join('adm_tran_examination_schedule as es', 'es.examination_schedule_id','adm_tran_examination_schedule_review.examination_schedule_id')
                                        ->where('es.client_id',Auth::User()->client_id)->where('es.term_id',$term_id)
                                        ->pluck('es.schedule_title', 'adm_tran_examination_schedule_review.examination_schedule_review_id');
        return response()->json($schedules);
    }
    
    public function getUniversityProgramBySchedule(Request $request){
        $examination_schedule_id = $request->input('examination_schedule_id');
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $university_programs = ExamScheduleDetailsModel::join('adm_mst_university_program_course as upc','upc.mst_courses_id','=','adm_tran_examination_schedule_details.mst_courses_id')
                                        ->join('adm_mst_university_program as up','up.university_program_id','=','upc.university_program_id')
                                        ->where('adm_tran_examination_schedule_details.examination_schedule_id',$examination_schedule_id)
                                        ->where('adm_tran_examination_schedule_details.client_id',Auth::User()->client_id)
                                        ->when(!empty($parentChildAccount), function ($query) use ($parentChildAccount) {
                                            $query->whereIn('up.academic_struct_id', $parentChildAccount);
                                        })
                                        ->groupBy('up.university_program_id')
                                        ->select(
                                            'up.university_program_id',
                                            DB::raw("CONCAT(up.name, ' (', up.code, ')') as program_name")
                                        )
                                        ->pluck('program_name', 'up.university_program_id');

        return response()->json($university_programs);
    }

    public function getUniversityProgramByReviewSchedule(Request $request){
        $examination_schedule_review_id = $request->input('examination_schedule_review_id');
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $university_programs = ExamScheduleDetailsReviewModel::join('adm_mst_university_program_course as upc','upc.mst_courses_id','=','adm_tran_examination_schedule_details_review.mst_courses_id')
                                        ->join('adm_mst_university_program as up','up.university_program_id','=','upc.university_program_id')
                                        ->where('adm_tran_examination_schedule_details_review.examination_schedule_review_id',$examination_schedule_review_id)
                                        ->where('adm_tran_examination_schedule_details_review.client_id',Auth::User()->client_id)
                                        ->when(!empty($parentChildAccount), function ($query) use ($parentChildAccount) {
                                            $query->whereIn('up.academic_struct_id', $parentChildAccount);
                                        })
                                        ->groupBy('up.university_program_id')
                                        ->select(
                                            'up.university_program_id',
                                            DB::raw("CONCAT(up.name, ' (', up.code, ')') as program_name")
                                        )
                                        ->pluck('program_name', 'up.university_program_id');

        return response()->json($university_programs);
    }

    public function getUnivProgrambyExamSchedule(Request $request)
    {
        $examination_schedule_id = $request->input('examination_schedule');
        // dd(Auth::user()->client_id);

        $university_programs = ExamScheduleDetailsModel::from('adm_tran_examination_schedule_details as d')
            ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'd.mst_courses_id')
            ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
            ->where('d.examination_schedule_id', $examination_schedule_id)
            ->where('d.client_id', Auth::user()->client_id)
            ->select('up.university_program_id', 'up.name')
            ->groupBy('up.university_program_id', 'up.name')
            ->pluck('up.name', 'up.university_program_id');

        return response()->json($university_programs);
    }

    // public function getUniversityProgramBySemester(Request $request)
    // {
    //     $semester_id = $request->input('program_id');
    //     $programs = UniversityProgramModel::join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id') // Added line
    //                                       ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', 'upc.university_program_course_id') // Added line
    //                                       ->where('adm_mst_university_program.client_id', Auth::User()->client_id);
    //     if($semester_id) {
    //       $programs = $programs->whereIn('upcs.program_id',$semester_id);
    //     }
    //     $programs = $programs->groupBy('adm_mst_university_program.university_program_id')->pluck('adm_mst_university_program.name','adm_mst_university_program.university_program_id');
    //     return response()->json($programs);
    // }

    public function getUniversityProgramBySemester(Request $request)
    {
        $semester_id = $request->input('program_id');
        
        $programs = UniversityProgramModel::join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
                                        ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', 'upc.university_program_course_id')
                                        ->where('adm_mst_university_program.client_id', Auth::User()->client_id);
        
        if($semester_id) {
            $semester_ids = is_array($semester_id) ? $semester_id : [$semester_id];
            $programs = $programs->whereIn('upcs.program_id', $semester_ids);
        }
        
        $programs = $programs->groupBy('adm_mst_university_program.university_program_id')
                            ->pluck('adm_mst_university_program.name', 'adm_mst_university_program.university_program_id')
                            ->toArray(); 
        
        return response()->json($programs);
    }

    public function getUniversityProgramByDepartment(Request $request)
    {
        $department_id = $request->input('department_id');
        $programs = UniversityProgramModel::leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
        ->leftJoin('adm_mst_program as amp', 'amp.program_id', 'adm_mst_university_program.duration')
        ->leftJoin('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id') // Added line
        ->leftJoin('adm_mst_courses as c', 'c.mst_courses_id', 'upc.mst_courses_id') // Added line
        ->where(['adm_mst_university_program.client_id' => Auth::User()->client_id, 'adm_mst_university_program.academic_struct_id' => $department_id])
        ->selectRaw("
            adm_mst_university_program.university_program_id,
            CONCAT(adm_mst_university_program.name, ' (', adm_mst_university_program.code, ')') AS program_name
        ");
        $programs = $programs->groupBy('adm_mst_university_program.university_program_id', 'adm_mst_university_program.name', 'as.name', 'adm_mst_university_program.is_active', 'a.name', 'amp.name')
        ->pluck('program_name','adm_mst_university_program.university_program_id');
        return response()->json($programs);
    }
    public function getTermCategoryByProgram_for_assigned_student(Request $request)
    {
        $program_id = $request->university_program_id_for_assigned;
        $program_details = UniversityProgramModel::where('client_id',Auth::User()->client_id)->where('university_program_id',$program_id)->first();
        $duration = $program_details->duration;
        $results = ProgramModel::where('client_id',Auth::User()->client_id)
                      ->where('program_id','<=', $duration)
                      ->orderBy('program_id','asc')
                      ->pluck('name', 'program_id');
        return response()->json($results);
    }

    public function get_group_bysections(Request $request)
    {
        $course_id =$request->input('course_id');
        $section_id =$request->input('section_id');

       // dd($section_id);

        $sections_id = collect($section_id)->map(function($item) {
            $parts = explode(',', $item);
            return trim($parts[0]);   // first part
        })->values()->toArray();

        
        $university_program_id = collect($section_id)
            ->map(function($item) {
                $parts = explode(',', $item);
                return isset($parts[1]) && $parts[1] !== '' ? trim($parts[1]) : null;
            })
            ->filter() // removes null/empty values
            ->values()
            ->toArray();

        //dd($university_program_id);

        $groups = GroupModel::sectionGroupByAjax($course_id, $sections_id, $university_program_id);
        
        return $groups;
    }

    public function getTeachersByDepartment(Request $request)
    {
        $department_id = $request->input('department');

        $teachers = AcademicStructureUserRoleModel::from('adm_trn_academic_structure_user_role as asur')
            ->join('roles as r', 'r.id', '=', 'asur.role_id')
            ->join('users as u', 'u.id', '=', 'asur.user_id')
            ->where('asur.academic_struct_id', $department_id)
            ->where('r.is_teacher_spacific', 'y')
            ->where('asur.client_id', Auth::user()->client_id)
            ->where('asur.status', 'y')
            ->pluck('u.full_name', 'u.id');  // 👈 returns [id => full_name]

        return response()->json($teachers);
    }

    public function getSectionByTermCategory(Request $request)
    {
        $sections = [];
        
        if ($request->has('program_id')) {
            $program_id = $request->input('program_id');
            $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
            
            $sectionsQuery = SectionModel::join('adm_trn_course_user as cs', 'cs.section_id', 'adm_mst_section.section_id')
                ->join('courses as c', 'c.id', 'cs.course_id')
                ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', 'c.mst_courses_id')
                ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', 'upc.university_program_course_id')
                ->join('adm_mst_university_program as up', 'up.university_program_id', 'upc.university_program_id')
                ->leftJoin('adm_tran_academic_struct as ast', 'ast.academic_struct_id', 'adm_mst_section.academic_struct_id')
                ->where('adm_mst_section.is_program_section', 'n')
                ->where('adm_mst_section.client_id', Auth::user()->client_id)
                ->where('upcs.program_id', $program_id)
                ->where('cs.client_id', Auth::User()->client_id)
                ->where('adm_mst_section.is_active', 'y')
                ->where('c.is_active', 'y');

            // Apply parent-child account structure filter
            if (!empty($parentChildAccount)) {
                $sectionsQuery = $sectionsQuery->where(function($con) use($parentChildAccount) {
                    $con->whereIn('ast.academic_struct_id', $parentChildAccount)
                        ->orWhereNull('ast.academic_struct_id');
                });
            }

            // Filter by user if user is a teacher
            if (Auth::User()->user_type == 't') {
                $sectionsQuery = $sectionsQuery->where('cs.user_id', Auth::User()->id);
            }

            $sections = $sectionsQuery->pluck('adm_mst_section.name', 'adm_mst_section.section_id')->all();
        }

        return response()->json($sections);
    }

    public function getSectionBySemTermCategory(Request $request)
    {
        $sections = [];
        
        // Handle both correct and incorrect parameter names for program_id
        $program_id = null;
        
        // First, try the correct parameter name
        if ($request->has('program_id') && $request->filled('program_id')) {
            $program_id = $request->input('program_id');
        }
        
        // If not found, search through all parameters for ones starting with 'program_id'
        if (!$program_id) {
            foreach ($request->all() as $key => $value) {
                if (strpos($key, 'program_id') === 0 && !empty($value)) {
                    $program_id = $value;
                    break;
                }
            }
        }
        
        // Log for debugging
        \Log::info('getSectionByTermCategory - All request parameters: ' . json_encode($request->all()));
        \Log::info('getSectionByTermCategory - Extracted program_id: ' . $program_id);
        
        if ($program_id) {
            $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
            
            $sectionsQuery = SectionModel::join('adm_trn_course_user as cs', 'cs.section_id', 'adm_mst_section.section_id')
                ->join('courses as c', 'c.id', 'cs.course_id')
                ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', 'c.mst_courses_id')
                ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', 'upc.university_program_course_id')
                ->join('adm_mst_university_program as up', 'up.university_program_id', 'upc.university_program_id')
                ->leftJoin('adm_tran_academic_struct as ast', 'ast.academic_struct_id', 'adm_mst_section.academic_struct_id')
                ->where('adm_mst_section.is_program_section', 'n')
                ->where('adm_mst_section.client_id', Auth::user()->client_id)
                ->where('upcs.program_id', $program_id)
                ->where('cs.client_id', Auth::User()->client_id)
                ->where('adm_mst_section.is_active', 'y')
                ->where('c.is_active', 'y');

            // Apply parent-child account structure filter
            if (!empty($parentChildAccount)) {
                $sectionsQuery = $sectionsQuery->where(function($con) use($parentChildAccount) {
                    $con->whereIn('ast.academic_struct_id', $parentChildAccount)
                        ->orWhereNull('ast.academic_struct_id');
                });
            }

            // Filter by user if user is a teacher
            if (Auth::User()->user_type == 't') {
                $sectionsQuery = $sectionsQuery->where('cs.user_id', Auth::User()->id);
            }

            $sections = $sectionsQuery->pluck('adm_mst_section.name', 'adm_mst_section.section_id')->all();
            
            \Log::info('getSectionByTermCategory - Sections found: ' . count($sections));
        } else {
            \Log::warning('getSectionByTermCategory - No program_id found in request', [
                'all_params' => $request->all(),
                'url' => $request->url(),
                'user_id' => Auth::id()
            ]);
        }

        return response()->json($sections);
    }

    public function getErpSectionBySemTermCategory(Request $request)
    {
        $sections = [];
        
        // Handle both correct and incorrect parameter names for program_id
        $program_id = null;
        
        // First, try the correct parameter name
        if ($request->has('program_id') && $request->filled('program_id')) {
            $program_id = $request->input('program_id');
        }
        
        // If not found, search through all parameters for ones starting with 'program_id'
        if (!$program_id) {
            foreach ($request->all() as $key => $value) {
                if (strpos($key, 'program_id') === 0 && !empty($value)) {
                    $program_id = $value;
                    break;
                }
            }
        }
        
        // Log for debugging
        \Log::info('getSectionByTermCategory - All request parameters: ' . json_encode($request->all()));
        \Log::info('getSectionByTermCategory - Extracted program_id: ' . $program_id);
        
        if ($program_id) {
            $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
            
            $sectionsQuery = SectionModel::join('adm_trn_course_user as cs', 'cs.section_id', 'adm_mst_section.section_id')
                ->join('courses as c', 'c.id', 'cs.course_id')
                ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', 'c.mst_courses_id')
                ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', 'upc.university_program_course_id')
                ->join('adm_mst_university_program as up', 'up.university_program_id', 'upc.university_program_id')
                ->join('adm_mst_program as p', 'p.program_id', 'upcs.program_id')
                ->leftJoin('adm_tran_academic_struct as ast', 'ast.academic_struct_id', 'adm_mst_section.academic_struct_id')
                ->where('adm_mst_section.is_program_section', 'n')
                ->whereNotNull('adm_mst_section.erp_id')
                ->where('adm_mst_section.client_id', Auth::user()->client_id)
                ->where('p.erp_id', $program_id)
                ->where('cs.client_id', Auth::User()->client_id)
                ->where('adm_mst_section.is_active', 'y')
                ->where('c.is_active', 'y');

            // Apply parent-child account structure filter
            if (!empty($parentChildAccount)) {
                $sectionsQuery = $sectionsQuery->where(function($con) use($parentChildAccount) {
                    $con->whereIn('ast.academic_struct_id', $parentChildAccount)
                        ->orWhereNull('ast.academic_struct_id');
                });
            }

            // Filter by user if user is a teacher
            if (Auth::User()->user_type == 't') {
                $sectionsQuery = $sectionsQuery->where('cs.user_id', Auth::User()->id);
            }

            $sections = $sectionsQuery->pluck('adm_mst_section.name', 'adm_mst_section.erp_id')->all();
            
            \Log::info('getSectionByTermCategory - Sections found: ' . count($sections));
        } else {
            \Log::warning('getSectionByTermCategory - No program_id found in request', [
                'all_params' => $request->all(),
                'url' => $request->url(),
                'user_id' => Auth::id()
            ]);
        }

        return response()->json($sections);
    }

    public function getMstCourseByProgram(Request $request)
    {
        $university_program_id = $request->input('university_program_id');
        $program_id = $request->input('program_id');

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::user()->last_login_auth_struct);

        $courses = DB::table('adm_mst_university_program_course_semester as upcs')
            ->join('adm_mst_university_program_course as upc', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
            ->join('adm_mst_courses as c', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
            ->where('upcs.program_id', $program_id)
            ->where('upc.university_program_id', $university_program_id)
            ->where('c.is_active', 'y')
            ->select('c.mst_courses_id', DB::raw("CONCAT(c.course_name, ' (', c.course_code, ')') as course_name"))
            ->orderBy('c.course_name')
            ->pluck('course_name', 'c.mst_courses_id');

        return response()->json($courses);

    }  


    public function getCoursesByExamSchedule(Request $request)
    {
        $examination_schedule_id = $request->examination_schedule_id;

        $courses = ExamScheduleModel::where('adm_tran_examination_schedule.examination_schedule_id', $examination_schedule_id)
            ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_id', '=', 'adm_tran_examination_schedule.examination_schedule_id')
            ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', 'esd.examination_schedule_id')
            ->join('adm_mst_courses as c', 'c.mst_courses_id', '=', 'esd.mst_courses_id')
            ->selectRaw("CONCAT(c.course_name, ' (', c.course_code, ')') as title, c.mst_courses_id")
            ->pluck('title','mst_courses_id');

        return response()->json($courses);
    }


    public function getScheduleExamByTerm(Request $request){
        $term_id = $request->input('term_id');
        $schedule = ExamScheduleModel::where(['term_id' => $term_id, 'client_id' => Auth::user()->client_id])
        ->pluck('schedule_title','examination_schedule_id')->all();
        return response()->json($schedule);
    }

    public function getUniversityProgramByExamSchedule(Request $request){
        $examinationschedule_seatmat_id = $request->input('examinationschedule_seatmat_id');
        $university_program = UniversityProgramModel::join('adm_mst_university_program_course as upc', 'upc.university_program_id','adm_mst_university_program.university_program_id')
        ->join('adm_mst_courses as mc','mc.mst_courses_id','upc.mst_courses_id')
        ->join('adm_tran_examination_schedule_details as esd','esd.mst_courses_id','mc.mst_courses_id')
        ->where(['esd.examination_schedule_id' => $examinationschedule_seatmat_id, 'esd.client_id' => Auth::user()->client_id])
        ->pluck('adm_mst_university_program.name','adm_mst_university_program.university_program_id')->all();
        //dd($university_program);

        return response()->json($university_program);
    }


    public function getScheduleExamSemesterByUniversityProgram(Request $request){
        $university_program_id = $request->input('university_program_id');

        $semester = ProgramModel::join('adm_mst_university_program_course_semester as upcs','upcs.program_id','adm_mst_program.program_id')
        ->join('adm_mst_university_program_course as upc','upc.university_program_course_id','upcs.university_program_course_id')
        ->join('adm_mst_courses as mc','mc.mst_courses_id','upc.mst_courses_id')
        ->join('adm_tran_examination_schedule_details as esd','esd.mst_courses_id','mc.mst_courses_id')
        ->where(['upc.university_program_id' => $university_program_id, 'upc.client_id' => Auth::user()->client_id])

        
        ->pluck('adm_mst_program.name','adm_mst_program.program_id')->all();
        //dd($semester);

        return response()->json($semester);
    } 

    public function getCourseByUnivProgramAndProgram(Request $request)
    {
        $universityProgramId = $request->input('university_program_id');
        $programId = $request->input('program_id');

        $request->validate([
            'university_program_id' => 'required|integer',
            'program_id' => 'required|integer'
        ]);

        $courses = Course::select(
                'courses.id as course_id',
                DB::raw("CONCAT(courses.title, ' (', courses.course_code, ')') as course_name")
            )
            ->join('adm_mst_courses as mc', 'courses.mst_courses_id', '=', 'mc.mst_courses_id')
            ->join('adm_mst_university_program_course as upc', 'mc.mst_courses_id', '=', 'upc.mst_courses_id')
            ->where('upc.university_program_id', $universityProgramId)
            ->where('courses.program_id', $programId)
            ->where('upc.is_active', 'y')
            ->where('mc.is_active', 'y')
            ->where('courses.is_active', 'y')
            ->pluck('course_name', 'course_id');

        // $formattedCourses = [];
        // foreach ($courses as $course) {
        //     $formattedCourses[$course->course_id] = $course->title;
        // }

        return response()->json($courses);
    }

    public function getAcademicStructByType(Request $request)
    {
        $client_id = Auth::user()->client_id;
        
        $academic_type_id = $request->input('academic_type_id');
        $parent_id = $request->input('parent_id', null);

        $sql = "SELECT * FROM adm_tran_academic_struct 
                WHERE client_id = ? 
                AND academic_type_id = ?";
        
        $params = [$client_id, $academic_type_id];

        if ($parent_id !== null) {
            $sql .= " AND parent_academic_struct_id = ?";
            $params[] = $parent_id;
        }

        $sql .= " ORDER BY name ASC";

        $results = DB::select($sql, $params);

        $data = [];
        foreach ($results as $result) {
            $data[$result->academic_struct_id] = $result->name;
        }

        return response()->json($data);
    }

    public function getStatesFromCountry(Request $request)
    {
        $client_id = Auth::user()->client_id;
        
        $parent_academic_struct_id = $request->input('parent_academic_struct_id');

        $sql = "SELECT * FROM adm_tran_academic_struct 
                WHERE client_id = ? 
                AND parent_academic_struct_id = ? 
                ORDER BY name ASC";
        
        $params = [$client_id, $parent_academic_struct_id];

        $results = DB::select($sql, $params);

        $data = [];
        foreach ($results as $result) {
            $data[$result->academic_struct_id] = $result->name;
        }

        return response()->json($data);
    }
        public function getInstitutesFromCity(Request $request)
    {
        $client_id = Auth::user()->client_id;
            
        $city_id = $request->input('parent_academic_struct_id');

        $sql = "SELECT * FROM adm_tran_academic_struct 
                WHERE client_id = ? 
                AND parent_academic_struct_id = ? 
     
                ORDER BY name ASC";

        $params = [$client_id, $city_id];

        $results = DB::select($sql, $params);

        $data = [];
        foreach ($results as $result) {
            $data[$result->academic_struct_id] = $result->name;
        }

        return response()->json($data);
    }


    public function getTermDetails(Request $request)
    {
        try {
            $termId = $request->input('term_id');
            
            if (!$termId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Term ID is required'
                ], 400);
            }
            
            // Fetch term details with start and end dates
            $term = Terms::where('term_id', $termId)
                ->where('client_id', Auth::user()->client_id)
                ->where('is_active', 'y')
                ->first([
                    'term_id',
                    'term_name',
                    'start_date',
                    'end_date',
                    'academic_struct_id',
                    'semester_type_id',
                    'term_type',
                    'is_admission'
                ]);
            
            if (!$term) {
                return response()->json([
                    'success' => false,
                    'message' => 'Term not found or inactive'
                ], 404);
            }
            
            // Validate that term has dates
            if (!$term->start_date || !$term->end_date) {
                return response()->json([
                    'success' => false,
                    'message' => 'Term dates are not configured'
                ], 400);
            }
            
            return response()->json([
                'success' => true,
                'data' => [
                    'term_id' => $term->term_id,
                    'term_name' => $term->term_name,
                    'start_date' => $term->start_date,
                    'end_date' => $term->end_date,
                    'academic_struct_id' => $term->academic_struct_id,
                    'semester_type_id' => $term->semester_type_id,
                    'term_type' => $term->term_type,
                    'is_admission' => $term->is_admission
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error fetching term details: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching term details',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function getExamModulesByExamType(Request $request)
    {
        if ($request->is_graded === 'y') {
            return MarkingScheme::from('adm_tran_gc_marking_scheme as gms')
                ->join('adm_mst_examination_name as en', 'en.examination_name_id', 'gms.examination_name_id')
                ->join('adm_mst_gc_marking_scheme_header as gh', 'gh.gc_marking_scheme_header_id', 'gms.gc_marking_scheme_header_id')
                ->join('adm_gc_marking_scheme_mst_course as gmc', 'gmc.gc_marking_scheme_header_id', 'gh.gc_marking_scheme_header_id')
                ->where('gms.client_id', Auth::user()->client_id)
                ->where('gmc.client_id', Auth::user()->client_id)
                ->where('en.is_active', 'y')
                ->where('gh.is_active', 'y')
                ->where('gmc.is_active', 'y')
                ->select('en.examination_name_id', 'en.name')
                ->distinct()
                ->get();
        }

        return ExaminationNameModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    }
} 