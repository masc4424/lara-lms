@extends(theme_admin.'/layouts.master')
@section('parent_title', __('adminstaticword.Curriculum'))
@section('parent_url', __('#'))
@section('title',__('adminstaticword.Active') .' '.__('adminstaticword.Course'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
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
      <h5 class="card-header">{{__('adminstaticword.Active')}} {{ __("adminstaticword.Courses") }}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        @if(permissionCheck(['active_course_export','All Permission']))
        <button type="button" class="btn btn-label-primary waves-effect form-export" data-title="Export {{__('adminstaticword.Active')}} {{__('adminstaticword.Course')}} as xls file" data-action="{{route('course.export_criteria')}}"><i class="ti ti-file-export me-1"></i> Export {{__('adminstaticword.Active')}} {{__('adminstaticword.Course')}}</button>
        @endif
      </div>
    </div>
  </div>
</div>
<!-- New implement -->
<div class="col-xl-12">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        <a href="{{route('course.index')}}" class="nav-link <?=$segment == "elective" ? "" : "active" ?>" role="tab">
          Core
        </a>
      </li>
      </li>
      <li class="nav-item">
        <a href="{{route('course.elective')}}" class="nav-link <?=$segment == "elective" ? "active" : "" ?>" role="tab">
          Elective
        </a>
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li>  
    </ul>
  </div>
</div>
<!-- New implement -->
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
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
            <div class="col-md-3 mb-3">
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-url="{{ route('ajax.getUniversityProgramByTerm') }}" data-next-id="university_program_id"  data-allow-clear="true" data-placeholder="Select a Term">
                @foreach($terms as $term)
                <option value="{{$term->term_id}}" @if($term->term_id == $lest_term_id) selected @endif>{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_data"  data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" data-next-id="program_id" data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}">
                <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}</option>
                @foreach($university_programs as $program)
                <option value="{{$program->university_program_id}}">{{$program->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Semesters')}}">
                <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Semesters')}}</option>
                @foreach($programs as $program)
                <option value="{{$program->program_id}}">{{$program->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <input type="text" name="name" id="name" value="" placeholder="Name" class="form-control" maxlength="30">
            </div>
            <div class="col-md-3 mb-3">
              <input type="text" name="code" id="code" value="" placeholder="Code" class="form-control" maxlength="15">
            </div>
            <div class="col-md-3 mb-3">
              <select id="academic_struct_id" name="academic_struct_id" data-allow-clear="true" data-placeholder="All Accounts" class="form-select select2">
                <option value="">All Accounts</option>
                @if(isset($academic_structure) && !empty($academic_structure))
                  @foreach($academic_structure as $strc)
                  <option value="{{$strc->academic_struct_id}}" {{(isset($row) && ($strc->academic_struct_id==$row->academic_struct_id)) ? 'selected="selected"' : ''}}>{{$strc->name}}</option>
                  @endforeach
                @endif
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <div class="form-group">
                <div class="form-group">
                  <select id="course_category_id" name="course_category_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}">
                    <option value="">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}</option> 
                    @foreach($course_category_list as $course_category)
                      <option value="{{$course_category->course_category_id}}" >{{$course_category->name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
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
  <div class="card-datatable">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Code') }}</th>
          <th>{{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Semester') }}</th>
          <th>{{ __('adminstaticword.Instructors') }}</th>
          <th>{{ __('adminstaticword.MarkingScheme') }}</th>
          <th>{{ __('adminstaticword.Grading_Scheme') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{__('adminstaticword.Course')}}",
  ajaxUrl = "<?=$segment == "elective" ? route('course.elective') : route('course.index') ?>",
  ajaxUpdateStatusUrl = "{{route('course.change_status')}}";
</script>
<script src='{{asset(theme."assets/page/course.js?v=".RELEASE_VERSION)}}'></script>
@endsection