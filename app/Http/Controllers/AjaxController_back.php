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


class AjaxController extends Controller
{

    public function getMCQQuestionTemplate(Request $request)
    {

        $new_qua = '';

        $new_qua .= '<div class="row">';
        $new_qua .='<div class="btn pull-right">';
        
        $new_qua .='<a data-toggle="modal" data-target="#myModalJ" href="#" id="today_add_qustion" class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> Today Add Question</a>';

        $new_qua .='</div>';
        $new_qua .='</div>';
        $new_qua .='<br>';



        $new_qua .= '<div class="row">';
        $new_qua .= '<div class="col-md-6">';
        $new_qua .= '<label for="exampleInputDetails">'.__('adminstaticword.question').':</label>';
        $new_qua .= '<textarea name="question_txt" rows="2"  class="form-control clear_txt" placeholder=""></textarea>';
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
        $new_qua .='<select class="form-control js-example-basic-single clear_opt" name="is_correct[]" id="is_correct" required>';

        $new_qua .='<option value="on"  >Yes</option>';
        $new_qua .='<option value="off" selected >No</option>';
        $new_qua .='</td>';
        $new_qua .='</tr>';

       

        $new_qua .='<tr>';
        $new_qua .='<td>2</td>';
        $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
        $new_qua .='<td>';
        $new_qua .='<select class="form-control js-example-basic-single clear_opt" name="is_correct[]" id="is_correct" required>';

        $new_qua .='<option value="on"  >Yes</option>';
        $new_qua .='<option value="off" selected >No</option>';
        $new_qua .='</td>';
        $new_qua .='</tr>';

        $new_qua .='<tr>';
        $new_qua .='<td>3</td>';
        $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
        $new_qua .='<td>';
        $new_qua .='<select class="form-control js-example-basic-single clear_opt" name="is_correct[]" id="is_correct" required>';

        $new_qua .='<option value="on"  >Yes</option>';
        $new_qua .='<option value="off" selected >No</option>';
        $new_qua .='</td>';
        $new_qua .='</tr>';


        $new_qua .='<tr>';
        $new_qua .='<td>4</td>';
        $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
        $new_qua .='<td>';
        $new_qua .='<select class="form-control js-example-basic-single clear_opt" name="is_correct[]" id="is_correct" required>';

        $new_qua .='<option value="on" > Yes </option>';
        $new_qua .='<option value="off" selected >No</option>';
        $new_qua .='</td>';
        $new_qua .='</tr>';
        $new_qua .='</tbody>';
        $new_qua .='</table>';

        $new_qua .='</div>';

        echo $new_qua;


    }



    public function getMCQQuestionRowTemplate(Request $request)
    {

        $i = $request->input('i');
        $new_qua = '';
        $new_qua .='<tr>';
        $new_qua .='<td>'.$i.'</td>';
        $new_qua .='<td><input value="" required name="option[]" type="text" class="form-control clear_txt" placeholder=""/></td>';
        $new_qua .='<td>';
        $new_qua .='<select class="form-control js-example-basic-single clear_opt" name="is_correct[]" id="is_correct" required>';

        $new_qua .='<option value="on"  >Yes</option>';
        $new_qua .='<option value="off" selected >No</option>';
        $new_qua .='</td>';
        $new_qua .='</tr>';

        echo $new_qua;

    }

    public function todayAddQuestion(Request $request)
    {

        $question_type_id = $request->input('question_type_id');
        $this->data['question_header'] = [];

       
       

        $this->data['question_array'] = QuestionModel::getQuestionDetails(null,$question_type_id);

        return view('admin.question.view_qution',$this->data);
    }

    public function viewQuestion(Request $request)
    {

        $question_id = $request->input('question_id');
        $this->data['question_header'] = [];

        if($question_id)
        {
            $this->data['question_header'] = QuestionModel::getInfo($question_id);
            //dd($this->data['question_header']); 
        }

       

        $this->data['question_array'] = QuestionModel::getQuestionDetails($question_id);

        return view('admin.question.view_qution',$this->data);
    }

} 

 