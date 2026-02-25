@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.BulkAction'))
@section('body')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css")}}' />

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

{{--<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ __('adminstaticword.your_bulk_actions_at_one_place') }}</h5>
    </div>
  </div>
</div>!--}}

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('academic_structure.group.index')}}" data-page="{{__('adminstaticword.BulkAction')}}">
    <table class="dt-row-grouping table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }} {{ __('adminstaticword.modules') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
          <th></th>
        </tr>
      </thead>
      <tbody>

       {{-- <tr>
          <td><div class="ms-4">{{ __('adminstaticword.Staff') }}</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('teacher.bulkimport.blukImportForm','staff')}}" data-title="Bulk Import - Staff"><i class="ti ti-upload ti-sm"></i> {{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }}</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))
            <a href="{{route('teacher.bulkimport.showimportfiles','staff')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-arrow-up-right ti-sm"></i> {{ __('adminstaticword.view') }}</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('teacher.bulkimport.blukImportConfiguration','staff')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> {{ __('adminstaticword.Configuration') }}</a>
            @endif


          </td>
          <td><b>{{ __('adminstaticword.Users') }}</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">{{ __('adminstaticword.Teachers') }}</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('teacher.bulkimport.blukImportForm','teacher')}}" data-title="Bulk Import - Teacher"><i class="ti ti-upload ti-sm"></i> {{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }}</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))
            <a href="{{route('teacher.bulkimport.showimportfiles','teacher')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-arrow-up-right ti-sm"></i> {{ __('adminstaticword.view') }}</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('teacher.bulkimport.blukImportConfiguration','teacher')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> {{ __('adminstaticword.Configuration') }}</a>

            @endif


          </td>
          <td><b>{{ __('adminstaticword.Users') }}</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Students</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('teacher.bulkimport.blukImportForm','student')}}" data-title="Bulk Import - Student"><i class="ti ti-upload ti-sm"></i> {{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }}</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('teacher.bulkimport.showimportfiles','student')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-arrow-up-right ti-sm"></i> {{ __('adminstaticword.view') }}</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('teacher.bulkimport.blukImportConfiguration','student')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> {{ __('adminstaticword.Configuration') }}</a>

            @endif


          </td>
          <td><b>{{ __('adminstaticword.Users') }}</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">{{ __('adminstaticword.Programs') }}</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('teacher.bulkimport.blukImportForm','program')}}" data-title="Bulk Import - Programs"><i class="ti ti-upload ti-sm"></i> {{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }}</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))
            <a href="{{route('teacher.bulkimport.showimportfiles','program')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-arrow-up-right ti-sm"></i> {{ __('adminstaticword.view') }}</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('teacher.bulkimport.blukImportConfiguration','program')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> {{ __('adminstaticword.Configuration') }}</a>

            @endif
          </td>
          <td><b>{{ __('adminstaticword.Course') }}</b></td>
        </tr>

        <tr>
          <td><div class="ms-4">{{ __('adminstaticword.course_master') }}</div></td>
          <td class="text-center">
            
            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-ligh t form-open" data-action="{{route('teacher.bulkimport.blukImportForm','course_master')}}" data-title="Bulk Import - Course Master"><i class="ti ti-upload ti-sm"></i>{{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }}</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('teacher.bulkimport.showimportfiles','course_master')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-arrow-up-right ti-sm"></i> {{ __('adminstaticword.view') }}</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('teacher.bulkimport.blukImportConfiguration','course_master')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> {{ __('adminstaticword.Configuration') }}</a>
            @endif

          </td>
          <td><b>{{ __('adminstaticword.Course') }}</b></td>
        </tr>
        
        <tr>
          <td><div class="ms-4">{{ __('adminstaticword.active_course') }}</div></td>
          <td class="text-center">

              @if(permissionCheck(['bulkimport_bulk_upload']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('teacher.bulkimport.blukImportForm','active_course')}}" data-title="Bulk Import - Active Course"><i class="ti ti-upload ti-sm"></i> {{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }}</button>
              @endif

              @if(permissionCheck(['bulkimport_view_data']))

              <a href="{{route('teacher.bulkimport.showimportfiles','active_course')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-arrow-up-right ti-sm"></i> {{ __('adminstaticword.view') }}</a>
              @endif

              @if(permissionCheck(['bulkimport_configatation']))

              <a href="{{route('teacher.bulkimport.blukImportConfiguration','active_course')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> {{ __('adminstaticword.Configuration') }}</a>
              @endif
          </td>
          <td><b>{{ __('adminstaticword.active_course') }}</b></td>
        </tr>--}}

        <tr>
          <td><div class="ms-4">{{ __('adminstaticword.Question') }}</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('teacher.bulkimport.blukImportForm','question')}}" data-title="Bulk Import - Question"><i class="ti ti-upload ti-sm"></i> {{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }}</button>
            @endif

        {{--    @if(permissionCheck(['bulkimport_view_data']))  !--}}

            <a href="{{route('teacher.bulkimport.showimportfiles','question')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-arrow-up-right ti-sm"></i> {{ __('adminstaticword.view') }}</a>
        {{--    @endif  !--}}

            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('teacher.bulkimport.blukImportConfiguration','question')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> {{ __('adminstaticword.Configuration') }}</a>

            @endif
          </td>
          <td><b>{{ __('adminstaticword.Examination') }}</b></td>
        </tr>
       
       {{-- <tr>
          <td><div class="ms-4">{{ __('adminstaticword.Holiday') }}</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('teacher.bulkimport.blukImportForm','holiday')}}" data-title="Bulk Import - Holiday"><i class="ti ti-upload ti-sm"></i> {{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }}</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('teacher.bulkimport.showimportfiles','holiday')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-arrow-up-right ti-sm"></i> {{ __('adminstaticword.view') }}</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('teacher.bulkimport.blukImportConfiguration','holiday')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> {{ __('adminstaticword.Configuration') }}</a>

            @endif
          </td>
          <td><b>{{ __('adminstaticword.Routine') }}</b></td>
        </tr> --}}
      </tbody>
    </table>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/bulk_import_new.js?v=".time())}}'></script>
@endsection
