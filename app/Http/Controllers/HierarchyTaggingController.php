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
use App\HierarchTaggingModel;


class HierarchyTaggingController extends Controller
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

      $this->data['hierarchy_tagging_info'] = HierarchTaggingModel::getInfo();


      //dd($this->data['hierarchy_tagging_info']);





      $this->data['hierarchy_tagging_info_count'] = HierarchTaggingModel::getInfoCount();

      return view('admin.hierarchy_tagging.index',$this->data);
    }



    public function getAjax(Request $request)
    {

      if($request->ajax()) {



            $column_list = [
                "1" => 'courses_id',
                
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
    
            $questions = new HierarchTaggingModel;
            $questions = $questions->leftJoin('courses as c','c.id','adm_mst_hierarch_tagging.courses_id');

            $questions = $questions->leftJoin('adm_mst_subject as sub','adm_mst_hierarch_tagging.subject_id','sub.subject_id');
            $questions = $questions->leftJoin('adm_mst_module as mod','mod.module_id','adm_mst_hierarch_tagging.module_id');
            $questions = $questions->leftJoin('adm_mst_chapter as cha','cha.chapter_id','adm_mst_hierarch_tagging.chapter_id');
            $questions = $questions->leftJoin('adm_mst_topic as top','top.topic_id','adm_mst_hierarch_tagging.topic_id');

            if($request->input('course_id'))
            {
              $questions = $questions->where('adm_mst_hierarch_tagging.courses_id',$request->input('course_id'));
            }
            if($request->input('subject_id'))
            {
              $questions = $questions->where('adm_mst_hierarch_tagging.subject_id',$request->input('subject_id'));
            }

            if($request->input('module_id'))
            {
              $questions = $questions->where('adm_mst_hierarch_tagging.module_id',$request->input('module_id'));
            }
            if($request->input('chapter_id'))
            {
              $questions = $questions->where('adm_mst_hierarch_tagging.chapter_id',$request->input('chapter_id'));
            }
            if($request->input('topic_id'))
            {
              $questions = $questions->where('adm_mst_hierarch_tagging.topic_id',$request->input('topic_id'));
            }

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
    
           
            $questions = $questions->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->select('adm_mst_hierarch_tagging.*','sub.name as sub_name','mod.name as mod_name','cha.name as cha_name','top.name as top_name','c.title as c_title')->get();

            //print_r($questions);die;
            $i = $iDisplayStart;
            $status_list = [
            'on' => ['color'=>'green','label'=>'Active'],
            'off' => ['color'=>'red','label'=>'Inactive'],
            ];

            foreach ($questions as $key => $question) {

                $actions = "";
                $view = "";
                $edit ="";
                $delete = "";
                $status = $status_list[$question->status];
                

                  /*$view .='<a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion" href="#" model-data="'.$question->question_id.'">
                   <i class="fa fa-fw fa-eye"></i></a>';
                  $edit .= '<a class="btn btn-primary btn-sm" href="'.route('question.edit',$question->question_id) .'">
                  <i class="glyphicon glyphicon-pencil"></i></a>';

                  $delete .= '<form  method="post" action="'.route('question.delete',$question->question_id).'" data-parsley-validate class="form-horizontal form-label-left">
                   '.csrf_field().' 
                  <button  type="submit" name="submit" value="submit" class="btn btn-danger" onclick="return confirm("Delete This Question..?") ><i class="fa fa-fw fa-trash-o"></i></button>
                  </form>';*/
                

                $records["data"][] = [ 
                  $key+1,
                  $question->c_title,
                  $question->sub_name,

                  $question->mod_name,
                  $question->cha_name,
                  $question->top_name,


                  '<span class="bg-'.$status["color"].' bg-font-'.$status["color"].'">'.$status["label"].'</span>'               
                ];
            }
    
            $records["draw"] = $sEcho;
            $records["recordsTotal"] = $iTotalRecords;
            $records["recordsFiltered"] = $iTotalRecords;
    
           // echo json_encode($records);

           return response()->json($records);
        }
    }

    public function getAjaxDashboard(Request $request)
    {
      if($request->ajax()) 
	  	{
			$column_list = ["1" => 'c_title',"2" => 'sub.name',"3" => 'mod.name',"4" => 'cha.name',"5" => 'top.name',"6" => 'status'];
			$order = (isset($_REQUEST['order']))?$_REQUEST['order'][0]:['column'=>1, 'dir'=>'desc'];
			//if($order['column']==1) $order['column'] = 2; // skip actions column while ordering
			$orderColumn = in_array($order['column'],[0,7,8]) ? '' : $column_list[$order['column']];

			$records = array();
			$records["data"] = array();

			/* 
			* Custom Actions
			*/
			if ($request->input('customActionType') == "group_action") {
				$records["customActionStatus"] = "OK";
				$records["customActionMessage"] = "Group action has been successfully completed. Well done!";
			}
		
			$questions = new HierarchTaggingModel;
			$questions = $questions->leftJoin('courses as c','c.id','adm_mst_hierarch_tagging.courses_id');
			$questions = $questions->leftJoin('adm_mst_subject as sub','adm_mst_hierarch_tagging.subject_id','sub.subject_id');
			$questions = $questions->leftJoin('adm_mst_module as mod','mod.module_id','adm_mst_hierarch_tagging.module_id');
			$questions = $questions->leftJoin('adm_mst_chapter as cha','cha.chapter_id','adm_mst_hierarch_tagging.chapter_id');
			$questions = $questions->leftJoin('adm_mst_topic as top','top.topic_id','adm_mst_hierarch_tagging.topic_id');

			if($request->input('course_id'))
			{
				$questions = $questions->where('adm_mst_hierarch_tagging.courses_id',$request->input('course_id'));
			}
			if($request->input('subject_id'))
			{
				$questions = $questions->where('adm_mst_hierarch_tagging.subject_id',$request->input('subject_id'));
			}

			if($request->input('module_id'))
			{
				$questions = $questions->where('adm_mst_hierarch_tagging.module_id',$request->input('module_id'));
			}
			if($request->input('chapter_id'))
			{
				$questions = $questions->where('adm_mst_hierarch_tagging.chapter_id',$request->input('chapter_id'));
			}
			if($request->input('topic_id'))
			{
				$questions = $questions->where('adm_mst_hierarch_tagging.topic_id',$request->input('topic_id'));
			}
			if($request->input('custom_search'))
			{
				$questions = $questions->where(function($query) use ($request)
				{
				$query->where('c.title', 'like', '%'.$request->input('custom_search').'%')
						->orWhere('sub.name', 'like', '%'.$request->input('custom_search').'%')
						->orWhere('mod.name', 'like', '%'.$request->input('custom_search').'%')
						->orWhere('cha.name', 'like', '%'.$request->input('custom_search').'%')
						->orWhere('top.name', 'like', '%'.$request->input('custom_search').'%');
				});
			}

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
			if(!empty($orderColumn)) {
				$questions = $questions->orderBy($orderColumn, $order['dir']);
			}
			$questions = $questions->limit($iDisplayLength)->offset($iDisplayStart)->select('adm_mst_hierarch_tagging.*','sub.name as sub_name','mod.name as mod_name','cha.name as cha_name','top.name as top_name','c.title as c_title')->get();

			//print_r($questions);die;
			$i = $iDisplayStart;
			$status_list = [
				'on' => ['color'=>'green','label'=>'Active'],
				'off' => ['color'=>'red','label'=>'Inactive'],
			];

			foreach ($questions as $key => $question) {
				$actions = "";
				$view = "";
				$edit ="";
				$delete = "";
				$status = $status_list[$question->status];
					/*$view .='<a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion" href="#" model-data="'.$question->question_id.'">
					<i class="fa fa-fw fa-eye"></i></a>';
					$edit .= '<a class="btn btn-primary btn-sm" href="'.route('question.edit',$question->question_id) .'">
					<i class="glyphicon glyphicon-pencil"></i></a>';

					$delete .= '<form  method="post" action="'.route('question.delete',$question->question_id).'" data-parsley-validate class="form-horizontal form-label-left">
					'.csrf_field().' 
					<button  type="submit" name="submit" value="submit" class="btn btn-danger" onclick="return confirm("Delete This Question..?") ><i class="fa fa-fw fa-trash-o"></i></button>
					</form>';*/
				$records["data"][] = [ 
					$key+1,
					$question->c_title,
					$question->sub_name,

					$question->mod_name,
					$question->cha_name,
					$question->top_name,
					// '<span class="bg-'.$status["color"].' bg-font-'.$status["color"].'">'.$status["label"].'</span>',
          '<span class="bg-font-'.$status["color"].'">'.$status["label"].'</span>',
					'<a class="btn btn-primary btn-sm" href="'.route('hierarchy_tagging.edit',$question->hierarch_tagging_id).'">
					<i class="glyphicon glyphicon-pencil"></i></a><form class="d-inline-flex" method="post" action="'.route('hierarchy_tagging.delete',$question->hierarch_tagging_id).'" data-parsley-validate class="form-horizontal form-label-left"> '.csrf_field().' <button  type="submit" name="submit" value="submit" class="btn btn-danger btn-sm"><i class="fa fa-fw fa-trash-o"></i></button>
          </form>'             
				];
			}
			$records["draw"] = $sEcho;
			$records["recordsTotal"] = $iTotalRecords;
			$records["recordsFiltered"] = $iTotalRecords;
			return response()->json($records);
        }
    }



    /*======  create ======*/
    public function create(Request $request)
    {

      if($request->isMethod('post') || $request->ajax()) {
     
        $validator = Validator::make($request->all(), [
          'course_id'=>'required',
          'subject_id' => 'required',

        ]);

        $chack_array = array();
        $chack_array['courses_id']=$request->course_id;
        $chack_array['subject_id']=$request->subject_id;
        $chack_array['module_id']=$request->module_id;
        $chack_array['chapter_id']=$request->chapter_id;
        $chack_array['topic_id']=$request->topic_id;

         $validator->after(function ($validator) use($chack_array) {

          $allreadyDataExisit =  HierarchTaggingModel::where($chack_array)->where('client_id',Auth::User()->client_id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('custom_dalidation1', 'This Combination allready exisit');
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
            'courses_id'=>$request->course_id,
            'subject_id'=>$request->subject_id,
            'module_id'=>$request->module_id,
            'chapter_id'=>$request->chapter_id,
            'topic_id'=>$request->topic_id,
            'status'=>$request->status ? $request->status : 'on',
            'client_id'=>Auth::User()->id,
            'created_by'=>Auth::User()->id
          ];
          $insertId = HierarchTaggingModel::insertGetId($saveData);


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
              return redirect(Route('hierarchy_tagging.create'));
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

      $this->data['course_option'] = Course::getInfo();

      $this->data['subject_option'] = SubjectModel::getSelectOption();
    
      $this->data['module_option'] = ModuleModel::getSelectOption();
      $this->data['chapter_option'] = ChapterModel::getSelectOption();
      $this->data['topic_option'] = TopicModel::getSelectOption();


      $columnSort = array();
      $columnSort[0] =  [ 'targets' => 0, 'orderable'=> 0 ];
      $columnSort[1] =  [ 'targets' => 1, 'orderable'=> 1 ];
      $columnSort[2] =  [ 'targets' => 2, 'orderable'=> 1 ];
      $columnSort[3] =  [ 'targets' => 3, 'orderable'=> 3 ];
      $columnSort[4] =  [ 'targets' => 4, 'orderable'=> 4 ];

      $columnSort[5] =  [ 'targets' => 5, 'orderable'=> 5 ];
      $columnSort[6] =  [ 'targets' => 6, 'orderable'=> 6 ];





        $this->data['datatable_listing'] = 1;
        $this->data['dt_ordering'] = 1;
        $this->data['order'] =  1;
        $this->data['order_type'] = 'asc';
        $this->data['dt_fixed_columns'] = 1;
        $this->data['dt_ajax_url'] = route('hierarchy_tagging.getAjax');
        $this->data['columnSort'] =  $columnSort;







      return view('admin.hierarchy_tagging.create',$this->data);
    }

    public function edit(Request $request,$id)
    {


      $this->data['per_info'] = HierarchTaggingModel::find($id);


      $this->data['course_option'] = Course::getInfo();
      $this->data['subject_option'] = SubjectModel::getSelectOption();
    
      $this->data['module_option'] = ModuleModel::getSelectOption();
      $this->data['chapter_option'] = ChapterModel::getSelectOption();
      $this->data['topic_option'] = TopicModel::getSelectOption();


      if($request->isMethod('post')) {
        
        $validator = Validator::make($request->all(), [
          'course_id'=>'required',
          'subject_id' => 'required',

        ]);

        $chack_array = array();
        $chack_array['courses_id']=$request->course_id;
        $chack_array['subject_id']=$request->subject_id;
        $chack_array['module_id']=$request->module_id;
        $chack_array['chapter_id']=$request->chapter_id;
        $chack_array['topic_id']=$request->topic_id;

         $validator->after(function ($validator) use($chack_array,$id) {

          $allreadyDataExisit =  HierarchTaggingModel::where($chack_array)->where('client_id',Auth::User()->client_id)->where('hierarch_tagging_id','!=',$id)->count();
         
         if($allreadyDataExisit)
         {
            
            $validator->errors()->add('custom_dalidation1', 'This Combination allready exisit');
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
            'courses_id'=>$request->course_id,
            'subject_id'=>$request->subject_id,
            'module_id'=>$request->module_id,
            'chapter_id'=>$request->chapter_id,
            'topic_id'=>$request->topic_id,
            'status'=>$request->status ? $request->status : 'on',
            'updated_by'=>Auth::User()->id
          ];


          $isUpdate = HierarchTaggingModel::where('hierarch_tagging_id', $id)->update($saveData);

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
      return view('admin.hierarchy_tagging.edit',$this->data);  
    }


    public function delete(Request $request,$id)
    {
      $SubjectModel = HierarchTaggingModel::where('hierarch_tagging_id',$id);
      $value = $SubjectModel->delete();
      return back()->with('delete',trans('flash.DeletedSuccessfully')); 
    }
       
}
