@extends('admin/layouts.master')
@section('title', 'Paper Formate Group')
@section('body')





<section class="content">
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
      <!-- general form elements -->
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="box-header with-border">
            <h3 class="box-title"> Greate Paper Formate Group</h3>
          </div>
          <!-- /.box-header -->
          <!-- form start -->
          <div class="box-body">
            <div class="form-group">
              

                @foreach($paper_structure_details as $key=>$value)

                <form id="demo-form" method="post" action="{{route('question-master.paper_formate.group',$paper_structure_per_info->paper_structure_id)}}" data-parsley-validate class="form-horizontal form-label-left">
                {{ csrf_field() }}

                <input type="hidden" name="paper_structure_details_id" value="{{$value->paper_structure_details_id }}">

                <div class="row">
                  <div class="col-md-6">

                    <div class="row">
                      @if($paper_structure_per_info->have_group == 'on')
                      <div class="col-md-12  {{($errors->first('group_name'))?'has-error':''}}">

                        <label for="exampleInputDetails">Name:</label>
                          <input value="{{$value->group_name}}" name="group_name" type="text" class="form-control clear_txt" placeholder="" required />
                        <span class="help-block">{{$errors->first('group_name')}}</span>
                      </div>
                      @endif

                      
                      <div class="col-md-6 {{($errors->first('total_number_question'))?'has-error':''}}">
                        <label for="exampleInputDetails">{{__('adminstaticword.total_number_of')}} {{__('adminstaticword.question')}} :</label> 

                        <input value="{{$value->total_number_question}}" required name="total_number_question" type="text" class="form-control clear_txt " placeholder=""/>
                        

                      </div>


                      <div class="col-md-6">
                        <label for="exampleInputDetails">{{__('adminstaticword.Pass')}} {{__('adminstaticword.Marks')}} :</label>
                        <input value="{{$value->pass_marks}}" name="pass_marks" type="text" class="form-control" placeholder=""/>

                      </div>

                     
                      <br>

                     
                      <div class="col-md-6">
                        <label for="exampleInputDetails">Have Same Weightage Question? :</label>
                        <select class="form-control js-example-basic-single have_same_weightage effect" name="have_same_weightage"   required>
                        <option value="on" {{$value->have_same_weightage == 'on' ? 'selected' : ''}}>Yes</option>
                        <option value="off" {{$value->have_same_weightage == 'off' ? 'selected' : ''}}>No</option>

                        </select>

                      </div>


                      <div class="col-md-6">
                        <label for="exampleInputDetails">Weightage of Question :</label>
                        <input value="{{$value->weightage}}" name="weightage" type="text" class="form-control effect_on" placeholder="" {{$value->have_same_weightage == 'off' ? 'readonly' : ''}}  />

                      </div>
                      

                      
                      <br>


                     
                        <div class="col-md-6">
                          <label for="exampleInputDetails">Have Negative Marks? :</label>
                          <select class="form-control js-example-basic-single have_negative_marks effect" name="have_negative_marks"  required>
                          <option value="on" {{$value->have_negative_marks == 'on' ? 'selected' : ''}}>Yes</option>
                          <option value="off" {{$value->have_negative_marks == 'off' ? 'selected' : ''}}>No</option>

                          </select>

                        </div>


                        <div class="col-md-6">
                          <label for="exampleInputDetails">Negative Marks(%):</label>
                          <input value="{{$value->negative_marks}}" name="negative_marks" type="text" class="form-control effect_on" placeholder="" {{$value->have_negative_marks == 'off' ? 'readonly' : ''}} />

                        </div>
                     

                




                      
                        <div class="col-md-6">
                          <label for="exampleInputDetails">Have Partial Marks? :</label>
                          <select class="form-control js-example-basic-single have_partial_marks effect" name="have_partial_marks"  required>
                          <option value="on" {{$value->have_partial_marks == 'on' ? 'selected' : ''}}>Yes</option>
                          <option value="off" {{$value->have_partial_marks == 'off' ? 'selected' : ''}}>No</option>

                          </select>

                        </div>


                        <div class="col-md-6">
                          <label for="exampleInputDetails">Partial Marks(%):</label>
                          <input value="{{$value->partial_marks}}" name="partial_marks" type="text" class="form-control effect_on" placeholder="" {{$value->have_partial_marks == 'off' ? 'readonly' : ''}} />

                        </div>
                     

                      <br>


                    </div>
                  </div>


                  <div class="col-md-6  {{($errors->first('question_paper_formate'))?'has-error':''}}">
                    <label for="exampleInputDetails">Contain:</label>
                      <textarea id="editor" name="details" rows="2"  class="form-control editor" placeholder=" ">{{$value->details}}</textarea>
                    <span class="help-block">{{$errors->first('question_paper_formate')}}</span>
                  </div>

                </div>

                <br>

                <div class="box-footer">

                  <div class="btn pull-right">
                    <button type="submit" name="submit" value="submit" class="btn btn-warning">{{ __('adminstaticword.Update') }}</button>&nbsp;

                    <a href="{{route('question-master.paper_formate.group_delete',$value->paper_structure_details_id)}}" class="btn btn-danger">{{ __('adminstaticword.delete') }}</a>
                  </div>

                </div>
                </form>


                @endforeach



                <!-- new contain -->

                @if(($paper_structure_per_info->have_group == 'on')||(!count($paper_structure_details)))

                <form id="demo-form" method="post" action="{{route('question-master.paper_formate.group',$paper_structure_per_info->paper_structure_id)}}" data-parsley-validate class="form-horizontal form-label-left">
                {{ csrf_field() }}

                  <div class="row">
                    <div class="col-md-6">

                      <div class="row">
                        @if($paper_structure_per_info->have_group == 'on')
                        <div class="col-md-12  {{($errors->first('group_name'))?'has-error':''}}">

                          <label for="exampleInputDetails">Name:</label>
                            <input value="{{old('group_name')}}" name="group_name" type="text" class="form-control clear_txt" placeholder="" required />
                          <span class="help-block">{{$errors->first('group_name')}}</span>
                        </div>
                        @endif

                        
                        <div class="col-md-6">
                          <label for="exampleInputDetails">{{__('adminstaticword.total_number_of')}} {{__('adminstaticword.question')}}:</label>
                          <input value="" required name="total_number_question" type="text" class="form-control clear_txt " placeholder=""/>

                        </div>


                        <div class="col-md-6">
                          <label for="exampleInputDetails">{{__('adminstaticword.Pass')}} {{__('adminstaticword.Marks')}} :</label>
                          <input value="" name="pass_marks" type="text" class="form-control" placeholder=""/>

                        </div>

                       
                        <br>

                     
                        <div class="col-md-6">
                          <label for="exampleInputDetails">Have Same Weightage Question? :</label>
                          <select class="form-control js-example-basic-single have_same_weightage effect" name="have_same_weightage"   required>
                          <option value="on">Yes</option>
                          <option value="off" selected>No</option>

                          </select>

                        </div>


                        <div class="col-md-6">
                          <label for="exampleInputDetails">Weightage of Question :</label>
                          <input value="" name="weightage" type="text" class="form-control effect_on" placeholder="" readonly />

                        </div>
                        

                        
                      


                        <div class="col-md-6">
                          <label for="exampleInputDetails">Have Negative Marks? :</label>
                          <select class="form-control js-example-basic-single have_negative_marks effect" name="have_negative_marks"  required>
                          <option value="on" >Yes</option>
                          <option value="off" selected>No</option>

                          </select>

                        </div>


                        <div class="col-md-6">
                          <label for="exampleInputDetails">Negative Marks(%):</label>
                          <input value="" name="negative_marks" type="text" class="form-control effect_on" placeholder="" readonly />

                        </div>
                    

                  




         
                          <div class="col-md-6">
                            <label for="exampleInputDetails">Have Partial Marks? :</label>
                            <select class="form-control js-example-basic-single have_partial_marks effect" name="have_partial_marks"  required>
                            <option value="on" >Yes</option>
                            <option value="off" selected>No</option>

                            </select>

                          </div>


                          <div class="col-md-6">
                            <label for="exampleInputDetails">Partial Marks(%):</label>
                            <input value="" name="partial_marks" type="text" class="form-control effect_on" placeholder="" readonly />

                          </div>
                     

                        <br>


                      </div>
                    </div>


                    <div class="col-md-6  {{($errors->first('question_paper_formate'))?'has-error':''}}">
                      <label for="exampleInputDetails">Contain:</label>
                        <textarea id="editor" name="details" rows="2"  class="form-control editor" placeholder=" "></textarea>
                      <span class="help-block">{{$errors->first('question_paper_formate')}}</span>
                    </div>

                  </div>
                  <br>

                  <div class="box-footer">

                    <div class="btn pull-right">
                      <button type="submit" name="submit" value="submit" class="btn btn-success">{{ __('adminstaticword.Save') }}</button>&nbsp;

                      <a href="{{Route('question-master.subject.index')}}" class="btn btn-primary">{{ __('adminstaticword.cancel') }}</a>
                    </div>

                  </div>
               
                </form>
                @endif

            </div>
        
          </div>
          <!-- /.box -->
        </div>
      <!-- /.box -->
      </div>
    <!--/.col (right) -->
    </div>
  <!-- /.row -->
  </div>
</section> 

@endsection

@section('scripts')


 <script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>

 <script type="text/javascript">
  function editor(){

    CKEDITOR.replaceAll('editor', {
        extraPlugins: 'mathjax',
        mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
        height: 100,
        removeButtons: 'PasteFromWord'
    });

    if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
      document.getElementById('ie8-warning').className = 'tip alert';
    }
  }

 editor();

$('.effect').on('change',function(){
  var ths = $(this);
  var ths_val = ths.val();

  if(ths_val == 'on')
  {
    console.log(ths.parent().parent().find('.effect_on').attr('readonly',false));
  }
  else
  {
    console.log(ths.parent().parent().find('.effect_on').attr('readonly',true));
 

  }
})




</script>

@endsection  
