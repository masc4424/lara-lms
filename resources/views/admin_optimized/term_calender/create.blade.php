@extends(theme_admin.'/layouts.master')

@section('breadcrumbs')
@endsection
@section('title', __('adminstaticword.Term').' '.__('adminstaticword.calender'))

@section('title', __('adminstaticword.Term'))  {{ __('adminstaticword.calender') }}

@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/tagify/tagify.css")}}' />

@endsection

@section('body')
@if(Session::has('success') || Session::has('error'))
    @if(Session::has('success'))
        <div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
            <span class="alert-icon alert-icon-lg text-success me-2">
                <i class="ti ti-check ti-sm"></i>
            </span>
            <div class="d-flex flex-column ps-1">
                <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @else
        <div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
            <span class="alert-icon alert-icon-lg text-danger me-2">
                <i class="fa-solid fa-xmark"></i>
            </span>
            <div class="d-flex flex-column ps-1">
                <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
    @php Session::forget('success'); Session::forget('error'); @endphp
@endif
<form id="validation-form">
<div class="card">
  <div class="row card-body">
    <div class="col-md-4 mb-3">
          <label for="category_calender_activity_id" class="form-label">{{ __('adminstaticword.Term') }} {{ __('adminstaticword.Activity') }}</label>
          <select id="category_calender_activity_id" name="category_calender_activity_id" class="form-select select2"
              data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Term') }} {{ __('adminstaticword.Activity') }}">
              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Term') }} {{ __('adminstaticword.Activity') }}</option>
              @foreach($categories as $cat)
                  <option value="{{ $cat->category_calender_activity_id }}">{{ $cat->name }}</option>
              @endforeach
          </select>
      </div>
      <div class="col-md-4 mb-3">
          <label for="term_id" class="form-label"> {{ __('adminstaticword.Term') }}</label>
          <select id="term_id" name="term_id" class="form-select select2 filter_data"
              data-allow-clear="true" data-placeholder="Select Term" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}">
              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Term') }}</option>
              @foreach($terms as $term)
                  <option value="{{ $term->term_id }}">{{ $term->term_name }}</option>
              @endforeach
          </select>
      </div>

      <div class="col-md-4 mb-3">
          <label for="program_id" class="form-label"> {{ __('adminstaticword.Semester') }}</label>
          <div class="form-group mb-3">
            <select id="program_id" name="program_ids[]" class="form-select  select2"  data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}" multiple>
            <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
      
          </select>
        </div>
      </div>

       <div class="col-md-4 mb-4 form-group">
          <label for="start_on" class="form-label">{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Date') }}</label>
            <div class="input-group datetimepicker datetimepicker-disable-past  has-end-datetimepicker" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd">
              <input type="text" id="start_on" name="start_on" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{ old('start_on', isset($row) && $row->start_on ? \Carbon\Carbon::parse($row->start_on)->format('d-m-Y H:i') : '') }}" autocomplete="off" data-input>
              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
          </div>
      </div>

      <div class="col-md-4 mb-4 form-group">
          <label for="end_at" class="form-label">{{ __('adminstaticword.End') }} {{ __('adminstaticword.Date') }}</label>
            <div class="input-group datetimepicker-disable-past" id="dateTimePickerEnd">
              <input type="text" id="end_at" name="end_at" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{ old('end_at', isset($row) && $row->end_at ? \Carbon\Carbon::parse($row->end_at)->format('d-m-Y H:i') : '') }}" autocomplete="off" data-input>
              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
          </div>
      </div>
  </div>
</div>
<div class="mt-2 text-end">
  <button type="button" id="btnNext" class="btn btn-primary">Next</button>
</div>
</form>

<div class="card mt-4 d-none" id="dataTableCard">
  <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('term-calender.create')}}" data-page="">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>Select</th>
          <th class="text-center">{{ __('adminstaticword.Program') }}</th>

        </tr>
      </thead>
    </table>
  </div>
</div>
<div class="mt-2 text-end d-none" id="submitDiv">
    <button type="button" id="btnSubmit" class="btn btn-primary">Submit</button>
</div>

        
            
@endsection

@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/tagify/tagify.js")}}'></script>
 

@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/term_calender_create.js?v=".RELEASE_VERSION)}}'></script>
 <script>
  var storeUrl= "{{ route('term-calender.store') }}"
 </script>
@endsection

