<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Batch;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\Course;
use App\BatchAllowedCourses;
use App\TermType;
use App\User;
Use App\BundleCourse;
Use Auth;
use Redirect;
use DB;
use App\Cart;
use File;
use Image;
use Validator;
use Session;
use App\Models\ActivityLog;
class BatchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->data['course'] = Batch::get();
        $this->data['create_btn'] = '<div class="create-btn pull-right"><a href="'.url('batch/create').'" class="btn btn-primary" title="'.__('adminstaticword.Add').' '.__('adminstaticword.Batch').'"><i class="fa fa-plus"></i> '. __('adminstaticword.Add').' '. __('adminstaticword.Batch').'</a></div>';
        return view('admin.batch.index', $this->data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $academic_structure_group = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $term_types = TermType::get();
        return view('admin.batch.create', compact('academic_structure_group', 'term_types'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $required = [
            'title' => 'required',
            'academic_group_id' => 'required',
            'academic_struct_id' => 'required',
            'start_date' => 'required',
            'end_date' => 'required'
        ];
        $validator = Validator::make($request->all(),$required);
        if($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors());
        } else {
            
            DB::beginTransaction();

            try {
                $input = $request->all();
                $input['start_datetime'] = date('Y-m-d', strtotime($request->start_date)).' 00:00:00';
                $input['end_datetime'] = date('Y-m-d', strtotime($request->end_date)).' 11:59:59';
                $diff = strtotime($request->end_date) - strtotime($request->start_date);
                $input['duration'] = (int)round($diff / 86400);  
                $input['client_id'] = Auth::User()->client_id;
                $input['created_by'] = Auth::User()->id;
                $data = Batch::create($input); 
                if($file = $request->file('preview_image')) 
                {
                    $path = 'images/batch/';
                    if(!file_exists(public_path().'/'.$path)) {
                        $path = 'images/batch/';
                        File::makeDirectory(public_path().'/'.$path,0777,true);
                    }   
                    $optimizeImage = Image::make($file);
                    $optimizePath = public_path().'/images/batch/';
                    $image = time().$file->getClientOriginalName();
                    $optimizeImage->save($optimizePath.$image, 72);
                    $data->preview_image = $image;
                }
                $slug = str_slug($request->title,'-');
                $data->slug = $slug;
                $data->save();
                $insertId = $data->id;
                ActivityLog::create_activity_log('create', 'Batch', $insertId);

                DB::commit();
                Session::flash('success',trans('flash.AddedSuccessfully'));
                return redirect('batch');

            } catch(Exception $e) {

                DB::rollback(); 
                return back();

            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $cor = Batch::find($id);
        $academic_structure_group = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $academic_structure = AcademicStructModel::get_structures(Auth::user()->client_id,$cor->academic_group_id);
        $term_types = TermType::get();
        return view('admin.batch.edit', compact('cor', 'academic_structure_group', 'academic_structure', 'term_types'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $required = [
            'title' => 'required',
            'academic_group_id' => 'required',
            'academic_struct_id' => 'required',
            'start_date' => 'required',
            'end_date' => 'required'
        ];
        $validator = Validator::make($request->all(),$required);
        if($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors());
        } else {
            DB::beginTransaction();
            try {
                $batch = Batch::findOrFail($id);
                $input = $request->all();
                $input['start_datetime'] = date('Y-m-d', strtotime($request->start_date)).' 00:00:00';
                $input['end_datetime'] = date('Y-m-d', strtotime($request->end_date)).' 11:59:59';
                $diff = strtotime($request->end_date) - strtotime($request->start_date);
                $input['duration'] = (int)round($diff / 86400);
                $input['updated_by'] = Auth::User()->id;

                if ($file = $request->file('image')) {
                    if($batch->preview_image != null) {
                      $content = @file_get_contents(public_path().'/images/batch/'.$batch->preview_image);
                      if ($content) {
                        unlink(public_path().'/images/batch/'.$batch->preview_image);
                      }
                    }
                    $optimizeImage = Image::make($file);
                    $optimizePath = public_path().'/images/batch/';
                    $image = time().$file->getClientOriginalName();
                    $optimizeImage->save($optimizePath.$image, 72);
                    $input['preview_image'] = $image;
                }
                $slug = str_slug($input['title'],'-');
                $input['slug'] = $slug;
                $batch->update($input);
                ActivityLog::create_activity_log('update', 'Batch', $id);

                DB::commit();
                Session::flash('success',trans('flash.UpdatedSuccessfully'));
                return redirect('batch');

            } catch(Exception $e) {

                DB::rollback(); 
                return back();

            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $course = Batch::find($id);

        
        if ($course->preview_image != null)
        {
              
            $image_file = @file_get_contents(public_path().'/images/batch/'.$course->preview_image);

            if($image_file)
            {
              unlink(public_path().'/images/batch/'.$course->preview_image);
            }
        } 

        $value = $course->delete();
        ActivityLog::create_activity_log('delete', 'Batch', $id);


        return redirect('batch');
    }

    public function detailpage(Request $request, $id)
    {
        $batch = Batch::where('id', $id)->first();

        foreach($batch->allowed_users as $enrolled)
        {
            if(Auth::check()){

                if(Auth::user()->id == $enrolled){

                    return view('front.batch_detail', compact('batch'));
                }
                else{

                    return back()->with('delete', trans('flash.UnauthorizedAction'));

                }
            }
            else{

            return Redirect::route('login')->withInput()->with('delete', trans('flash.PleaseLogin'));

            }

        }
        
    }

    public function batchcart(Request $request, $id)
    {
        $batchs = Batch::where('id', $id)->first();

        Cart::where('user_id', Auth::User()->id)->delete();


        foreach ($batchs->allowed_courses as $course_id) {

            $course = Course::where('id', $course_id)->first();

            if($course->type == '1')
            {

                DB::table('carts')->insert(
                    array(
                        'user_id' => Auth::User()->id,
                        'course_id' => $course->id,
                        'category_id' => $course->category_id,
                        'price' => $course->price,
                        'offer_price' => $course->discount_price,
                        'created_at'  => \Carbon\Carbon::now()->toDateTimeString(),
                        'updated_at'  => \Carbon\Carbon::now()->toDateTimeString()

                    )
                );
                
            }
            else{

                DB::table('orders')->insert(
                    array(
                        'user_id' => Auth::User()->id,
                        'instructor_id' => $course->user_id,
                        'course_id' => $course->id,
                        'total_amount' => 'Free',
                        'created_at'  => \Carbon\Carbon::now()->toDateTimeString(),
                    )
                );
            }
        }


        return back()->with('success', trans('flash.CartAdded'));
    }
}
