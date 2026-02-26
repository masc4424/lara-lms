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

use App\QuestionModel;

use App\QuestionDifficultyModel;
use App\CourseQuestionDifficultyModel;


class AjaxController extends Controller
{
    /* Add Question */
    public function getMCQQuestionTemplate(Request $request)
    {
        $question_type = $request->input('question_type_id');
        $new_qua = '';

        $question_difficulty_option = QuestionDifficultyModel::getInfo();
        $course_list = Course::getInfo();

       



        switch($question_type)
        {

            /*MCQ*/
            case(1):

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

                $new_qua .='<a data-toggle="modal" data-target="#myModalJ" href="#" id="today_add_qustion" class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> Today Add Question</a>';

                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor1" name="question_txt" rows="2"    class="form-control editor1 clear_txt" placeholder=""></textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_hint" rows="2"  class="form-control clear_txt" placeholder=" "></textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';
                $new_qua .= '<br>';



                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question') .' '. __('adminstaticword.option') .'</h3>';




                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i" id="i" value="4">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="dynamic_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.option').'</th>';
                $new_qua .='<th>'. __('adminstaticword.is_correct'). '</th>';

                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="radio"  name="is_correct[]" module-data=1  value="on" class="clear_opt is_correct_redio">';

                $new_qua .='</td>';
                $new_qua .='</tr>';



                $new_qua .='<tr>';
                $new_qua .='<td>2</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="radio"  name="is_correct[]" module-data=2 value="on" class="clear_opt is_correct_redio">';
                $new_qua .='</td>';
                $new_qua .='</tr>';

                $new_qua .='<tr>';
                $new_qua .='<td>3</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder="" /></td>';
                $new_qua .='<td>';

                $new_qua .='<input type="radio"  name="is_correct[]" module-data=3 value="on" class="clear_opt is_correct_redio">';

                $new_qua .='</td>';
                $new_qua .='</tr>';


                $new_qua .='<tr>';
                $new_qua .='<td>4</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';

                $new_qua .='<input type="radio"  name="is_correct[]" module-data=4 value="on" class="clear_opt is_correct_redio">';

                $new_qua .='</td>';
                $new_qua .='</tr>';
                $new_qua .='</tbody>';
                $new_qua .='</table>';

                $new_qua .='<input type="hidden" name="is_correct_mcq" id="is_correct_mcq" value="">';

                $new_qua .='</div>';




                /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="1">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';

                $new_qua .='<th>'. __('adminstaticword.Subject').'</th>';
                $new_qua .='<th>'. __('adminstaticword.module').'</th>';
                $new_qua .='<th>'. __('adminstaticword.chapter').'</th>';
                $new_qua .='<th>'. __('adminstaticword.Topic').'</th>';

                $new_qua .='<th>'. __('adminstaticword.difficulty').' '.__('adminstaticword.level') . '</th>';
                $new_qua .='</tr>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';




                /* Hierarchy Structure */
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                 $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                 $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                 $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                /*  End */



                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';

                foreach($question_difficulty_option as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';


                $new_qua .='</td>';
                $new_qua .='</tr>';
                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';
            
                break;

            /* Multicorrect */        
            case(2):
                

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

                $new_qua .='<a data-toggle="modal" data-target="#myModalJ" href="#" id="today_add_qustion" class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> Today Add Question</a>';

                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor1" name="question_txt" rows="2"  class="form-control clear_txt" placeholder=""></textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_hint" rows="2"  class="form-control clear_txt" placeholder=" "></textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';
                $new_qua .= '<br>';



                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question') .' '. __('adminstaticword.option') .'</h3>';

                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i" id="i" value="4">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="dynamic_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.option').'</th>';
                $new_qua .='<th>'. __('adminstaticword.is_correct'). '</th>';

                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td><input value="" required name="option[1]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="checkbox"  name="is_correct[1]" value="on" class="clear_opt" >';

                $new_qua .='</td>';
                $new_qua .='</tr>';



                $new_qua .='<tr>';
                $new_qua .='<td>2</td>';
                $new_qua .='<td><input value="" required name="option[2]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="checkbox"  name="is_correct[2]" value="on" class="clear_opt">';
                $new_qua .='</td>';
                $new_qua .='</tr>';

                $new_qua .='<tr>';
                $new_qua .='<td>3</td>';
                $new_qua .='<td><input value="" required name="option[3]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';

                $new_qua .='<input type="checkbox"  name="is_correct[3]" value="on" class="clear_opt">';

                $new_qua .='</td>';
                $new_qua .='</tr>';


                $new_qua .='<tr>';
                $new_qua .='<td>4</td>';
                $new_qua .='<td><input value="" required name="option[4]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';

                $new_qua .='<input type="checkbox"  name="is_correct[4]" value="on" class="clear_opt">';

                $new_qua .='</td>';
                $new_qua .='</tr>';
                $new_qua .='</tbody>';
                $new_qua .='</table>';

                $new_qua .='</div>';



                /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="1">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';
                $new_qua .='<th>'. __('adminstaticword.difficulty').__('adminstaticword.level') . '</th>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';
                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';

                foreach($question_difficulty_option as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';


                $new_qua .='</td>';
                $new_qua .='</tr>';
                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';
                break;

            /* Matching */
            
            case(3):
                

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

                $new_qua .='<a data-toggle="modal" data-target="#myModalJ" href="#" id="today_add_qustion" class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> Today Add Question</a>';

                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor1" name="question_txt" rows="2"  class="form-control clear_txt" placeholder=""></textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_hint" rows="2"  class="form-control clear_txt" placeholder=" "></textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';
                $new_qua .= '<br>';



                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.Matching') .' '. __('adminstaticword.option') .'</h3>';

                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i" id="i" value="4">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua_match" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua_match" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="matching_option" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.LeftColumnValue').'</th>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.RightColumnValue'). '</th>';
                

                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td><input value="" required name="loption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>'.NUMTOALPHACAP[1].'</td>';
                $new_qua .='<td><input value="" required name="roption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';

           

                $new_qua .='</tr>';



                $new_qua .='<tr>';
                $new_qua .='<td>2</td>';
                $new_qua .='<td><input value="" required name="loption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';

                $new_qua .='<td>'.NUMTOALPHACAP[2].'</td>';

                $new_qua .='<td><input value="" required name="roption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';

                $new_qua .='</tr>';




                $new_qua .='<tr>';
                $new_qua .='<td>3</td>';
                $new_qua .='<td><input value="" required name="loption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>'.NUMTOALPHACAP[3].'</td>';

                $new_qua .='<td><input value="" required name="roption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';

                $new_qua .='</tr>';


                $new_qua .='<tr>';
                $new_qua .='<td>4</td>';
                $new_qua .='<td><input value="" required name="loption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>'.NUMTOALPHACAP[4].'</td>';

                $new_qua .='<td><input value="" required name="roption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';

                
                $new_qua .='</tr>';
                $new_qua .='</tbody>';
                $new_qua .='</table>';

                $new_qua .='</div>';



                $new_qua .='<br>';

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.Answer') .' '. __('adminstaticword.option') .'</h3>';

                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_match" id="i_match" value="4">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="dynamic_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.option').'</th>';
                $new_qua .='<th>'. __('adminstaticword.is_correct'). '</th>';

                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="radio"  name="is_correct[]" module-data=1  value="on" class="clear_opt is_correct_redio">';

                $new_qua .='</td>';
                $new_qua .='</tr>';



                $new_qua .='<tr>';
                $new_qua .='<td>2</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="radio"  name="is_correct[]" module-data=2 value="on" class="clear_opt is_correct_redio">';
                $new_qua .='</td>';
                $new_qua .='</tr>';

                $new_qua .='<tr>';
                $new_qua .='<td>3</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder="" /></td>';
                $new_qua .='<td>';

                $new_qua .='<input type="radio"  name="is_correct[]" module-data=3 value="on" class="clear_opt is_correct_redio">';

                $new_qua .='</td>';
                $new_qua .='</tr>';


                $new_qua .='<tr>';
                $new_qua .='<td>4</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';

                $new_qua .='<input type="radio"  name="is_correct[]" module-data=4 value="on" class="clear_opt is_correct_redio">';

                $new_qua .='</td>';
                $new_qua .='</tr>';
                $new_qua .='</tbody>';
                $new_qua .='</table>';

                $new_qua .='<input type="hidden" name="is_correct_mcq" id="is_correct_mcq" value="">';


                $new_qua .='</div>';



                /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="1">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';
                $new_qua .='<th>'. __('adminstaticword.difficulty').__('adminstaticword.level') . '</th>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';
                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';

                foreach($question_difficulty_option as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';


                $new_qua .='</td>';
                $new_qua .='</tr>';
                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';








                break;    

            /* Paragraph */

            case(4):

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

                $new_qua .='<a data-toggle="modal" data-target="#myModalJ" href="#" id="today_add_qustion" class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> Today Add Question</a>';

                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';

                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-12">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.paragraph').':</label>';
                $new_qua .= '<textarea id="editor1" name="paragraph_txt" rows="2"  class="form-control" placeholder=""></textarea>';
                
                $new_qua .= '</div>';
                $new_qua .= '</div>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_txt" rows="2"  class="form-control clear_txt" placeholder=""></textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea name="question_hint" rows="2"  class="form-control clear_txt" placeholder=" "></textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';
                $new_qua .= '<br>';



                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question') .' '. __('adminstaticword.option') .'</h3>';

                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i" id="i" value="4">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="dynamic_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.option').'</th>';
                $new_qua .='<th>'. __('adminstaticword.is_correct'). '</th>';

                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="radio"  name="is_correct[]" module-data=1  value="on" class="clear_opt is_correct_redio">';

                $new_qua .='</td>';
                $new_qua .='</tr>';



                $new_qua .='<tr>';
                $new_qua .='<td>2</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="radio"  name="is_correct[]" module-data=2 value="on" class="clear_opt is_correct_redio">';
                $new_qua .='</td>';
                $new_qua .='</tr>';

                $new_qua .='<tr>';
                $new_qua .='<td>3</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder="" /></td>';
                $new_qua .='<td>';

                $new_qua .='<input type="radio"  name="is_correct[]" module-data=3 value="on" class="clear_opt is_correct_redio">';

                $new_qua .='</td>';
                $new_qua .='</tr>';


                $new_qua .='<tr>';
                $new_qua .='<td>4</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';

                $new_qua .='<input type="radio"  name="is_correct[]" module-data=4 value="on" class="clear_opt is_correct_redio">';

                $new_qua .='</td>';
                $new_qua .='</tr>';
                $new_qua .='</tbody>';
                $new_qua .='</table>';

                $new_qua .='<input type="hidden" name="is_correct_mcq" id="is_correct_mcq" value="">';


                $new_qua .='</div>';



                /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="1">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';
                $new_qua .='<th>'. __('adminstaticword.difficulty').__('adminstaticword.level') . '</th>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';
                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';

                foreach($question_difficulty_option as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';


                $new_qua .='</td>';
                $new_qua .='</tr>';
                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';
            
                break;    

            /*Single Words*/
            case(5):

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

                $new_qua .='<a data-toggle="modal" data-target="#myModalJ" href="#" id="today_add_qustion" class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> Today Add Question</a>';

                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor1" name="question_txt" rows="2"  class="form-control clear_txt" placeholder=""></textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_hint" rows="2"  class="form-control clear_txt" placeholder=" "></textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';
                $new_qua .= '<br>';



                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question') .' '. __('adminstaticword.option') .'</h3>';

                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i" id="i" value="1">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="dynamic_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.option').'</th>';
        

                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                
                $new_qua .='</tr>';

                $new_qua .='</tbody>';
                $new_qua .='</table>';

                $new_qua .='<input type="hidden" name="is_correct_mcq" id="is_correct_mcq" value="">';


                $new_qua .='</div>';


                /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="1">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';
                $new_qua .='<th>'. __('adminstaticword.difficulty').__('adminstaticword.level') . '</th>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';
                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';

                foreach($question_difficulty_option as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';


                $new_qua .='</td>';
                $new_qua .='</tr>';
                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';
            
                break;    

            /*Descriptive*/
            case(6):

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

                $new_qua .='<a data-toggle="modal" data-target="#myModalJ" href="#" id="today_add_qustion" class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> Today Add Question</a>';

                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor1" name="question_txt" rows="2"  class="form-control clear_txt" placeholder=""></textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_hint" rows="2"  class="form-control clear_txt" placeholder=" "></textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';




                /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="1">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';
                $new_qua .='<th>'. __('adminstaticword.difficulty').__('adminstaticword.level') . '</th>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $new_qua .='<tr>';
                $new_qua .='<td>1</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';
                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';

                foreach($question_difficulty_option as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';


                $new_qua .='</td>';
                $new_qua .='</tr>';
                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';
                
                $new_qua .= '<br>';

            
                break;    
        

        }

    
        echo $new_qua;
    }





    /* Edit Question */
    public function getMCQQuestionEditTemplate(Request $request,$question_id)
    {

        $question_type = $request->input('question_type_id');
        $question_id = $question_id;
        $question_header = QuestionModel::getInfo($question_id);
        
        $question_array = QuestionModel::getQuestionDetails($question_id,$question_header->question_type_id)[0];

        $question_difficulty_option = QuestionDifficultyModel::getInfo();
        $course_list = Course::getInfo();
        $course_difficalty_count = CourseQuestionDifficultyModel::where('question_id',$question_id)->count();
        $course_difficalty = CourseQuestionDifficultyModel::where('question_id',$question_id)->get();


        $new_qua = '';
        $position_pf_correct_ans = '';

        switch($question_type)
        {
           
            /*MCQ*/
            case(1):

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

              

                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor1" name="question_txt" rows="2"   class="form-control clear_txt" placeholder="sdsasda">'.$question_header->question_txt.'</textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_hint" rows="2"  class="form-control clear_txt" placeholder=" ">'.$question_header->question_hint_txt.'</textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';
                $new_qua .= '<br>';



                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question') .' '. __('adminstaticword.option') .'</h3>';

                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i" id="i" value="'.$question_array->maxoption.'">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="dynamic_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.option').'</th>';
                $new_qua .='<th>'. __('adminstaticword.is_correct'). '</th>';

                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $option_number = 0;
                for($i=1;$i <= $question_array->maxoption;$i++)
                {
                    $option_number = $option_number + 1;
                    $option = 'option_'.$option_number;
                    $courrect = 'courrect_'.$option_number;
                  
                    $new_qua .='<tr>';
                 
                    $new_qua .='<td>'.$i.'</td>';
                    $new_qua .='<td><input value="'.$question_array->$option.'" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                    $new_qua .='<td>';
                    $is_select = '';
                    if($question_array->$courrect == 'on')
                    {
                        $is_select = 'checked';
                        $position_pf_correct_ans = $i;
                    }
                    $new_qua .='<input type="radio"  name="is_correct[]" module-data='.$i.'  value="on" class="clear_opt is_correct_redio" '.$is_select.'>';

                    $new_qua .='</td>';
                    $new_qua .='</tr>';
                }  



                $new_qua .='</tbody>';
                $new_qua .='</table>';

                $new_qua .='<input type="hidden" name="is_correct_mcq" id="is_correct_mcq" value="'.$position_pf_correct_ans.'">';


                $new_qua .='</div>';




                /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="'.$course_difficalty_count.'">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';


                $new_qua .='<th>'. __('adminstaticword.Subject').'</th>';
                $new_qua .='<th>'. __('adminstaticword.module').'</th>';
                $new_qua .='<th>'. __('adminstaticword.chapter').'</th>';
                $new_qua .='<th>'. __('adminstaticword.Topic').'</th>';

                $new_qua .='<th>'. __('adminstaticword.difficulty').__('adminstaticword.level') . '</th>';
                $new_qua .='</tr>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';






                foreach ($course_difficalty as $course_difficalty_key => $course_difficalty_value) {
                    
               


                $new_qua .='<tr>';
                $new_qua .='<td>'.($course_difficalty_key+1).'</td>';



                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                /* Hierarchy Structure */


                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';



                /* End Hierarchy Structure */
                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';



                foreach($question_difficulty_option as $key=>$value)
                {
                   
                    $is_select = '';
                    if($course_difficalty_value->question_difficulty_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';

                }

                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';
            
                break;

            /* Multicorrect */        
            case(2):
                

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

               

                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor1" name="question_txt" rows="2"  class="form-control clear_txt" placeholder="">'.$question_header->question_txt.'</textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_hint" rows="2"  class="form-control clear_txt" placeholder=" ">'.$question_header->question_hint_txt.'</textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';
                $new_qua .= '<br>';



                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question') .' '. __('adminstaticword.option') .'</h3>';

                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i" id="i" value="'.$question_array->maxoption.'">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="dynamic_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.option').'</th>';
                $new_qua .='<th>'. __('adminstaticword.is_correct'). '</th>';

                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $option_number = 0;
                for($i=1;$i <= $question_array->maxoption;$i++)
                {

                $option_number = $option_number + 1;
                $option = 'option_'.$option_number;
                $courrect = 'courrect_'.$option_number;

                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><input value="'.$question_array->$option.'" required name="option['.$i.']" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';

                $is_select = '';
                if($question_array->$courrect == 'on')
                {
                     $is_select = 'checked';
                }

                $new_qua .='<input type="checkbox"  name="is_correct['.$i.']" value="on" class="clear_opt" '.$is_select.'>';

                $new_qua .='</td>';
                $new_qua .='</tr>';
                }

                $new_qua .='</tbody>';
                $new_qua .='</table>';

                $new_qua .='</div>';
                


                /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="'.$course_difficalty_count.'">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';

                $new_qua .='<th>'. __('adminstaticword.Subject').'</th>';
                $new_qua .='<th>'. __('adminstaticword.module').'</th>';
                $new_qua .='<th>'. __('adminstaticword.chapter').'</th>';
                $new_qua .='<th>'. __('adminstaticword.Topic').'</th>';


                $new_qua .='<th>'. __('adminstaticword.difficulty').' '.__('adminstaticword.level') . '</th>';

                $new_qua .='</tr>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';






                foreach ($course_difficalty as $course_difficalty_key => $course_difficalty_value) {
                    
               


                $new_qua .='<tr>';
                $new_qua .='<td>'.($course_difficalty_key+1).'</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';


                /* Hierarchy Structure */


                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';



                /* End Hierarchy Structure */



                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';



                foreach($question_difficulty_option as $key=>$value)
                {
                   
                    $is_select = '';
                    if($course_difficalty_value->question_difficulty_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';

                }

                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';
            
                break;

            /* Matching */
            
            case(3):
                

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

               

                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor1" name="question_txt" rows="2"  class="form-control clear_txt" placeholder="">'.$question_header->question_txt.'</textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_hint" rows="2"  class="form-control clear_txt" placeholder=" ">'.$question_header->question_hint_txt.'</textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';
                $new_qua .= '<br>';



                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.Matching') .' '. __('adminstaticword.option') .'</h3>';

                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i" id="i" value="'.count($question_array["matching_option"]).'">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua_match" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua_match" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="matching_option" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.LeftColumnValue').'</th>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.RightColumnValue'). '</th>';
                

                $new_qua .='</thead>';
                $new_qua .='<tbody>';


                foreach ($question_array["matching_option"] as $match_key => $match_value) {
                    # code...
                

                $new_qua .='<tr>';
                $new_qua .='<td>'.$match_value->sequence_number.'</td>';
                $new_qua .='<td><input value="'.$match_value->left_option.'" required name="loption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>'.NUMTOALPHACAP[$match_value->sequence_number].'</td>';
                $new_qua .='<td><input value="'.$match_value->right_option.'" required name="roption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='</tr>';

                }



                $new_qua .='</tbody>';
                $new_qua .='</table>';

                $new_qua .='</div>';



                $new_qua .='<br>';

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.Answer') .' '. __('adminstaticword.option') .'</h3>';

                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_match" id="i_match" value="'. $question_array["qution_option"]->maxoption.'">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="dynamic_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.option').'</th>';
                $new_qua .='<th>'. __('adminstaticword.is_correct'). '</th>';

                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                
                $option_number = 0;
                for($i=1;$i <= $question_array['qution_option']->maxoption;$i++)
                {
                    $option_number = $option_number + 1;
                    $option = 'option_'.$option_number;
                    $courrect = 'courrect_'.$option_number;
                  

                    $new_qua .='<tr>';
                    $new_qua .='<td>'.$i.'</td>';
                    $new_qua .='<td><input value="'.$question_array['qution_option']->$option.'" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                    $new_qua .='<td>';

                    $is_select = '';
                    if($question_array['qution_option']->$courrect == 'on')
                    {
                        $is_select = 'checked';
                        $position_pf_correct_ans = $i;
                    }
                    $new_qua .='<input type="radio"  name="is_correct[]" module-data='.$i.'  value="on" class="clear_opt is_correct_redio" '.$is_select.'>';
                    $new_qua .='</td>';
                    $new_qua .='</tr>';
                }


                $new_qua .='</tbody>';
                $new_qua .='</table>';

                $new_qua .='<input type="hidden" name="is_correct_mcq" id="is_correct_mcq" value="'.$position_pf_correct_ans.'">';


                $new_qua .='</div>';








               /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="'.$course_difficalty_count.'">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';

                $new_qua .='<th>'. __('adminstaticword.Subject').'</th>';
                $new_qua .='<th>'. __('adminstaticword.module').'</th>';
                $new_qua .='<th>'. __('adminstaticword.chapter').'</th>';
                $new_qua .='<th>'. __('adminstaticword.Topic').'</th>';


                $new_qua .='<th>'. __('adminstaticword.difficulty').' '.__('adminstaticword.level') . '</th>';

                $new_qua .='</tr>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';






                foreach ($course_difficalty as $course_difficalty_key => $course_difficalty_value) {
                    
               


                $new_qua .='<tr>';
                $new_qua .='<td>'.($course_difficalty_key+1).'</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';


                /* Hierarchy Structure */


                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';



                /* End Hierarchy Structure */



                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';



                foreach($question_difficulty_option as $key=>$value)
                {
                   
                    $is_select = '';
                    if($course_difficalty_value->question_difficulty_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';

                }

                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';
            
                break; 

            /* Paragraph */

            case(4):

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

                
                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';

                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-12">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.paragraph').':</label>';
                $new_qua .= '<textarea id="editor1" name="paragraph_txt" rows="2"  class="form-control" placeholder="">'.$question_array->contain.'</textarea>';
                
                $new_qua .= '</div>';
                $new_qua .= '</div>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_txt" rows="2"  class="form-control clear_txt" placeholder="">'.$question_header->question_txt.'</textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea name="question_hint" rows="2"  class="form-control clear_txt" placeholder=" ">'.$question_header->question_hint_txt.'</textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';
                $new_qua .= '<br>';



                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question') .' '. __('adminstaticword.option') .'</h3>';

                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i" id="i" value="'.$question_array->maxoption.'">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="dynamic_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.option').'</th>';
                $new_qua .='<th>'. __('adminstaticword.is_correct'). '</th>';

                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $option_number = 0;
                for($i=1;$i <= $question_array->maxoption;$i++)
                {
                    $option_number = $option_number + 1;
                    $option = 'option_'.$option_number;
                    $courrect = 'courrect_'.$option_number;

                    $new_qua .='<tr>';
                    $new_qua .='<td>'.$i.'</td>';
                    $new_qua .='<td><input value="'.$question_array->$option.'" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                    $new_qua .='<td>';

                    $is_select = '';
                    if($question_array->$courrect == 'on')
                    {
                        $is_select = 'checked';
                        $position_pf_correct_ans = $i;
                    }

                    $new_qua .='<input type="radio"  name="is_correct[]" module-data='.$i.'  value="on" class="clear_opt is_correct_redio" '.$is_select.' >';

                    $new_qua .='</td>';
                    $new_qua .='</tr>';
                }    


                $new_qua .='</tbody>';
                $new_qua .='</table>';

                $new_qua .='<input type="hidden" name="is_correct_mcq" id="is_correct_mcq" value="'.$position_pf_correct_ans.'">';


                $new_qua .='</div>';
            
               /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="'.$course_difficalty_count.'">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';

                $new_qua .='<th>'. __('adminstaticword.Subject').'</th>';
                $new_qua .='<th>'. __('adminstaticword.module').'</th>';
                $new_qua .='<th>'. __('adminstaticword.chapter').'</th>';
                $new_qua .='<th>'. __('adminstaticword.Topic').'</th>';


                $new_qua .='<th>'. __('adminstaticword.difficulty').' '.__('adminstaticword.level') . '</th>';

                $new_qua .='</tr>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';






                foreach ($course_difficalty as $course_difficalty_key => $course_difficalty_value) {
                    
               


                $new_qua .='<tr>';
                $new_qua .='<td>'.($course_difficalty_key+1).'</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';


                /* Hierarchy Structure */


                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';



                /* End Hierarchy Structure */



                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';



                foreach($question_difficulty_option as $key=>$value)
                {
                   
                    $is_select = '';
                    if($course_difficalty_value->question_difficulty_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';

                }

                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';
            
                break;   

            /*Single Words*/
            case(5):

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

                

                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor1" id="editor1"name="question_txt" rows="2"  class="form-control clear_txt" placeholder="">'.$question_header->question_txt.'</textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_hint" rows="2"  class="form-control clear_txt" placeholder=" ">'.$question_header->question_hint_txt.'</textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';
                $new_qua .= '<br>';



                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question') .' '. __('adminstaticword.option') .'</h3>';

                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i" id="i" value="'.$question_array->maxoption.'">';
                $new_qua .='<input type="button" name="btn_rem" value="Remove Option" id="rem_qua" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add" value="Add More Option" id="add_qua" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="dynamic_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.option').'</th>';
        

                $new_qua .='</thead>';
                $new_qua .='<tbody>';

                $option_number = 0;
                for($i=1;$i <= $question_array->maxoption;$i++)
                {
                    $option_number = $option_number + 1;
                    $option = 'option_'.$option_number;
                    $courrect = 'courrect_'.$option_number;

                    $new_qua .='<tr>';
                    $new_qua .='<td>'.$i.'</td>';
                    $new_qua .='<td><input value="'.$question_array->$option.'" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                    
                    $new_qua .='</tr>';
                }

                $new_qua .='</tbody>';
                $new_qua .='</table>';

               


                $new_qua .='</div>';
            
                /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="'.$course_difficalty_count.'">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';

                $new_qua .='<th>'. __('adminstaticword.Subject').'</th>';
                $new_qua .='<th>'. __('adminstaticword.module').'</th>';
                $new_qua .='<th>'. __('adminstaticword.chapter').'</th>';
                $new_qua .='<th>'. __('adminstaticword.Topic').'</th>';


                $new_qua .='<th>'. __('adminstaticword.difficulty').' '.__('adminstaticword.level') . '</th>';

                $new_qua .='</tr>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';






                foreach ($course_difficalty as $course_difficalty_key => $course_difficalty_value) {
                    
               


                $new_qua .='<tr>';
                $new_qua .='<td>'.($course_difficalty_key+1).'</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';


                /* Hierarchy Structure */


                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';



                /* End Hierarchy Structure */



                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';



                foreach($question_difficulty_option as $key=>$value)
                {
                   
                    $is_select = '';
                    if($course_difficalty_value->question_difficulty_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';

                }

                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';
            
                break;   

            /*Descriptive*/
            case(6):

                $new_qua .= '<div class="row">';
                $new_qua .='<div class="btn pull-right">';

               
                $new_qua .='</div>';
                $new_qua .='</div>';
                $new_qua .='<br>';



                $new_qua .= '<div class="row">';
                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
                $new_qua .= '<textarea id="editor1" name="question_txt" rows="2"  class="form-control clear_txt" placeholder="">'.$question_header->question_txt.'</textarea>';
                $new_qua .= '</div>';

                $new_qua .= '<div class="col-md-6">';
                $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').' '.__('adminstaticword.hint').':</label>';
                $new_qua .= '<textarea id="editor2" name="question_hint" rows="2"  class="form-cont2ol clear_txt" placeholder=" ">'.$question_header->question_hint_txt.'</textarea>';
                $new_qua .= '</div>';
                $new_qua .= '</div>';
                $new_qua .= '<br>';

            
                /* course question deficalty */

                $new_qua .='<div class="box-header with-border">';
                $new_qua .='<h3 class="box-title">'. __('adminstaticword.question_difficulty') .'</h3>';


                $new_qua .='<div class="btn pull-right">';
                $new_qua .='<input type="hidden" name="i_dificalty"" id="i_dificalty" value="'.$course_difficalty_count.'">';
                $new_qua .='<input type="button" name="btn_rem_dificalty"" value="Remove Course" id="rem_qua_dificalty"" class="btn btn-danger bW">&nbsp;';
                $new_qua .='<input type="button" name="btn_add_dificalty"" value="Add More Course" id="add_qua_dificalty" class="btn btn-success bW">';
                $new_qua .='</div>';



                $new_qua .='</div>';
                $new_qua .='<br>';
                $new_qua .='<div class="table-responsive">';
                $new_qua .='<table id="deficalty_question_course_table" class="table table-bordered table-striped">';
                $new_qua .='<thead>';
                $new_qua .='<tr>';
                $new_qua .='<th>#</th>';
                $new_qua .='<th>'. __('adminstaticword.course').'</th>';
                $new_qua .='<th>'. __('adminstaticword.difficulty').__('adminstaticword.level') . '</th>';



                $new_qua .='</thead>';
                $new_qua .='<tbody>';






                foreach ($course_difficalty as $course_difficalty_key => $course_difficalty_value) {
                    
               


                $new_qua .='<tr>';
                $new_qua .='<td>'.($course_difficalty_key+1).'</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {
                    $is_select = '';
                    if($course_difficalty_value->courses_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->title.'</option>';

                }


                $new_qua .='</td>';
                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]"  required>';



                foreach($question_difficulty_option as $key=>$value)
                {
                   
                    $is_select = '';
                    if($course_difficalty_value->question_difficulty_id == $value->id)
                    {
                        $is_select = 'selected';
                        
                    }

                    $new_qua .='<option value="'.$value->id.'" '.$is_select.'>'.$value->name.'</option>';

                }




                $new_qua .='</td>';
                $new_qua .='</tr>';

                }

                $new_qua .='</tbody>';
                $new_qua .='</table>';


                $new_qua .='</div>';
            
                break;  
        

        }

        

        echo $new_qua;
    }



    /* difficult row add */

    public function getDeficaltyRow(Request $request)
    {

        $question_difficulty_option = QuestionDifficultyModel::getInfo();
        $course_list = Course::getInfo();

        $i = $request->input('i');
        $new_qua = '';
     
                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';


                /* Hierarchy Structure */


                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';

                $new_qua .='<td>';

                $new_qua .='<select class="form-control js-example-basic-single courses_id" name="courses_id[]"  required><option value="none" selected >'. __('adminstaticword.Select').'</option>';


                foreach($course_list as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->title.'</option>';

                }


                $new_qua .='</td>';



                /* End */
                $new_qua .='<td>';
                $new_qua .='<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]" id="" required>';

                foreach($question_difficulty_option as $key=>$value)
                {

                    $new_qua .='<option value="'.$value->id.'">'.$value->name.'</option>';

                }

                $new_qua .='</td>';
                $new_qua .='</tr>';
                echo $new_qua;
            

    }


    public function getMCQQuestionRowTemplate(Request $request)
    {

        $i = $request->input('i');
        $question_type = $request->input('question_type');
        $new_qua = '';

        switch($question_type)
        {

            /* MCQ */
            case(1):

                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="radio"  name="is_correct[]" value="on" class="clear_opt is_correct_redio" module-data='.$i.'>';
                $new_qua .='</td>';
                $new_qua .='</tr>';
                break;

            /* Multicorrect */    
            case(2):

                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><input value="" required name="option['.$i.']" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="checkbox"  name="is_correct['.$i.']" value="on" class="clear_opt">';
                $new_qua .='</td>';
                $new_qua .='</tr>';
                break;

            /* Matching */ 
            
            case(3):

                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="radio"  name="is_correct[]" value="on" class="clear_opt is_correct_redio" module-data='.$i.'>';
                $new_qua .='</td>';
                $new_qua .='</tr>';
                break;

            /* Paragraph */
            
            case(4):

                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                $new_qua .='<td>';
                $new_qua .='<input type="radio"  name="is_correct[]" value="on" class="clear_opt is_correct_redio" module-data='.$i.'>';
                $new_qua .='</td>';
                $new_qua .='</tr>';
                break;    

            /* Single Words */
            case(5):

                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
                
                $new_qua .='</tr>';
                break;    

                 
        }        

        echo $new_qua;

    }

    public function getMatchingOptionRowTemplate(Request $request)
    {

        $i = $request->input('i');
        $question_type = $request->input('question_type');
        $new_qua = '';

        switch($question_type)
        {

            /* Matching */ 
            
            case(3):

                $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'</td>';
                $new_qua .='<td><input value="" required name="loption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';

                $new_qua .='<td>'.NUMTOALPHACAP[$i].'</td>';

                $new_qua .='<td><input value="" required name="roption[]" type="text" class="form-control clear_txt" placeholder=""/></td>';


                $new_qua .='</tr>';
                break;

                 
        }        

        echo $new_qua;

    }

    public function todayAddQuestion(Request $request)
    {

        $question_type_id = $request->input('question_type_id');
        $this->data['question_header'] = [];

       $today = $date = date('Y-m-d 00:00:01');

       //dd($today);
       

        $this->data['question_array'] = QuestionModel::getQuestionDetails(null,$question_type_id,$today);

        //dd($this->data['question_array']);

   

        switch ($question_type_id) {
            case(1):
                return view('admin.question.view_qution',$this->data);
                break;

            case(2):
                return view('admin.question.view_qution',$this->data);
                break;

            case(3):
                return view('admin.question.view_qution_matching',$this->data);
                break;

            case(4):
                return view('admin.question.view_qution_paragraph',$this->data);
                break; 

            case(5):
                return view('admin.question.view_qution',$this->data);
                break;

            case(6):
                return view('admin.question.view_qution_descriptive',$this->data);
                break;                

            
            default:
                # code...
                break;
        }

        
    }

    public function viewQuestion(Request $request)
    {

        $question_id = $request->input('question_id');
        $this->data['question_header'] = [];

        if($question_id)
        {
            $this->data['question_header'] = QuestionModel::getInfo($question_id);
         
        }


        $this->data['question_array'] = QuestionModel::getQuestionDetails($question_id,$this->data['question_header']->question_type_id);

        switch ($this->data['question_header']->question_type_id) {
            case(1):
                return view('admin.question.view_qution',$this->data);
                break;

            case(2):
                return view('admin.question.view_qution',$this->data);
                break;

            case(3):
                return view('admin.question.view_qution_matching',$this->data);
                break;

            case(4):
                return view('admin.question.view_qution_paragraph',$this->data);
                break; 

            case(5):
                return view('admin.question.view_qution',$this->data);
                break;

            case(6):
                return view('admin.question.view_qution_descriptive',$this->data);
                break;                

            
            default:
                # code...
                break;
        }
    }


    public function viewIntegratedQuestionPaper(Request $request)
    {

        $this->data['question_array'] = QuestionModel::getQuestionInQuestionPaper(6);

        return view('admin.question_paper.view_integrated_questionpaper',$this->data);

    

   
    }


    public function getDefaultQuestionPaperFormate(Request $request)
    {


        $new_qua = '';

        $new_qua .= '<div class="row">';
        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">' .__('adminstaticword.total_number_of').' '.__('adminstaticword.question').':</label>';
        $new_qua .= '<input value="" required name="total_number_of_question" type="text" class="form-control clear_txt" placeholder=""/>';

        $new_qua .= '</div>';


        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.Pass').' '.__('adminstaticword.Marks').' :</label>';
        $new_qua .= '<input value="" name="pass_marks" type="text" class="form-control clear_txt" placeholder=""/>';

        $new_qua .= '</div>';

        $new_qua .= '</div>';
        $new_qua .= '<br>';

        $new_qua .= '<div class="row">';
        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Have Same Weightage Question? :</label>';
        $new_qua .= '<select class="form-control js-example-basic-single" name="same_weightage_question" id="same_weightage_question" required>';
        $new_qua .= '<option value="y">Yes</option>';
        $new_qua .= '<option value="n">No</option>';

        $new_qua .= '</select>';

        $new_qua .= '</div>';


        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Weightage of Question :</label>';
        $new_qua .= '<input value="" name="weightage_question" type="text" class="form-control clear_txt" placeholder=""/>';

        $new_qua .= '</div>';

        $new_qua .= '</div>';
        $new_qua .= '<br>';


        $new_qua .= '<div class="row">';
        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Have Negative Marks? :</label>';
        $new_qua .= '<select class="form-control js-example-basic-single" name="same_weightage_question" id="same_weightage_question" required>';
        $new_qua .= '<option value="y">Yes</option>';
        $new_qua .= '<option value="n">No</option>';

        $new_qua .= '</select>';

        $new_qua .= '</div>';


        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Negative Marks(%):</label>';
        $new_qua .= '<input value="" name="weightage_question" type="text" class="form-control clear_txt" placeholder=""/>';

        $new_qua .= '</div>';

        $new_qua .= '</div>';




        $new_qua .= '<div class="row">';
        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Have Partial Marks? :</label>';
        $new_qua .= '<select class="form-control js-example-basic-single" name="same_weightage_question" id="same_weightage_question" required>';
        $new_qua .= '<option value="y">Yes</option>';
        $new_qua .= '<option value="n">No</option>';

        $new_qua .= '</select>';

        $new_qua .= '</div>';


        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">Partial Marks(%):</label>';
        $new_qua .= '<input value="" name="weightage_question" type="text" class="form-control clear_txt" placeholder=""/>';

        $new_qua .= '</div>';

        $new_qua .= '</div>';
        $new_qua .= '<br>';

        echo $new_qua;

    }
} 

 