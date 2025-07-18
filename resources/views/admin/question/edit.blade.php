@extends('admin.layouts.master')
@section('body')
@section('title', 'Edit - Question')

@php
$contain = isset($contain_info) ? $contain_info->contain : null;
$paragraph_contain_id = isset($contain_info) ? $contain_info->paragraph_contain_id : null;

@endphp

<section class="content-header">
  <h1>
  {{ __('adminstaticword.Edit') }} {{ __('adminstaticword.Question') }}
    <small>{{ $project_title }}</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('question.index')}}">{{ __('adminstaticword.Question') }}</a></li>
    <li class="active">{{ __('adminstaticword.Edit') }} {{ __('adminstaticword.New') }}</li>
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
      <div class="box box-solid">
        <div class="box-body">
          <form action="{{ route('question.updatestore',$question_header->question_id) }}" method="POST" id="createquestionfrom" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="question_type_id" id="question_type_id" value="{{$question_header->question_type_id}}">

             <div class="row">
              <div class="col-md-12">

                <div class="form-group" id="categories"  @if($paragraph_contain_id == null) style="display: none;" @endif >
                  <div class="pull-right">


                  </div>
                  <br>
                  <label class="text-uppercase" for="exampleInputDetails">{{__('adminstaticword.ADD')}} {{__('adminstaticword.YOUR')}} {{__('adminstaticword.PASSAGE')}} :

                  </label>

                  <textarea id="editor99" name="passage" rows="2" class="form-control editor passage" placeholder="" disabled="disabled">{{$contain}}</textarea>
                  
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4"> 
                <select class="form-control js-example-basic-single" id="question_type_id" disabled>
                  <option value="none" selected disabled hidden> 
                   Select a type of question
                  </option>
                  @foreach($question_type_option as $key=>$value)
                  <option value="{{$value->id}}" @if($question_header->question_type_id == $value->id) selected @endif>{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <hr>
            <div id="question_body"></div>
            <br>
            <br>
            <div class="box-footer">
              <div class="pull-right">
                <button name="submit" value="submit" type="submit" class="btn btn-primary" id="submit" ><i class="fa fa-pencil" aria-hidden="true"></i> {{ __('adminstaticword.Update') }}</button>&nbsp;

                <a href="{{ route('question.edit',$question_header->question_id) }}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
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
  if($('#i').val()>2) {
    var i = parseInt($('#i').val()) - 1;
    $('#i').val(i);
    $('#dynamic_table tbody tr:last-child').remove();
    if($('#i').val()<=2) $("#rem_qua").prop("disabled",true);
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
  var urlLike = "{{ route('question.updatestore',$question_header->question_id) }}";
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
      if($.isEmptyObject(data.error)) {   
        Swal.fire({title: 'Success!',text: "Question updated successfully",icon: 'success',confirmButtonText: 'Ok'})
      }
      else
      {
        Swal.fire({title: 'Error!',text: data.error,icon: 'Error',confirmButtonText: 'Ok'})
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
  else
  {
    Swal.fire({title: 'Error!',text:'Minimum one recode is require',icon: 'Error',confirmButtonText: 'Ok'});
    $("#rem_qua_difficulty").prop("disabled",true);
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
  $(function() {
    $('#download_template').attr('disabled',true);
    var urlLike = "{{route('ajax.getQuestionEditTemplate',$question_header->question_id )}}";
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
        $('#today_add_qustion').hide();
        $(".editor").each(function() {
          if($(this).val() != '') {
            initCkeditor($(this).attr('id'));
          }
        });
        $(".js-example-basic-single").select2();
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
});
})(jQuery);
</script>

@endsection
