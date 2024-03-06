@extends('admin.layouts.master')
@section('body')
@section('title', 'Add - Question')

<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.Question') }}
      <i class="fa fa-snowflake-o" aria-hidden="true"></i> <small>{{ __('adminstaticword.Add') }} {{ __('adminstaticword.New') }} </small> 
    </h3>

    <ol class="breadcrumb">
      <li><i class="fa fa-home"></i><a href="{{Route('admin.index')}}"> {{ __('adminstaticword.Home') }}</a></li>

      <li><i class="fa fa-reply" aria-hidden="true"></i><a href="{{Route('question.index')}}">{{ __('adminstaticword.Back') }} </a></li>
    </ol>
  </section>
  <div class="box-body">
    @if($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif
  </div>    
</div>
 
<section class="content">
  <div class="row">
    <div class="col-md-12">
      <div class="box box-solid">
        <div class="box-body">
          <form action="{{ route('question.store') }}" method="POST" id="createquestionfrom" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="paragraph_contain_id" id="paragraph_contain_id" value="">
            <input type="hidden" name="library_id" value="{{$library_id}}">
            <div class="row">
              <div class="col-md-6"> 
                <div class="form-group">

                  <div class="col-sm-6">
                    <div class="radio">
                      <label>
                        <input type="radio" checked name="categories" class="categories" value="iq"> Check for Indivisual Question
                      </label>
                    </div>
                  </div>

                  <div class="col-sm-6">
                    <div class="radio">
                      <label>
                        <input type="radio" name="categories" class="categories" value="gq"> Check for Group of Question
                      </label>
                    </div>
                  </div>

                </div>
              </div>

            </div>
            <br>

            <div class="row">
              <div class="col-md-12">
                <div class="form-group" id="categories" style="display: none;">
                  <label class="text-uppercase" for="exampleInputDetails">{{__('adminstaticword.ADD')}} {{__('adminstaticword.YOUR')}} {{__('adminstaticword.PASSAGE')}} :</label>

                  <textarea id="editor99" name="passage" rows="2" class="form-control editor passage" placeholder="" disabled>@if(isset($question_header->passage)) {{$question_header->passage}} @endif</textarea>
                  
                </div>
              </div>
            </div>




            <div class="row">

              

              <div class="col-md-4"> 
                <select class="form-control js-example-basic-single" name="question_type_id" id="question_type_id" required>
                  <option value="none" selected disabled hidden> 
                   Select a type of question
                  </option>
                  @foreach($question_type_option as $key=>$value)
                  <option value="{{$value->id}}">{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-8"> 
                @if($library_id < 1)
                <div class="pull-right">
                  <button class="btn btn-success" disabled="disabled" id="download_template" ><i class="fa fa-download" aria-hidden="true"></i> Download Template</button>&nbsp;
                  <button class="btn btn-warning" id="upload_excel"> <i class="fa fa-upload" aria-hidden="true"></i> Upload Excel</button>
                </div>
                @endif
              </div>
            </div>
            <hr>
            <div id="question_body">
            </div>
            <br>
            <br>
            <div class="box-footer">
           
              <div class="pull-right">
               <button name="submit" value="submit" type="submit" class="btn btn-primary" id="submit" disabled="disabled"><i class="fa fa-plus" aria-hidden="true"></i> {{ __('adminstaticword.Save') }}</button>&nbsp;

                <a href="{{ route('question.create') }}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
              </div>

            </div>
          </form>
        </div>
        <!-- /.panel body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>

<!--Model start-->
<div class="modal fade" id="myModalJ" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
    </div>
  </div>
</div>
<!--Model close --> 

@endsection
@section('scripts')
<script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>
<script>

$('.categories').on('click',function(){
  var categories = $(this).val();
  if(categories == 'gq')
  {
    $('#categories').show();
    $('#editor99').attr('disabled',false);

  }
  else
  {
    $('#categories').hide();
    $('#editor99').attr('disabled',true);

  }
  
});
/* Change Question id*/
$('#question_type_id').on('change',function(){
  $('#question_body').html('');
  $('#submit').attr('disabled',true);
  $('#download_template').attr('disabled',true);
  var urlLike = "{{route('ajax.getQuestionTemplate')}}";
  var question_type_id = $('#question_type_id').val();

  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {question_type_id: question_type_id},
    success:function(data){   
      $('#question_body').append(data);
      $('#submit').attr('disabled',false);
      $('#download_template').attr('disabled',false);
      var table_lenth = $('#i').val();
      table_lenth = parseInt(table_lenth)+2;
      if($("#editor0").length>0) initCkeditor('editor0');
      if($("#editor1").length>0) initCkeditor('editor1');
      $(".js-example-basic-single").select2();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});

/* Download template */
$('#download_template').on('click',function(){
  var urlLike = "{{route('question.export')}}?";
  var subject_id = $('#subject_id').val();
  var module_id = $('#module_id').val();
  var chapter_id = $('#chapter_id').val();
  var topic_id = $('#topic_id').val();
  var question_type_id = $('#question_type_id').val();
  var question_difficulty_id = $('#question_difficulty_id').val();
  var i = $('#i').val();
  var i_match = 'none';
  if(question_type_id == 3){
    var i_match = $('#i_match').val();
  }
  if(subject_id != 'none')
  {
    urlLike += "&subject_id="+subject_id ;
  }
  if(module_id != 'none')
  {
    urlLike += "&module_id="+module_id ;
  }
  if(chapter_id != 'none')
  {
    urlLike += "&=chapter_id"+chapter_id ;
  }
  if(topic_id != 'none')
  {
    urlLike += "&topic_id="+topic_id ;
  }
  if(question_type_id != 'none')
  {
    urlLike += "&question_type_id="+question_type_id ;
  }
  if(question_difficulty_id != 'none')
  {
    urlLike += "&question_difficulty_id="+question_difficulty_id ;
  }
  if(i != 'none')
  {
    urlLike += "&i="+i ;
  }
  if(i_match != 'none')
  {
    urlLike += "&i_match="+i_match;
  }
  location.href = urlLike;
});

/* Convert to Ckeditor on clicking text area input  */
$(document).on("click", ".editor", function() {
  var editorID = $(this).attr('id');
  initCkeditor(editorID);
  //CKEDITOR.instances[editorID].destroy();
});

/* Remove dynamic option */
$('#question_body').on('click','#rem_qua',function(){
  if($('#i').val()>1) {
    var i = parseInt($('#i').val()) - 1;
    $('#i').val(i);
    $('#dynamic_table tbody tr:last-child').remove();
    if($('#i').val()<=1) $("#rem_qua").prop("disabled",true);
  }
});

/* Add dynamic option */
$('#question_body').on('click','#add_qua',function(){
  var question_type_id = $('#question_type_id').val();
  var i = parseInt($('#i').val()) + 1;
  $('#i').val(i);
  $("#rem_qua").prop("disabled",false);
  var urlLike = "{{route('ajax.getQuestionRowTemplate')}}";
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {i:i,question_type:question_type_id},
    success:function(data){   
      $('#dynamic_table tbody').append(data);
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});


/* Add dynamic answer option for matching*/
$('#question_body').on('click','#match_add_qua',function(){
  var question_type_id = $('#question_type_id').val();
  var i = parseInt($('#ans_i').val()) + 1;
  $('#ans_i').val(i);
  $("#match_rem_qua").prop("disabled",false);
  var urlLike = "{{route('ajax.getMatchingQuestionRowTemplateAnswerOption')}}";
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {i:i,question_type:question_type_id},
    success:function(data){   
      $('#dynamic_table_match tbody').append(data);
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});


/* Remove dynamic answer option for matching */
$('#question_body').on('click','#match_rem_qua',function(){
  if($('#ans_i').val()>1) {
    var i = parseInt($('#ans_i').val()) - 1;
    $('#ans_i').val(i);
    $('#dynamic_table_match tbody tr:last-child').remove();
    if($('#ans_i').val()<=1) $("#match_rem_qua").prop("disabled",true);
  }
});

/* Init Ckeditor Editor */
function initCkeditor(editor)
{
  CKEDITOR.replace(editor, {
    extraPlugins: 'mathjax',
    mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
    height: 100,
    removeButtons: 'PasteFromWord',
    on :
    {
        instanceReady : function( ev )
        {
            this.focus();
        }
    }
  });
  if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
    document.getElementById('ie8-warning').className = 'tip alert';
  }
}

/* Form Submit */
$('#createquestionfrom').on('submit',function(e){
  e.preventDefault();
  var urlLike = "{{route('question.store')}}";
  var question_type_id = $('#question_type_id').val();
  for(var instanceName in CKEDITOR.instances) {
    CKEDITOR.instances[ instanceName ].updateElement();
  }
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"POST",
    url: urlLike,
    data: $(this).serialize(),
    success:function(data){
      var selectedCat = $('input[name="categories"]:checked').val();

      if($.isEmptyObject(data.error)) {
          

          $('#paragraph_contain_id').val(data.paragraph_contain_id);

          console.log(data.paragraph_contain_id);
     

       
        Swal.fire({title: 'Success!',text: "Question added successfully.",icon: 'success',confirmButtonText: 'Ok'})
      }
      else
      {
        
        Swal.fire({title: 'Error!',text: "Question no.",icon: 'warning',confirmButtonText: 'Ok'})
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});


$('#question_body').on('click','#today_add_qustion',function(){
  $('.modal-content').html('');
  var urlLike = "{{route('ajax.todayAddQuestion')}}";
  var question_type_id = $('#question_type_id').val();
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {question_type_id: question_type_id},
    success:function(data){   
      $('.modal-content').append(data);
      MathJax.Hub.Typeset();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});


$('#question_body').on('click','#select_previous_contain',function(){
  $('.modal-content').html('');
  var urlLike = "{{route('ajax.pragraphContain')}}";
  
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
   
    success:function(data){   
      $('.modal-content').append(data);
      MathJax.Hub.Typeset();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});

/*deficalty qution course*/
$('#question_body').on('click','#rem_qua_difficulty',function(){
  if($('#i_difficulty').val()>1)
  {
    var i = parseInt($('#i_difficulty').val()) - 1;
    $('#i_difficulty').val(i);
    $('#dynamic_course_mapping .box-custom:last-child').remove();
    if($('#i_difficulty').val()<=1) $("#rem_qua_difficulty").prop("disabled",true);
  }
  
});

$('#question_body').on('click','#add_qua_difficulty',function(){
  var i = parseInt($('#i_difficulty').val()) + 1;
  $('#i_difficulty').val(i);
  $('#rem_qua_difficulty').prop('disabled',false);
  var urlLike = "{{route('ajax.getDefficultyRow')}}";
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {i:i},
    success:function(data){   
      $('#dynamic_course_mapping').append(data);
      $(".js-example-basic-single").select2();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});


/*get hierarch_tagging*/
$('#question_body').on('change','.hierarch_tagging',function() {
  var hierarch_tagging = $(this);
  var row = $(this).attr('data-row');

  $('#dynamic_course_Structure_'+row).html('');

  var dataSet = '';

  var course_id = $(this).val();
 
  var urlLike = "{{route('ajax.getHierarchTagging')}}";
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {course_id:course_id,row:row},
    success:function(data) {
      
     $('#dynamic_course_Structure_'+row).append(data);
      
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});



/*Course structure label changing*/
$('#question_body').on('change','.course_struct_opt',function() {
  var course_struct_opt = $(this);
  var row = $(this).attr('data-row');
  console.log(row);

  var child = $(this).attr('data-child');
  var first_child = child;
  var parent = $(this).attr('data-parent');
  var course_template_id = $(this).attr('data-course_template_id');
  var course_id = $(this).attr('data-course');

  var parent_course_structure_id = $(this).val();

  var child_id_val_opt = 'label_'+row+'_'+child;

  var child_id_val = 'label_'+row+'_'+child;


  /*Empty child label option*/

  var fb = 0;
  while(child != 0)
  {
  
    $('#'+child_id_val).empty();
    child = $('#'+child_id_val).attr('data-child');
    child_id_val = 'label_'+row+'_'+child;
    
    /*fource brack*/
    /*
    fb = fb+1;
    if(fb == 7)
    {
      child = 0;
    }*/
  }
 
  var urlLike = "{{route('ajax.getCourseStructChildOpt')}}";
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {course_id:course_id,child:first_child,parent_course_structure_id:parent_course_structure_id},
    success:function(data) {
      $('#'+child_id_val_opt).append('<option value="" selected>Select a Option</option>');
      $.each(data, function(i, v){
          $('#'+child_id_val_opt).append('<option value="'+v.course_structure_id+'">'+v.title+'</option>');
        });
      
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});


(function($) {
  "use strict";
})(jQuery);
</script>

@endsection
