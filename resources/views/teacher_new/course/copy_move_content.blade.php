@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('teacher.course.index')}}">{{__('adminstaticword.Course')}}</a> 
</li>
@endsection
@section('title',$title)
@section('body')
<style>
.accordion-button::before {
    flex-shrink: 0;
    width: var(--bs-accordion-btn-icon-width);
    height: var(--bs-accordion-btn-icon-width);
    content: "";
    margin-right:5px;
    background-image: var(--bs-accordion-btn-icon);
    background-repeat: no-repeat;
    background-size: var(--bs-accordion-btn-icon-width);
    transition: var(--bs-accordion-btn-icon-transition);
}
.accordion-button:not(.collapsed)::before {
    background-image: var(--bs-accordion-btn-active-icon);
    transform: var(--bs-accordion-btn-icon-transform);
}
.accordion-button::after {
  display:none
}
.accordion.accordion-without-arrow .accordion-button::before {
  background-image: none !important;
  width: 0px;
}
</style>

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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$contents->media_title}} will be {{($action=='move') ? 'moved' : 'copied'}} to</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form-1" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <h6>{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}</h6>
      <div class="card mb-3">
        <div class="card-body">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Term') }}  <span class="text-danger">*</span></label>
                <select id="active_term" data-id="id" name="active_term" class="form-select filter_data select2" data-next-id="active_course" data-next-url="{{route('teacher.course_by_term')}}" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Term') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Term') }}</option>
                  @foreach($terms as $term)
                  <option value="{{$term->term_id}}">{{$term->term_name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }}  <span class="text-danger">*</span></label>
                <select id="active_course" name="active_course" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3 section_id_container d-none">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Section') }}  <span class="text-danger">*</span></label>
                <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="false" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Section') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Section') }}</option>
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>
      <h6>Choose Location</h6>
      <div class="card">
        <div class="card-body" id="structure_hierarchy">
          <div class="text-center">
            <p class="card-text">Module will be visible once you select the course</p>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scripts')
<script>
  $(function () {
    loadSelect2();
    $('#active_course').on('change', function() {
      var courseId = $(this).val();
      var courseStructureId = '';
      var parentCourseStructureId = null;
      var action = '';
      var section_id = '';
      $('.section_id_container').addClass('d-none');
      if(courseId) {
        get_course_structure(courseId,courseStructureId,parentCourseStructureId,action,section_id);
      } else {
        $('#structure_hierarchy').html('<div class="text-center"><p class="card-text">Module will be visible once you select the course</p></div>')
        toastr.error("Please select one course");
      }
    })
    $('#section_id').on('change', function() {
      var courseId = $('#active_course').val();
      var courseStructureId = '';
      var parentCourseStructureId = null;
      var action = '';
      var section_id = $(this).val();
      if(courseId) {
        get_course_structure(courseId,courseStructureId,parentCourseStructureId,action,section_id);
      } else {
        $('#structure_hierarchy').html('<div class="text-center"><p class="card-text">Module will be visible once you select the course</p></div>')
        toastr.error("Please select one course");
      }
    }) 
    $(document).on('click', '.paste-content', function () {
      var courseId = $('#active_course').val();
      var courseStructureId = $(this).data('course-structure-id');
      var parentCourseStructureId = $(this).data('parent-course-structure-id');
      var action = '{{$action}}';
      var section_id = $('#section_id').length>0 ? $('#section_id').val() : '';
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: "{{route('teacher.course.paste_content')}}",
        data:{course_structure_id:courseStructureId,action:action},
        dataType : "json",
        beforeSend:function(){ 
        },
        success:function(response){
          if(response.errors) {
            toastr.error(response.errors);
          } else {
            toastr.success(response.success);
            get_course_structure(courseId,courseStructureId,parentCourseStructureId,action,section_id);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    })
    $(document).on('click', '.undo-content', function () {
      var courseId = $('#active_course').val();
      var courseStructureId = $(this).data('course-structure-id');
      var parentCourseStructureId = $(this).data('parent-course-structure-id');
      var action = 'undo';
      var section_id = $('#section_id').length>0 ? $('#section_id').val() : '';
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: "{{route('teacher.course.undo_content')}}",
        data:{course_structure_id:courseStructureId,action:action},
        dataType : "json",
        beforeSend:function(){ 
        },
        success:function(response){
          if(response.errors) {
            toastr.error(response.errors);
          } else {
            toastr.success(response.success);
            get_course_structure(courseId,courseStructureId,parentCourseStructureId,'undo',section_id);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    })
  })
  function get_course_structure(courseId,courseStructureId,parentCourseStructureId,action,sectionId)
  {
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: "{{route('teacher.course.get_course_structure')}}",
      data:{id:courseId,course_structure_id:parentCourseStructureId,section_id:sectionId},
      dataType : "json",
      beforeSend:function(){ 
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
        } else {
          if(parentCourseStructureId!== null) {
            $('#structure_hierarchy').find('#course_structure'+parentCourseStructureId).html(data.html);
            if(action=='copy') {
              $('.paste-content').addClass('d-none');
              $('.undo-content[data-course-structure-id="'+courseStructureId+'"]').removeClass('d-none');
              $('.is_recent').html('<span class="badge bg-label-success me-3">Copied</span>')
            } else if(action=='move') {
              $('.paste-content').addClass('d-none');
              $('.undo-content[data-course-structure-id="'+courseStructureId+'"]').removeClass('d-none');
              $('.is_recent').html('<span class="badge bg-label-success me-3">Moved</span>')
            }
            else if(action=='undo') {
              $('.paste-content[data-course-structure-id="'+courseStructureId+'"]').removeClass('d-none');
              $('.undo-content').addClass('d-none');
            }
          } else {
            if(data.structure_hierarchy) {
              if(data.html) {
                $('#structure_hierarchy').html(data.html);
              } else {
                $('#structure_hierarchy').html('<div class="text-center"><p class="card-text">Sorry! No data found.</p></div>')
              }
            } else {
              $('.section_id_container').removeClass('d-none');
              $('#section_id').html(data.html);
              $('#structure_hierarchy').html('<div class="text-center"><p class="card-text">Module will be visible once you select the section</p></div>')
            }
          }
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  }
</script>
@endsection