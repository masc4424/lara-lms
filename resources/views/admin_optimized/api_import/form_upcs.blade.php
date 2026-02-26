@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.api_import') }}">Api Import Module</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.viewLogdata',[$breadcrumbs->module_name,$breadcrumbs->api_import_header_id]) }}">{{$parent_title}}</a>
</li>
@endsection
@section('title', $title)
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form-1" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        @if(isset($row))
        <div class="card-body pb-0">
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>
        </div>
        @endif
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>
          @endif
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }}</label>
                <select id="c1" name="c1" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @php $selected_program = old('c1', $row->c1 ?? null); @endphp
                  @foreach($program as $program_val)
                  <option value="{{ $program_val->erp_id }}" {{ $selected_program == $program_val->erp_id ? 'selected' : '' }}>
                    {{ $program_val->name }}
                  </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }}</label>
                <select id="c2" name="c2" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @php $selected_course = old('c2', $row->c2 ?? null); @endphp
                  @foreach($courses as $course_val)
                  <option value="{{ $course_val->erp_id }}" {{ $selected_course == $course_val->erp_id ? 'selected' : '' }}>
                    {{ $course_val->name }}
                  </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }}  </label>
                <select id="c3" name="c3" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @php $selected_semester = isset($row->c3) ? $row->c3 : old('semester'); @endphp
                  @foreach($semesters as  $val)
                  <option value="{{ $val->erp_id }}" {{ (string)$selected_semester === (string)$val->erp_id ? 'selected' : '' }}>
                    {{ $val->name }}
                  </option>
                  @endforeach
                </select>
              </div>
            </div>   
          </div>  
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    isStudent = "{{ $is_student }}",
    requiredRole = "{{ $required_role }}";
</script>
<script src='{{asset(theme."assets/page/upcs_api.js?v=".time())}}'></script>
@endsection