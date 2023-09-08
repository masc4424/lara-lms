<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use App\Setting;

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
use App\QuestionPaperMasterModel;
//use App\QuestionPaperIntegrateQuestionModel;
use App\QuestionPaperQuestionModel;
use App\PaperStructureModel;
use App\PaperStructureDetailsModel;
use App\QuestionBankMasterModel;

use App\LibraryModel;
use App\LibraryIntegrateQuestionModel;


class QuestionPaperController extends Controller
{
  
  /*
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function index(Request $request)
  {

    $this->data['all_data'] = QuestionPaperMasterModel::getInfo();
    return view('admin.question_paper.index',$this->data);
  }


  public function Create(Request $request)
  {

    if($request->submit || $request->ajax()) {


      $validator = Validator::make($request->all(), [
        'name' => ['required',Rule::unique('adm_mst_question_paper_master')->where('client_id',Auth::User()->client_id)],
        'question_paper_formate' => 'required',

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

      
      DB::beginTransaction();
      try {

        $saveData=[
          'name'=>trim($request->name),
          'description'=>trim($request->details),
          'client_id'=>Auth::User()->client_id, 
          'created_by'=>Auth::User()->id
        ];


        $question_paper_master_id = QuestionPaperMasterModel::insertGetId($saveData);



        $updatedata=[
          'paper_structure_id'=>$request->input('question_paper_formate'),
          'updated_by' =>Auth::User()->id
        ];

        $update_id = QuestionPaperMasterModel::where('question_paper_master_id',$question_paper_master_id)->update($updatedata);

        $insertId = 0;
        $deleteId = 0;

      
        if($request->input('question_paper_formate') == -1)
        {



          $saveData=[
            'question_paper_master_id'=>$question_paper_master_id,
            'group_name'=>$request->input('group_name'),
            'total_number_question'=>$request->input('total_number_question'),

            'pass_marks'=>$request->input('pass_marks'),
            'have_same_weightage'=>$request->input('have_same_weightage'),
            'weightage'=>$request->input('weightage'),

            'have_negative_marks'=>$request->input('have_negative_marks'),
            'negative_marks'=>$request->input('negative_marks'),
            'have_partial_marks'=>$request->input('have_partial_marks'),

            'partial_marks'=>$request->input('partial_marks'),
            'details'=>$request->input('details'),
          ];

          if($question_paper_master_id)
          {
            $saveData['client_id'] = Auth::User()->client_id;
            $saveData['created_by'] =Auth::User()->id;
            $insertId = PaperStructureDetailsModel::insertGetId($saveData);
           
          }
       

        }
       

        


        if($insertId)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('question_paper'));
          }
         
        }
        else
        {


          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('question_paper'));
        }

      }
      catch(\Throwable  $e){ 
       
        DB::rollback(); 
        return back();
      }
    }


    $this->data['paper_structure'] = PaperStructureModel::orderBy('paper_structure_id','desc')->get();

    $this->data['title']="Create new question paper";
    return view('admin.question_paper.create',$this->data);
  }

 
  public function edit(Request $request,$question_paper_master_id)
  {

    $this->data['per_info_question_paper_master'] = QuestionPaperMasterModel::getInfo($question_paper_master_id);

    $this->data['per_info'] = QuestionPaperMasterModel::getInfo($question_paper_master_id);


    $this->data['paper_structure'] = PaperStructureModel::orderBy('paper_structure_id','desc')->get();

    $this->data['title']="Integrate Formate";


    if($request->submit || $request->ajax()) {


      $validator = Validator::make($request->all(), [
        'question_paper_formate' => 'required',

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

      
      DB::beginTransaction();
      try {



        $updatedata=[
          'paper_structure_id'=>$request->input('question_paper_formate'),
          'updated_by' =>Auth::User()->id
        ];

        $update_id = QuestionPaperMasterModel::where('question_paper_master_id',$question_paper_master_id)->update($updatedata);

        $insertId = 0;
        $deleteId = 0;

      
        if($request->input('question_paper_formate') == -1)
        {



          $saveData=[
            'question_paper_master_id'=>$question_paper_master_id,
            'group_name'=>$request->input('group_name'),
            'total_number_question'=>$request->input('total_number_question'),

            'pass_marks'=>$request->input('pass_marks'),
            'have_same_weightage'=>$request->input('have_same_weightage'),
            'weightage'=>$request->input('weightage'),

            'have_negative_marks'=>$request->input('have_negative_marks'),
            'negative_marks'=>$request->input('negative_marks'),
            'have_partial_marks'=>$request->input('have_partial_marks'),

            'partial_marks'=>$request->input('partial_marks'),
            'details'=>$request->input('details'),
          ];

          if($request->input('paper_structure_details_id'))
          {
            $saveData['updated_by'] =Auth::User()->id;



            $insertId = PaperStructureDetailsModel::where('paper_structure_details_id',$request->input('paper_structure_details_id'))->update($saveData);
           
          }
          else
          {
            $saveData['client_id'] = 1;
            $saveData['created_by'] =Auth::User()->id;
            $insertId = PaperStructureDetailsModel::insertGetId($saveData);

          }

        }
        else
        {
          $deleteId = PaperStructureDetailsModel::where('question_paper_master_id',$this->data['per_info']->question_paper_master_id)->delete();


        }

        


        if($insertId || $update_id || $deleteId)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('question_paper'));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('question_paper'));
        }

      }
      catch(\Throwable  $e){ 
        dd($e);
        DB::rollback(); 
        return back();
      }
    }


    

  
    return view('admin.question_paper.edit',$this->data);
  }

  public function delete(Request $request,$question_paper_master_id)
  {
    
    if($request->submit)
    {

      DB::beginTransaction();
      try {
        $is_delete = QuestionPaperMasterModel::deleteQuestion($question_paper_master_id);

        if($is_delete)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('question_paper'));
          }
        }
        else
        {
          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('question_paper'));
        }  

      }
      catch(\Throwable  $e){ 
        dd($e);
        DB::rollback(); 
        return back();
      }
    }
    else
    {
      Session::flash('error',trans('flash.DeletedError'));
      return redirect(Route('question_paper'));
    }
  }

  public function integratedQuestion(Request $request,$question_paper_master_id)
  {


    $this->data['per_info'] = QuestionPaperMasterModel::getInfo($question_paper_master_id);



    $this->data['subject_option'] = SubjectModel::getSelectOption();

    $this->data['module_option'] = ModuleModel::getSelectOption();
    $this->data['chapter_option'] = ChapterModel::getSelectOption();
    $this->data['topic_option'] = TopicModel::getSelectOption();

    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();

    $this->data['question_bank_option'] = LibraryModel::getSelectOption();


    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getInfo();

    //$this->data['question_info'] = QuestionModel::getQuestionPaperIntregateQuestion($question_paper_master_id);


    $this->data['question_info'] = QuestionPaperQuestionModel::getQuestionPaperIntregateQuestion($question_paper_master_id);



    $this->data['total_question'] = QuestionPaperQuestionModel::getQuestionPaperIntregateQuestionCount($question_paper_master_id,1);

    $columnSort = array();
    $columnSort[0] =  [ 'targets' => 0, 'orderable'=> 0 ];
    $columnSort[1] =  [ 'targets' => 1, 'orderable'=> 1 ];
    $columnSort[2] =  [ 'targets' => 2, 'orderable'=> 1 ];
    $columnSort[3] =  [ 'targets' => 3, 'orderable'=> 3 ];
    $columnSort[4] =  [ 'targets' => 4, 'orderable'=> 4 ];
    $columnSort[5] =  [ 'targets' => 5, 'orderable'=> 5 ];




      $this->data['datatable_listing'] = 1;
      $this->data['dt_ordering'] = 1;
      $this->data['order'] =  1;
      $this->data['order_type'] = 'asc';
      $this->data['dt_fixed_columns'] = 1;
      $this->data['dt_ajax_url'] = route('question_paper.integratedQuestionGetAjax',$question_paper_master_id);
      $this->data['columnSort'] =  $columnSort;
   


    if($request->ajax())
    {


      $validator = Validator::make($request->all(), [
        'question_id' => 'required',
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

          // Session::flash('error',trans('flash.AddErorr'));
          // return redirect(Route('question_paper'));

          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }


      DB::beginTransaction();
      try {

          $saveData=[
          'question_paper_master_id'=>$question_paper_master_id,
          'question_id'=>$request->input('question_id'),
          'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id
        ];
        $insertId = QuestionPaperQuestionModel::insertGetId($saveData);


        if($insertId)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('question_paper.integrated-question',$question_paper_master_id));
          }
         
        }
        else
        {
          if($request->ajax())
          {
            return false;
          }

          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('question_paper.integrated-question',$question_paper_master_id));
        }


      }catch(\Throwable  $e){ 
        dd($e);
        DB::rollback(); 
        return back();
      }
    }


    $this->data['title']="Question Integrate in Paper";
    return view('admin.question_paper.integrated_question',$this->data);

  }


  public function integratedQuestionGetAjax_back(Request $request,$question_paper_master_id)
  {

    if($request->ajax()) {



      $column_list = [
          "1" => 'question_id',
          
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

      $questions = new QuestionModel;
      $questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

      $questions = $questions->leftJoin('adm_mst_question_paper_question as qpiq',function($join) use ($question_paper_master_id){
            $join->on('qpiq.question_id','adm_tran_question.question_id')->where('qpiq.question_paper_master_id',$question_paper_master_id);
          });

      if($request->input('question_bank'))
      {
        $library_id = $request->input('question_bank');
         $questions = $questions->Join('adm_trn_library_integrate_question as qbiq',function($join) use ($library_id){
            $join->on('qbiq.question_id','adm_tran_question.question_id')->where('qbiq.library_id',$library_id);
          });
      }
      if($request->input('integrated_type') == 'y')
      {

        $questions = $questions->whereNotNull('qpiq.question_paper_question_id'); 

      }
      elseif($request->input('integrated_type') == 'n')
      {
        $questions = $questions->whereNull('qpiq.question_paper_question_id');
      }


      /*

      if($request->input('module_id'))
      {
        $questions = $questions->where('tqt.module_id',$request->input('module_id'));
      }
      if($request->input('chapter_id'))
      {
        $questions = $questions->where('tqt.chapter_id',$request->input('chapter_id'));
      }
      if($request->input('topic_id'))
      {
        $questions = $questions->where('tqt.topic_id',$request->input('topic_id'));
      }


      
      if($request->input('question_difficulty_id'))
      {
        $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
      }

      if($request->input('subject_id'))
      {
        $questions = $questions->where('tqt.subject_id',$request->input('subject_id'));
      }


      if($request->input('question_type_id'))
      {
        $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
      }
      */
     


      $preXhrDt = array();
       
      

      $iTotalRecords = $questions->count();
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

     
      $questions = $questions->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->select('adm_tran_question.*','qutype.name as qutype_name','qpiq.question_paper_question_id')->groupBy('adm_tran_question.question_id')->get();

      $i = $iDisplayStart;
      $status_list = [
      'on' => ['color'=>'green','label'=>'Active'],
      'off' => ['color'=>'red','label'=>'Inactive'],
      ];

      foreach ($questions as $key => $question) {

          $actions = "";
          $view = "";
          $add ="";
          $delete = "";
          $status = $status_list[$question->status];
          

            $view .='<a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion" href="#" model-data="'.$question->question_id.'">
                              <i class="fa fa-fw fa-eye"></i></a>';

            if($question->question_paper_question_id == null)
            {
               $add .= '<form  method="post" action="'.route('question_paper.integrated-question',$question_paper_master_id).'" data-parsley-validate class="form-horizontal form-label-left"><input type="hidden" name="_token" id="token" value="'. csrf_token() .'"><input type="hidden" name="question_id" value="'.$question->question_id.'"><button  type="button" name="submit" value="submit" class="btn btn-warning add_question"><i class="fa fa-plus"></i></button></form>';

            } 

            if($question->question_paper_question_id)
            {
              $delete .= '<form  method="post" action="'.route('question_paper.removeQuestionPaperQuestion',$question->question_paper_question_id).'" data-parsley-validate class="form-horizontal form-label-left"><input type="hidden" name="_token" id="token" value="'. csrf_token() .'"><input type="hidden" name="question_paper_question_id" id="question_paper_question_id" value="'.$question->question_paper_question_id.'"><button  type="button" name="remove" value="remove" class="btn btn-danger remove_question" ><i class="fa fa-fw fa-trash-o"></i></button></form>';
            }                  
           

         
          

          $records["data"][] = [ 
            $key+1,
            strip_tags($question->question_txt),
            $question->qutype_name  ,
            $view,
            $add,
            $delete
          ];
      }

      $records["draw"] = $sEcho;
      $records["recordsTotal"] = $iTotalRecords;
      $records["recordsFiltered"] = $iTotalRecords;

     // echo json_encode($records);

     return response()->json($records);
    }

  }


  public function removeIntegratedQuestion(Request $request,$question_paper_integrate_question_id)
  {

    if($request->ajax())
    {
      $per_info=QuestionPaperIntegrateQuestionModel::find($question_paper_integrate_question_id);
      DB::beginTransaction();
      try {
        $is_delete = QuestionPaperIntegrateQuestionModel::deleteIntegrate($question_paper_integrate_question_id);

        if($is_delete)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('question_paper.integrated-question',$per_info->question_paper_master_id));

          }
        }
        else
        {
          if($request->ajax())
          {
            return false;
          }
          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('question_paper.integrated-question',$per_info->question_paper_master_id));
        }  

      }
      catch(\Throwable  $e){ 
        dd($e);
        DB::rollback(); 
        return back();
      }
    }
    else
    {
      Session::flash('error',trans('flash.DeletedError'));
      return redirect(Route('question_paper'));
    };

  }

  public function integratedFormate(Request $request,$question_paper_master_id)
  {
    $this->data['per_info'] = QuestionPaperMasterModel::getInfo($question_paper_master_id);


    $this->data['paper_structure'] = PaperStructureModel::orderBy('paper_structure_id','desc')->get();

    $this->data['title']="Integrate Formate";


    if($request->submit || $request->ajax()) {


      $validator = Validator::make($request->all(), [
        'question_paper_formate' => 'required',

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

      
      DB::beginTransaction();
      try {



        $updatedata=[
          'paper_structure_id'=>$request->input('question_paper_formate'),
          'updated_by' =>Auth::User()->id
        ];

        $update_id = QuestionPaperMasterModel::where('question_paper_master_id',$question_paper_master_id)->update($updatedata);

        $insertId = 0;
        $deleteId = 0;

      
        if($request->input('question_paper_formate') == -1)
        {



          $saveData=[
            'question_paper_master_id'=>$question_paper_master_id,
            'group_name'=>$request->input('group_name'),
            'total_number_question'=>$request->input('total_number_question'),

            'pass_marks'=>$request->input('pass_marks'),
            'have_same_weightage'=>$request->input('have_same_weightage'),
            'weightage'=>$request->input('weightage'),

            'have_negative_marks'=>$request->input('have_negative_marks'),
            'negative_marks'=>$request->input('negative_marks'),
            'have_partial_marks'=>$request->input('have_partial_marks'),

            'partial_marks'=>$request->input('partial_marks'),
            'details'=>$request->input('details'),
          ];

          if($request->input('paper_structure_details_id'))
          {
            $saveData['updated_by'] =Auth::User()->id;



            $insertId = PaperStructureDetailsModel::where('paper_structure_details_id',$request->input('paper_structure_details_id'))->update($saveData);
           
          }
          else
          {
            $saveData['client_id'] = 1;
            $saveData['created_by'] =Auth::User()->id;
            $insertId = PaperStructureDetailsModel::insertGetId($saveData);

          }

        }
        else
        {
          $deleteId = PaperStructureDetailsModel::where('question_paper_master_id',$this->data['per_info']->question_paper_master_id)->delete();


        }

        


        if($insertId || $update_id || $deleteId)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('question_paper'));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('question_paper'));
        }

      }
      catch(\Throwable  $e){ 
        dd($e);
        DB::rollback(); 
        return back();
      }
    }




    
    return view('admin.question_paper.integrated_formate',$this->data);

  }


  public function generateQuestionPaper(Request $request,$question_paper_master_id)
  {

    $this->data['per_info'] = QuestionPaperMasterModel::getInfo($question_paper_master_id);

    $this->data['subject_option'] = SubjectModel::getSelectOption();

    $this->data['module_option'] = ModuleModel::getSelectOption();
    $this->data['chapter_option'] = ChapterModel::getSelectOption();
    $this->data['topic_option'] = TopicModel::getSelectOption();

    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getInfo();

    $this->data['question_info'] = QuestionPaperQuestionModel::getInfo($question_paper_master_id);

    $this->data['question_bank_option'] = LibraryModel::getSelectOption();

    $columnSort = array();
    $columnSort[0] =  [ 'targets' => 0, 'orderable'=> 0 ];
    $columnSort[1] =  [ 'targets' => 1, 'orderable'=> 1 ];
    $columnSort[2] =  [ 'targets' => 2, 'orderable'=> 1 ];
    $columnSort[3] =  [ 'targets' => 3, 'orderable'=> 3 ];
    $columnSort[4] =  [ 'targets' => 4, 'orderable'=> 4 ];
    $columnSort[5] =  [ 'targets' => 5, 'orderable'=> 5 ];
    $columnSort[6] =  [ 'targets' => 7, 'orderable'=> 7 ];




      $this->data['datatable_listing'] = 1;
      $this->data['dt_ordering'] = 1;
      $this->data['order'] =  1;
      $this->data['order_type'] = 'asc';
      $this->data['dt_fixed_columns'] = 1;
      $this->data['dt_ajax_url'] = route('question_paper.integratedQuestionGetAjax',$question_paper_master_id);
      $this->data['columnSort'] =  $columnSort;

    if($request->submit) {

      
   
      $validator = Validator::make($request->all(), [
        'question_id.*' => 'required',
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

          // Session::flash('error',trans('flash.AddErorr'));
          // return redirect(Route('question_paper'));

          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }

      
      DB::beginTransaction();
      try {

        $question_array = $request->input('question_id');
        $weightage_array = $request->input('weightage');
        $negative_marks_array = $request->input('negative_marks') ? $request->input('negative_marks') : [];
        $partial_marks_array = $request->input('partial_marks') ? $request->input('partial_marks') : [];


        $saveData = array();
        $insertId = 0;
        $check_update = 0;
        foreach ($question_array as $key => $value) {
          $update_array = [
            'weightage'=>isset($weightage_array[$key]) ? $weightage_array[$key] : null,
            'negative_marks'=>isset($negative_marks_array[$key]) ? $negative_marks_array[$key] : null ,
            'partial_marks'=>isset($partial_marks_array[$key]) ? $partial_marks_array[$key] : null,

            'client_id'=>1
          ];
          $is_update = QuestionPaperQuestionModel::where(['question_paper_master_id'=>$question_paper_master_id,'question_id'=>$value])->update($update_array);

          if(!$is_update)
          {

            $saveData[]=[
            'question_paper_master_id'=>$question_paper_master_id,
            'paper_structure_details_id'=>$request->input('paper_structure_details_id') ? $request->input('paper_structure_details_id') : null,
            'question_id'=>$value,

            'weightage'=>isset($weightage_array[$key]) ? $weightage_array[$key] : null,
            'negative_marks'=>isset($negative_marks_array[$key]) ? $negative_marks_array[$key] : null ,
            'partial_marks'=>isset($partial_marks_array[$key]) ? $partial_marks_array[$key] : null,

            'client_id'=>Auth::User()->client_id, 
            'updated_by'=>Auth::User()->id
            ];


          }
          else
          {
            $check_update = 1;
          }

          
        }


        if(!empty($saveData))
        {
          $insertId = QuestionPaperQuestionModel::insert($saveData); 
        }
        


        if($insertId || $check_update)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('question_paper.generate-question-paper',$question_paper_master_id));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('question_paper.generate-question-paper',$question_paper_master_id));
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('question_paper.generate-question-paper',$question_paper_master_id));
      }
    }




    $this->data['title']="Generate Question Paper";
    //dd($this->data['per_info']);

    $question_paper_formate = $this->data['per_info']->paper_structure_id;


    if($question_paper_formate == -1 || $this->data['per_info']->ps_have_group == 'off')
    {

      $this->data['paper_structure_details']=PaperStructureDetailsModel::where('question_paper_master_id',$question_paper_master_id)->count() ? PaperStructureDetailsModel::where('question_paper_master_id',$question_paper_master_id)->first() : false;

      return view('admin.question_paper.generate_question_paper_woformate',$this->data);
    }
    else
    {
      $this->data['paper_structure_details']=PaperStructureDetailsModel::where('paper_structure_id',$question_paper_formate)->count() ? PaperStructureDetailsModel::where('paper_structure_id',$question_paper_formate)->get() : [];

      $this->data['group_question'] = QuestionPaperQuestionModel::getGroupQuestion($question_paper_master_id,$question_paper_formate);


      return view('admin.question_paper.generate_question_paper_wformate',$this->data);
    }
  }



  public function integratedQuestionGetAjax(Request $request,$question_paper_master_id)
  {

    if($request->ajax()) {



      $column_list = [
          "1" => 'question_id',
          '2'=>''
          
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

      $questions = new QuestionModel;
      $questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

      $questions = $questions->leftJoin('adm_mst_question_paper_question as qpiq',function($join) use ($question_paper_master_id){
            $join->on('qpiq.question_id','adm_tran_question.question_id')->where('qpiq.question_paper_master_id',$question_paper_master_id);
          });

      if($request->input('question_bank'))
      {
        $library_id = $request->input('question_bank');
         $questions = $questions->Join('adm_trn_library_integrate_question as qbiq',function($join) use ($library_id){
            $join->on('qbiq.question_id','adm_tran_question.question_id')->where('qbiq.library_id',$library_id);
          });
      }
      if($request->input('integrated_type') == 'y')
      {

        $questions = $questions->whereNotNull('qpiq.question_paper_question_id'); 

      }
      elseif($request->input('integrated_type') == 'n')
      {
        $questions = $questions->whereNull('qpiq.question_paper_question_id');
      }


      /*

      if($request->input('module_id'))
      {
        $questions = $questions->where('tqt.module_id',$request->input('module_id'));
      }
      if($request->input('chapter_id'))
      {
        $questions = $questions->where('tqt.chapter_id',$request->input('chapter_id'));
      }
      if($request->input('topic_id'))
      {
        $questions = $questions->where('tqt.topic_id',$request->input('topic_id'));
      }


      
      if($request->input('question_difficulty_id'))
      {
        $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
      }

      if($request->input('subject_id'))
      {
        $questions = $questions->where('tqt.subject_id',$request->input('subject_id'));
      }


      if($request->input('question_type_id'))
      {
        $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
      }
      */
     


      $preXhrDt = array();
       
      

      $iTotalRecords = $questions->count();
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

     
      $questions = $questions->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->select('adm_tran_question.*','qutype.name as qutype_name','qpiq.question_paper_question_id')->groupBy('adm_tran_question.question_id')->get();

      $i = $iDisplayStart;
      $status_list = [
      'on' => ['color'=>'green','label'=>'Active'],
      'off' => ['color'=>'red','label'=>'Inactive'],
      ];

      foreach ($questions as $key => $question) {

          $actions = "";
          $view = "";
          $add ="";
          $delete = "";
          $status = $status_list[$question->status];
          

            $view .='<a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion" href="#" model-data="'.$question->question_id.'">
                              <i class="fa fa-fw fa-eye"></i></a>';

            if($question->question_paper_question_id == null)
            {
               $add .= '<form  method="post" action="'.route('question_paper.integrated-question',$question_paper_master_id).'" data-parsley-validate class="form-horizontal form-label-left"><input type="hidden" name="_token" id="token" value="'. csrf_token() .'"><input type="hidden" name="question_id" value="'.$question->question_id.'"><button  type="button" name="submit" value="submit" class="btn btn-warning add_question"><i class="fa fa-plus"></i></button></form>';

            } 

            if($question->question_paper_question_id)
            {
              $delete .= '<form  method="post" action="'.route('question_paper.removeQuestionPaperQuestion',$question->question_paper_question_id).'" data-parsley-validate class="form-horizontal form-label-left"><input type="hidden" name="_token" id="token" value="'. csrf_token() .'"><input type="hidden" name="question_paper_question_id" id="question_paper_question_id" value="'.$question->question_paper_question_id.'"><button  type="button" name="remove" value="remove" class="btn btn-danger remove_question" ><i class="fa fa-fw fa-trash-o"></i></button></form>';
            }                  
           

         
          

          $records["data"][] = [ 
            $key+1,
            strip_tags($question->question_txt),
            $question->qutype_name  ,
            $view,
            $add,
            $delete
          ];
      }

      $records["draw"] = $sEcho;
      $records["recordsTotal"] = $iTotalRecords;
      $records["recordsFiltered"] = $iTotalRecords;

     // echo json_encode($records);

     return response()->json($records);
    }

  }


  public function removeQuestionPaperQuestion(Request $request,$question_paper_question_id )
  {
    if($request->ajax())
    {

      $per_info=QuestionPaperQuestionModel::find($question_paper_question_id);
      DB::beginTransaction();
      try {
        $is_delete = QuestionPaperQuestionModel::where('question_paper_question_id',$question_paper_question_id)->delete();

        if($is_delete)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('question_paper.generate-question-paper',$per_info->question_paper_master_id));

          }
        }
        else
        {
          if($request->ajax())
          {
            return false;
          }

          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('question_paper.generate-question-paper',$per_info->question_paper_master_id));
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
      return redirect(Route('question_paper'));
    };

  }


       
}
