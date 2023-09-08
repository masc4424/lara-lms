\@extends('admin/layouts.master')
@section('title', 'Fromate Integrate')
@section('body')



<section class="content">
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
      <!-- general form elements -->
      <div class="box box-primary">
        

        <div class="panel panel-sum">
          <div class="box-header with-border">
            <h3 class="box-title"> {{ __('adminstaticword.Select') }} {{ __('adminstaticword.question_paper') }} {{ __('adminstaticword.Formate') }}</h3>
          </div>
          <!-- /.box-header -->
          <!-- form start -->
          <div class="box-body">
            <div class="form-group">
               <form id="subject_create" method="post" action="{{ route('question_paper.edit',$per_info->question_paper_master_id) }}" data-parsley-validate class="form-horizontal form-label-left">
                {{ csrf_field() }}


                <div class="row">

                  <div class="col-md-12">
                    <div class="col-md-6">

                      <div class="col-md-12 {{($errors->first('name'))?'has-error':''}}">
                        <label for="exampleInputDetails">{{__('adminstaticword.name')}}:</label>
                        <input type="text"  name="name"  value="{{$per_info_question_paper_master->name}}"   class="form-control" placeholder="">
                        <span class="help-block">{{$errors->first('name')}}</span>
                      </div>

                      <div class="col-md-12  {{($errors->first('question_paper_formate'))?'has-error':''}}">
                        <label for="exampleInputDetails">{{__('adminstaticword.Formate')}}:</label>
                          <select class="form-control js-example-basic-single" name="question_paper_formate" id="question_paper_formate" required>
                            <option value="" selected > 
                            {{ __('adminstaticword.Select') }}
                            </option>
                            <option value="-1" {{$per_info->paper_structure_id == -1 ? 'selected': ''}}>Without Formate</option>

                            @foreach($paper_structure as $key=>$value)
                            
                            <option value="{{$value->paper_structure_id}}" {{$per_info->paper_structure_id == $value->paper_structure_id ? 'selected': ''}}>{{$value->name}}</option>

                            @endforeach
                          </select>
           

                        <span class="help-block">{{$errors->first('question_paper_formate')}}</span>
                      </div>


                      <div class="col-md-12" id="question_body">

                      </div>
                    </div>

                    <div class="col-md-6">
                      <label for="exampleInputDetails">{{__('adminstaticword.details')}} :</label>
                      <textarea id="editor2" name="details" rows="2"  class="form-control clear_txt editor" placeholder=" ">{{$per_info_question_paper_master->description}}</textarea>
                    </div>
                  </div>
                </div>
                <br>

               




                <div class="box-footer">

                  <div class="btn pull-right">
                    <button type="submit" name="submit" value="submit" class="btn btn-success">{{ __('adminstaticword.Save') }}</button>&nbsp;

                    <a href="{{route('question_paper')}}" class="btn btn-primary">{{ __('adminstaticword.cancel') }}</a>
                  </div>

                </div>
               
              </form>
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





/* Get default formate*/
$('#question_paper_formate').on('change',function(){

  $('#question_body').html('');

  var urlLike = "{{route('ajax.getDefaultQuestionPaperFormate')}}";
  var question_paper_formate = $('#question_paper_formate').val();

  if(question_paper_formate == -1)
  {

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,
      data: {question_paper_formate: question_paper_formate},
      success:function(data){   
        $('#question_body').append(data);

         editor();
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });

  }

});


$('#question_body').on('change','.effect',function(){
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
});




(function($) {
  "use strict";

  $(function() {

    
  $('#question_body').html('');

  var urlLike = "{{route('ajax.getDefaultQuestionPaperFormate')}}";
  var question_paper_formate = $('#question_paper_formate').val();


  if(question_paper_formate == -1)
  {

    var question_paper_master_id = {{$per_info->question_paper_master_id}};
    console.log(question_paper_master_id);

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,
      data: {question_paper_formate: question_paper_formate,question_paper_master_id:question_paper_master_id},
      success:function(data){   
        $('#question_body').append(data);

         editor();
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });

    }
  });


  
})(jQuery);




</script>

@endsection  
