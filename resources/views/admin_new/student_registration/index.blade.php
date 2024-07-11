@extends(view_admin.'/layouts.master')

@section('parent_title', __('adminstaticword.Curriculum'))
@section('parent_url', __('#'))

@section('title',__('adminstaticword.student_registration'))
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif


@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ __('adminstaticword.student') }} {{ __('adminstaticword.Registration') }}</h5>
      

      @if(permissionCheck(['student_registration']))

        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
            <button href="javascript:void(0);" class="btn btn-label-primary waves-effect waves-light bulk-regBtn" data-action="{{route('course.choose_term')}}" data-title="{{ __('adminstaticword.student') }} {{ __('adminstaticword.Registration') }}" disabled="disabled">
              {{__('adminstaticword.Registration')}}
            </button>

            {{--<a href="{{route('bulkimport.index')}}" data-action="{{route('bulkimport.blukImportForm','student_register')}}" class="btn btn-primary waves-effect waves-light"  data-title="{{ __('adminstaticword.bulk_upload') }}">
              {{__('adminstaticword.bulk_upload')}}
            </a>--}}

            <button type="button" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','student_register')}}" data-title="Bulk Import - Student Registration">Bulk Register</button>
            
          </div>

      @endif

    </div>
  </div>

   <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h6 class="card-header">{{$active_term->term_name}} | {{date('d-m-Y',strtotime($active_term->start_date))}} to {{date('d-m-Y',strtotime($active_term->end_date))}}</h6>
    </div>
  </div>

</div>



<div class="row g-2 mb-2">
  <!-- <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div> -->
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse show"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            {{-- <div class="col-md-3 mb-3">
              <select id="term_id" name="term_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Terms')}}">
                @foreach($terms as $term)
                <option value="{{$term->term_id}}" @if($term->is_admission=='y') selected @endif>{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                @endforeach
              </select>
            </div> --}}
            <div class="col-md-3 mb-3">
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.select')}} {{__('adminstaticword.Programs')}}">
                <option value="">{{__('adminstaticword.select')}} {{__('adminstaticword.Programs')}}</option>
                @foreach($university_programs as $program)
                <option value="{{$program->university_program_id}}">{{$program->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="semester_program_id" name="semester_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.select')}} {{__('adminstaticword.Semesters')}}">
                <option value="">{{__('adminstaticword.select')}} {{__('adminstaticword.Semesters')}}</option>
                @foreach($programs as $program)
                <option value="{{$program->program_id}}">{{$program->name}}</option>
                @endforeach
              </select>
            </div>
            {{--<div class="col-md-3 mb-3">
              <select id="course_type" name="course_type" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}} {{__('adminstaticword.Type')}}">
                <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}} {{__('adminstaticword.Type')}}</option>
                <option value="n">{{__('adminstaticword.Major')}}</option>
                <option value="y">{{__('adminstaticword.Elective')}}</option>
              </select>
            </div> --}}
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
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.program') }}</th>
          <th>{{ __('adminstaticword.promoted_to') }}</th>
         
          <th>{{ __('adminstaticword.Email') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.student')}}",
    ajaxUrl = "{{route('student-registration.index')}}",
    ajaxUpdateStatusUrl = "{{route('course.change_status')}}",
    temp_register_url = "{{route('student-registration.temp_student_registration')}}",
    ur_register_url = "{{route('student-registration.studentUnRegistration')}}"
    ;
   
</script>
<script src='{{asset(theme."assets/page/student_registration.js?v=".time())}}'></script>
<style>
  input[disabled], textarea[disabled], select[disabled], button[disabled] {
    cursor: not-allowed;
  }
</style>
@endsection