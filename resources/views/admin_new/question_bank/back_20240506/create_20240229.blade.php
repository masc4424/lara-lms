

@extends(view_admin.'/layouts.master')
@section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url',route('question.index'))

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
  <form action="{{ route('question.store') }}" method="POST" id="createquestionfrom" enctype="multipart/form-data">
    {{ csrf_field() }}
    <input type="hidden" name="paragraph_contain_id" id="paragraph_contain_id" value="{{$paragraph_contain_id}}">
    <input type="hidden" name="library_id" value="{{$library_id}}">
    <div class="card g-3 mt-5">
      <div class="card-body row g-3">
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
                          <a  href="{{Route('question.previous_contain')}}" id="Previous_contain" class="float-end form-label text-danger m-lg-n4 p-xxl-1" for="formValidationName"> Click for Add question in pevious contain<i class="text-primary ti ti-pencil "></i> </a>



                        <textarea id="editor99" name="passage" rows="2" class="form-control text-editor passage" placeholder=""   @if($paragraph_contain_id == null) disabled @endif>{{$contain}}</textarea>
                      </div>
                    </div>
                  </div>

                  <div class="form-check d-flex align-items-center mb-3">
                    <div class="col-md-12">
                      <label for="select2Basic" class="form-label">Question Type</label>
                      <select name="question_type_id" id="question_type_id" class="form-select select2" data-allow-clear="true" required>
                        <option value="none" selected disabled hidden> 
                        Select a type of question
                        </option>
                        @foreach($question_type_option as $key=>$value)
                        <option value="{{$value->id}}">{{$value->name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="form-check d-flex align-items-center mb-3">
                    <div class="demo-inline-spacing"> 
                      {{-- 

                      <button  class="btn btn-info  previous" data-id="1" >
                          <i class="ti ti-x ti-xs"></i>
                          <span class="align-middle">Previous</span>
                      </button>

                      !--}}
                      
                      
                      <label  class="btn btn-primary  next" data-id="1">
                          
                          <span class="align-middle">Next</span>
                      </label>
                    </div>
                  </div>

                </div>
              </div>



   


            </div>


            <div class="accordion-item mb-0" data-id="2">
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
                    <span class="h5 mb-1">{{  __('adminstaticword.Question')}} {{  __('adminstaticword.Details')}}</span>
                    
                  </span>
                </button>
              </div>
              <div id="chapterTwo" class="accordion-collapse collapse" data-bs-parent="#courseContent">
                <div class="accordion-body py-3 border-top">

                  <a href="javascript:void(0);" class="form-open_question_show" data-action="{{route('ajax.todayAddQuestion')}}" data-title="{{ __('adminstaticword.View').' '.__('adminstaticword.Question')}}">

                     <label class="btn-label-danger float-end waves-effect"><i class="text-primary ti ti-eye"></i> View Question</label>

                  </a>
                 
                  
                  <div id="question_body">

                  </div>



                  <div class="form-check d-flex align-items-center mb-3">
                    <div class="demo-inline-spacing"> 
                

                      <label  class="btn btn-info  previous" data-id="2" >
                          <i class="ti ti-x ti-xs"></i>
                          <span class="align-middle">Previous</span>
                      </label>

                      
                      <label  class="btn btn-primary  next" data-id="2">
                          
                          <span class="align-middle">Next</span>
                      </label>
                    </div>
                  </div>
                  
                </div>
              </div>
            </div>


            <div class="accordion-item mb-0" data-id="3">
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
                          <i class="ti ti-x ti-xs"></i>
                          <span class="align-middle">Previous</span>
                      </label>

                      
                    </div>
                  </div>

                </div>
              </div>
            </div>

            <div class="col-12">
             
              <div class="demo-inline-spacing">

              @if(permissionCheck(['question.store']))
              <button name="submit" value="submit" type="submit" class="btn btn-primary mt-3 waves-effect waves-light float-end" id="submit" disabled="disabled"><i class="fa fa-plus" aria-hidden="true"></i> {{ __('adminstaticword.Save') }}</button>
              @endif

              &nbsp;

                <a href="{{ route('question.create') }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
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


  loadSelect2();
  loadDatePicker();



$('.categories').on('click',function(){
  var categories = $(this).val();
  if(categories == 'gq')
  {

    $('#categories').removeClass('d-none');
    $('#editor99').attr('disabled',false);

  }
  else
  {
    $('#categories').addClass('d-none');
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



      //$(".js-example-basic-single").select2();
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
$(document).on("click", ".text-editor", function() {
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

        //Swal.fire({title: 'Success!',text: "Question added successfully.",icon: 'success',confirmButtonText: 'Ok'});
        Swal.fire({
          title: "Success",
          text:  "Question added successfully",
          icon: 'success',
          customClass: {
            confirmButton: 'btn btn-primary'
          },
          buttonsStyling: false
        });

        $('#nxt_2').click();
      }
      else
      {
        
        //Swal.fire({title: 'Error!',text: "Question no.",icon: 'warning',confirmButtonText: 'Ok'})
        Swal.fire({
          title: 'Warning',
          html:  ajaxError(data.error),
          icon: 'warning',
          customClass: {
            confirmButton: 'btn btn-primary'
          },
          buttonsStyling: false
        }).then(function (result) {
          if (result.value) {
           $('#submit').attr('disabled',false);
          }
        });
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
    console.log(11)
    var i = parseInt($('#i_difficulty').val()) - 1;
    $('#i_difficulty').val(i);
    $('#dynamic_course_mapping .box-custom:last-child').remove();
    //$('#dynamic_course_mapping .box-custom').remove();
    if($('#i_difficulty').val()<=1) $("#rem_qua_difficulty").prop("disabled",true);
  }
  else {
    console.log(222);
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


/*Select term program*/

$('#question_body1').on('change','.program_term_id',function(){
  var program_term_id = $(this).val();
  var row = $(this).attr('data-row');
  $('#course_id_'+row).empty();
  

  var urlLike = "{{route('ajax.program_term_course')}}";
  $.ajax({
    
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {program_term_id:program_term_id},
    success:function(data) {

      $('#course_id_'+row).append('<option value="" selected>Select a Option</option>');
      $.each(data, function(i, v){
         $('#course_id_'+row).append('<option value="'+i+'">'+v+'</option>');
        });
      
     //$('#dynamic_course_Structure_'+row).append(data);
      
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });

  //ajax.course_by_programterm
  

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

$('.next').on('click',function(){

  var id = $(this).data('id') + 1;
  $('#nxt_'+id).click();


});

$('.previous').on('click',function(){

  var id = $(this).data('id') - 1;
  $('#nxt_'+id).click();

});





/*view question*/
$(document).on('click', '.form-open_question_show', function() {
    var title = $(this).data('title'),
    ajaxFormUrl = $(this).data('action');
    var question_type_id = $('#question_type_id').val();

    $('.modal-footer').hide();

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      data:{question_type_id:question_type_id},
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
       
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })


</script>
@endsection