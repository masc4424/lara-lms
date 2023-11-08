<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
Use Auth;
use Redirect;
use DB;
use Validator;
use Session;

class HolidayController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      $this->data['create_btn'] = '<div class="create-btn mt-8">Weekend - Sat, Sun <a href="javascript:void(0);">'. __('adminstaticword.Change').'</a></div>';
      return view('admin.holiday.index', $this->data);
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
        

        return redirect('batch');
    }

}
