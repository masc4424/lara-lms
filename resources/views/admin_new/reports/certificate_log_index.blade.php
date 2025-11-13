@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Certificate') . ' ' . __('adminstaticword.Log'))
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')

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
      <h5 class="card-header">{{ __('adminstaticword.Certificate') }} {{ __('adminstaticword.Log') }}</h5>
    </div>
  </div>
</div>
<div class="accordion" id="accordionExample">
  <div class="card accordion-item">
    <h6 class="accordion-header" id="headingTwo">
      <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
        {{ __('adminstaticword.Search') }}
      </button>
    </h6>
    <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div class="row justify-content-center1">
          <div class="col-md-4 mb-2">
            <label for="term_id">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
            <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-next-id="course_id" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" required>
              @foreach($terms as $term)
              <option value="{{$term->term_id}}" >{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4 mb-2">
            <label for="course_id">{{ __('adminstaticword.Course') }} <span class="text-danger">*</span></label>
            <select id="course_id" name="course_id" class="form-select filter_multi select2" data-next-id="section_id" data-next-url="{{route('ajax.getSectionListByCourse')}}" data-template-url="{{ route('grading-certificate.get-course-certificate-template') }}" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}" required>
              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}</option>
            </select>
          </div>

          <div class="col-md-4 mb-2">
            <label for="course_id">{{ __('adminstaticword.Section') }} <span class="text-danger">*</span></label>
            <select id="section_id" name="section_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Section') }}" required>
              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Section') }}</option>

            </select>
          </div>

          <div class="col-md-4 mb-2">
            <label for="certificate_no">{{ __('adminstaticword.Certificate') }} {{ __('adminstaticword.Number') }} </label>
            <input type="text" name="certificate_no" id="certificate_no" value="" placeholder="" class="form-control">
          </div>

          <div class="col-md-4 mb-2">
            <label for="identification_number">{{ __('adminstaticword.Student') }} {{ __('adminstaticword.ID') }} </label>
            <input type="text" name="identification_number" id="identification_number" value="" placeholder="" class="form-control">
          </div>

          <div class="col-md-4 mb-2">
            <label for="student_name">{{ __('adminstaticword.Name') }} </label>
            <input type="text" name="student_name" id="student_name" value="" placeholder="" class="form-control">
          </div>

          <div class="col-md-4 mb-2 form-group">
            <label for="publish_date">{{ __('adminstaticword.Date') }} </label>
            <div class="input-group datepicker" id="datepickerEnd">
              <input type="text" id="publish_date" name="publish_date" class="form-control" placeholder="DD-MM-YYYY" value="" autocomplete="off" data-input>
              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
            </div>
          </div>
          
          <div class="col-md-4 mb-4">
            <label for="email">{{ __('adminstaticword.Email') }} </label>
            <input type="email" name="email" id="email" value="" placeholder="" class="form-control">
          </div>
        </div>
        <div class="justify-content-center mt-3 text-center">
          <a href="" class="btn btn-label-primary waves-effect">Reset</a>
          <button type="submit" id="search" name="search" class="btn btn-primary waves-effect waves-light text-white m-1">Search</button>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card mt-3">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('reports.certificate_logs_index')}}" data-page="{{ __('adminstaticword.Certificate') }} {{ __('adminstaticword.Log') }}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{__('adminstaticword.Name')}}</th>
          <th>{{__('adminstaticword.Certificate')}} {{__('adminstaticword.number')}}</th>
          <th>{{__('adminstaticword.Course')}}</th>
          <th>{{__('adminstaticword.Term')}}</th>
          <th>{{__('adminstaticword.Date')}}</th>
          <th>{{__('adminstaticword.action')}}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/certificate_log.js?v=".time())}}'></script>
@endsection