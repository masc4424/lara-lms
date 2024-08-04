

@extends(view_teacher.'/layouts.master')
@section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url',route('teacher.question.index'))

@section('title',  __('adminstaticword.Add').' '. __('adminstaticword.Question'))


@section('body')



@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


  
<?php
$contain= isset($contain_info) ? $contain_info->contain : null;

$paragraph_contain_id = isset($contain_info) ? $contain_info->paragraph_contain_id : null;
?>


  <form action="{{ route('teacher.question.store') }}" method="POST" id="createquestionfrom" enctype="multipart/form-data">
    {{ csrf_field() }}
    <input type="hidden" name="question_type_id" id="question_type_id" value="{{$question_header->question_type_id}}">
    <input type="hidden" name="question_type_label_id" id="question_type_label_id" value="{{$question_header->question_type_label_id}}">

     <div class="row">
      <div class="col-12">
    
        <div class="card ">
          <div class="card-body ">
            <div class="col-lg-12">
              <div class="accordion stick-top accordion-bordered" id="courseContent">


                <div class="accordion-item active mb-0">
                  <div class="accordion-header" id="headingOne">
                    <button

                      id="nxt_1"
                      type="button"
                      class="accordion-button bg-lighter rounded-0"
                      data-bs-toggle="collapse"
                      data-bs-target="#Basis_of_question"
                      aria-expanded="true"
                      aria-controls="Basis_of_question">
                      <span class="d-flex flex-column">
                        <span class="h5 mb-1">{{__('adminstaticword.Basis_of') }} {{__('adminstaticword.Question') }} </span>
                        
                      </span>
                    </button>
                  </div>
                  <div id="Basis_of_question" class="accordion-collapse collapse show" data-bs-parent="#courseContent">
                    <div class="accordion-body py-3 border-top">

                      <div class="form-check d-flex align-items-center mb-3">
                        <div class="form-check form-check-inline">
                          <input
                            class="form-check-input categories"
                            type="radio"
                            name="categories"
                            id="inlineRadio1"
                            value="iq" 
                            @if($paragraph_contain_id == null)checked @endif
                            />
                          <label class="form-check-label" for="inlineRadio1">Individual Question </label>
                        </div>

                        <div class="form-check form-check-inline">
                          <input
                            class="form-check-input categories"
                            type="radio"
                            name="categories"
                            id="inlineRadio2"
                            value="gq"
                            @if($paragraph_contain_id != null)checked @endif 

                            />
                          <label class="form-check-label" for="inlineRadio2">Group Question</label>
                        </div>
                      </div>

                      <div class="form-check d-flex align-items-center mb-3  @if($paragraph_contain_id == null) d-none @endif" id="categories">
                        <div class="col-md-12">
                          <div class="form-group mb-3">
                            <a  href="{{Route('teacher.question.previous_contain')}}" id="Previous_contain" class="float-end form-label text-danger" for="formValidationName"> Click for Add question in pevious contain<i class="text-primary ti ti-pencil"></i> </a>

                            <textarea id="editor99" name="passage" rows="2" class="form-control editor passage" placeholder=""   @if($paragraph_contain_id == null) disabled @endif>{{$contain}}</textarea>
                          </div>
                        </div>
                      </div>

                      <div class="form-check d-flex align-items-center mb-3">
                        <div class="col-md-12">
                          <label for="select2Basic" class="form-label">Question Type</label>
                          <select disabled  class="select2 form-select form-select-lg" data-allow-clear="true" required>
                            <option value="none" selected disabled hidden> 
                            Select a type of question
                            </option>
                            @foreach($question_type_option as $key=>$value)
                            <option value="{{$value->id}}" {{$value->id == $question_header->question_type_label_id ? 'selected' : ''}}>{{$value->name}}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>

                      <div class="form-check d-flex align-items-center mb-3">
                        <div class="demo-inline-spacing"> 
                          {{-- 

                          <label  class="btn btn-info  previous" data-id="1" >
                              <i class="ti ti-x ti-xs"></i>
                              <span class="align-middle">Previous</span>
                          </label>

                          !--}}
                          
                          
                          <label  class="btn btn-primary  next" data-id="1">
                          <i class="ti ti-corner-right-down ms-1"></i>
                              <span class="align-middle">Next</span>
                          </label>
                        </div>
                      </div>


                    </div>
                  </div>
                </div>


                <div class="accordion-item mb-0">
                  <div class="accordion-header" id="headingTwo">
                    <button

                      id="nxt_2"
                      type="button"
                      class="bg-lighter rounded-0 accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#chapterTwo"
                      aria-expanded="false"
                      aria-controls="chapterTwo">
                      <span class="d-flex flex-column">
                        <span class="h5 mb-1">{{  __('adminstaticword.Question')}} {{  __('adminstaticword.Detail')}}</span>
                        
                      </span>
                    </button>
                  </div>
                  <div id="chapterTwo" class="accordion-collapse collapse" data-bs-parent="#courseContent">
                    <div class="accordion-body py-3 border-top">
                      
                      <div id="question_body">

                      </div>


                      <div class="form-check d-flex align-items-center mb-3">
                        <div class="demo-inline-spacing"> 
                    

                          <label  class="btn btn-info  previous" data-id="2" >
                            <i class="ti ti-corner-left-up ms-1"></i>
                              <span class="align-middle">Previous</span>
                          </label>

                          
                          <label  class="btn btn-primary  next" data-id="2">
                          <i class="ti ti-corner-right-down ms-1"></i>
                              <span class="align-middle">Next</span>
                          </label>
                        </div>
                      </div>

                      
                    </div>
                  </div>
                </div>


                <div class="accordion-item mb-0">
                  <div class="accordion-header" id="headingThree">
                    <button
                      id="nxt_3"
                      type="button"
                      class="bg-lighter rounded-0 accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#chapterThree"
                      aria-expanded="false"
                      aria-controls="chapterThree">
                      <span class="d-flex flex-column">
                        <span class="h5 mb-1">{{  __('adminstaticword.Related_to') }} {{  __('adminstaticword.Question') }} </span>
                        
                      </span>
                    </button>
                  </div>
                  <div id="chapterThree" class="accordion-collapse collapse" data-bs-parent="#courseContent">
                    <div class="accordion-body py-3 border-top">
                      
                      <div id="question_body1">
                        {!!$course_question_difficulty_html!!}
                      </div>


                      <div class="form-check d-flex align-items-center mb-3">
                        <div class="demo-inline-spacing"> 
                          
                          <label  class="btn btn-info  previous" data-id="3" >
                            <i class="ti ti-corner-left-up ms-1"></i>
                              <span class="align-middle">Previous</span>
                          </label>

                          
                        </div>
                      </div>

                 
                
                      
                    </div>
                  </div>
                </div>

                <div class="col-12">
                 
                  <div class="demo-inline-spacing"> 
                  <button name="submit" value="submit" type="submit" class="btn btn-primary mt-3 waves-effect waves-light float-end" id="submit" ><i class="fa fa-plus" aria-hidden="true"></i> {{ __('adminstaticword.Save') }}</button>&nbsp;

                    <a href="{{ route('teacher.question.create') }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
                  </div>
                  </div>


                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
      


     


  </form>

        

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
  var urlLike = "{{route('teacher.question.export')}}?";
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
$(document).on("click", ".text-editor", function() {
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
  var question_type_label_id = $('#question_type_label_id').val();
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
    data: {i:i,question_type:question_type_id,question_type_label_id:question_type_label_id},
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
  var urlLike = "{{ route('teacher.question.updatestore',$question_header->question_id) }}";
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
        //Swal.fire({title: 'Success!',text: "Question updated successfully",icon: 'success',confirmButtonText: 'Ok'})
        Swal.fire({
          title: "Success",
          text:  "Question has been updated successfully",
          icon: 'success',
          customClass: {
            confirmButton: 'btn btn-primary'
          },
          buttonsStyling: false
        }).then(function() {
              window.location = data.redirect;
            });
      }
      else
      {
        //Swal.fire({title: 'Error!',text: data.error,icon: 'Error',confirmButtonText: 'Ok'})
        Swal.fire({
              title: 'Warning',
              text:  "Some error occurred. Please try again",
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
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


$('.next').on('click',function(){

  var id = $(this).data('id') + 1;
  $('#nxt_'+id).click();


});

$('.previous').on('click',function(){

  var id = $(this).data('id') - 1;
  $('#nxt_'+id).click();

});


(function($) {
  "use strict";
  $(function() {
    $('#download_template').attr('disabled',true);
    var urlLike = "{{route('ajax.getQuestionEditTemplate',$question_header->question_id )}}";
    var question_type_id = $('#question_type_id').val();
    var question_type_label_id = $('#question_type_label_id').val();
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,
      data: {question_type_id: question_type_id,question_type_label_id:question_type_label_id},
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
