@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">{{__('adminstaticword.Curriculum')}}</a> 
</li>
<li class="breadcrumb-item">
  <a href="{{ route('course.index') }}">{{__('adminstaticword.Active') .' '.__('adminstaticword.Course')}}</a>
</li>
@endsection
@section('title','Copy Content')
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">Acids, Bases & Salts Notes.pdf will be copied to</h5>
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
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }}  <span class="text-danger">*</span></label>
                <select id="active_course" name="active_course" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}</option>
                  @foreach($courses as $course)
                  <option value="{{$course->id}}">{{$course->title}} ({{$course->course_code}})</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>
      <h6>Choose Location</h6>
      <div class="card">
        <div class="card-body" id="structure_hierarchy"></div>
      </div>
      <div class="col-12">
        <div class="float-end">
        <button class="btn btn-primary mt-3 waves-effect waves-light" type="submit">
          {{ __('adminstaticword.Submit') }}
        </button>
        <a href="#" class="btn btn-label-secondary cancel-subscription mt-3 waves-effect">Cancel</a>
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
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: "{{route('course.get_course_structure')}}",
        data:{id:courseId},
        dataType : "json",
        beforeSend:function(){ 
        },
        success:function(data){
          if(data.error) {
            toastr.error(data.error);
          } else {
            $('#structure_hierarchy').html(data.html);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }) 
  })
</script>
@endsection