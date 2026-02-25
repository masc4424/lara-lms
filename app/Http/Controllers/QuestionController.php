<?php

namespace App\Http\Controllers;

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
use Illuminate\Support\Str;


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
use App\MstCourse;

use App\Terms;


use App\ProgramModel;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\RemarkSearchKeyModel;
use App\CommonModel;
use App\UniversityProgramModel;
use App\Helpers\ImageHelper;
use App\Models\ActivityLog;
use App\Models\BloomsTaxonomyLevel;
use App\CoModel;
use App\Models\QuestionBtlTagging;
use App\Models\QuestionCoTagging;
use App\Models\UniversityProgramCourseModel;
use App\Models\MasterSetupTableCheck;






class QuestionController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function index(Request $request)
    {

      if(!permissionCheck(['question.index','question.create','question.store','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }

      if ($request->ajax()) 
      {


        try
        {
          sleep(1);

          /*$programs = ProgramModel::where('client_id', '=' , Auth::User()->client_id)
          ->selectRaw("program_id, name as question, is_active, 'Semister II +5 more' AS question_type")
          ->get();*/

          $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

          $questions = new QuestionModel;
          $questions = $questions->leftJoin('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');
          $questions = $questions->leftJoin('courses as c','c.id','tqt.courses_id');
          $questions = $questions->leftJoin('adm_mst_question_type_label as qutype','qutype.question_type_label_id','adm_tran_question.question_type_label_id');
          $questions = $questions->leftJoin('adm_mst_question_type as qtype', 'qtype.question_type_id', 'adm_tran_question.question_type_id');
          $questions = $questions->leftJoin('adm_tran_paragraph_contain as pc','pc.paragraph_contain_id','adm_tran_question.paragraph_contain_id');

          $questions = $questions->joinSub('select paragraph_contain_id,min(question_id) as min_question_id
          from adm_tran_question where paragraph_contain_id is not null group by paragraph_contain_id','minpgqt','minpgqt.paragraph_contain_id','=','adm_tran_question.paragraph_contain_id','left');
          $questions = $questions->where('qtype.name','!=','Survey');
          if($request->examination_name_id)
          {
            $questions =$questions->where('tqt.examination_name_id',$request->examination_name_id);
          }
          if($request->term_id)
          {
            $questions =$questions->where('c.term_id',$request->term_id);
          }
          if($request->program_id)
          {
            $questions =$questions->where('c.program_id',$request->program_id);
          }
        
          if($request->course_id)
          {
            $questions =$questions->where('c.mst_courses_id',$request->course_id);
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


          if(!empty($parentChildAccount))
          {
            $questions = $questions->whereIn('c.academic_struct_id',$parentChildAccount);
          }

              if ($request->has('order')) {
              $orderColumn = $request->order[0]['column'];
              $orderDir = $request->order[0]['dir'];
              
              // Define column mapping for sorting (adjust based on your DataTable structure)
              $columns = [
                  0 => 'adm_tran_question.question_id', // checkbox/index column
                  1 => 'adm_tran_question.question_id', // ID column
                  2 => 'adm_tran_question.question_txt', // question column
                  3 => 'qutype.name', // question_type column
                  4 => 'adm_tran_question.is_active', // status column
                  5 => 'action' // action column - not sortable
              ];
              
              if (isset($columns[$orderColumn]) && $columns[$orderColumn] !== 'action') {
                  $columnName = $columns[$orderColumn];
                  $questions = $questions->orderBy($columnName, $orderDir);
              }
          } else {
              // Default sorting - keep existing logic
              $questions = $questions->orderBy('pg_question_type_id','DESC');
          }

          $programs = $questions->groupBy('adm_tran_question.question_id')
                                // ->orderBy('pg_question_type_id','DESC')
                                ->select('adm_tran_question.question_id','adm_tran_question.question_txt as question_db','adm_tran_question.is_active','qutype.name as question_type','pc.contain',DB::raw("if(`pc`.`paragraph_contain_id` is not null,minpgqt.min_question_id,`tqt`.`question_id`) as pg_question_type_id"),'tqt.question_id as actual_question_id');
          if($request->search['value'])
          {
             
             

            $programs = $programs->Where('adm_tran_question.question_txt', 'like', '%' . $request->search['value'] . '%');
          }

          if ($request->input('search.value')) {
            $programs = $programs->get();
          }

          if(permissionCheck(['question.view'])){
            $question_view = true;
          } else{
            $question_view = false;
          }
          if(permissionCheck(['question.edit'])){
            $question_edit = true;
          } else{
            $question_edit = false;
          }
          if(permissionCheck(['question.delete'])){
            $question_delete = true;
          } else{
            $question_delete = false;
          }
          return DataTables::of($programs)
                ->addIndexColumn()
                ->addColumn('action', function($row) use($question_view, $question_edit, $question_delete){
                  $btn = '<div class="d-inline-block">
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                  <div class="dropdown-menu dropdown-menu-end m-0">';

                  if($question_view){
                    $btn .= '<a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'"><i class="text-primary ti ti-eye"></i> view</a>
                    <div class="dropdown-divider"></div>';
                  }
              
                if($question_edit){
                  $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-action="'.route('question.change_status').'" data-id="'.$row->question_id.'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                  <div class="dropdown-divider"></div>';

                }
                if($question_delete){
                  $btn .= '<form class="form-delete" id="form_delete_'.$row->question_id.'" data-title="'.strip_tags($row->question_db).'" action="'.route("question.delete",$row->question_id).'" method="post">
                  '.csrf_field().'
                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                  </form>';
                }

                  $btn .= '</div>
                  </div>';

                  if($question_edit){
                  $btn.= '<a href="'.route('question.edit',$row->question_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                  }
                  return $btn;
                })
                ->addColumn('checkbox', function($row){
                  $btn = '<input type="checkbox" name="">';
                  
                  return $btn;
                })
                ->addColumn('question', function($row){
                  $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
                  
                  return $btn;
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
        
        $this->data['term_list'] = Terms::getClientTerms();

        //$this->data['courses'] = Course::getClientCourse();

        $this->data['courses'] = MstCourse::getClientCourse();
        // dd($this->data['courses']);

        $this->data['exam_name_list'] = ExaminationNameModel::getClientExaminationName();


     //   $this->data['courses'] = Course::all();
        return view(view_admin.'.question_bank.index', $this->data);
      }


    }


    
    public function Create(Request $request)
    {

      if(!permissionCheck(['question.index','question.create','question.store','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }

      $this->data['question_difficulty_option'] = QuestionDifficultyModel::getInfo();
      $this->data['examination_name_list'] = ExaminationNameModel::getClientExaminationName();
      $this->data['question_categories_list'] = QuestionCategoriesModel::getCategoriesName();
      $this->data['remark_search_key_list'] = RemarkSearchKeyModel::where('client_id',Auth::user()->client_id)->get();
      //dd($this->data['remark_search_key_list']);

       $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['terms'] = Terms::getClientTerms();

      $this->data['course_list'] = Course::getClientCourse();
      $this->data['program_list'] = ProgramModel::getActiveTermProgram();

      //dd($this->data['program_list']);

      $this->data['course_difficulty_count'] = 1;
      $this->data['course_difficulty'] = NULL;

      $this->data['course_question_difficulty_html'] = view(view_admin.'.question.course_question_difficulty_create', $this->data)->render();

      
      $this->data['library_id'] =$request->input('library_id') ? $request->input('library_id') : null;
      $this->data['paragraph_contain_id'] = null;
      if($request->input('paragraph_contain_id'))
      {
        $this->data['paragraph_contain_id'] = $request->input('paragraph_contain_id');
        $this->data['contain_info'] = ParagraphContainModel::find($this->data['paragraph_contain_id']);

        //dd($this->data['contain_info']->contain);
        
      }


      
      
      $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();


      return view(view_admin.'.question_bank.create',$this->data);
    }

    public function previousContain(Request $request)
    {

      $columnSort = array();
      $columnSort[0] =  [ 'targets' => 0, 'orderable'=> 0 ];
      $columnSort[1] =  [ 'targets' => 1, 'orderable'=> 1 ];
      
      
 
      $this->data['datatable_listing'] = 1;
      $this->data['dt_ordering'] = 1;
      $this->data['order'] =  1;
      $this->data['order_type'] = 'asc';
      $this->data['dt_fixed_columns'] = 1;
      $this->data['dt_ajax_url'] = route('question.containAjax');
      $this->data['columnSort'] =  $columnSort;
      $this->data['course_list'] = Course::getSelectOptionQBank();
      $this->data['exam_name_list'] = ExaminationNameModel::getClientExaminationName();

      $QuestionCount = QuestionModel::count();

      $this->data['create_assignment_btn'] =  '';

      $this->data['create_assignment_btn_new'] = '';

      return view('admin.question.previous_contain',$this->data);

      //return view('admin.question.previous_contain_test',$this->data);

    }


    public function containAjax(Request $request)
    {

      if ($request->ajax()) {
        try
        {
          $programs = ParagraphContainModel::where('client_id', '=' , Auth::User()->client_id);
          if($request->name)
          {
            $programs =$programs->where('name','like','%'.$request->name.'%');
          }
          $programs = $programs->selectRaw("paragraph_contain_id, contain as contain_db, is_active");
          if(permissionCheck(['course.program.update','All Permission'])){
            $course_program_update = true;
          } else{
            $course_program_update = false;
          }
          return DataTables::of($programs)
                ->addIndexColumn()

                ->addColumn('contain', function($row){
                  $btn = Utils::getReadModeStrOnly(strip_tags($row->contain_db)).'</div>';
                  
                  return $btn;
                })

                ->addColumn('view', function($row){
                  $view = '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('question.contain_update',$row->paragraph_contain_id).'" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.PASSAGE').'"><i class="text-primary ti ti-pencil"></i></a>';
                  return $view;
                })
                ->addColumn('action', function($row) use($course_program_update){
                    $btn = '<div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                              <div class="dropdown-menu dropdown-menu-end m-0">
                                <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->paragraph_contain_id.'" data-action="'.route('question.contain_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                                <div class="dropdown-divider"></div>';

                            
                                
                                $btn.= '<form class="form-delete" id="form_delete_'.$row->paragraph_contain_id.'" data-title="Passage" action="'.route("question.contain_delete",$row->paragraph_contain_id).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>
                              </div>
                            </div>';
                  if($course_program_update){
                    $btn.= '<a href="'.route("question.create",["paragraph_contain_id"=>$row->paragraph_contain_id]).'" class="btn btn-sm btn-icon" data-action="'.route("question.create",["paragraph_contain_id"=>$row->paragraph_contain_id]).'" data-title="select Passage"><i class="text-primary ti ti-plus"></i></a>';
                  }


                    return $btn;
                })
                ->rawColumns(['action','view','contain'])
                ->make(true);

        }
        catch(Exception $e)
        {
          return null;
        }        
      }

      
    }

    public function contain_update(Request $request, $id) {

      if($request->isMethod('post')) {
        $rule  =  array(
          'contain' => 'required',
        );
        $validator = Validator::make($request->all(),$rule);
        if($validator->fails()) {
          return response()->json(['status'=>0, 'message'=>$validator->errors()]);
        } else {
          DB::beginTransaction();
          try {
            $data = ParagraphContainModel::where('paragraph_contain_id',$id)->first();

            $input = array(
              'contain'        => $request->contain,
              
              'client_id'   => Auth::User()->client_id,
              'is_active'   => 'y',
              'updated_by'  => Auth::User()->id
            );
            $data->update($input);


            ActivityLog::create_activity_log('update', 'Paragraph Contain', $id);         

            DB::commit();
         
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.PASSAGE')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>"Your Passage update successfully"])]);
          }
          catch(Exception $e) {
            dd($e);
            DB::rollback(); 
            return back();
          }
        }
      } else {
        $this->data['title'] = __('adminstaticword.Update').' '.__('adminstaticword.Passage');
        $this->data['row'] = ParagraphContainModel::where('client_id',Auth::user()->client_id)->where('paragraph_contain_id',$id)->first();
        $formHtml = view(view_admin.'.question.contain_update', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('question.contain_update',$id)]);


      }
    }

    public function contain_delete(Request $request,$paragraph_contain_id)
    {
      
  
      if($request->ajax()) {
        DB::beginTransaction();
        try {
            $data = ParagraphContainModel::findOrFail($paragraph_contain_id);
            $old_data = $data;
            $data->delete();
            ActivityLog::create_activity_log('update', 'Paragraph Contain', $paragraph_contain_id);         
            DB::commit();
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('Passage')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>"Your selected passage delete successfully"])]);
        }   
        catch(Exception $e) {   
            DB::rollback(); 
            return back();
        }
      }

    }

    public function contain_change_status(Request $request)
    {
    
      if($request->ajax()) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'status' => 'required',
        ]);
        if($validator->fails()) {
            return response()->json(['error' => trans('flash.UpdateError')]);
        } else {
            DB::beginTransaction();
            try {
                $data = ParagraphContainModel::where('paragraph_contain_id', $request->id)->first();
                $data->is_active = $request->status;
                $data->save();
                ActivityLog::create_activity_log('update', 'Paragraph Contain', $request->id);         
                DB::commit();
                $status_change = ['module'=>__('adminstaticword.PASSAGE'),'title'=>"Your Selected Passage's status updated"];
                return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
            }   
            catch(Exception $e) {   
                DB::rollback(); 
                return back();
            }
        }
      }
    }





    public function containAjaxBack(Request $request)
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
                

                  $add .='<a  class="btn btn-success btn-sm" href="'.route('question.create',["paragraph_contain_id"=>1]).'">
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

      if(!permissionCheck(['question.index','question.create','question.store'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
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
          'remark_search_key_id'=>$request->input('remark_search_key_id'),
          'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
          'paragraph_contain_id' => $paragraph_contain_id
        ];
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

        //dd($saveData);
        //======================//

        $insertId = QuestionModel::insertGetId($saveData);
        ActivityLog::create_activity_log('create', 'Question', $insertId);
      
        /* Insert Data in adm_tran_question_option */
        $option_array = $request->input('option');
        $is_correct = $request->input('is_correct') ? $request->input('is_correct') : 1;
        $correct_array = array();
        $option_sequence = 1;
        if($question_type_id == 3)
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
        if($question_type_id != 6 && $question_type_id != 12)
        {
          foreach ($option_array as $key => $value) 
          {
            switch ($question_type_id) {



              case($question_type_id == 1 || $question_type_id == 4 || $question_type_id == 3):
                $correct_array[$key] = ($is_correct == $key+1) ? 'on' : 'off';
              break;

              case 2:
                $correct_array[$key] = isset($is_correct) && in_array($key+1,$is_correct) ? 'on' : 'off';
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

        //dd($saveoptData);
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
            'error' => NULL
          ]);
        }
        else
        {
          return response()->json([
            'paragraph_contain_id' =>null,
            'error' => NULL
          ]);
        }
        
      }
      catch(\Throwable  $e){ 

        dd($e);

      
        DB::rollback(); 
        return back();
      }  
    }

    public function edit(Request $request,$question_id,$sourse_from_id=null)
    {

      $this->data['question_header'] = QuestionModel::getInfo($question_id);

      $this->data['sourse_from_id'] = $sourse_from_id;

      //dd($this->data['question_header']);

    


      $this->data['paragraph_contain_id'] = $this->data['question_header']->paragraph_contain_id;
      if($this->data['paragraph_contain_id'])
      {
        $this->data['paragraph_contain_id'] =$this->data['paragraph_contain_id'];
        $this->data['contain_info'] = ParagraphContainModel::find($this->data['paragraph_contain_id']);
        
      }


      $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();

      $this->data['terms'] = Terms::getClientTerms();
      $this->data['course_list'] = Course::getClientCourse();

      //dd($this->data['question_type_option']);

      $this->data['program_list'] = ProgramModel::getActiveTermProgram();


      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);


      $this->data['question_difficulty_option'] = QuestionDifficultyModel::getInfo();
      $this->data['course_difficulty_count'] = QuestionTaggingModel::where('question_id',$question_id)->count();

      $this->data['remark_search_key_list'] = RemarkSearchKeyModel::where('client_id',Auth::user()->client_id)->get();
      

      $this->data['course_difficulty'] = QuestionTaggingModel::join('courses as c','c.id','adm_tran_question_tagging.courses_id')->where('question_id',$question_id)->select('c.program_id','adm_tran_question_tagging.*')->get();

      /*course structure data*/
      $course_array = array();

      foreach ($this->data['course_difficulty'] as $key => $value)
      {
          if(isset($value->program_id) && ($value->program_id != ""))
          {
            $course_array[$key]['course_array'] = $this->coursebyProgramNew($value->university_program_id);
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
                          ->where('btl.client_id',Auth::User()->client_id)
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
      $position_pf_correct_ans = '';

      $this->data['examination_name_list'] = ExaminationNameModel::getClientExaminationName();

      $this->data['question_categories_list'] = QuestionCategoriesModel::getCategoriesName();


      $this->data['course_question_difficulty_html'] = view(view_admin.'.question.course_question_difficulty', $this->data)->render();

      return view(view_admin.'.question_bank.edit',$this->data);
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
            'errors' => $validator->errors()->all()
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



         $question_type_id = QuestionTypeModel::where('question_type_label_id',$request->input('question_type_label_id'))->first()->question_type_id;

        /* check contain allready exit */
        $paragraph_contain_id = null;

        if($request->categories == 'gq')
        {

          $question_header = QuestionModel::getInfo($question_id);
        
          $ParagraphContainModel_obj = ParagraphContainModel::where('paragraph_contain_id',$question_header->paragraph_contain_id);
      


          /*Insert paragraph data*/
          $paragraphData = [
            'contain'=>$request->input('passage'),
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

        /* Update Data in adm_tran_question*/
        $saveData=[
          'question_type_id'=>$question_type_id,
          'question_type_label_id'=>$request->input('question_type_label_id'),
          'question_txt'=>trim($request->question_txt),
          'question_hint_txt'=>trim($request->question_hint),
          'remark_search_key_id'=>$request->input('remark_search_key_id'),
          'updated_by'=>Auth::User()->id,
          'paragraph_contain_id' => $paragraph_contain_id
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
        //dd($request->input('option'));

        //dd($request->input());
        $is_correct = $request->input('is_correct') ? $request->input('is_correct') : 1;

        $correct_array = array();
        $option_sequence = 1;
        if($question_type_id == 3)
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
        if($question_type_id != 6 && $question_type_id != 12)
        {
          /* Trancate all previous entered question options */
          //$ispreviousrecodeDeleted = QuestionOptionModel::where('question_id',$question_id)->delete();


          $saveoptData = array();


          foreach ($option_array as $key => $value) 
          {
            switch ($question_type_id) {

              case($question_type_id == 1 || $question_type_id == 4 ||  $question_type_id == 3):
                $correct_array[$key] = ($is_correct == $key+1) ? 'on' : 'off';
              break;

              case 2:
                $correct_array[$key] = isset($is_correct) && in_array($key+1,$is_correct) ? 'on' : 'off';
                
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
        //dd($question_id);
        if(checkMailConfiguration('ckeditor_image_upload_as_base64') == 'n') {
          Utils::question_base64_imageconvert($question_id);
        }


        
        if($sourse_from_id)
        {
          return response()->json([
          'success' => true,'sourse_from_url'=>route("myexams.questionPaperTemplate",[$sourse_from_id,"preview"])
          ]);
        }
        else
        {
           return response()->json([
          'success' => true,'sourse_from_url'=>route("question.index")
          ]);
        }
       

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
        DB::beginTransaction();
        try {
          // Get the question text before deleting with proper null checking
          $question = QuestionModel::find($question_id);
          
          if (!$question) {
            DB::rollback();
            if($request->ajax()) {
              return response()->json(['error' => 'Question not found']);
            }
            Session::flash('error', 'Question not found');
            return redirect(Route('question.index'));
          }
          
          $questionText = strip_tags($question->question_txt ?? 'Question ID '.$question_id);
          
          // Limit the text length for better display
          $questionTitle = Str::limit($questionText, 50);

          $tableName = 'adm_tran_question';
          $primaryKeyValue = $question->question_id;
          $possibleForeignKeys = [
            'question_id',
            'adm_tran_question_id',
          ];

          $foreignKeyReferences = MasterSetupTableCheck::checkForeignKeysWithDescribe(
              $possibleForeignKeys, 
              $primaryKeyValue, 
              $tableName
          );

          if(!empty($foreignKeyReferences)) {
              DB::rollback();
              $errorMessage = "This Question cannot be deleted because it is already assign to exam. Please remove or update the exam first then try again !";
              
              return \Response::json([
                  'status' => 'false', 
                  'error' => $errorMessage,
                  'foreign_key_references' => $foreignKeyReferences
              ]);
          }
          
          $is_delete = QuestionModel::deleteQuestion($question_id);

          if($is_delete)
          {
            ActivityLog::create_activity_log('delete', 'Question', $question_id);
            DB::commit();

            if($request->ajax())
            {
              return response()->json([
                'success' => trans('flash.Deleted',['module'=>__('adminstaticword.Question')]), 
                'success_details' => trans('flash.DeletedSuccessfully',['title'=> $questionTitle])
              ]);
            }
            else
            {
              Session::flash('success',trans('flash.DeletedSuccessfully'));
              return redirect(Route('question.index'));
            }
          }
          else
          {
            DB::rollback();
            if($request->ajax()) {
              return response()->json(['error' => trans('flash.DeletedError')]);
            }
            Session::flash('error',trans('flash.DeletedError'));
            return redirect(Route('question.index'));
          }  

        }
        catch(\Throwable  $e){ 
          DB::rollback(); 
          
          // Log the error for debugging
          \Log::error('Question delete error: ' . $e->getMessage() . ' at line ' . $e->getLine() . ' in file ' . $e->getFile());
          
          if($request->ajax()) {
            return response()->json(['error' => 'Something went wrong: ' . $e->getMessage()]);
          }
          return back();
        }
      }
      else
      {
        Session::flash('error',trans('flash.DeletedError'));
        return redirect(Route('question.index'));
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
          ActivityLog::create_activity_log('delete', 'Library Integrate Question', '-100');
          
          $insertId = LibraryIntegrateQuestionModel::insert($saveData);

          if($insertId)
          {
            ActivityLog::create_activity_log('create', 'Library Integrate Question', '-100');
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

    
    public function change_status(Request $request)
    {
      if(!(Gate::check('All Permission') || Gate::check('course.program.update')))
      {
        //return response()->json(['error' => trans('flash.NoPermission')]);
      }
      if($request->ajax()) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'status' => 'required',
        ]);
        if($validator->fails()) {
            return response()->json(['error' => trans('flash.UpdateError')]);
        } else {
            DB::beginTransaction();
            try {
                $data = QuestionModel::where('question_id', $request->id)->first();
                $data->is_active = $request->status;
                $data->save();
                ActivityLog::create_activity_log('change status', 'Question', $request->id);
                DB::commit();
                $status_change = ['module'=>__('adminstaticword.Question'),'title'=>$data->name];
                return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
            }   
            catch(Exception $e) {   
                DB::rollback(); 
                return back();
            }
        }
      }
    }


  public function getCourseByProgramNew_for_question(Request $request)
  {
      $university_program_id = $request['university_program_id'];


      $sql = UniversityProgramCourseModel::from('adm_mst_university_program_course as upc');
      $sql = $sql->Join('adm_mst_courses as mc', 'mc.mst_courses_id', 'upc.mst_courses_id');
      $sql = $sql->Join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id');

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

  public function coursebyProgramNew($university_program_id)
    {
      //$university_program_id = $request['university_program_id'];


      $sql = UniversityProgramCourseModel::from('adm_mst_university_program_course as upc');
      $sql = $sql->Join('adm_mst_courses as mc', 'mc.mst_courses_id', 'upc.mst_courses_id');
      $sql = $sql->Join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id');

      $sql = $sql->Join('adm_trn_term as t', function($join){
        $join->on('t.term_id', 'c.term_id')
        ->where('t.is_active','y');
      });


      $sql = $sql->where('upc.university_program_id', $university_program_id);
      $sql = $sql->where('upc.client_id', Auth::User()->client_id);
      //$sql = $sql->select('mc.course_name','c.id as course_id');
     //return $result = $sql->get();

      $sql = $sql->select('mc.course_name','c.id as course_id');
      $result = $sql->get();

     return $result;
  }
       
}
