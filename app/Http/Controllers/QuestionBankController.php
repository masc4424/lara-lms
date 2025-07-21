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
use App\QuestionBankMasterModel;
use App\QuestionBankIntegrateQuestionModel;
use App\QuestionPaperQuestionModel;
use App\PaperStructureModel;
use App\PaperStructureDetailsModel;
use App\Models\ActivityLog;

class QuestionBankController extends Controller
{
  
  /*
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function index(Request $request)
  {



    $this->data['all_data'] = QuestionBankMasterModel::getInfo();

    return view('admin.question_bank.index',$this->data);
  }

  public function Create(Request $request)
  {

    if($request->isMethod('post')) {
   
      $validator = Validator::make($request->all(), [
        'name' => ['required',Rule::unique('adm_mst_question_bank_master')->where('client_id',Auth::User()->client_id)],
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
          // return redirect(Route('question_bank'));

          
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
        $insertId = QuestionBankMasterModel::insertGetId($saveData);

        if($insertId)
        {
          ActivityLog::create_activity_log('create', 'Question Bank Master', $insertId);         
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('question_bank'));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('question_bank'));
        }

      }
      catch(\Throwable  $e){ 
 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('question_bank'));
      }
    }

    $this->data['title']="Create new question bank";
    return view('admin.question_bank.create',$this->data);
  }

 
  public function edit(Request $request,$question_bank_master_id)
  {

    $this->data['per_info'] = QuestionBankMasterModel::getInfo($question_bank_master_id);

    if($request->isMethod('post')) {
   
      $validator = Validator::make($request->all(), [
        'name' => ['required',Rule::unique('adm_mst_question_bank_master')->ignore($question_bank_master_id,'question_bank_master_id')->where('client_id',Auth::User()->client_id)]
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
          
          'updated_by'=>Auth::User()->id
        ];
        $insertId = QuestionBankMasterModel::where('question_bank_master_id',$question_bank_master_id)->update($saveData);


        if($insertId)
        {
          ActivityLog::create_activity_log('update', 'Question Bank Master', $question_bank_master_id);         
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('question_bank'));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('question_bank'));
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 

        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('question_bank'));
      }
    }


  
    return view('admin.question_bank.edit',$this->data);
  }

  public function delete(Request $request,$question_bank_master_id)
  {
    
    if($request->isMethod('post'))
    {

      DB::beginTransaction();
      try {
        $is_delete = QuestionBankMasterModel::deleteQuestion($question_bank_master_id);

        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Question Bank Master', $question_bank_master_id);         
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('question_bank'));
          }
        }
        else
        {
          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('question_bank'));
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
      return redirect(Route('question_bank'));
    }
  }

  public function integratedQuestion(Request $request,$question_bank_master_id)
  {

    $this->data['per_info'] = QuestionBankMasterModel::getInfo($question_bank_master_id);

    $this->data['subject_option'] = SubjectModel::getSelectOption();

    $this->data['module_option'] = ModuleModel::getSelectOption();
    $this->data['chapter_option'] = ChapterModel::getSelectOption();
    $this->data['topic_option'] = TopicModel::getSelectOption();

    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getInfo();

    $this->data['question_info'] = QuestionModel::getQuestionBankIntregateQuestion($question_bank_master_id);
    

    $this->data['total_question'] = QuestionModel::getQuestionBankIntregateQuestionCount($question_bank_master_id,1);
   


    if($request->isMethod('post'))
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
          // return redirect(Route('question_bank'));

          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }


      DB::beginTransaction();
      try {

          $saveData=[
          'question_bank_master_id'=>$question_bank_master_id,
          'question_id'=>$request->input('question_id'),
          'client_id'=>1, 
          'created_by'=>Auth::User()->id
        ];
        $insertId = QuestionBankIntegrateQuestionModel::insertGetId($saveData);
        ActivityLog::create_activity_log('create', 'Question Bank Integrate Question', $insertId);         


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
            return redirect(Route('question_bank.integrated-question',$question_bank_master_id));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('question_bank.integrated-question',$question_bank_master_id));
        }


      }catch(\Throwable  $e){ 

        DB::rollback(); 
        return back();
      }
    }

    $this->data['title']="Question Integrate in bank";
    return view('admin.question_bank.integrated_question',$this->data);

  }

 


  public function removeIntegratedQuestion(Request $request,$question_bank_integrate_question_id)
  {

    if($request->isMethod('post'))
    {
      $per_info=QuestionBankIntegrateQuestionModel::find($question_bank_integrate_question_id);
      DB::beginTransaction();
      try {
        $is_delete = QuestionBankIntegrateQuestionModel::deleteIntegrate($question_bank_integrate_question_id);

        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Question Bank Integrate Question', $question_bank_integrate_question_id);         
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('question_bank.integrated-question',$per_info->question_bank_master_id));

          }
        }
        else
        {
          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('question_bank.integrated-question',$per_info->question_bank_master_id));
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
      return redirect(Route('question_bank'));
    };

  }

  public function integratedFormate(Request $request,$question_bank_master_id)
  {

    $this->data['per_info'] = QuestionBankMasterModel::getInfo($question_bank_master_id);


    $this->data['paper_structure'] = PaperStructureModel::orderBy('paper_structure_id','desc')->get();

    $this->data['title']="Integrate Formate";


    if($request->isMethod('post') || $request->ajax()) {


      $validator = Validator::make($request->all(), [
        'question_bank_formate' => 'required',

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
          'paper_structure_id'=>$request->input('question_bank_formate'),
          'updated_by' =>Auth::User()->id
        ];

        $update_id = QuestionBankMasterModel::where('question_bank_master_id',$question_bank_master_id)->update($updatedata);
        ActivityLog::create_activity_log('update', 'Question Bank Master', $question_bank_master_id);         

        $insertId = 0;
        $deleteId = 0;

      
        if($request->input('question_bank_formate') == -1)
        {



          $saveData=[
            'question_bank_master_id'=>$question_bank_master_id,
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
            ActivityLog::create_activity_log('update', 'Paper Structure Details', $request->input('paper_structure_details_id'));         
           
          }
          else
          {
            $saveData['client_id'] = 1;
            $saveData['created_by'] =Auth::User()->id;
            $insertId = PaperStructureDetailsModel::insertGetId($saveData);
            ActivityLog::create_activity_log('create', 'Paper Structure Details', $insertId);         

          }

        }
        else
        {
          $deleteId = PaperStructureDetailsModel::where('question_bank_master_id',$this->data['per_info']->question_bank_master_id)->delete();
          ActivityLog::create_activity_log('delete', 'Paper Structure Details', '-100');         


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
            return redirect(Route('question_bank'));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('question_bank'));
        }

      }
      catch(\Throwable  $e){ 

        DB::rollback(); 
        return back();
      }
    }




    
    return view('admin.question_bank.integrated_formate',$this->data);

  }


  public function generateQuestionPaper(Request $request,$question_bank_master_id)
  {

    $this->data['per_info'] = QuestionBankMasterModel::getInfo($question_bank_master_id);

    $this->data['subject_option'] = SubjectModel::getSelectOption();

    $this->data['module_option'] = ModuleModel::getSelectOption();
    $this->data['chapter_option'] = ChapterModel::getSelectOption();
    $this->data['topic_option'] = TopicModel::getSelectOption();

    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getInfo();


    $this->data['question_info'] = QuestionBankIntegrateQuestionModel::getInfo($question_bank_master_id);

    // dd($this->data['question_info']);



    if($request->isMethod('post')) {

      
   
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
          // return redirect(Route('question_bank'));

          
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
          $is_update = QuestionPaperQuestionModel::where(['question_bank_master_id'=>$question_bank_master_id,'question_id'=>$value])->update($update_array);
          ActivityLog::create_activity_log('update', 'Question Paper Question', '-100');         

          if(!$is_update)
          {

            $saveData[]=[
            'question_bank_master_id'=>$question_bank_master_id,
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
          ActivityLog::create_activity_log('create', 'Question Paper Question', '-100');         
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
            return redirect(Route('question_bank.generate-question-paper',$question_bank_master_id));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('question_bank.generate-question-paper',$question_bank_master_id));
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('question_bank.generate-question-paper',$question_bank_master_id));
      }
    }




    $this->data['title']="Generate Question Paper";
    //dd($this->data['per_info']);

    $question_bank_formate = $this->data['per_info']->paper_structure_id;


    if($question_bank_formate == -1 || $this->data['per_info']->ps_have_group == 'off')
    {
   
      $this->data['paper_structure_details']=PaperStructureDetailsModel::where('question_bank_master_id',$question_bank_master_id)->count() ? PaperStructureDetailsModel::where('question_bank_master_id',$question_bank_master_id)->first() : false;
      return view('admin.question_bank.generate_question_bank_woformate',$this->data);
    }
    else
    {
      $this->data['paper_structure_details']=PaperStructureDetailsModel::where('paper_structure_id',$question_bank_formate)->count() ? PaperStructureDetailsModel::where('paper_structure_id',$question_bank_formate)->get() : [];

      $this->data['group_question'] = QuestionBankIntegrateQuestionModel::getGroupQuestion($question_bank_master_id,$question_bank_formate);



      //dd($this->data['paper_structure_details']);
      return view('admin.question_bank.generate_question_bank_wformate',$this->data);
    }
    

  }


  public function removeQuestionPaperQuestion(Request $request,$question_bank_question_id )
  {

    if($request->isMethod('post'))
    {
      $per_info=QuestionPaperQuestionModel::find($question_bank_question_id);
      DB::beginTransaction();
      try {
        $is_delete = QuestionPaperQuestionModel::where('question_bank_question_id',$question_bank_question_id)->delete();

        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Question Paper Question', '-100');         
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('question_bank.generate-question-paper',$per_info->question_bank_master_id));

          }
        }
        else
        {
          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('question_bank.generate-question-paper',$per_info->question_bank_master_id));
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
      return redirect(Route('question_bank'));
    };

  }


       
}
