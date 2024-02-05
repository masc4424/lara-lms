<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;



use Auth;
use DB;
use Image;
use DataTables;

use Illuminate\Http\Request;

use App\Course;



class PollTeacherController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function addpoll()
    {
        $this->data['title'] = 'Poll';
       // $this->data['custom_js'] = 'course_settings.js';
       // $this->data['tab_content'] = view(view_admin.'.course.tabs.settings', $this->data)->render();
        return view(view_teacher.'.poll.addpoll', $this->data);
    }
    public function polldynamicquestion(Request $request)
    {
        $iq = $request->input('iq');
        $new_qua = '';
        

        $new_qua .='<div class="dynamic_question_wrapper" id="'.$iq.'">';

        $new_qua .='<div class="card mb-4 p-2 h-100 shadow-none border">
          <div class="card-body">
            <div class="col-md-12">
                <button type="button" class="btn btn-outline-light badge bg-label-dark btn-pinned btn-question" aria-label="Close"><i class="ti ti-x ti-xs"></i></button>
                <div class="form-group mb-3">
                  <label class="form-label" for="name">Question <span class="text-danger">*</span></label>
                  <input type="text" name="name" value="" class="form-control" placeholder="Enter Question" required>
                </div>

                <div class="card-header align-items-center px-0">
                  <h5 class="card-action-title mb-0">Options</h5>
                  <input type="text" class="jo" id="jo" name="jo" value="'.$iq.'-2" hidden>
                  <div class="card-action-element">
                    <button class="btn btn-outline-success badge bg-label-success mt-0 btn_add_option" type="button" name="btn_add_option" id="btn_add_option">
                      <i class="ti ti-plus me-1"></i>
                      Add Options
                    </button>';
       // $new_qua .='<button type="button" name="btn_remove_option" id="btn_remove_option" class="btn btn-outline-danger badge bg-label-danger mt-0 btn_remove_option"><i class="ti ti-x ti-xs"></i>Remove Options</button>';
        $new_qua .='</div>
                </div>
                <div id="dynamic_options" class="dynamic_options">
                    <div class="dynamic_options_wrapper" id="optionwrap-'.$iq.'-1">                      
                      <div class="form-group mt-2">
                        <label class="form-label" for="name">Options <span class="option-sl">1</span> <span class="text-danger">*</span></label>
                            <input type="text" name="options[]" value="" class="form-control" placeholder="Enter Options" required>                        
                      </div>
                    </div>
                    <div class="dynamic_options_wrapper" id="optionwrap-'.$iq.'-2">                      
                      <div class="form-group mt-2">
                        <label class="form-label" for="name">Options <span class="option-sl">2</span> <span class="text-danger">*</span></label>
                            <input type="text" name="options[]" value="" class="form-control" placeholder="Enter Options" required>                        
                      </div>
                    </div>
                </div>

            </div>

            <div class="mb-0 mt-4">
                <label class="switch switch-primary">
                  <input type="checkbox" class="switch-input" name="allow_multiple_answers[]">
                  <span class="switch-toggle-slider">
                    <span class="switch-on"></span>
                    <span class="switch-off"></span>
                  </span>
                  <span class="switch-label">Allow multiple answers</span>
                </label>
              </div>

          </div>
        </div>';
                $new_qua .='</div>';

        echo $new_qua;

    }
    public function polldynamicoptions(Request $request)
    {
        $jo = $request->input('jo');
        $new_qua = '';
        $ot = $request->input('ot');
        $option_sl_val = $request->input('option_sl_val');
        $option_sl_val_new = $option_sl_val + 1;
        

        $new_qua .='<div class="dynamic_options_wrapper" id="optionwrap-'.$jo.'">';
        //$new_qua .='<input type="text" class="jo" name="jo">';
        $new_qua .='<div class="form-group mb-3 mt-2 row">
                        <label class="form-label" for="name">Options <span class="option-sl">'.$option_sl_val_new.'</span> <span class="text-danger">*</span></label>
                        <div class="col-sm-11 col-md-11">
                            <input type="text" name="options[]" value="" class="form-control" placeholder="Enter Options" required>
                        </div>
                        <div class="col-sm-1 col-md-1 mt-1">
                            <button type="button" id="optionsbutton-'.$jo.'" class="btn btn-outline-danger badge bg-label-danger mt-0 float-end btn-options" aria-label="Close"><i class="ti ti-x ti-xs"></i></button>
                        </div>
                      </div>';
                $new_qua .='</div>';

        echo $new_qua;

    }
    public function pollsettings()
    {
        $this->data['title'] = 'Poll Settings';
       // $this->data['custom_js'] = 'course_settings.js';
       // $this->data['tab_content'] = view(view_admin.'.course.tabs.settings', $this->data)->render();
        return view(view_teacher.'.poll.pollsettings', $this->data);
    }
    public function pollquestion()
    {
        $this->data['title'] = 'Poll Question';
       // $this->data['custom_js'] = 'course_settings.js';
       // $this->data['tab_content'] = view(view_admin.'.course.tabs.settings', $this->data)->render();
        return view(view_teacher.'.poll.pollquestion', $this->data);
    }
    public function pollquestionDetails()
    {
        $this->data['title'] = 'Poll Question';
       // $this->data['custom_js'] = 'course_settings.js';
       // $this->data['tab_content'] = view(view_admin.'.course.tabs.settings', $this->data)->render();
        return view(view_teacher.'.poll.pollquestiondetails', $this->data);
    }

}