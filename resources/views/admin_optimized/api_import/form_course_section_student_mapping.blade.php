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
    <form id="validation-form" class="g-3" method="post">
      {{ csrf_field() }}
      <div class="card">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">Basic Information</h6>
            <hr class="mt-2" />
          </div>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }}</label>
                <select id="c1" name="courseErpId" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @php $selected_course = old('c1', $row->c1 ?? null); @endphp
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
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Section') }}</label>
                <select id="c2" name="sectionErpId" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Section') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @php $selected_section = old('c2', $row->c2 ?? null); @endphp
                  @foreach($sections as $section_val)
                  <option value="{{ $section_val->erp_id }}" {{ $selected_section == $section_val->erp_id ? 'selected' : '' }}>
                    {{ $section_val->name }}
                  </option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Identification_Number') }} </label>
                <input type="text" id="c4" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Identification_Number') }}" name="studentId" maxlength="64" @if(!empty($row->c4)) value="{{$row->c4}}" @else value="{{old('c4')}}" @endif/>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit" name="create_routine" value="save">
          Save
        </button>    
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/course_section_student_mapping_api.js?v=".time())}}'></script>
@endsection