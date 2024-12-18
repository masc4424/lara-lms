@extends(view_admin.'/layouts.master')
@section('title', 'Marksheet')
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4">
      <h6 class="card-header"><i class="ti ti-arrow-left me-1"></i>New Marksheets</h6>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
                  <a href="#" class="btn btn-secondary waves-effect waves-light">Generate Now</a>
                
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md mb-4 mb-md-2">
    <div class="accordion mt-3" id="accordionExample">
      <div class="card accordion-item active">
        <h2 class="accordion-header" id="headingOne">
          <button
            type="button"
            class="accordion-button"
            data-bs-toggle="collapse"
            data-bs-target="#accordionOne"
            aria-expanded="true"
            aria-controls="accordionOne">
            Select the following to get the list of students -
          </button>
        </h2>

        <div
          id="accordionOne"
          class="accordion-collapse collapse show"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="row justify-content-center1">
            <div class="col-md-3 mb-3">
              <label class="form-label" for="formValidationName">Term  <span class="text-danger">*</span></label>
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}" data-allow-clear="true" data-placeholder="Select Term" style="width:100%">
                <option value="">Select Term</option>
                @foreach($terms as $key=>$value)
                <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label" for="formValidationName">Program  <span class="text-danger">*</span></label>
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
                @foreach($university_programs as $program)
                <option value="{{$program->university_program_id}}">{{$program->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label" for="formValidationName">Semesters  <span class="text-danger">*</span></label>
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Semester" style="width:100%">
                <option value="">Select Semester</option>
              </select>
            </div>

            {{-- 
            <div class="col-md-3 mb-3">
              <select id="course_type" name="course_type" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}} {{__('adminstaticword.Type')}}">
                <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}} {{__('adminstaticword.Type')}}</option>
                <option value="n">{{__('adminstaticword.Major')}}</option>
                <option value="y">{{__('adminstaticword.Elective')}}</option>
              </select>
            </div>
            --}}

          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Get Students</button>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>       
</div>

{{-- ///  Else part  //// !--}}

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Marksheet</h5>
    </div>
  </div>
</div>
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <div class="text-center">
        <img class="w-auto" src="{{ url('images/default/marksheet_blank.png') }}" alt="No Marksheet">
    </div>
    <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light mt-4" title="Add Generate">
            <i class="ti ti-plus me-1"></i>Generate
        </a>
  </div>
</div>


@endsection
@section('scripts')
<script>
  var columns = [0,1];
  var title = '';
</script>
<script src='{{asset(theme."assets/page/report_course_students.js?v=".time())}}'></script>
@endsection