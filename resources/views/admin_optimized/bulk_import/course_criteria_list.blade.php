@extends(theme_admin.'/layouts.master')
@section('title', __('adminstaticword.BulkAction'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('body')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css")}}' />
<style type="">
  a.disablehref {
    color: inherit;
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
@if(Session::has('error'))
<div class="alert alert-warning alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-warning me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Course Criteria List</h5>
    </div>
  </div>
</div>
<form action="{{ route('bulkimport.CourseCriteriaList') }}" method="POST" id="" enctype="multipart/form-data">
    {{ csrf_field() }}
<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('academic_structure.group.index')}}" data-page="{{__('adminstaticword.BulkAction')}}">
    <table class="dt-row-grouping table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Program') }}</th>
          <th>{{ __('adminstaticword.Semester') }}</th>
          <th>No of optional subjects</th>
          <th>No of compulsory subjects</th>
        </tr>
      </thead>
      <tbody>
      @if(isset($data) && count($data) > 0)
        @foreach($data as $sl => $val_select_data)
        <tr>
          <td>
            {{$val_select_data->name}}
            <input type="hidden" name="university_program_id[]" value="{{$val_select_data->university_program_id}}">
          </td>
          <td>
             {{$val_select_data->semester_name}}
             <input type="hidden" name="program_id[]" value="{{$val_select_data->program_id}}">
          </td>
          <td>
            <select id="no_of_optional_subjects_{{$sl}}" name="no_of_optional_subjects[]" class="form-select select2" data-row="{{$sl}}"  data-placeholder="{{ __('adminstaticword.Select') }} No of optional subjects" >
                    <option value="">{{ __('adminstaticword.Select') }} No of optional subjects</option>
                    @foreach ($dynamicArray as $key => $val)
                      <option value="{{ $val }}" {{(isset($val_select_data) && (optional($val_select_data)->number_of_core_course==$val)) ? 'selected="selected"' : ''}}>{{ $val }}</option>
                    @endforeach
            </select>
          </td>
          <td>
            <select id="no_of_compulsory_subjects_{{$sl}}" name="no_of_compulsory_subjects[]" class="form-select select2" data-row="{{$sl}}"  data-placeholder="{{ __('adminstaticword.Select') }} No of compulsory subjects" >
              <option value="">{{ __('adminstaticword.Select') }} No of compulsory subjects</option>
              @foreach ($dynamicArray as $key => $val)
                <option value="{{ $val }}" {{(isset($val_select_data) && (optional($val_select_data)->number_of_elective_course==$val)) ? 'selected="selected"' : ''}}>{{ $val }}</option>
              @endforeach
            </select>
          </td>
        </tr>
        @endforeach
      @endif
      </tbody>
    </table>
  </div>
</div>
<div class="col-12"> 
  <div class="demo-inline-spacing"> 
    <button name="submit" value="submit" type="submit" class="btn btn-primary mt-3 waves-effect waves-light float-end" id="submit"> {{ __('adminstaticword.Save') }}</button>&nbsp; 
  </div>
</div>
</form>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
@endsection