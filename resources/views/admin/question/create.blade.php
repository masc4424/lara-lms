@extends('admin.layouts.master')
@section('body')
@section('title', 'Add - Question')
@php
$contain = isset($contain_info) ? $contain_info->contain : null;
$paragraph_contain_id = isset($contain_info) ? $contain_info->paragraph_contain_id : null;
@endphp

<section class="content-header">
  <h1>
  {{ __('adminstaticword.Add') }} {{ __('adminstaticword.Question') }}
    <small>{{ $project_title }}</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('question.index')}}">{{ __('adminstaticword.Question') }}</a></li>
    <li class="active">{{ __('adminstaticword.Add') }} {{ __('adminstaticword.New') }}</li>
  </ol>
</section>

<section class="content">
  <div class="row">
    <div class="col-md-12">
      @if($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      <div class="box box-primary">
        <div class="box-body">
          <form action="{{ route('question.store') }}" method="POST" id="createquestionfrom" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="paragraph_contain_id" id="paragraph_contain_id" value="{{$paragraph_contain_id}}">
            <input type="hidden" name="library_id" value="{{$library_id}}">
            <div class="row">
              <div class="col-md-6"> 
                <div class="form-group">
                  <label class="radio-inline">
                    <input type="radio" @if($paragraph_contain_id == null)checked @endif name="categories" class="categories" value="iq"> Individual Question
                  </label>
                  <label class="radio-inline">
                    <input type="radio"  @if($paragraph_contain_id != null)checked @endif name="categories" class="categories" value="gq"> Group Question
                  </label>
                </div>
              </div>

            </div>
            <br>

            <div class="row">
              <div class="col-md-12">

                <div class="form-group" id="categories"  @if($paragraph_contain_id == null) style="display: none;" @endif >
                  <div class="pull-right">

                    <a  href="{{Route('question.previous_contain')}}" id="Previous_contain" class="text-danger"> Click for Add question in pevious contain <i class="ion ion-ios-pricetag-outline" style="font-size: 30px;" aria-hidden="true"></i> </a>


                  </div>
                  <br>
                  <label class="text-uppercase" for="exampleInputDetails">{{__('adminstaticword.ADD')}} {{__('adminstaticword.YOUR')}} {{__('adminstaticword.PASSAGE')}} :

                  </label>

                  <textarea id="editor99" name="passage" rows="2" class="form-control editor passage" placeholder=""   @if($paragraph_contain_id == null) disabled @endif>{{$contain}}</textarea>
                  
                </div>
              </div>
            </div>




            <div class="row">

              <style type="text/css">

                select 
                {
                  font-family: 'FontAwesome', 'sans-serif';
                }
                </style>

              

              <div class="col-md-4"> 
                <select class="form-control js-example-basic-single" name="question_type_id" id="question_type_id" required>
                  <option value="none" selected disabled hidden> 
                   Select a type of question
                  </option>

                  @foreach($question_type_option as $key=>$value)
                  <option value="{{$value->id}}">{!! $value->name !!}</option>
                  @endforeach

                </select>
              </div>



              <div class="col-md-8"> 
                @if($library_id < 1)
                {{-- 
                <div class="pull-right">
                  <button class="btn btn-success" disabled="disabled" id="download_template" ><i class="fa fa-download" aria-hidden="true"></i> Download Template</button>&nbsp;
                  <button class="btn btn-warning" id="upload_excel"> <i class="fa fa-upload" aria-hidden="true"></i> Upload Excel</button>
                </div>
                !--}}
                @endif
              </div>
            </div>
            <hr>
            <div id="question_body">
            </div>
            <br>
            <br>

            <div id="question_body1">


            {!!$course_question_difficulty_html!!}

            </div>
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
        $('#question_type_id').change();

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

/*Today question*/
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
$('#question_body1').on('click','#rem_qua_difficulty',function(){
  if($('#i_difficulty').val()>1)
  {
    var i = parseInt($('#i_difficulty').val()) - 1;
    $('#i_difficulty').val(i);
    $('#dynamic_course_mapping .box-custom:last-child').remove();
    if($('#i_difficulty').val()<=1) $("#rem_qua_difficulty").prop("disabled",true);
  }
  
});

$('#question_body1').on('click','#add_qua_difficulty',function(){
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
$('#question_body1').on('change','.hierarch_tagging',function() {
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
$('#question_body1').on('change','.course_struct_opt',function() {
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
