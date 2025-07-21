<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use App\Setting;


use App\SubjectModel;
use App\ModuleModel;
use App\ChapterModel;

use App\TopicModel;

use App\QuestionModel;
use App\PaperStructureModel;
use App\PaperStructureDetailsModel;
use App\HierarchTaggingModel;
use App\Models\ActivityLog;

class QuestionMasterController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {

      $this->data['chapter_data'] = ChapterModel::orderBy('chapter_id','desc')->get();
      $this->data['module_data'] = ModuleModel::orderBy('module_id','desc')->get();
      $this->data['subject_data'] = SubjectModel::orderBy('subject_id','desc')->get();
      $this->data['topic_data'] = TopicModel::orderBy('topic_id','desc')->get();
      $this->data['paper_structure'] = PaperStructureModel::orderBy('paper_structure_id','desc')->get();


      $this->data['course_option'] = Course::getInfo();

      $this->data['subject_option'] = SubjectModel::getSelectOption();

      $this->data['module_option'] = ModuleModel::getSelectOption();
      $this->data['chapter_option'] = ChapterModel::getSelectOption();
      $this->data['topic_option'] = TopicModel::getSelectOption();


      $this->data['hierarchy_tagging_info'] = HierarchTaggingModel::getInfo();

      $HierarchTaggingCount = HierarchTaggingModel::count();
      
      $this->data['datatable_listing'] = 1;
      $this->data['dt_ordering'] = 1;
      $this->data['order'] =  1;
      $this->data['order_type'] = 'asc';
      $this->data['dt_fixed_columns'] = 1;
      $this->data['dt_ajax_url'] = route('hierarchy_tagging.getAjax_dashboard');
      $this->data['create_assignment_btn'] = $HierarchTaggingCount ? '<div class="create-btn pull-right"><a href="'.route('hierarchy_tagging.create').'" class="btn btn-primary" title="'.__('adminstaticword.Add').' '.__('adminstaticword.Combination').'"><i class="fa fa-plus"></i> '. __('adminstaticword.Add').' '. __('adminstaticword.New').'</a></div>' : '';
      $this->data['create_assignment_btn_new'] = $HierarchTaggingCount ? '' : '<div class="create-btn"><a href="'.route('hierarchy_tagging.create').'" class="btn btn-primary" title="'.__('adminstaticword.Add').' '.__('adminstaticword.Combination').'"><i class="fa fa-plus"></i> '. __('adminstaticword.Add').' '. __('adminstaticword.New').'</a></div>';
      return view('admin.question_master.show',$this->data);
    }

    /*======  Subject ======*/
    public function subjectCreate(Request $request)
    {
      
      if($request->isMethod('post') || $request->ajax()) {
     
        $validator = Validator::make($request->all(), [
          'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name) {

          $allreadyDataExisit =  SubjectModel::where('name',$name)->where('client_id',Auth::User()->client_id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This subject allready exisit');
         }

        });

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
            'name'=>$request->name,
            'code'=>$request->code,
            'description'=>$request->detail,
            'status'=>$request->status ? $request->status : 'on',
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
          $insertId = SubjectModel::insertGetId($saveData);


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
              return redirect(Route('question-master.subject.index'));
            }
           
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('question-master.subject.index'));
          }

        }
        catch(\Throwable  $e){ 
          DB::rollback(); 
          return back();
        }
      }
    }

    public function subjectEdit(Request $request,$id)
    {

      $subject_info = SubjectModel::find($id);

      if($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name,$id) {

          $allreadyDataExisit =  SubjectModel::where('name',$name)->where('client_id',Auth::User()->client_id)->where('subject_id','!=',$id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This subject allready exisit');
         }

        });


        if ($validator->fails()) {
          return redirect()
            ->back()
            ->withErrors($validator)
            ->withInput();
        }

        DB::beginTransaction();

        try {

          $saveData=[
          'name'=>$request->name,
          'code'=>$request->code,
          'description'=>$request->detail,
          'status'=>$request->status,
          'client_id'=>Auth::User()->client_id,
          'updated_by'=>Auth::User()->id
          ];
          $isUpdate = SubjectModel::where('subject_id', $id)->update($saveData);
          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.UpdateSuccessfully'));
            return redirect(Route('question-master.subject.index'));
          }
          else
          {
            Session::flash('error',trans('flash.UpdateErorr'));
            return redirect(Route('question-master.subject.index'));
          }
        }
        catch(\Throwable  $e){  
          DB::rollback(); 
          return back();
        }
      }       
      return view('admin.question_master.subject.edit',compact('subject_info'));  
    }


    public function subjectDelete(Request $request,$id)
    {
      $SubjectModel = SubjectModel::where('subject_id',$id);
      $value = $SubjectModel->delete();
      return back()->with('delete',trans('flash.DeletedSuccessfully')); 
    }


    /*===== Module ======*/

    public function moduleCreate(Request $request)
    {
      
        if($request->isMethod('post') || $request->ajax()) {
     
        $validator = Validator::make($request->all(), [
          'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name) {

          $allreadyDataExisit =  ModuleModel::where('name',$name)->where('client_id',Auth::User()->client_id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This Module allready exisit');
         }

        });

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
            'name'=>$request->name,
            'description'=>$request->detail,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
          $insertId = ModuleModel::insertGetId($saveData);
          ActivityLog::create_activity_log('create', 'Module', $insertId);
          if($insertId)
          {
            DB::commit();
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('question-master.subject.index'));
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('question-master.subject.index'));
          }

        }
        catch(\Throwable  $e){ 
          DB::rollback(); 
          return back();
        }
      }
    }

    public function moduleEdit(Request $request,$id)
    {

      $module_info = ModuleModel::find($id);

      if($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name,$id) {

          $allreadyDataExisit =  ModuleModel::where('name',$name)->where('client_id',Auth::User()->client_id)->where('module_id','!=',$id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This module allready exisit');
         }

        });


        if ($validator->fails()) {
          return redirect()
            ->back()
            ->withErrors($validator)
            ->withInput();
        }

        DB::beginTransaction();

        try {

          $saveData=[
          'name'=>$request->name,
          'description'=>$request->detail,
          'status'=>$request->status,
          'updated_by'=>Auth::User()->id
          ];
          $isUpdate = ModuleModel::where('module_id', $id)->update($saveData);
          if($isUpdate)
          {
            ActivityLog::create_activity_log('update', 'Module', $id);
            DB::commit();
            Session::flash('success',trans('flash.UpdateSuccessfully'));
            return redirect(Route('question-master.subject.index'));
          }
          else
          {
            Session::flash('error',trans('flash.UpdateErorr'));
            return redirect(Route('question-master.subject.index'));
          }
        }
        catch(\Throwable  $e){  
          DB::rollback(); 
          return back();
        }
      }       
      return view('admin.question_master.module.edit',compact('module_info'));  
    }


    public function moduleDelete(Request $request,$id)
    {
      $ModuleModel = ModuleModel::where('module_id',$id);
      $value = $ModuleModel->delete();
      ActivityLog::create_activity_log('delete', 'Module', $id );
      return back()->with('delete',trans('flash.DeletedSuccessfully')); 
    }



    /*===== Chapter ======*/

    public function chapterCreate(Request $request)
    {
      
      if($request->isMethod('post') || $request->ajax()) {

        $validator = Validator::make($request->all(), [
          'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name) {

          $allreadyDataExisit =  ChapterModel::where('name',$name)->where('client_id',Auth::User()->client_id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This chapter allready exisit');
         }

        });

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
            'name'=>$request->name,
            'description'=>$request->detail,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
          $insertId = ChapterModel::insertGetId($saveData);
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
              return redirect(Route('question-master.subject.index'));
            }
           
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('question-master.subject.index'));
          }

        }
        catch(\Throwable  $e){ 
      
          DB::rollback(); 
          return back();
        }
      }
    }

    public function chapterEdit(Request $request,$id)
    {

      $chapter_info = ChapterModel::find($id);

      if($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name,$id) {

          $allreadyDataExisit =  ChapterModel::where('name',$name)->where('client_id',Auth::User()->client_id)->where('chapter_id','!=',$id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This chapter allready exisit');
         }

        });


        if ($validator->fails()) {
          return redirect()
            ->back()
            ->withErrors($validator)
            ->withInput();
        }

        DB::beginTransaction();

        try {

          $saveData=[
          'name'=>$request->name,
          'description'=>$request->detail,
          'status'=>$request->status,
          'updated_by'=>Auth::User()->id
          ];
          $isUpdate = ChapterModel::where('chapter_id', $id)->update($saveData);
          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.UpdateSuccessfully'));
            return redirect(Route('question-master.subject.index'));
          }
          else
          {
            Session::flash('error',trans('flash.UpdateErorr'));
            return redirect(Route('question-master.subject.index'));
          }
        }
        catch(\Throwable  $e){  
          DB::rollback(); 
          return back();
        }
      }       
      return view('admin.question_master.chapter.edit',compact('chapter_info'));  
    }


    public function chapterDelete(Request $request,$id)
    {
      $ChapterModel = ChapterModel::where('chapter_id',$id);
      $value = $ChapterModel->delete();
      return back()->with('delete',trans('flash.DeletedSuccessfully')); 
    }


    /*===== Topic ======*/

    public function topicCreate(Request $request)
    {
      
      if($request->isMethod('post') || $request->ajax()) {
        $validator = Validator::make($request->all(), [
          'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name) {

          $allreadyDataExisit =  TopicModel::where('name',$name)->where('client_id',Auth::User()->client_id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This topic allready exisit');
         }

        });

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
            'name'=>$request->name,
            'description'=>$request->detail,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
          $insertId = TopicModel::insertGetId($saveData);
          if($insertId)
          {
            DB::commit();
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('question-master.subject.index'));
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('question-master.subject.index'));
          }

        }
        catch(\Throwable  $e){ 
          DB::rollback(); 
          return back();
        }
      }
    }

    public function topicEdit(Request $request,$id)
    {

      $topic_info = TopicModel::find($id);

      if($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name,$id) {

          $allreadyDataExisit =  TopicModel::where('name',$name)->where('client_id',Auth::User()->client_id)->where('topic_id','!=',$id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This topic allready exisit');
         }

        });


        if ($validator->fails()) {
          return redirect()
            ->back()
            ->withErrors($validator)
            ->withInput();
        }

        DB::beginTransaction();

        try {

          $saveData=[
          'name'=>$request->name,
          'description'=>$request->detail,

          'status'=>$request->status,
          'client_id'=>Auth::User()->client_id,
          'updated_by'=>Auth::User()->id
          ];
          $isUpdate = TopicModel::where('topic_id', $id)->update($saveData);
          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.UpdateSuccessfully'));
            return redirect(Route('question-master.subject.index'));
          }
          else
          {
            Session::flash('error',trans('flash.UpdateErorr'));
            return redirect(Route('question-master.subject.index'));
          }
        }
        catch(\Throwable  $e){  
          DB::rollback(); 
          return back();
        }
      }       
      return view('admin.question_master.topic.edit',compact('topic_info'));  
    }


    public function topicDelete(Request $request,$id)
    {
      $TopicModel = TopicModel::where('topic_id',$id);
      $value = $TopicModel->delete();
      return back()->with('delete',trans('flash.DeletedSuccessfully')); 
    }

    /*======  Paper formate ======*/
    public function paperFormateCreate(Request $request)
    {
      
      if($request->isMethod('post') || $request->ajax()) {
     
        $validator = Validator::make($request->all(), [
          'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name) {

          $allreadyDataExisit =  PaperStructureModel::where('name',$name)->where('client_id',Auth::User()->client_id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This paper formate allready exisit');
         }

        });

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
            'name'=>$request->name,
            'have_group'=>$request->have_group,
            'description'=>$request->details,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];

          $insertId = PaperStructureModel::insertGetId($saveData);
          ActivityLog::create_activity_log('create', 'Paper Structure', $insertId);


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
              return redirect(Route('question-master.subject.index'));
            }
           
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('question-master.subject.index'));
          }

        }
        catch(\Throwable  $e){ 
       
          DB::rollback(); 
          return back();
        }
      }
      $this->data['titale']="Add Paper Formate";

      return view('admin.question_master.question_paper_formate.create',$this->data); 
    }



    public function paperFormateEdit(Request $request,$id)
    {

      $this->data['per_info'] = PaperStructureModel::find($id);

      if($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name,$id) {

          $allreadyDataExisit =  PaperStructureModel::where('name',$name)->where('client_id',Auth::User()->client_id)->where('paper_structure_id','!=',$id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This paper formate allready exisit');
         }

        });


        if ($validator->fails()) {
          return redirect()
            ->back()
            ->withErrors($validator)
            ->withInput();
        }

        DB::beginTransaction();

        try {

      
          $saveData=[
            'name'=>$request->name,
            'description'=>$request->details,
            'have_group'=>$request->have_group,
            'client_id'=>Auth::User()->client_id,
            'updated_by'=>Auth::User()->id
          ];



          $isUpdate = PaperStructureModel::where('paper_structure_id', $id)->update($saveData);
          if($isUpdate)
          {
            ActivityLog::create_activity_log('update', 'Paper Structure', $id);
            DB::commit();
            Session::flash('success',trans('flash.UpdateSuccessfully'));
            return redirect(Route('question-master.subject.index'));
          }
          else
          {
            Session::flash('error',trans('flash.UpdateErorr'));
            return redirect(Route('question-master.subject.index'));
          }
        }
        catch(\Throwable  $e){  
          DB::rollback(); 
          return back();
        }
      }       
      return view('admin.question_master.question_paper_formate.edit',$this->data);  
    }


    public function paperFormateDelete(Request $request,$paper_structure_id)
    {


      if($request->isMethod('post'))
      {

        DB::beginTransaction();
        try {

          $is_delete = PaperStructureModel::deletePaperFormate($paper_structure_id);
      

          if($is_delete)
          {
            ActivityLog::create_activity_log('delete', 'Paper Structure', $paper_structure_id);
            DB::commit();

            if($request->ajax())
            {
              return true;
            }
            else
            {
              Session::flash('delete',trans('flash.DeletedSuccessfully'));
              return redirect(Route('question-master.subject.index'));
            }
          }
          else
          {
            Session::flash('error',trans('flash.DeletedError'));
            return redirect(Route('question-master.subject.index'));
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
        return redirect(Route('question-master.subject.index'));
      }
    }

    public function paperFormateGroup(Request $request,$paper_structure_id )
    {

      $this->data['paper_structure_per_info'] = PaperStructureModel::find($paper_structure_id);

      $this->data['paper_structure_details']=PaperStructureDetailsModel::where('paper_structure_id',$paper_structure_id)->get();

      if($request->isMethod('post') || $request->ajax()) {

        $validator = Validator::make($request->all(), [
          'total_number_question' => 'required',
        ]);


        $group_name = $request->input('group_name');
        $paper_structure_details_id = $request->input('paper_structure_details_id');

        if($group_name)
        {
          $validator->after(function ($validator) use($group_name,$paper_structure_id,$paper_structure_details_id) {

            $allreadyDataExisit =  PaperStructureDetailsModel::where('group_name',$group_name)
            ->where('paper_structure_id',$paper_structure_id);
            //->where('client_id',Auth::User()->client_id);

            if($paper_structure_details_id)
            {
              $allreadyDataExisit = $allreadyDataExisit->where('paper_structure_details_id','!=',$paper_structure_details_id);
            }

            
            $allreadyDataExisit = $allreadyDataExisit->count();
           
           if($allreadyDataExisit)
           {
              
              $validator->errors()->add('group_name', 'This group name allready exisit');
           }

          });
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

        
        DB::beginTransaction();
        try {

          $saveData=[
            'paper_structure_id'=>$paper_structure_id,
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
            $saveData['client_id'] = Auth::User()->client_id;
            $saveData['created_by'] =Auth::User()->id;
            $insertId = PaperStructureDetailsModel::insertGetId($saveData);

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
              return redirect(Route('question-master.subject.index'));
            }
           
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('question-master.subject.index'));
          }

        }
        catch(\Throwable  $e){ 
       
          DB::rollback(); 
          return back();
        }
      }


      return view('admin.question_master.question_paper_formate.group',$this->data); 
    }

    public function paperFormateGroupDelete(Request $request,$paper_structure_details_id)
    {

      $PaperStructureDetailsModel = PaperStructureDetailsModel::where('paper_structure_details_id',$paper_structure_details_id);
      $value = $PaperStructureDetailsModel->delete();
      return back()->with('delete',trans('flash.DeletedSuccessfully'));

    }

       
}
