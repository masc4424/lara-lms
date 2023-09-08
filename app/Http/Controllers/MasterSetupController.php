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
use App\CategoryModel;
use App\CategoryDetailsModel;
use App\ExaminationNameModel;
use App\QuestionDifficultyModel;
use App\QuestionCategoriesModel;

class MasterSetupController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {

      $this->data['exam_data'] = ExaminationNameModel::getClientExaminationName();
      $this->data['difficalty_data'] = QuestionDifficultyModel::getClientDifficaltyName();
      $this->data['question_ccategories_data'] = QuestionCategoriesModel::getCategoriesName();
      return view('admin.master_setup.show',$this->data);
    }

    /*======  Subject ======*/
    public function examNameCreate(Request $request)
    {
      
      if($request->submit || $request->ajax()) {


     
        $validator = Validator::make($request->all(), [
          'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name) {

          $allreadyDataExisit =  ExaminationNameModel::where('name',$name)->where('client_id',Auth::User()->client_id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This Examination Name allready exisit');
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
          $insertId = ExaminationNameModel::insertGetId($saveData);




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
              return redirect(Route('master_setup.index'));
            }
           
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('master_setup.index'));
          }

        }
        catch(\Throwable  $e){ 

          dd($e);
          DB::rollback(); 
          return back();
        }
      }
    }

    public function examNameEdit(Request $request,$id)
    {

      $examination_info = ExaminationNameModel::find($id);



      if($request->submit) {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name,$id) {

          $allreadyDataExisit =  ExaminationNameModel::where('name',$name)->where('client_id',Auth::User()->client_id)->where('examination_name_id','!=',$id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This Examination Name allready exisit');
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
          'is_active'=>$request->status == 'on' ? 'y' : 'n',
          'client_id'=>Auth::User()->client_id,
          'updated_by'=>Auth::User()->id
          ];
          //dd($saveData);
          $isUpdate = ExaminationNameModel::where('examination_name_id', $id)->update($saveData);
          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.UpdateSuccessfully'));
            return redirect(Route('master_setup.index'));
          }
          else
          {
            Session::flash('error',trans('flash.UpdateErorr'));
            return redirect(Route('master_setup.index'));
          }
        }
        catch(\Throwable  $e){  
          DB::rollback(); 
          return back();
        }
      }  


      return view('admin.master_setup.examination.edit',compact('examination_info'));  
    }


    public function examNameDelete(Request $request,$id)
    {


      $SubjectModel = ExaminationNameModel::where('examination_name_id',$id);
      $value = $SubjectModel->delete();
      return back()->with('success',trans('flash.DeletedSuccessfully'));


      /* Chack Data delete is prosible */


      if(restrickted_delete =='y')
      {

        $isHaveData = ExaminationNameModel::leftJoin('adm_tran_examination as ex','ex.examination_name_id','adm_mst_examination_name.examination_name_id')
        ->leftJoin('adm_mst_examination_configuration as ex_con','ex_con.examination_name_id','adm_mst_examination_name.examination_name_id')
        ->leftJoin('adm_tran_question_tagging as qt','qt.examination_name_id','adm_mst_examination_name.examination_name_id')

        ->select('adm_mst_examination_name.examination_name_id','ex.examination_name_id as ex_examination_name_id','ex_con.examination_name_id as ex_con_examination_name_id','qt.examination_name_id as qt_examination_name_id')

        ->where('adm_mst_examination_name.examination_name_id',$id);

        $isHaveDataVal = $isHaveData->count() > 1 ? true : false;


        if($isHaveDataVal)
        {
          Session::flash('delete',trans('flash.DeletedErrorHaveTanData'));
          return redirect(Route('master_setup.index'));

        }
        else
        {
          $isHaveDataVal = $isHaveData->first();

          //dd($isHaveDataVal);
          if($isHaveDataVal->ex_examination_name_id || $isHaveDataVal->ex_con_examination_name_id || $isHaveDataVal->qt_examination_name_id)
          {
            Session::flash('delete',trans('flash.DeletedErrorHaveTanData'));
            return redirect(Route('master_setup.index'));

          }
        }

      }



 
    }


    /*======  Question difficalty ======*/
    public function questionTypeCreate(Request $request)
    {
      
      if($request->submit || $request->ajax()) {


     
        $validator = Validator::make($request->all(), [
          'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name) {

          $allreadyDataExisit =  QuestionDifficultyModel::where('name',$name)->where('client_id',Auth::User()->client_id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This Question Type allready exisit');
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
          $insertId = QuestionDifficultyModel::insertGetId($saveData);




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
              return redirect(Route('master_setup.index'));
            }
           
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('master_setup.index'));
          }

        }
        catch(\Throwable  $e){ 

          DB::rollback(); 
          return back();
        }
      }
    }

    public function questionTypeEdit(Request $request,$id)
    {

      $question_difficalty_info = QuestionDifficultyModel::find($id);



      if($request->submit) {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name,$id) {

          $allreadyDataExisit =  QuestionDifficultyModel::where('name',$name)->where('client_id',Auth::User()->client_id)->where('question_difficulty_id','!=',$id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This Question Type allready exisit');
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
          'status'=>$request->status == 'on' ? 'on' : 'off',
          'client_id'=>Auth::User()->client_id,
          'updated_by'=>Auth::User()->id
          ];
         // dd($saveData);
          $isUpdate = QuestionDifficultyModel::where('question_difficulty_id', $id)->update($saveData);
          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.UpdateSuccessfully'));
            return redirect(Route('master_setup.index'));
          }
          else
          {
            Session::flash('error',trans('flash.UpdateErorr'));
            return redirect(Route('master_setup.index'));
          }
        }
        catch(\Throwable  $e){  
          DB::rollback(); 
          return back();
        }
      }       
      return view('admin.master_setup.question_difficulty.edit',compact('question_difficalty_info'));  
    }


    public function questionTypeDelete(Request $request,$id)
    {
      $SubjectModel = QuestionDifficultyModel::where('question_difficulty_id',$id);
      $value = $SubjectModel->delete();
      return back()->with('delete',trans('flash.DeletedSuccessfully')); 
    }



    /*====== Question Question Categories ======*/
    public function questionCategoriesCreate(Request $request)
    {
      
      if($request->submit || $request->ajax()) {


     
        $validator = Validator::make($request->all(), [
          'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name) {

          $allreadyDataExisit =  QuestionCategoriesModel::where('name',$name)->where('client_id',Auth::User()->client_id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This Question Categories allready exisit');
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
          $insertId = QuestionCategoriesModel::insertGetId($saveData);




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
              return redirect(Route('master_setup.index'));
            }
           
          }
          else
          {
            Session::flash('error',trans('flash.AddErorr'));
            return redirect(Route('master_setup.index'));
          }

        }
        catch(\Throwable  $e){ 

          dd($e);
          DB::rollback(); 
          return back();
        }
      }
    }

    public function questionCategoriesEdit(Request $request,$id)
    {

      $question_categories_info = QuestionCategoriesModel::find($id);



      if($request->submit) {

 
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        $name = $request->input('name');
        $validator->after(function ($validator) use($name,$id) {

          $allreadyDataExisit =  QuestionCategoriesModel::where('name',$name)->where('client_id',Auth::User()->client_id)->where('question_categories_id','!=',$id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('name', 'This Question Categories allready exisit');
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
          'status'=>$request->status == 'on' ? 'on' : 'off',
          'client_id'=>Auth::User()->client_id,
          'updated_by'=>Auth::User()->id
          ];
         // dd($saveData);
          $isUpdate = QuestionCategoriesModel::where('question_categories_id', $id)->update($saveData);
          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.UpdateSuccessfully'));
            return redirect(Route('master_setup.index'));
          }
          else
          {
            Session::flash('error',trans('flash.UpdateErorr'));
            return redirect(Route('master_setup.index'));
          }
        }
        catch(\Throwable  $e){  
          DB::rollback(); 
          return back();
        }
      }       
      return view('admin.master_setup.question_categories.edit',compact('question_categories_info'));  
    }


    public function questionCategoriesDelete(Request $request,$id)
    {
      $SubjectModel = QuestionCategoriesModel::where('question_categories_id',$id);
      $value = $SubjectModel->delete();
      return back()->with('delete',trans('flash.DeletedSuccessfully')); 
    }

    public function ums_api(Request $request)
    {

      
      dd($request->input());

    }


   

       
}
