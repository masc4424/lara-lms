<?php


namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\Setting;


use App\common\Utils;

use App\ChapterModel;
use App\ModuleModel;
use App\SubjectModel;
use App\TopicModel;
use App\QuestionDifficultyModel;
use App\QuestionTypeModel;

use App\QuestionModel;
use App\QuestionOptionModel;
use App\MatchingOptionModel;
use App\ParagraphContainModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ChancellorExport;

use App\QuestionTaggingModel;
use App\LibraryIntegrateQuestionModel;
use App\LibraryModel;
use App\ExaminationNameModel;
use App\QuestionCategoriesModel;


use App\ProgramModel;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\RemarkSearchKeyModel;
use App\CommonModel;
use App\UniversityProgramModel;
use App\Terms;
use App\MstCourse;
use App\Models\ActivityLog;
use App\Models\QuestionBtlTagging;
use App\Models\QuestionCoTagging;
use App\Models\UniversityProgramCourseModel;
use App\Models\BloomsTaxonomyLevel;
use App\CoModel;
use App\Helpers\ImageHelper;


class QuestionController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function index(Request $request)
    {


      if ($request->ajax()) {
        /*$programs = ProgramModel::where('client_id', '=' , Auth::User()->client_id)
                                ->selectRaw("program_id, name as question, is_active, 'Semister II +5 more' AS question_type")
                                ->get();*/
        try
        {
          sleep(1);
          $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

          $questions = new QuestionModel;
          $questions = $questions->join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');
          $questions = $questions->Join('courses as c','c.id','tqt.courses_id');
          $questions = $questions->leftJoin('adm_mst_question_type as qtype', 'qtype.question_type_id', 'adm_tran_question.question_type_id');
          $questions = $questions->join('adm_trn_course_user as cu',function($join){
            $join->on('cu.course_id','c.id')
            ->where('cu.user_id',Auth::user()->id);
          });

          $questions = $questions->leftJoin('adm_mst_question_type_label as qutype','qutype.question_type_label_id','adm_tran_question.question_type_label_id');
          $questions = $questions->leftJoin('adm_tran_paragraph_contain as pc','pc.paragraph_contain_id','adm_tran_question.paragraph_contain_id');


          $questions = $questions->joinSub('select paragraph_contain_id,min(question_id) as min_question_id
          from adm_tran_question where paragraph_contain_id is not null group by paragraph_contain_id','minpgqt','minpgqt.paragraph_contain_id','=','adm_tran_question.paragraph_contain_id','left');
          $questions = $questions->where('qtype.name', '!=', 'Survey');

          if($request->examination_name_id)
          {
            $questions =$questions->where('tqt.examination_name_id',$request->examination_name_id);
          }
          if($request->term_id)
          {
            $questions =$questions->where('c.term_id',$request->term_id);
          }
        
          if($request->course_id)
          {
            $questions =$questions->where('c.id',$request->course_id);
          }
          /*question label checking*/
          if($request->input('label0'))
          {
            $questions =$questions->where('tqt.label-0',$request->input('label0'));
          }
          if($request->input('label1'))
          {
            $questions =$questions->where('tqt.label-1',$request->input('label1'));
          }
          if($request->input('label2'))
          {
            $questions =$questions->where('tqt.label-2',$request->input('label2'));
          }
          if($request->input('label3'))
          {
            $questions =$questions->where('tqt.label-3',$request->input('label3'));
          }
          if($request->input('label4'))
          {
            $questions =$questions->where('tqt.label-4',$request->input('label4'));
          }
          if($request->input('label5'))
          {
            $questions =$questions->where('tqt.label-5',$request->input('label5'));
          }
          if($request->input('label6'))
          {
            $questions =$questions->where('tqt.label-6',$request->input('label6'));
          }
          if($request->input('label7'))
          {
            $questions =$questions->where('tqt.label-7',$request->input('label7'));
          }
          $questions = $questions->where('adm_tran_question.client_id',Auth::User()->client_id);
          $questions = $questions->where('adm_tran_question.question_type_id','!=',11);


         // Temporary Commented - in future if required // 
          if(!empty($parentChildAccount))
          {
            $questions = $questions->whereIn('c.academic_struct_id',$parentChildAccount);
          }

          $programs = $questions->groupBy('adm_tran_question.question_id')->orderBy('pg_question_type_id','DESC')->select('adm_tran_question.question_id','adm_tran_question.question_txt as question_db','adm_tran_question.is_active','qutype.name as question_type','pc.contain',DB::raw("if(`pc`.`paragraph_contain_id` is not null,minpgqt.min_question_id,`tqt`.`question_id`) as pg_question_type_id"),'tqt.question_id as actual_question_id')->get();
          if($request->search['value'])
          {
            $programs = $programs->Where('adm_tran_question.question_txt', 'like', '%' . $request->search['value'] . '%');
          }

          if ($request->input('search.value')) {
            $programs = $questions->get();
          }

        return DataTables::of($programs)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                              <div class="dropdown-menu dropdown-menu-end m-0 position-fixed">';

                              if (permissionCheck(['teacher_question_list_view_button','All Permission'])) {
                                $btn .= '<a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'">view<i class="text-primary ti ti-eye"></i></a>';
                              }

                              $btn .= '<div class="dropdown-divider"></div>';

                              if (permissionCheck(['teacher_question_list_status_button','All Permission'])) {
                                 $btn .= '<a href="javascript:;" class="dropdown-item change-status"  data-action="'.route('question.change_status').'" data-id="'.$row->question_id.'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>';
                              }

                              $btn .= '<div class="dropdown-divider"></div>';

                              if (permissionCheck(['teacher_question_list_delete_button','All Permission'])) {
                                 $btn .= '<form class="form-delete" id="form_delete_'.$row->question_id.'" data-title="'.e(str_replace(['<p>', '</p>'], '', $row->question_db)).'"
                                          action="'.route("teacher.question.delete",$row->question_id).'" method="post">
                                            '.csrf_field().'
                                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                                          </form>';
                              }

                              $btn .= '</div></div>';
                              
                    if (permissionCheck(['teacher_question_list_edit_button','All Permission'])) {
                      $btn.= '<a href="'.route('teacher.question.edit',$row->question_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                    }
                    return $btn;
                })
                 ->addColumn('checkbox', function($row){
                    $btn = '<input type="checkbox" name="">';
                    
                    return $btn;
                })
                ->addColumn('question', function($row){
                    $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db));

                    $btn_new = str_replace(['<p>', '</p>'], '', $btn);

                    $wrape_anchor = '<a href="javascript:void(0);" class="form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'">'.$btn_new.'</a></div>';
                    
                    return $wrape_anchor;
                })
                ->rawColumns(['action','checkbox','question'])
                ->make(true);
        }
        catch(Exception $e)
        {
          return null;

        } 
      } 
        else {
          $this->data['programs'] = ProgramModel::getClientProgram();
        
        $this->data['term_list'] = Terms::getUserTerms('t');

        //$this->data['courses'] = MstCourse::getClientCourse();

        $this->data['exam_name_list'] = ExaminationNameModel::getClientExaminationName();
        
        $this->data['courses'] = MstCourse::getTeacherCourses();
        return view(view_teacher.'.question_bank.index', $this->data);
      }
    }


    
    public function Create(Request $request)
    {


      $this->data['question_difficulty_option'] = QuestionDifficultyModel::getInfo();
      $this->data['examination_name_list'] = ExaminationNameModel::getClientExaminationName();
      $this->data['question_categories_list'] = QuestionCategoriesModel::getCategoriesName();
      $this->data['remark_search_key_list'] = RemarkSearchKeyModel::where('client_id',Auth::user()->client_id)->get();

       $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

      $this->data['program_list'] = ProgramModel::getActiveTermProgram();

      $this->data['terms'] = Terms::getClientTerms();
      $this->data['course_list'] = Course::getClientCourse();

      /*$this->data['course_list'] = Course::where('courses.client_id', '=' , Auth::User()->client_id)
                        ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
                        ->join('users as u','cu.user_id','u.id')
                        ->where('cu.user_id', Auth::User()->id)
                        ->select(['courses.id', 'courses.title'])
                        ->groupBy('courses.id', 'courses.title')
                        ->get();*/

      $this->data['course_difficulty_count'] = 1;
      $this->data['course_difficulty'] = NULL;

      $this->data['course_question_difficulty_html'] = view(view_teacher.'.question.course_question_difficulty_create', $this->data)->render();

      
      $this->data['library_id'] =$request->input('library_id') ? $request->input('library_id') : null;
      $this->data['paragraph_contain_id'] = null;
      if($request->input('paragraph_contain_id'))
      {
        $this->data['paragraph_contain_id'] = $request->input('paragraph_contain_id');
        $this->data['contain_info'] = ParagraphContainModel::find($this->data['paragraph_contain_id']);

        //dd($this->data['contain_info']->contain);
        
      }
      
      
      $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
      return view(view_teacher.'.question_bank.create',$this->data);
    }

    public function previousContain(Request $request)
    {


      $this->data['all_data'] = QuestionModel::getInfo();
      $columnSort = array();
      $columnSort[0] =  [ 'targets' => 0, 'orderable'=> 0 ];
      $columnSort[1] =  [ 'targets' => 1, 'orderable'=> 1 ];
      
      
 
      $this->data['datatable_listing'] = 1;
      $this->data['dt_ordering'] = 1;
      $this->data['order'] =  1;
      $this->data['order_type'] = 'asc';
      $this->data['dt_fixed_columns'] = 1;
      $this->data['dt_ajax_url'] = route('teacher.question.containAjax');
      $this->data['columnSort'] =  $columnSort;
      $this->data['course_list'] = Course::getSelectOptionQBank();
      $this->data['exam_name_list'] = ExaminationNameModel::getClientExaminationName();

      $QuestionCount = QuestionModel::count();

      $this->data['create_assignment_btn'] =  '';

      $this->data['create_assignment_btn_new'] = '';

      return view('admin.question.previous_contain',$this->data);

    }

    public function containAjax(Request $request)
    {

      if($request->ajax()) {

            $column_list = [
                "1" => 'paragraph_contain_id',
                
                ];
    
            $order = (isset($_REQUEST['order']))?$_REQUEST['order'][0]:['column'=>1, 'dir'=>'desc'];
            //if($order['column']==1) $order['column'] = 2; // skip actions column while ordering
            $orderColumn = $column_list[$order['column']];
    
            $records = array();
            $records["data"] = array();
    
            /* 
             * Custom Actions
             */
            if ($request->input('customActionType') == "group_action") {
                $records["customActionStatus"] = "OK";
                $records["customActionMessage"] = "Group action has been successfully completed. Well done!";
            }
    
            $questions = new ParagraphContainModel;
           
            $preXhrDt = array();
             
            $questions1 = $questions->get();
    
            $iTotalRecords = count($questions1);
            $iDisplayLength = intval($request->input('length'));
            $iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength; 
            $iDisplayStart = intval($request->input('start'));
            $sEcho = intval($request->input('draw'));
    
            $end = $iDisplayStart + $iDisplayLength;
            $end = $end > $iTotalRecords ? $iTotalRecords : $end; 


            $preXhrDt['order'] = $request->order[0]['column'];
            $preXhrDt['order_type'] = $request->order[0]['dir'];
            $preXhrDt['start'] = $request->start;
            $preXhrDt['length'] = $request->length;


            $queryString = http_build_query($preXhrDt);
    
           
            $questions = $questions->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->get();

            //print_r($questions);die;
            $i = $iDisplayStart;
            $status_list = [
            'on' => ['color'=>'green','label'=>'Active'],
            'off' => ['color'=>'red','label'=>'Inactive'],
            ];

            foreach ($questions as $key => $question) {

                $actions = "";
                $add = "";
                
                $status = $status_list[$question->status];
                

                  $add .='<a  class="btn btn-success btn-sm" href="'.route('teacher.question.create',["paragraph_contain_id"=>1]).'">
                   <i class="fa fa-plus" aria-hidden="true"></i></a>';

                 

                  
                $records["data"][] = [ 
                  $key+1,
                  '<div class="math-equation">'.Utils::getReadModeStrOnly(strip_tags($question->contain)).'</div>',
                  
                  
                  $add
                ];
            }
    
            $records["draw"] = $sEcho;
            $records["recordsTotal"] = $iTotalRecords;
            $records["recordsFiltered"] = $iTotalRecords;


           return response()->json($records);
        }
    }

    public function store(Request $request)
    {


      $validator = Validator::make($request->all(), [
      
      'question_type_id'=>'required',
      'question_txt'=>'required',

      ],['question_txt.required'=>'Please Enter question']);
    if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json([
            'error' => $validator->errors()->all()
          ]);
        }
        else
        {
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
        }
      }
        // echo '<pre>';
        // print_r($request->input());
        // echo '</pre>';
      DB::beginTransaction();
      try {

        
        
        $paragraph_contain_id = $request->paragraph_contain_id;
        /* check contain allready exit */
        if($request->categories == 'gq' && $request->paragraph_contain_id ==null)
        {
          
          
          /*Insert paragraph data*/
          $paragraphData = [
            'contain'=>$request->input('passage'),
            'client_id' => Auth::user()->client_id,
            'created_by'=>Auth::User()->id
          ];
          $paragraph_contain_id = ParagraphContainModel::insertGetId($paragraphData);
          ActivityLog::create_activity_log('create', 'Paragraph Contain', $paragraph_contain_id); 
          
        }

         $question_type_id = QuestionTypeModel::where('question_type_label_id',$request->input('question_type_id'))->first()->question_type_id;

        /* Insert Data in adm_tran_question*/
        $saveData=[
          'question_type_id'=>$question_type_id,

          'question_type_label_id'=>$request->input('question_type_id'),

          'question_txt'=>trim($request->question_txt),
          'question_hint_txt'=>trim($request->question_hint),
          'created_by'=>Auth::User()->id,
          'client_id'=>Auth::User()->client_id,
          'paragraph_contain_id' => $paragraph_contain_id
        ];
        $request->question_type_id = $question_type_id;
        if($request->categories == 'gq')
        {
          $saveData['is_group_question'] ='y';
        }

         // for upload audio file //

        if($request->file('attachment'))  // currently upload only 1 file. 
        {
            $attachment_data = [];
            $file = $request->file('attachment');
            foreach ($file as $key => $value) 
            {
              $extension = $value->getClientOriginalExtension();                
              // File Name
              $filename = ImageHelper::file_upload($value,'question_file');
              $saveData['question_img'] =$filename;
            }
        }

        $insertId = QuestionModel::insertGetId($saveData);
        ActivityLog::create_activity_log('create', 'Question', $insertId);

        /* Insert Data in adm_tran_question_option */
        $option_array = $request->input('option');
        $is_correct = $request->input('is_correct') ? $request->input('is_correct') : 1;
        $correct_array = array();
        $option_sequence = 1;
        if($request->question_type_id == 3)
        {
          /* Save Matching option value */
          $loption_array = $request->input('loption');
          $roption_array = $request->input('roption');

          
          $sequence_number_match = 0;
          foreach ($loption_array as $mat_key => $mat_value) {
            $sequence_number_match +=1;
            $matOptionData[] = [
              'question_id'=>$insertId,
              'sequence_number'=>$sequence_number_match,
              'left_option'=>$mat_value,
              'right_option'=>$roption_array[$mat_key],
              'created_by'=>Auth::User()->id
            ];  
          } 
          $ismatOptionInsert = MatchingOptionModel::insert($matOptionData);
          ActivityLog::create_activity_log('create', 'Matching Option', '-100');



        }
        if($request->question_type_id != 6 && $question_type_id != 12)
        {
          foreach ($option_array as $key => $value) 
          {
            switch ($request->question_type_id) {

              case($request->question_type_id == 1 || $request->question_type_id == 4 || $request->question_type_id == 3):
                $correct_array[$key] = ($is_correct == $key+1) ? 'on' : 'off';
              break;

              case 2:
                if($is_correct ==1)
                {
                  $correct_array[0] ='on';  
                }
                else
                {
                  $correct_array[$key] = isset($is_correct[$key+1]) ? 'on' : 'off';
                }
              break;
                
              default:
                $correct_array[$key] = 'on';
              break;
            }
            $saveoptData[] = [
              'question_id'=>$insertId,
              'option_sequence'=>$option_sequence,
              'option_value'=>$value,
              'is_correct'=>isset($correct_array[$key]) ? $correct_array[$key] : 'off',
              'created_by'=>Auth::User()->id,
            ];
            $option_sequence++;
          }
          $is_option_inser = QuestionOptionModel::insert($saveoptData);
          ActivityLog::create_activity_log('create', 'Question Option', '-100');
        }

        /* Insert difficalty level*/
        $courses_id_array = $request->input('courses_id');

        $university_program_id_array = $request->input('university_program_id');

        $question_difficulty_id_array = $request->input('question_difficulty_id');
       
        $marks_array = $request->input('marks');
        $examination_array = $request->input('examination');
        $question_categories_array = $request->input('question_categories');
        $saveoptData = array();
        $saveBtlData = array();
        $saveCOData = array();
        $is_difficalty_level = 0;
        foreach ($courses_id_array as $key => $value) {

          $label_array = isset($request->input('label')[$key]) ? $request->input('label')[$key] : [];
         


          $saveoptData[] = [
          'question_difficulty_id'=>$question_difficulty_id_array[$key],

          'label-0'=>isset($label_array[0]) ? $label_array[0] :null,
          'label-1'=>isset($label_array[1]) ? $label_array[1] :null,
          'label-2'=>isset($label_array[2]) ? $label_array[2] :null,
          'label-3'=>isset($label_array[3]) ? $label_array[3] :null,
          'label-4'=>isset($label_array[4]) ? $label_array[4] :null,
          'label-5'=>isset($label_array[5]) ? $label_array[5] :null,
          'label-6'=>isset($label_array[6]) ? $label_array[6] :null,
          'label-7'=>isset($label_array[7]) ? $label_array[7] :null,
          
          'marks'=>$marks_array[$key],
          'examination_name_id'=>$examination_array[$key],

          'university_program_id'=>$university_program_id_array[$key],

          'question_categories_id'=>$question_categories_array[$key],
          'courses_id'=>$value,
          'question_id'=>$insertId,
          'created_by'=>Auth::User()->id,
          ];
          $btl_array = isset($request->input('btl')[$key]) ? $request->input('btl')[$key] : [];
          $co_array = isset($request->input('co')[$key]) ? $request->input('co')[$key] : [];
          foreach($btl_array as $btl)
          {
            $saveBtlData[] = array(
              'blooms_taxonomy_level_id' => $btl,
              'courses_id' => $value,
              'question_id' => $insertId,
              'created_by'=>Auth::User()->id
            );
          }
          foreach($co_array as $co)
          {
            $saveCOData[] = array(
              'co_id' => $co,
              'courses_id' => $value,
              'question_id' => $insertId,
              'created_by'=>Auth::User()->id
            );
          } 
        }
        if(!empty($saveoptData))
        {
          $is_difficalty_level = QuestionTaggingModel::insert($saveoptData);
          ActivityLog::create_activity_log('create', 'Question Tagging', '-100');
        }
        if(!empty($saveBtlData))
        {
          $is_btl_data = QuestionBtlTagging::insert($saveBtlData);
          ActivityLog::create_activity_log('create', 'Question Btl Tagging', '-100');
        }
        
        if(!empty($saveCOData))
        {
          $is_co_data = QuestionCoTagging::insert($saveCOData);
          ActivityLog::create_activity_log('create', 'Question CO Tagging', '-100');
        }
        if($request->input('library_id'))
        {
          $saveData=[
            'library_id'=>$request->input('library_id'),
            'question_id'=>$insertId,
            'client_id'=>Auth::User()->client_id, 
            'created_by'=>Auth::User()->id
          ];
          $libraryIntegrateInsertId = LibraryIntegrateQuestionModel::insertGetId($saveData);
          ActivityLog::create_activity_log('create', 'Library Integrate Question', $libraryIntegrateInsertId);
        }
        DB::commit();
        if(checkMailConfiguration('ckeditor_image_upload_as_base64') == 'n') {
          Utils::question_base64_imageconvert($insertId);
        }

        
        if($request->categories == 'gq')
        {
          return response()->json([
            'paragraph_contain_id' =>$paragraph_contain_id,
            'error' => NULL,
            'redirect'=>route('teacher.question.index')
          ]);
        }
        else
        {
          return response()->json([
            'paragraph_contain_id' =>null,
            'error' => NULL,
            'redirect'=>route('teacher.question.index')
          ]);
        }
        
      }
      catch(\Throwable  $e){ 

        //dd($e);
      
        DB::rollback(); 
        return back();
      }  
    }

    public function edit(Request $request,$question_id,$sourse_from_id=null)
    {



      $this->data['question_header'] = QuestionModel::getInfo($question_id);
      $this->data['sourse_from_id'] = $sourse_from_id;

      $this->data['paragraph_contain_id'] = $this->data['question_header']->paragraph_contain_id;
      if($this->data['paragraph_contain_id'])
      {
        $this->data['paragraph_contain_id'] =$this->data['paragraph_contain_id'];
        $this->data['contain_info'] = ParagraphContainModel::find($this->data['paragraph_contain_id']);
        
      }


      $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();

      $this->data['program_list'] = ProgramModel::getActiveTermProgram();

       $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);


      $this->data['question_difficulty_option'] = QuestionDifficultyModel::getInfo();

      $this->data['terms'] = Terms::getClientTerms();
      $this->data['course_list'] = Course::getClientCourse();


      //$this->data['course_list'] = Course::getInfo();
      $this->data['course_difficulty_count'] = QuestionTaggingModel::where('question_id',$question_id)->count();

      $this->data['course_difficulty'] = QuestionTaggingModel::join('courses as c','c.id','adm_tran_question_tagging.courses_id')->where('question_id',$question_id)->select('c.program_id','adm_tran_question_tagging.*')->get();

      /*course structure data*/
      $course_array = array();

      foreach ($this->data['course_difficulty'] as $key => $value)
      {
        //dd($value);
          if(isset($value->program_id) && ($value->program_id != ""))
          {
            $course_array[$key]['course_array'] = $this->getCourseProgramNew($value->university_program_id);
            $course_array[$key]['university_program_id'] =$value->university_program_id;
          }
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
          $courses_id = $value->courses_id;
          $this->data['btl_array'][$key] = BloomsTaxonomyLevel::from('adm_mst_blooms_taxonomy_level as btl')
                          ->leftJoin('adm_tran_question_btl_tagging as qbt',function($join) use ($question_id,$courses_id){
                            $join->on('btl.blooms_taxonomy_level_id','qbt.blooms_taxonomy_level_id')
                              ->where('qbt.courses_id',$courses_id)
                              ->where('qbt.question_id',$question_id);
                          })
                          ->orderBy('btl.blooms_taxonomy_level_id')
                          ->select(['qbt.question_btl_tagging_id','btl.blooms_taxonomy_level_id','btl.name'])->get();

          $this->data['co_array'][$key] = CoModel::from('adm_mst_co as co')
                          ->leftJoin('adm_tran_question_co_tagging as qct',function($join) use ($question_id,$courses_id){
                            $join->on('qct.co_id','co.co_id')
                              ->where('qct.courses_id',$courses_id)
                              ->where('qct.question_id',$question_id);
                          })
                          ->where('co.mst_courses_id',$course->mst_courses_id)
                          ->orderBy('co.co_id')
                          ->select(['qct.question_co_tagging_id','co.co_id','co.co_order'])->get();
      }


      $this->data['course_program'] = $course_array;
      //dd($course_array);
      
      $position_pf_correct_ans = '';

      $this->data['examination_name_list'] = ExaminationNameModel::getClientExaminationName();

      $this->data['question_categories_list'] = QuestionCategoriesModel::getCategoriesName();


      $this->data['course_question_difficulty_html'] = view(view_teacher.'.question.course_question_difficulty', $this->data)->render();

      return view(view_teacher.'.question_bank.edit',$this->data);
    }

    public function updatestore(Request $request,$question_id,$sourse_from_id=null)
    {
      $validator = Validator::make($request->all(), [
      'question_type_id'=>'required',
      'question_txt'=>'required',

      ]);
      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json([
            'error' => $validator->errors()->all()
          ]);
        }
        else
        {
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
        }
      }
        // echo '<pre>';
        // print_r($request->input());
        // echo '</pre>';
      DB::beginTransaction();
      try {

        //dd($request->input());
        /* check contain allready exit */
        if($request->question_type_id == 4)
        {
          $question_header = QuestionModel::getInfo($question_id);
          $ParagraphContainModel_obj = ParagraphContainModel::where('contain',$request->input('paragraph_txt'));
          if($ParagraphContainModel_obj->count() >0)
          {
            $paragraph_contain_id = $ParagraphContainModel_obj->first()->paragraph_contain_id;
          }
          else
          {
            /*Insert paragraph data*/
            $paragraphData = [
              'contain'=>$request->input('paragraph_txt'),
              'created_by'=>Auth::User()->id
            ];
            if($question_header->paragraph_contain_id) {
              $paragraph_contain_id = ParagraphContainModel::where('paragraph_contain_id',$question_header->paragraph_contain_id)->update($paragraphData);
              $paragraph_contain_id = $question_header->paragraph_contain_id;
              ActivityLog::create_activity_log('update', 'Paragraph Contain', $question_header->paragraph_contain_id);
            } else {
              $paragraph_contain_id = ParagraphContainModel::insertGetId($paragraphData);
              ActivityLog::create_activity_log('create', 'Paragraph Contain', $paragraph_contain_id); 
            }
          }
        }

        /* Update Data in adm_tran_question*/
        $saveData=[
          'question_type_id'=>$request->question_type_id,
          'question_txt'=>trim($request->question_txt),
          'question_hint_txt'=>trim($request->question_hint),
          'updated_by'=>Auth::User()->id,
          'paragraph_contain_id' => ($request->question_type_id == 4) ? $paragraph_contain_id : NULL
        ];

         // for upload audio file //

        if($request->file('attachment'))  // currently upload only 1 file. 
        {
            $attachment_data = [];
            $file = $request->file('attachment');
            foreach ($file as $key => $value) 
            {
              $extension = $value->getClientOriginalExtension();                
              // File Name
              $filename = ImageHelper::file_upload($value,'question_file');
              $saveData['question_img'] =$filename;
            }
        }

        $isUpdate = QuestionModel::where('question_id',$question_id)->update($saveData);
        ActivityLog::create_activity_log('update', 'Question', $question_id);

        /* Insert Data in adm_tran_question_option */
        $option_array = $request->input('option');
        $is_correct = $request->input('is_correct') ? $request->input('is_correct') : 1;

        $correct_array = array();
        $option_sequence = 1;
        if($request->question_type_id == 3)
        {
          /* Trancate all previous entered question matching */
          //$ispreviousrecodeDeleted = MatchingOptionModel::where('question_id',$question_id)->delete();

          /* Save Matching option value */
          $loption_array = $request->input('loption');
          $roption_array = $request->input('roption');
          $sequence_number_match = 0;

          $matOptionData = array();

          //dd($loption_array);

          foreach ($loption_array as $mat_key => $mat_value) {
            $sequence_number_match +=1;

            if(MatchingOptionModel::where('sequence_number',$sequence_number_match)->where('question_id',$question_id)->count())
            {
              $updateData = [
              'question_id'=>$question_id,
              'sequence_number'=>$sequence_number_match,
              'left_option'=>$mat_value,
              'right_option'=>$roption_array[$mat_key],
              'created_by'=>Auth::User()->id
            ];

           
            MatchingOptionModel::where('sequence_number',$sequence_number_match)->where('question_id',$question_id)->update($updateData); 
            ActivityLog::create_activity_log('update', 'Matching Option', '-100');

            }
            else
            {
              $matOptionData[] = [
                'question_id'=>$question_id,
                'sequence_number'=>$sequence_number_match,
                'left_option'=>$mat_value,
                'right_option'=>$roption_array[$mat_key],
                'created_by'=>Auth::User()->id
              ]; 

            }

             
          }

          if(!empty($matOptionData))
          {
            
            $ismatOptionInsert = MatchingOptionModel::insert($matOptionData);
            ActivityLog::create_activity_log('create', 'Matching Option', '-100');
            
          }

          $is_delete = MatchingOptionModel::where('sequence_number','>',$sequence_number_match)->where('question_id',$question_id)->delete();
          ActivityLog::create_activity_log('delete', 'Matching Option', '-100');

          
        }
        if($request->question_type_id != 6 && $request->question_type_id != 12)
        {
          /* Trancate all previous entered question options */
          //$ispreviousrecodeDeleted = QuestionOptionModel::where('question_id',$question_id)->delete();


          //dd($request->input());
          $saveoptData = array();

          foreach ($option_array as $key => $value) 
          {
            switch ($request->question_type_id) {

              case($request->question_type_id == 1 || $request->question_type_id == 4 ||  $request->question_type_id == 3):
                $correct_array[$key] = ($is_correct == $key+1) ? 'on' : 'off';
              break;

              case 2:
                if($is_correct ==1)
                {
                  $correct_array[0] ='on';  
                }
                else
                {
                  $correct_array[$key] = isset($is_correct[$key+1]) ? 'on' : 'off';
                }
                
              break;
                
              default:
                $correct_array[$key] = 'on';
              break;
            }
            if(QuestionOptionModel::where('option_sequence',$option_sequence)->where('question_id',$question_id)->count())
            {
              $updateData = [
              'question_id'=>$question_id,
              'option_sequence'=>$option_sequence,
              'option_value'=>$value,
              'is_correct'=>isset($correct_array[$key]) ? $correct_array[$key] : 'off',
              'created_by'=>Auth::User()->id,
            ];

              $is_delete = QuestionOptionModel::where('option_sequence',$option_sequence)->where('question_id',$question_id)->update($updateData);
              ActivityLog::create_activity_log('update', 'Question Option', '-100');

            }
            else
            {

              $saveoptData[] = [
              'question_id'=>$question_id,
              'option_sequence'=>$option_sequence,
              'option_value'=>$value,
              'is_correct'=>isset($correct_array[$key]) ? $correct_array[$key] : 'off',
              'created_by'=>Auth::User()->id,
              ];

            }
          
            $option_sequence++;
          }
          if(!empty($saveoptData))
          {
            $is_option_inser = QuestionOptionModel::insert($saveoptData);
            ActivityLog::create_activity_log('create', 'Question Option', '-100');
            $option_sequence = $option_sequence+1;
          }
        
            /* Remove Option */
            QuestionOptionModel::where('option_sequence','>',$option_sequence-1)->where('question_id',$question_id)->delete();
            ActivityLog::create_activity_log('delete', 'Question Option', '-100');
          
        }


       

        
        /* Trancate all previous entered question tagging */
        $CourseQuestionDifficultyIsDeleted = QuestionTaggingModel::where('question_id',$question_id)->delete();
        ActivityLog::create_activity_log('delete', 'Question Tagging', '-100');

        /* Insert difficalty level*/
        $courses_id_array = $request->input('courses_id');

        $university_program_id_array = $request->input('university_program_id');


        $question_difficulty_id_array = $request->input('question_difficulty_id');
       
        $marks_array = $request->input('marks');
        $examination_array = $request->input('examination');
        $question_categories_array = $request->input('question_categories');
       
        //dd($examination_array);
        $saveoptData = array();

        $saveBtlData = array();
        $saveCOData = array();

        $is_difficalty_level = 0;
        foreach ($courses_id_array as $key => $value) {

          $label_array = isset($request->input('label')[$key]) ? $request->input('label')[$key] : [];

          $saveoptData[] = [
          'question_difficulty_id'=>$question_difficulty_id_array[$key],

          'label-0'=>isset($label_array[0]) ? $label_array[0] :null,
          'label-1'=>isset($label_array[1]) ? $label_array[1] :null,
          'label-2'=>isset($label_array[2]) ? $label_array[2] :null,
          'label-3'=>isset($label_array[3]) ? $label_array[3] :null,
          'label-4'=>isset($label_array[4]) ? $label_array[4] :null,
          'label-5'=>isset($label_array[5]) ? $label_array[5] :null,
          'label-6'=>isset($label_array[6]) ? $label_array[6] :null,
          'label-7'=>isset($label_array[7]) ? $label_array[7] :null,
          

          
          'marks'=>$marks_array[$key],
          'examination_name_id'=>$examination_array[$key],

          'university_program_id'=>$university_program_id_array[$key],
          
          'question_categories_id'=>$question_categories_array[$key],
          'courses_id'=>$value,
          'question_id'=>$question_id,
          'created_by'=>Auth::User()->id,
          ];

          /* Trancate all previous entered question blooms_taxonomy_level */
          QuestionBtlTagging::where('question_id',$question_id)->delete();
          ActivityLog::create_activity_log('delete', 'Question Btl Tagging', '-100');
          /* Trancate all previous entered Co */
          QuestionCoTagging::where('question_id',$question_id)->delete();
          ActivityLog::create_activity_log('delete', 'Question CO Tagging', '-100');

          $btl_array = isset($request->input('btl')[$key]) ? $request->input('btl')[$key] : [];
          $co_array = isset($request->input('co')[$key]) ? $request->input('co')[$key] : [];
          foreach($btl_array as $btl)
          {
            $saveBtlData[] = array(
              'blooms_taxonomy_level_id' => $btl,
              'courses_id' => $value,
              'question_id' => $question_id,
              'created_by'=>Auth::User()->id
            );
          }
          foreach($co_array as $co)
          {
            $saveCOData[] = array(
              'co_id' => $co,
              'courses_id' => $value,
              'question_id' => $question_id,
              'created_by'=>Auth::User()->id
            );
          }

        }
        if(!empty($saveoptData))
        {
          $is_difficalty_level = QuestionTaggingModel::insert($saveoptData);
          ActivityLog::create_activity_log('create', 'Question Tagging', '-100');
        }
        if(!empty($saveBtlData))
        {
          $is_btl_data = QuestionBtlTagging::insert($saveBtlData);
          ActivityLog::create_activity_log('create', 'Question Btl Tagging', '-100');
        }
        if(!empty($saveCOData))
        {
          $is_co_data = QuestionCoTagging::insert($saveCOData);
          ActivityLog::create_activity_log('create', 'Question CO Tagging', '-100');
        }
        if($request->input('library_id'))
        {
          $saveData=[
            'library_id'=>$request->input('library_id'),
            'question_id'=>$question_id,
            'client_id'=>Auth::User()->client_id, 
            'created_by'=>Auth::User()->id
          ];
          $libraryIntegrateInsertId = LibraryIntegrateQuestionModel::insertGetId($saveData);
          ActivityLog::create_activity_log('create', 'Library Integrate Question', $libraryIntegrateInsertId);
        }
        DB::commit();
        if(checkMailConfiguration('ckeditor_image_upload_as_base64') == 'n') {
          Utils::question_base64_imageconvert($question_id);
        }
        // if($question_id)
        // {
        //   return response()->json([
        //    // 'error' => NULL,
        //     'redirect'=>route('teacher.question.index')
        //   ]);
        // }
        // else
        // {
        //   return response()->json([
        //    // 'error' => NULL,
        //     'redirect'=>route('teacher.question.index')
        //   ]);
        // }
        Utils::question_base64_imageconvert($question_id);


        
        if($sourse_from_id)
        {
          return response()->json([
          'success' => true,'sourse_from_url'=>route("myexams.questionPaperTemplate",[$sourse_from_id,"preview"])
          ]);
        }
        else
        {
           return response()->json([
          'success' => true,'sourse_from_url'=>false
          ]);
        }

        //return true;
      }
      catch(\Throwable  $e){ 
        //dd($e);
        DB::rollback(); 
        return back();
      }
    } 

    public function export(Request $request)
    {


      //dd($request->input());
      /*
      $details = DB::table('t_rel_chancellor_portal_details')
      ->select('application_no','form_no','chancellor_portal_reg_no', 'remarks')
      ->where('t_mst_chancellor_portal_header_id', $id)
      ->where('remarks', '!=', '')
      ->get()->toArray();


      $details = [];
      */
      $csv_name = '';
      //$ch=0;
      if($request->input('subject_id'))
      {
        //$csv_name .= $ch==1 ? '-':'';
        $csv_name .= str_pad($request->input('subject_id'), 4, "0", STR_PAD_LEFT).'-'; 
        //$ch = 1; 
      }
      else
      {
        $csv_name .= str_pad(0, 4, "0", STR_PAD_LEFT).'-'; 
      }

      if($request->input('module_id'))
      {
        //$csv_name .= $ch==1 ? '-':'';
        $csv_name .= str_pad($request->input('module_id'), 4, "0", STR_PAD_LEFT).'-'; 
        //$ch = 1; 
      }
      else
      {
        $csv_name .= str_pad(0, 4, "0", STR_PAD_LEFT).'-'; 
      }

      if($request->input('topic_id'))
      {
        //$csv_name .= $ch==1 ? '-':'';
        $csv_name .= str_pad($request->input('topic_id'), 4, "0", STR_PAD_LEFT).'-'; 
        //$ch = 1; 
      }
      else
      {
        $csv_name .= str_pad(0, 4, "0", STR_PAD_LEFT).'-'; 
      }

      if($request->input('question_type_id'))
      {
        //$csv_name .= $ch==1 ? '-':'';
        $csv_name .= str_pad($request->input('question_type_id'), 4, "0", STR_PAD_LEFT).'-'; 
        //$ch = 1; 
      }
      else
      {
        $csv_name .= str_pad(0, 4, "0", STR_PAD_LEFT).'-'; 
      }

      if($request->input('question_difficulty_id'))
      {
        //$csv_name .= $ch==1 ? '-':'';
        $csv_name .= str_pad($request->input('question_difficulty_id'), 4, "0", STR_PAD_LEFT).'-'; 
        //$ch = 1; 
      }
      else
      {
        $csv_name .= str_pad(0, 4, "0", STR_PAD_LEFT).'-'; 
      }

      if($request->input('i'))
      {
        //$csv_name .= $ch==1 ? '-':'';
        $csv_name .= str_pad($request->input('i'), 4, "0", STR_PAD_LEFT).'-'; 
        //$ch = 1; 
        $i = $request->input('i');
      }
      else
      {
        $csv_name .= str_pad(4, 4, "0", STR_PAD_LEFT).'-';
        $i = 4; 
      }
      if($request->input('i_match'))
      {

        $csv_name .= str_pad($request->input('i_match'), 4, "0", STR_PAD_LEFT); 
        //$ch = 1; 
        $i_match = $request->input('i_match');

      }
      else
      {
        $csv_name .= str_pad(4, 4, "0", STR_PAD_LEFT);
        $i_match = 4;
      }

      $details = [];
      $data = array();


      /*set Templete*/
      $data = [];

      switch ($request->input('question_type_id')) {
        case (1):
          $data=[
              'question'=>'Question',
              'question_hint'=>'Question Hint'
          ];
          for($j=1;$j<=$i;$j++)
          {
            $data['option'.$j] = 'Option-'.$j;
            $data['is_correct'.$j] = 'Is Correct-'.$j;
          }

          break;

        case (2):
          $data=[
              'question'=>'Question',
              'question_hint'=>'Question Hint'
          ];
          for($j=1;$j<=$i;$j++)
          {
            $data['option'.$j] = 'Option-'.$j;
            $data['is_correct'.$j] = 'Is Correct-'.$j;
          }

          break; 
        
        case (3):
          $data=[
              'question'=>'Question',
              'question_hint'=>'Question Hint'
          ];
          for($j=1;$j<=$i_match;$j++)
          {
            $data['left_option'.$j] = 'Left Option-'.$j;
            $data['right_option'.$j] = 'Right Option-'.$j;
          }
          for($j=1;$j<=$i;$j++)
          {
            $data['option'.$j] = 'Option-'.$j;
            $data['is_correct'.$j] = 'Is Correct-'.$j;
          }

          break;

        case (4):
            $data=[
              'paragraph_id'=>'Pragraph Id',
              'question'=>'Question',
              'question_hint'=>'Question Hint'
          ];
          for($j=1;$j<=$i;$j++)
          {
            $data['option'.$j] = 'Option-'.$j;
            $data['is_correct'.$j] = 'Is Correct-'.$j;
          }
          break; 

        case (5):
            $data=[
              
              'question'=>'Question',
              'question_hint'=>'Question Hint'
          ];
          for($j=1;$j<=$i;$j++)
          {
            $data['option'.$j] = 'Option-'.$j;
            
          }
          break;

        case (6):
            $data=[
              
              'question'=>'Question',
              'question_hint'=>'Question Hint'
          ];
          break;      
        
        default:
            $data=[

          ];
          break;
      }

      //$data = ['question'=>'Question', 'question_hint'=>'Question Hint','option1'=>'Option-1 ', 'is_correct1'=>'Is Correct-1','option2'=>'Option-2', 'is_correct2'=>'Is Correct-2','option3'=>'Option-3', 'is_correct3'=>'Is Correct-3','option4'=>'Option-4', 'is_correct4'=>'Is Correct-4'];

      //dd($data);
      
      array_unshift($details,$data);
     
      return Excel::download(new ChancellorExport($details), '001-001-001-001-001.csv');
    }

    public function delete(Request $request,$question_id)
    {
      
      if($request->isMethod('post'))
      {
        $question_header = QuestionModel::getInfo($question_id);
        
        DB::beginTransaction();
        try {
          $is_delete = QuestionModel::deleteQuestion($question_id);

          if($is_delete)
          {
            ActivityLog::create_activity_log('delete', 'Question Model', '-100');
            DB::commit();

            if($request->ajax())
            {
              
              return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Question')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=>__('adminstaticword.Question').' : '.str_replace(['<p>', '</p>'], '', $question_header->question_txt)])]);
            }
            else
            {
              Session::flash('success',trans('flash.DeletedSuccessfully'));
              return redirect(Route('teacher.question.index'));
            }
          }
          else
          {
            Session::flash('error',trans('flash.DeletedError'));
            return redirect(Route('teacher.question.index'));
          }  

        }
        catch(\Throwable  $e){ 
     
          DB::rollback(); 
          return back();
        }
      }
      else
      {
        Session::flash('error',trans('flash.DeletedError'));
        return redirect(Route('teacher.question.index'));
      }

    }

    public function move(Request $request,$question_id)
    {
      if ($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
          'question_id' => 'required',
          'select_library'=>'required'
        ]);

        if ($validator->fails()) {

          if($request->ajax())
          {
            return response()->json([

              'error' => $validator->errors()->all()

            ]);
          }
        }

        DB::beginTransaction();
        try {
          
          $select_library_array = $request->input('select_library');
          $saveData = array();
          foreach ($select_library_array as $key => $value) {

            $saveData[]=[
            'library_id'=>$value,
            'question_id'=>$request->input('question_id'),
            'client_id'=>1, 
            'created_by'=>Auth::User()->id
            ];
            
          }

          $deleteId = LibraryIntegrateQuestionModel::where('question_id',$request->input('question_id'))->delete();
          
          $insertId = LibraryIntegrateQuestionModel::insert($saveData);

          if($insertId)
          {
            ActivityLog::create_activity_log('create', 'Library Integrate Question', $insertId);
            DB::commit();

            if($request->ajax())
            {
              return true;
            }
          }
          else
          {
            if($request->ajax())
            {
              return false;
            }
          }
        }catch(\Throwable  $e){ 

          DB::rollback(); 
          return false;
        }  
      }
      $this->data['question_id'] = $question_id;
      $this->data['library_list'] = LibraryModel::getQuestionLibrary($question_id);
      return view('admin.library.move_question',$this->data);
    }

    public function getCourseProgramNew($university_program_id)
    {
      //$university_program_id = $request['university_program_id'];


      $sql = UniversityProgramCourseModel::from('adm_mst_university_program_course as upc');
      $sql = $sql->Join('adm_mst_courses as mc', 'mc.mst_courses_id', 'upc.mst_courses_id');
      $sql = $sql->Join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id');
      $sql = $sql->where('upc.university_program_id', $university_program_id);
      $sql = $sql->where('upc.client_id', Auth::User()->client_id);

      $sql = $sql->join('adm_trn_course_user as cu',function($join){
            $join->on('cu.course_id','c.id')
            ->where('cu.user_id',Auth::user()->id);
          });
      $sql = $sql->Join('adm_trn_term as t', function($join){
        $join->on('t.term_id', 'c.term_id')
        ->where('t.is_active','y');
      });

      //$sql = $sql->select('mc.course_name','c.id as course_id');
     //return $result = $sql->get();

      $sql = $sql->select('mc.course_name','c.id as course_id');
      $result = $sql->get();

     return $result;
  }
  public function ajaxgetCourseByProgramNewforquestion(Request $request)
  {
      $university_program_id = $request['university_program_id'];


      $sql = UniversityProgramCourseModel::from('adm_mst_university_program_course as upc');
      $sql = $sql->Join('adm_mst_courses as mc', 'mc.mst_courses_id', 'upc.mst_courses_id');
      $sql = $sql->Join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id');

      $sql = $sql->join('adm_trn_course_user as cu',function($join){
            $join->on('cu.course_id','c.id')
            ->where('cu.user_id',Auth::user()->id);
          });
      $sql = $sql->Join('adm_trn_term as t', function($join){
        $join->on('t.term_id', 'c.term_id')
        ->where('t.is_active','y');
      });

      $sql = $sql->where('upc.university_program_id', $university_program_id);
      $sql = $sql->where('upc.client_id', Auth::User()->client_id);
      //$sql = $sql->select('mc.course_name','c.id as course_id');
     //return $result = $sql->get();

      $sql = $sql->pluck('mc.course_name','c.id as course_id');
      $result = $sql->all();

     return response()->json($result);
  }
       
}
