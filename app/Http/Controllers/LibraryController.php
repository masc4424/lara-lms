<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;

use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use App\Setting;
use DataTables;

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
use App\LibraryModel;
use App\LibraryIntegrateQuestionModel;
use App\QuestionPaperQuestionModel;
use App\PaperStructureModel;
use App\PaperStructureDetailsModel;

use App\LibraryCourseModel;
use App\MstCourse;
use App\Models\ActivityLog;
use App\Models\MasterSetupTableCheck;

class LibraryController extends Controller
{
  
  /*
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function index(Request $request)
  {

    if(!permissionCheck(['library','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $this->data['all_data'] = LibraryModel::getInfo();


    if ($request->ajax()) {
    try{


    $exam_templates = new LibraryModel;
    $exam_templates = $exam_templates->leftJoin('adm_tran_library_course as lcs','lcs.library_id','adm_mst_library.library_id');
    if($request->course_id)
    {

      $exam_templates = $exam_templates->where('lcs.courses_id',$request->course_id)
      ->WhereNotNull('lcs.library_course_id');
    }
    $exam_templates = $exam_templates->where('adm_mst_library.client_id',Auth::User()->client_id);
    $programs = $exam_templates->selectRaw("adm_mst_library.*")->groupBy('adm_mst_library.library_id')->orderBy('adm_mst_library.library_id', 'DESC');
    if(permissionCheck(['library.edit'])){  
      $library_edit = true;
    } else{
      $library_edit = false;
    }

    if(permissionCheck(['library.delete'])){
      $library_delete = true;
    } else{
      $library_delete = false;
    }
      return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('checkbox', function($row){
                    $btn = '<input type="checkbox" name="">';
                    
                    return $btn;
                })
              ->addColumn('action', function($row) use($library_edit, $library_delete){
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';
                            if($library_edit){  
                            $btn .= '<a href="'.route('library.integrated-question',$row->library_id).'" class="dropdown-item change-status">Assign Questions</a>
                              <div class="dropdown-divider"></div>';
                            
                              
                               $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->library_id.'" data-action="'.route('library.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                              <div class="dropdown-divider"></div>';
                            }
                          if($library_delete){
                            $btn .= '<form class="form-delete" id="form_delete_'.$row->library_id.'" data-title="'.$row->name.'" action="'.route("library.delete",$row->library_id).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                          }

                             $btn .= '</div>
                          </div>';
                  if($library_edit){
                    $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('library.edit',$row->library_id).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Libraries').'"><i class="text-primary ti ti-pencil"></i></a>';
                  }


                  return $btn;
              })
              ->rawColumns(['action','checkbox'])
              ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }        
    }

    else
    {
      $this->data['course_list'] = LibraryCourseModel::getCourseList();
      //dd($this->data['course_list']);
      $this->data['courses'] = Course::getClientCourse();

      $this->data['exam_config_ajax_url'] = route('library');

      return view(view_admin.'.library.index',$this->data);

    }

  }

  public function Create(Request $request)
  {

    //$this->data['course_list'] = Course::getInfo();
    $this->data['course_list'] = MstCourse::getClientCourse();
 
   

    if($request->isMethod('post')){

      $validator = Validator::make($request->all(), [
        'name' => ['required',Rule::unique('adm_mst_library')->where('client_id',Auth::User()->client_id)],
       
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


          Session::flash('success',trans($validator->errors()->all()[0]));
          return redirect(Route('library'));
          // return redirect()
          // ->back()
          // ->withErrors($validator)
          // ->withInput();
          
        }
      }
      
      DB::beginTransaction();
      try {


       
        $saveData=[
          'name'=>trim($request->name),
          'description'=>trim($request->description),
          'client_id'=>Auth::User()->client_id, 
          'created_by'=>Auth::User()->id
        ];
        $insertId = LibraryModel::insertGetId($saveData);
        ActivityLog::create_activity_log('create', 'Library', $insertId);

        $courses_id_array = $request->input('courses_id');
        $insertLibraryCourseSubject = false;

        if(isset($courses_id_array) && !empty($courses_id_array)){

        
       
          foreach ($courses_id_array as $key => $value) {

            $courseSubject[]=[
              'library_id'=>$insertId,
              'courses_id'=>$value,
            
              'client_id'=>Auth::User()->client_id,
              'created_by'=>Auth::User()->id
            ];
          }

          
          $insertLibraryCourseSubject = LibraryCourseModel::insert($courseSubject);
          ActivityLog::create_activity_log('create', 'Library Course', '-100');
        
        }

        if($insertId || $insertLibraryCourseSubject)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success', trans('flash.AddedSuccessfully', ['title' => $saveData['name']]));
            return redirect(Route('library.integrated-question',$insertId));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('library'));
        }

      }
      catch(\Throwable  $e){ 

        dd($e);
    
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('library'));
      }
    }
    else {
      
      $formHtml = view(view_admin.'.library.create', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('library.create')]);
    }

    //$this->data['title']="Create new question bank";
    //return view('admin.library.create',$this->data);
  }

  public function edit(Request $request, $library_id)
  {
    $this->data['per_info'] = LibraryModel::getInfo($library_id);
    $this->data['course_subject'] = LibraryCourseModel::getInfo($library_id);
    $this->data['course_list'] = MstCourse::getClientCourse();

    if ($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                Rule::unique('adm_mst_library')
                    ->ignore($library_id, 'library_id')
                    ->where('client_id', Auth::user()->client_id)
            ],
            'courses_id.*' => 'required'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'error' => $validator->errors()->all()
                ]);
            } else {
                return redirect()
                    ->back()
                    ->withErrors($validator)
                    ->withInput();
            }
        }

        DB::beginTransaction();

        try {
            $saveData = [
                'name' => trim($request->name),
                'description' => trim($request->description),
                'updated_by' => Auth::user()->id
            ];

            $updated = LibraryModel::where('library_id', $library_id)->update($saveData);
            ActivityLog::create_activity_log('update', 'Library', $library_id);

            $courses_id_array = is_array($request->courses_id) ? $request->courses_id : [];

            LibraryCourseModel::where('client_id', Auth::user()->client_id)
                ->where('library_id', $library_id)
                ->whereNotIn('courses_id', $courses_id_array)
                ->delete();

            $existingCourseIds = LibraryCourseModel::where('library_id', $library_id)
                ->pluck('courses_id')
                ->toArray();

            $newCourses = [];
            foreach ($courses_id_array as $course_id) {
                if (!in_array($course_id, $existingCourseIds)) {
                    $newCourses[] = [
                        'library_id' => $library_id,
                        'courses_id' => $course_id,
                        'client_id' => Auth::user()->client_id,
                        'created_by' => Auth::user()->id
                    ];
                }
            }

            $inserted = false;
            if (!empty($newCourses)) {
                $inserted = LibraryCourseModel::insert($newCourses);
                ActivityLog::create_activity_log('create', 'Library Course', '-100');
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true]);
            } else {
                Session::flash('success', trans('flash.UpdatedSuccessfully', ['title' => '']));
                return redirect()->route('library');
            }
        } catch (\Throwable $e) {
            DB::rollback();
            Session::flash('error', trans('flash.AddErorr'));
            return redirect()->route('library');
        }
    } else {
        $formHtml = view(view_admin . '.library.edit_pop', $this->data)->render();
        return response()->json([
            'html' => $formHtml,
            'action' => route('library.edit', $library_id)
        ]);
    }
  }

 
  // public function edit(Request $request,$library_id)
  // {
  //   $this->data['per_info'] = LibraryModel::getInfo($library_id);

  //   $this->data['course_subject'] = LibraryCourseModel::getInfo($library_id);
  //   // $this->data['course_list'] = Course::getInfo();
  //   $this->data['course_list'] = MstCourse::getClientCourse();

  //   if($request->isMethod('post')) {
   
  //     $validator = Validator::make($request->all(), [
  //       'name' => ['required',Rule::unique('adm_mst_library')->ignore($library_id,'library_id')->where('client_id',Auth::User()->client_id)],
  //       'courses_id.*'=>'required'
  //     ]);
  //     if ($validator->fails()) {

  //       if($request->ajax())
  //       {
  //         return response()->json([

  //           'error' => $validator->errors()->all()

  //         ]);
  //       }
  //       else
  //       {
  //         return redirect()
  //         ->back()
  //         ->withErrors($validator)
  //         ->withInput();
  //       }
  //     }

  //     DB::beginTransaction();
  //     try {

  //       $saveData=[
  //         'name'=>trim($request->name),
  //         'description'=>trim($request->description),
          
  //         'updated_by'=>Auth::User()->id
  //       ];
  //       $insertId = LibraryModel::where('library_id',$library_id)->update($saveData);
  //       ActivityLog::create_activity_log('update', 'Library', $library_id);


  //       // $courses_id_array = $request->input('courses_id');
  //       $courses_id_array = !empty($request->courses_id) ? $request->courses_id : [];
  //       $availableCourses = LibraryCourseModel::where('library_id', $library_id)
  //       ->pluck('courses_id')  
  //       ->toArray();
  //       $insertLibraryCourseSubject = false;

  //       if(isset($courses_id_array) && !empty($courses_id_array)){
  //         foreach($availableCourses as $availableCourse)
  //         {
  //           if(!in_array($availableCourse, $courses_id_array)) 
  //           {
  //             LibraryCourseModel::where('client_id', Auth::User()->client_id)
  //                               ->where('library_id',$library_id)
  //                               ->where('courses_id',$availableCourse)
  //                               ->delete();
  //           }
  //         }
  //       }
  //       else
  //       {
  //         LibraryCourseModel::where('client_id', Auth::User()->client_id)
  //                               ->where('library_id',$library_id)
  //                               ->delete();
  //           $courseSubject[]=[
  //                 'library_id'=>$library_id,
  //                 'courses_id'=>NULL,
                
  //                 'client_id'=>Auth::User()->client_id,
  //                 'created_by'=>Auth::User()->id
  //               ];

  //             // foreach ($courses_id_array as $key => $value) {
  //             //   $courseSubject[]=[
  //             //     'library_id'=>$library_id,
  //             //     'courses_id'=>$value,
                
  //             //     'client_id'=>Auth::User()->client_id,
  //             //     'created_by'=>Auth::User()->id
  //             //   ];
  //             // }
  //             // $insertLibraryCourseSubject = LibraryCourseModel::insert($courseSubject);
  //             // ActivityLog::create_activity_log('create', 'Library Course', '-100');
  //       }
  //       $availableCourses = LibraryCourseModel::where('library_id', $library_id)
  //       ->pluck('courses_id')  
  //       ->toArray();
  //       if(isset($courses_id_array) && !empty($courses_id_array))
  //       {
  //         foreach($courses_id_array as $course)
  //         {
  //           if(!in_array($course, $availableCourses)) 
  //           {
  //             $courseSubject[]=[
  //               'library_id'=>$library_id,
  //               'courses_id'=>$course,
  //               'client_id'=>Auth::User()->client_id,
  //               'created_by'=>Auth::User()->id
  //             ];
  //           }
  //         }
  //       }
        
  //       if($courseSubject)
  //       $insertLibraryCourseSubject = LibraryCourseModel::insert($courseSubject);

  //       if($insertId||$insertLibraryCourseSubject)
  //       {
  //         DB::commit();

  //         if($request->ajax())
  //         {
  //           return true;
  //         }
  //         else
  //         {
  //           Session::flash('success',trans('flash.UpdatedSuccessfully',['title'=>'']));
  //           return redirect(Route('library'));
  //         }
         
  //       }
  //       else
  //       {
  //         Session::flash('error',trans('flash.AddErorr'));
  //         return redirect(Route('library'));
  //       }

  //     }
  //     catch(\Throwable  $e){ 
  //       DB::rollback(); 
        
  //       Session::flash('error',trans('flash.AddErorr'));
  //       return redirect(Route('library'));
  //     }
  //   }
  //   else {
      
  //     $formHtml = view(view_admin.'.library.edit_pop', $this->data)->render();
  //     return \Response::json(['html'=>$formHtml, 'action'=>route('library.edit',$library_id)]);
  //   }


  
  //   //return view('admin.library.edit',$this->data);
  // }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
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
              $data = LibraryModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Library', $request->id);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Library'),'title'=>$data->name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function delete(Request $request,$library_id)
  {
    
    if($request->isMethod('post'))
    {

      DB::beginTransaction();
      try {
        $library = LibraryModel::where('library_id', $library_id)->first();
        $tableName = 'adm_mst_library';
        $primaryKeyValue = $library->library_id;
        $possibleForeignKeys = [
          'library_id',
          'adm_mst_library_id',
        ];

        $foreignKeyReferences = MasterSetupTableCheck::checkForeignKeysWithDescribe(
            $possibleForeignKeys, 
            $primaryKeyValue, 
            $tableName
        );

        if(!empty($foreignKeyReferences)) {
            DB::rollback();
            $errorMessage = "This Library cannot be deleted because it is already assign to course and Questions. Please remove or update the Course and Questions first then try again !";
            
            return \Response::json([
                'status' => 'false', 
                'error' => $errorMessage,
                'foreign_key_references' => $foreignKeyReferences
            ]);
        }
        $is_delete = LibraryModel::deleteQuestion($library_id);

        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Library', $library_id);
          DB::commit();

          if($request->ajax())
          {
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Library')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>'Library'])]);
            //return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('library'));
          }
        }
        else
        {
          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('library'));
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
      return redirect(Route('library'));
    }
  }

  public function integratedQuestion_back(Request $request,$library_id)
  {

    $this->data['per_info'] = LibraryModel::getInfo($library_id);

    $this->data['course_list'] = Course::getLibraryCourse($library_id);




    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getSelectOptionQBank();

    $this->data['question_info'] = QuestionModel::getLibraryIntregateQuestion($library_id);


    

    $this->data['total_question'] = QuestionModel::getLibraryIntregateQuestionCount($library_id,1);
    
   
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
          // return redirect(Route('library'));

          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }


      DB::beginTransaction();
      try {

          $saveData=[
          'library_id'=>$library_id,
          'question_id'=>$request->input('question_id'),
          'client_id'=>1, 
          'created_by'=>Auth::User()->id
        ];
        $insertId = LibraryIntegrateQuestionModel::insertGetId($saveData);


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
            return redirect(Route('library.integrated-question',$library_id));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('library.integrated-question',$library_id));
        }


      }catch(\Throwable  $e){ 
        
        DB::rollback(); 
        return back();
      }
    }

    $this->data['title']="Question Integrate in bank";
    return view('admin.library.integrated_question',$this->data);

  }

  public function integratedQuestion(Request $request,$library_id)
  {


    $columnSort = array();
    $columnSort[0] =  [ 'targets' => 0, 'orderable'=> 0 ];
    $columnSort[1] =  [ 'targets' => 1, 'orderable'=> 1 ];
    $columnSort[2] =  [ 'targets' => 2, 'orderable'=> 2 ];
    $columnSort[3] =  [ 'targets' => 3, 'orderable'=> 3 ];

    

    $this->data['datatable_listing'] = 1;
    $this->data['dt_ordering'] = 1;
    $this->data['order'] =  1;
    $this->data['order_type'] = 'asc';
    $this->data['dt_fixed_columns'] = 1;
    $this->data['dt_ajax_url'] = route('library.integrated-question-ajax',$library_id);
    $this->data['columnSort'] =  $columnSort;
    $this->data['course_list'] = Course::getSelectOptionQBank();

    $QuestionCount = QuestionModel::count();

    $this->data['create_assignment_btn'] =  '<div class="create-btn pull-right"><select name="action_type" class="form-control js-example-basic-single"><option value="add">Add</option><option value="delete">Delete</option></select> <button class="btn btn-primary"> '. __('adminstaticword.Bulk').' '. __('adminstaticword.Action').'</button></div>';

    $this->data['create_assignment_btn_new'] = '';


    $this->data['is_new'] = LibraryIntegrateQuestionModel::where('library_id',$library_id)->count() ? 'assing' : 'new';

    $this->data['per_info'] = LibraryModel::find($library_id);


    if($request->isMethod('post')) {


      if($request->input('submit') == 'delete')
      {
        $validator = Validator::make($request->all(), [
    
        'library_integrate_question_id'=>'required'
      ]);
      }
      else
      {
        $validator = Validator::make($request->all(), [
        
        'question_id' => 'required',
        
      ]);

      }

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

      
     
      try {


        $saveData = array();
        $insertId = 0;
        $is_delete = 0;
        $is_insert = 0;

        
        $question_id_array = $request->input('question_id');
        $library_integrate_question_id_array = $request->input('library_integrate_question_id');
        DB::beginTransaction();
        $saveData = array();


        if($request->input('submit') == 'delete')
        {

          foreach ($library_integrate_question_id_array as $key => $value) {

          $deleteData = [
         
          
          'library_integrate_question_id'=>$value,
          
          ];
          $is_delete = LibraryIntegrateQuestionModel::where($deleteData)->delete();  
          ActivityLog::create_activity_log('delete', 'Library Integrated Question', $value);

        }

             

        }
        else
        {

          foreach ($question_id_array as $key => $value) {

            $saveData[] = [
            'library_id'=>$library_id,
            
            'question_id'=>$value,

            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
            ];
          }    

     

          if(!empty($saveData))
          {
            $insertId = LibraryIntegrateQuestionModel::insert($saveData); 
            ActivityLog::create_activity_log('create', 'Library Integrated Question', '-100');

          }
        }

        



        if($insertId||$is_delete)
        {


         
          DB::commit();

          if($request->ajax())
          {
          return true;
          }
          else
          {
            if($is_delete)
            {
              Session::flash('success',trans('flash.Deleted',['module'=>__('adminstaticword.Library').' '.__('adminstaticword.Question')]));
              Session::flash('success_details',trans('flash.DeletedOneOrMoreSuccessfully',['title'=>__('adminstaticword.Questions')]));
            }
            else
            {
              Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Library').' '.__('adminstaticword.Question')]));
              Session::flash('success_details',trans('flash.AddedOneOrMoreSuccessfully',['title'=>__('adminstaticword.Questions')]));
            }
            return redirect(Route('library.integrated-question',$library_id));
          }
        }
     
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('library.integrated-question',$library_id));
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('library.integrated-question',$library_id));
      }
    }



    // $this->data['course_list'] = LibraryCourseModel::getCourseList($library_id);

    $this->data['course_list'] = LibraryCourseModel::getMstCourseList($library_id);
    if(count($this->data['course_list']) == 0) {
      $this->data['course_list'] = Course::getClientCourse();
    }

    $this->data['dt_ajax_url'] = route('library.integrated-question-ajax',[$library_id,'assing']);
    $this->data['dt_ajax_url_new'] = route('library.integrated-question-ajax',[$library_id,'new']);



 
    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getSelectOptionQBank();
    $this->data['library_id'] = $library_id;
    return view(view_admin.'.library.integrated_question',$this->data);      
  }

  public function integratedQuestionAjax(Request $request,$library_id,$type=null)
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


     
      $questions =$questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id')
        ->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');
        
      $questions = $questions->leftJoin('courses as c','c.id','tqt.courses_id');
      $questions = $questions->where('qutype.name','!=','Survey');




        if(LibraryCourseModel::where('library_id',$library_id)->where('client_id', Auth::user()->client_id)->count())
        {
    
          $questions =$questions->Join('adm_tran_library_course as lcs',function($join) use ($library_id){
          $join->on('lcs.courses_id','tqt.courses_id')
          ->where('lcs.library_id',$library_id);
          });
        }
       

        $questions =$questions->leftJoin('adm_trn_library_integrate_question as qpiq',function($join) use ($library_id){
            $join->on('qpiq.question_id','adm_tran_question.question_id')->where('qpiq.library_id',$library_id);
          });


      
      if($request->input('question_difficulty_id'))
      {
        $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
      }


      if($request->input('courseId'))
      {


        $questions = $questions->where('c.mst_courses_id',$request->input('courseId'));
      }


      if($request->input('question_type_id'))
      {
        $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
      }

      if($type == 'assing')
      {
        $questions =$questions->whereNotNull('qpiq.library_integrate_question_id'); 
      }
      else
      {
        $questions =$questions->whereNull('qpiq.library_integrate_question_id');
      }

      $questions = $questions->where('adm_tran_question.client_id', Auth::user()->client_id);
      $questions = $questions->groupBy('adm_tran_question.question_id');

      $programs = $questions->selectRaw("adm_tran_question.question_id,adm_tran_question.question_txt as question_db,qutype.name as question_type,qpiq.library_integrate_question_id")->get();


      if($type == 'assing')
      {

        return DataTables::of($programs)
                ->addIndexColumn()
                ->addColumn('checkbox', function($row){
                      $btn = '<input type="checkbox" class="form-check-input all_select" name="library_integrate_question_id[]" value="'.$row->library_integrate_question_id.'">';


                      
                      return $btn;
                  })
                ->addColumn('question', function($row){
                      $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
                      
                      return $btn;
                  })
                ->addColumn('action', function($row){
                    $btn = '<div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                              
                            </div>';
                    
                    return $btn;
                })
                ->rawColumns(['action','checkbox','question'])
                ->make(true);
      }
      else{

        return DataTables::of($programs)
                ->addIndexColumn()
                ->addColumn('checkbox', function($row){
                      $btn = '<input type="checkbox" class="form-check-input all_select" name="question_id[]" value="'.$row->question_id.'">';


                      
                      return $btn;
                  })
                ->addColumn('question', function($row){
                      $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
                      
                      return $btn;
                  })
                ->addColumn('action', function($row){
                    $btn = '<div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                              
                            </div>';
                    
                    return $btn;
                })
                ->rawColumns(['action','checkbox','question'])
                ->make(true);

      }        
      

      

     return response()->json($records);

     


     return response()->json($records);
    }
  }

  public function bulkAddRemove(Request $request,$library_id)
  {

   
    if($request->action_type == 'add')
    {
     
      $validator = Validator::make($request->all(), [
        'per_option' => 'required',
        //'abc'=>'required'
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
        

          $question_id_array = $request->input('per_option');
          $saveData = array();
          foreach ($question_id_array as $key => $value) {
            $checkData=[
              'library_id'=>$library_id,
              'question_id'=>$value,
            ];
            $have_data = LibraryIntegrateQuestionModel::where($checkData)->count();

            if($have_data == 0)
            {
              $saveData[]=[
                'library_id'=>$library_id,
                'question_id'=>$value,
                'client_id'=>1, 
                'created_by'=>Auth::User()->id
              ];
            }
           
          }
          $insertId = 0;
          if(!empty($saveData))
          {
            $insertId = LibraryIntegrateQuestionModel::insert($saveData);
          }
         
        


        if($insertId)
        {
          ActivityLog::create_activity_log('create', 'Library Integrated Question', '-100');
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('library.integrated-question',$library_id));
          }
         
        }
        else
        {

          Session::flash('delete',trans('flash.AddErorr'));
          return redirect(Route('library.integrated-question',$library_id));
        }


      }catch(\Throwable  $e){ 
      
        DB::rollback(); 
        return back();
      }
    }

    else if($request->action_type == 'delete')
    {
     
      $validator = Validator::make($request->all(), [
        'per_option' => 'required',
        //'abc'=>'required'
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
        

          $question_id_array = $request->input('per_option');
          $saveData = array();
          foreach ($question_id_array as $key => $value) {
            $checkData=[
              'library_id'=>$library_id,
              'question_id'=>$value,
            ];
            $is_delete = LibraryIntegrateQuestionModel::where($checkData)->delete();
          }

         
        


        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Library Integrated Question', '-100');
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('library.integrated-question',$library_id));
          }
         
        }
        else
        {
          
          Session::flash('delete',trans('flash.DeletedError'));
          return redirect(Route('library.integrated-question',$library_id));
        }


      }catch(\Throwable  $e){ 
        
        DB::rollback(); 
        return back();
      }
    }
    else
    {

      Session::flash('delete',trans('flash.AddErorr'));
      return redirect(Route('library.integrated-question',$library_id));

    }
  }

  public function removeIntegratedQuestion(Request $request,$library_integrate_question_id)
  {

    if($request->isMethod('post'))
    {
      $per_info=LibraryIntegrateQuestionModel::find($library_integrate_question_id);
      DB::beginTransaction();
      try {
        $is_delete = LibraryIntegrateQuestionModel::deleteIntegrate($library_integrate_question_id);

        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Library Integrated Question', $library_integrate_question_id);
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('library.integrated-question',$per_info->library_id));

          }
        }
        else
        {
          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('library.integrated-question',$per_info->library_id));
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
      return redirect(Route('library'));
    };

  }


       
}
