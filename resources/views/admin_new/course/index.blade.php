@extends(view_admin.'/layouts.master')

@section('parent_title', __('adminstaticword.Curriculum'))
@section('parent_url', __('#'))

@section('title',__('adminstaticword.Active') .' '.__('adminstaticword.Course'))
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
      <h5 class="card-header">{{__('adminstaticword.Active')}} {{ __("adminstaticword.Course") }}</h5>

      @if(permissionCheck(['active_course_create']))
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('course.choose_term')}}" data-title="{{ __('adminstaticword.Choose') }} {{ __('adminstaticword.Terms') }}">
        <i class="ti ti-plus me-1"></i>{{__('adminstaticword.Active')}} {{ __("adminstaticword.Course") }}
      </a>
      @endif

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
              <input type="text" name="name" id="name" value="" placeholder="Name" class="form-control" maxlength="30">
            </div>

            <div class="col-md-3 mb-3">
              <input type="text" name="code" id="code" value="" placeholder="Code" class="form-control" maxlength="15">
            </div>

            <div class="col-md-3 mb-3">
              <select id="term_id" name="term_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="Term">
                <option value="">Term</option>
                @foreach($terms as $term)
                <option value="{{$term->term_id}}">{{$term->term_name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="Programme">
                <option value="">Programme</option>
                @foreach($programs as $program)
                <option value="{{$program->program_id}}">{{$program->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="course_type" name="course_type" class="form-select  filter_multi"  data-allow-clear="true" data-placeholder="Course Type">
                <option value="">Type Course</option>
                
                <option value="y">Electrive</option>
                <option value="n">Major</option>
              
              </select>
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
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __("adminstaticword.Course") }} {{ __('adminstaticword.Code') }}</th>
          <th>{{ __("adminstaticword.Course") }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Semester') }}</th>
          <th>{{ __('adminstaticword.Instructors') }}</th>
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
var page = "{{__('adminstaticword.Course')}}",
    ajaxUrl = "{{route('course.index')}}",
    ajaxUpdateStatusUrl = "{{route('course.change_status')}}";
   
</script>
<script src='{{asset(theme."assets/page/course.js?v=".time())}}'></script>
@endsection