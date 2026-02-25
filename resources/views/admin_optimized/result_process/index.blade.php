@extends(theme_admin.'/layouts.master')
@section('parent_title', __('adminstaticword.Results'))
@section('parent_url', __('#'))
@section('title',__('adminstaticword.Publish') .' '.__('adminstaticword.Result'))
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
      <h5 class="card-header">{{__('adminstaticword.Result')}} {{__('adminstaticword.Publish')}}</h5>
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
            <div class="col-md-4 mb-3">
              <label for="term_id" class="form-label">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
              <select id="term_id" name="term_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.select_a_term')}}" required>
                @foreach($terms as $term)
                <option value="{{$term->term_id}}" @if($term->term_id == $lest_term_id) selected @endif>{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label for="term_id" class="form-label">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_data"  data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" data-next-id="program_id" data-allow-clear="true" data-placeholder="{{__('adminstaticword.select_a_program')}}" required>
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
                @foreach($university_programs as $program)
                <option value="{{$program->university_program_id}}">{{$program->name}} ({{$program->code}})</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label for="course_code" class="form-label">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
              <select id="program_id" name="program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} a {{__('adminstaticword.Semesters')}}" required>
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Semesters')}}</option>
                @foreach($programs as $program)
                <option value="{{$program->program_id}}">{{$program->name}}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4 mb-3">
              <label for="academic_struct_id" class="form-label">{{ __('adminstaticword.Account') }} </label>
              <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}">
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
                @if(isset($academic_structure) && !empty($academic_structure))
                  @foreach($academic_structure as $strc)
                  <option value="{{$strc->academic_struct_id}}" {{(isset($row) && ($strc->academic_struct_id==$row->academic_struct_id)) ? 'selected="selected"' : ''}}>{{$strc->name}}</option>
                  @endforeach
                @endif
              </select>
            </div>

            <div class="col-md-4 mb-3">
              <label for="course_code" class="form-label">{{ __('adminstaticword.Section') }}</label>
              <select id="section_id" name="section_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} a {{__('adminstaticword.Section')}}">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Section')}}</option>
                @foreach($sections as $section)
                  <option value="{{$section->section_id}}">{{$section->name}}</option>
                @endforeach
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
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-end mb-2 mt-1">     
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        <form method="post" class="form-publish-all d-none" action="{{route('grading-certificate.result_publish.publish_all')}}">
          {{ csrf_field() }}
          <button type="submit" class="btn btn-primary waves-effect waves-light publish-user btn-publish">
            {{__('adminstaticword.Publish')}}
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('grading-certificate.result_publish.index')}}" data-page="{{__('adminstaticword.Result')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          {{-- <th></th> --}}
          <th>{{ __('adminstaticword.Term') }}</th>
          <th>{{ __('adminstaticword.Program') }}</th>
          <th>{{ __('adminstaticword.Semester') }}</th>
          <th>{{ __('adminstaticword.Credit') }} {{ __('adminstaticword.Point') }}</th>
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
<script src='{{asset(theme."assets/page/result_publish.js?v=".RELEASE_VERSION)}}'></script>
@endsection