@extends(view_teacher.'/layouts.master')
@section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url', __('#'))

@section('title',  __('adminstaticword.Question').' '. __('adminstaticword.Bank'))
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Question')}} {{__('adminstaticword.Bank')}}</h5>

      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">

      <a href="{{route('teacher.question.create')}}" class="btn btn-primary waves-effect waves-light">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Question") }}
      </a>

      <button type="button" class="btn btn-label-primary waves-effect waves-light form-open" data-action="{{route('teacher.bulkimport.blukImportForm','question')}}" data-title='Bulk Import - {{ __("adminstaticword.Question") }}'><i class="ti ti-upload me-1"></i> Bulk Upload</button>

      </div>

    </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">


            <div class="col-md-3 mb-3">
              

              <select id="examination_name_id" name="examination_name_id" class="form-select select2" data-next-id="examination_name_id" data-allow-clear="true" data-placeholder="All Examinations" style="width:100%">


                <option value="">Select Examination Name</option>

                @foreach($exam_name_list as $value)
                  <option value="{{$value->examination_name_id}}">{{$value->name}}</option>
                @endforeach

               
              </select>
            </div>

          

            <div class="col-md-3 mb-3">
              

              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-allow-clear="true" data-placeholder="All Terms" style="width:100%" data-next-url="{{route('ajax.getProgramListByTerm')}}">


                <option value="">Term</option>

                @foreach($term_list as $value)
                  <option value="{{$value->term_id}}">{{$value->term_name}}</option>
                @endforeach

               
              </select>
            </div>



            <div class="col-md-3 mb-3">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-allow-clear="true" data-placeholder="All Semesters" style="width:100%" data-next-url="{{route('ajax.program_term_mst_course')}}">
                <option value="">Semesters</option>

                @foreach($programs as $value)
                  <option value="{{$value->program_id}}">{{$value->name}}</option>
                @endforeach


               
              </select>
            </div>

            <div class="col-md-3 mb-3">
              <select id="course_id" name="course_id" class="form-select hierarch_tagging select2" data-allow-clear="true" data-placeholder="All Courses" data-row="1"  next-url="{{route('ajax.getCourseTagging')}}" style="width:100%">
                <option value="">Course</option>

                @foreach($courses as $value)
                  <option value="{{$value->id}}">{{$value->title}} ({{$value->course_code}})</option>
                @endforeach
              </select>
            </div>


            <div id="dynamic_course_Structure">


            </div>
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive overflow-visible">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th><input type="checkbox" name=""></th>
          <th>{{ __('adminstaticword.Question') }}</th>
          <th>{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Type') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Question')}} {{__('adminstaticword.Bank')}}",
    ajaxUrl = "{{route('teacher.question.index')}}",
    ajaxUpdateStatusUrl = "";
</script>
<script type="text/javascript">
  // Get Form
  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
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
          loadModalSelect2();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });
  $(document).on('change', '#question_type_id', function() {
    //var role=$(this).val();
    $("#exporttemplate").addClass('disablehref');
   
    var question_type_id=$(this).find(":selected").val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    if(question_type_id)
    {


    
      $.ajax({
        url: ajaxurl,
        data: {
          question_type_id : question_type_id,
         
          slug:'question'
        },
        type: 'get',
        success: function(response) {
          $("#exporttemplate").removeClass('disablehref');
          $("#exporttemplate").attr('href', response);
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }


  });
   // validation
  $.validator.setDefaults({ 
    submitHandler: function(form){
      //return true;  
      //var data = $(form).serialize();alert(data);
      var formData = new FormData(document.getElementById("validation-form"));
      $.ajax({
        url: $(form).attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        type: 'POST',
        success: function(response) {
          $('.modal[data-id="commonModal"]').modal('hide');
          if(response.errors) {
            Swal.fire({
              title: 'Warning',
              html:  ajaxError(response.errors),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {
            //loadDT(dt_ajax_table, config);
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then(function() {
              window.location = response.redirect;
            });
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
  });
  $('#validation-form').validate({
    rules: {
      role: {
      required: true,
      },
      formFile: {
      required: true,
      extension: 'xlsx'
      },
      academic_group_id: {
      required: true,
      },
      academic_struct_id: {
      required: true,
      }
    },
    messages: {
        role: {
        required: "Please select role",
        },
        formFile: {
          required: "Please upload file",
          extension:"Please upload a .xlsx file format",
        },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
</script>
<script src='{{asset(theme."assets/page/question_bank.js")}}'></script>
@endsection