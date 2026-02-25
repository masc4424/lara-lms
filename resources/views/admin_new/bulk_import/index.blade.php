@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.BulkAction'))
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
      <h5 class="card-header">Your bulk actions at one place</h5>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('academic_structure.group.index')}}" data-page="{{__('adminstaticword.BulkAction')}}">
    <table class="dt-row-grouping table">
      <thead>
        <tr>
          <th>Bulk Upload Modules</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
          <th></th>
        </tr>
      </thead>
      <tbody>

        @if(permissionCheck(['bulkimport_gender','All Permission']))
        <tr>
          <td><div class="ms-4">Gender</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','gender')}}" data-title="Bulk Import - Gender"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify']))
            <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','gender_bulk_data_modify')}}" data-title="Bulk Import - Gender bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

        {{--    @if(permissionCheck(['bulkimport_view_data']))
            <a href="{{route('bulkimport.showimportfiles','gender')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif !--}}

            @if(permissionCheck(['bulkimport_view_data']))
                      
                        <button
                          type="button"
                          class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                          data-bs-toggle="dropdown"
                          aria-expanded="false">
                          <i class="ti ti-eye ti-sm"></i> View Log
                        </button>
                        <ul class="dropdown-menu">
                          <li>
                            <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','gender')}}">
                              <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                            </a>
                          </li>
                          <li>
                            <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','gender_bulk_data_modify')}}">
                              <i class="ti ti-download ti-sm"></i> View Bulk data modify
                            </a>
                          </li>
                        </ul>
                      
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
         {{--   <a href="{{route('bulkimport.blukImportConfiguration','gender')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}

            <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','gender')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','gender_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>

            @endif


          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif


        @if(permissionCheck(['bulkimport_examination','All Permission']))
        <tr>
          <td><div class="ms-4">Examination</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','examination')}}" data-title="Bulk Import - Examination"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','examination_bulk_data_modify')}}" data-title="Bulk Import - Examination bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','examination')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','examination_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
           {{--   <a href="{{route('bulkimport.blukImportConfiguration','examination')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}

              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','examination')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','examination_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>


            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_question_difficulty','All Permission']))
        <tr>
          <td><div class="ms-4">Question Difficulty</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','question_difficulty')}}" data-title="Bulk Import - Question Difficulty"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','question_difficulty_bulk_data_modify')}}" data-title="Bulk Import - Question Difficulty bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','question_difficulty')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','question_difficulty_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
           {{--   <a href="{{route('bulkimport.blukImportConfiguration','question_difficulty')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}

              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','question_difficulty')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','question_difficulty_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>


            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_question_categories','All Permission']))
        <tr>
          <td><div class="ms-4">Question Categories</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','question_categories')}}" data-title="Bulk Import - Question Categories"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','question_categories_bulk_data_modify')}}" data-title="Bulk Import - Question Categories bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','question_categories')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','question_categories_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
         {{--     <a href="{{route('bulkimport.blukImportConfiguration','question_categories')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}


              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','question_categories')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','question_categories_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>

            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_grading_scheme','All Permission']))
        <tr>
          <td><div class="ms-4">Grading Scheme</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','grading_scheme')}}" data-title="Bulk Import - Grading Scheme"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','grading_scheme_bulk_data_modify')}}" data-title="Bulk Import - Grading Scheme bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif
            
            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','grading_scheme')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','grading_scheme_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
            {{--  <a href="{{route('bulkimport.blukImportConfiguration','grading_scheme')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}

            <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','grading_scheme')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','grading_scheme_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>

            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_course_type','All Permission']))
        <tr>
          <td><div class="ms-4">Course Type</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','course_type')}}" data-title="Bulk Import - Course Type"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','course_type_bulk_data_modify')}}" data-title="Bulk Import - Course Type bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','course_type')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','course_type_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
         {{--     <a href="{{route('bulkimport.blukImportConfiguration','course_type')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}

              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','course_type')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','course_type_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>


            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_degree_type','All Permission']))
        <tr>
          <td><div class="ms-4">Degree Type</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','degree_type')}}" data-title="Bulk Import - Degree Type"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','degree_type_bulk_data_modify')}}" data-title="Bulk Import - Degree Type bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','degree_type')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','degree_type_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
          {{--    <a href="{{route('bulkimport.blukImportConfiguration','degree_type')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>  !--}}

              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','degree_type')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','degree_type_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>

            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_course_category','All Permission']))
        <tr>
          <td><div class="ms-4">Course Category</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','course_category')}}" data-title="Bulk Import - Course Category"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','course_category_bulk_data_modify')}}" data-title="Bulk Import - Course Category bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','course_category')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','course_category_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
            {{--  <a href="{{route('bulkimport.blukImportConfiguration','course_category')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}

              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','course_category')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','course_category_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>

            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_level_of_study','All Permission']))
        <tr>
          <td><div class="ms-4">Level of study</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','award')}}" data-title="Bulk Import - Level of study"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','award_bulk_data_modify')}}" data-title="Bulk Import - Level of study bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','award')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','award_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
            {{--  <a href="{{route('bulkimport.blukImportConfiguration','award')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}

              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','award')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','award_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>

            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_term_nature','All Permission']))
        <tr>
          <td><div class="ms-4">Term Nature</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','semester_nature')}}" data-title="Bulk Import - Term Nature"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','semester_nature_bulk_data_modify')}}" data-title="Bulk Import - Term Nature bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','semester_nature')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','semester_nature_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
            {{--  <a href="{{route('bulkimport.blukImportConfiguration','semester_nature')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}

              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','semester_nature')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','semester_nature_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>

            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_holiday_type','All Permission']))
        <tr>
          <td><div class="ms-4">Holiday Type</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','holiday_type')}}" data-title="Bulk Import - Holiday Type"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','holiday_type_bulk_data_modify')}}" data-title="Bulk Import - Holiday Type bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','holiday_type')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','holiday_type_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
            {{--  <a href="{{route('bulkimport.blukImportConfiguration','holiday_type')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}

              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','holiday_type')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','holiday_type_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>


            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_routine_categories','All Permission']))
        <tr>
          <td><div class="ms-4">Routine Categories</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','routine_categories')}}" data-title="Bulk Import - Routine Categories"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','routine_categories_bulk_data_modify')}}" data-title="Bulk Import - Routine Categories bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','routine_categories')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','routine_categories_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
            {{--  <a href="{{route('bulkimport.blukImportConfiguration','routine_categories')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>!--}}

              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','routine_categories')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','routine_categories_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>
            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_camera','All Permission']))
        <tr>
          <td><div class="ms-4">Camera</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','camera')}}" data-title="Bulk Import - Camera"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','camera_bulk_data_modify')}}" data-title="Bulk Import - Camera bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','camera')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','camera_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
              <a href="{{route('bulkimport.blukImportConfiguration','camera')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_question_type','All Permission']))
        <tr>
          <td><div class="ms-4">Question Type</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','question_type')}}" data-title="Bulk Import - Question Type"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','question_type_bulk_data_modify')}}" data-title="Bulk Import - Question Type bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','question_type')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','question_type_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
              <a href="{{route('bulkimport.blukImportConfiguration','question_type')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_rfid','All Permission']))
        <tr>
          <td><div class="ms-4">RFID</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','rfid')}}" data-title="Bulk Import - RFID"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','rfid_bulk_data_modify')}}" data-title="Bulk Import - RFID bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','rfid')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','rfid_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
              <a href="{{route('bulkimport.blukImportConfiguration','rfid')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_section','All Permission']))
        <tr>
          <td><div class="ms-4">Section</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','section')}}" data-title="Bulk Import - Section"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','section_bulk_data_modify')}}" data-title="Bulk Import - Section bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','section')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','section_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
              <a href="{{route('bulkimport.blukImportConfiguration','section')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_term_type','All Permission']))
        <tr>
          <td><div class="ms-4">Term Type</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','term_type')}}" data-title="Bulk Import - Term Type"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','term_type_bulk_data_modify')}}" data-title="Bulk Import - Term Type bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','term_type')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','term_type_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
              <a href="{{route('bulkimport.blukImportConfiguration','term_type')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr>
        @endif

   {{--     <tr>
          <td><div class="ms-4">{{__('adminstaticword.Faq')}}</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','faq')}}" data-title="Bulk Import - {{__('adminstaticword.Faq')}}"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

              <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','faq_bulk_data_modify')}}" data-title="Bulk Import - {{__('adminstaticword.Faq')}} bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>

            @if(permissionCheck(['bulkimport_view_data']))          
              <button
                type="button"
                class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-eye ti-sm"></i> View Log
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','section')}}">
                    <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','section_bulk_data_modify')}}">
                    <i class="ti ti-download ti-sm"></i> View Bulk data modify
                  </a>
                </li>
              </ul>        
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
              <a href="{{route('bulkimport.blukImportConfiguration','section')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>
          <td><b>Master Information</b></td>
        </tr> !--}}

        @if(permissionCheck(['bulkimport_Staff','All Permission']))
        <tr>
          <td><div class="ms-4">{{__('adminstaticword.Staff')}}</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','staff')}}" data-title="Bulk Import - {{__('adminstaticword.Staff')}}"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
             <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','staff_bulk_data_modify')}}" data-title="Bulk Import - Staff bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))
            <button
              type="button"
              class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
              data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="ti ti-eye ti-sm"></i> View Log
            </button>
            <ul class="dropdown-menu">
              <li>
                <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','staff')}}">
                  <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                </a>
              </li>
              <li>
                <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','staff_bulk_data_modify')}}">
                  <i class="ti ti-download ti-sm"></i> View Bulk data modify
                </a>
              </li>
            </ul> 
            @endif

        {{--    @if(permissionCheck(['bulkimport_configatation','All Permission']))
            <a href="{{route('bulkimport.blukImportConfiguration','staff')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif !--}}


            <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','staff')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','staff_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>




          </td>
          <td><b>Users</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Teachers','All Permission']))
        <tr>
          <td><div class="ms-4">Teachers</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','teacher')}}" data-title="Bulk Import - Teacher"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif


            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
               <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','teacher_bulk_data_modify')}}" data-title="Bulk Import - Teacher bulk data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))
        {{--    <a href="{{route('bulkimport.showimportfiles','teacher')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>!--}}


            <button
              type="button"
              class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
              data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="ti ti-eye ti-sm"></i> View Log
            </button>
            <ul class="dropdown-menu">
              <li>
                <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','teacher')}}">
                  <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                </a>
              </li>
            <li>
                <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','teacher_bulk_data_modify')}}">
                  <i class="ti ti-download ti-sm"></i> View Bulk data modify
                </a>
              </li>
            </ul> 


            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))

         {{--   <a href="{{route('bulkimport.blukImportConfiguration','teacher')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}

            


             <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','teacher')}}">
                    Bulk Upload
                  </a>
                </li>
              {{--  <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','teacher_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>!--}}
              </ul>


              @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif






        @if(permissionCheck(['bulkimport_Students','All Permission']))
        <tr>
          <td><div class="ms-4">Students</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','student')}}" data-title="Bulk Import - Student"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
    <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','student_bulk_data_modify')}}" data-title="Bulk Import - Student bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))

        {{--    <a href="{{route('bulkimport.showimportfiles','student')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a> !--}}


            <button
              type="button"
              class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
              data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="ti ti-eye ti-sm"></i> View Log
            </button>
            <ul class="dropdown-menu">
              <li>
                <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','student')}}">
                  <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                </a>
              </li>
            <li>
                <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','student_bulk_data_modify')}}">
                  <i class="ti ti-download ti-sm"></i> View Bulk data modify
                </a>
              </li>
            </ul>

            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))

          {{--  <a href="{{route('bulkimport.blukImportConfiguration','student')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>!--}}


            <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','student')}}">
                    Bulk Upload
                  </a>
                </li>
              {{--  <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','student_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li> !--}}
              </ul>

            @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_student_reg','All Permission']))
        <tr>
          <td><div class="ms-4">Student Registration</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','student_register')}}" data-title="Bulk Import - Student Registration"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))

            <a href="{{route('bulkimport.showimportfiles','student_register')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))

            <a href="{{route('bulkimport.blukImportConfiguration','student_register')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_student_class_attendance','All Permission']))
        <tr>
          <td><div class="ms-4">Student Class Attendance</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','student_class_attendance')}}" data-title="Bulk Import - Student Class Attendance"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))

            <a href="{{route('bulkimport.showimportfiles','student_class_attendance')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))

            <a href="{{route('bulkimport.blukImportConfiguration','student_class_attendance')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_student_profile_img','All Permission']))
        <tr>
          <td><div class="ms-4">Student Profile Image</div></td>
          <td class="text-center">
            <!-- <a type="button" class="btn btn-label-primary btn-sm waves-effect waves-light" href="{{route('bulkimport.profileImageUpload')}}" data-title="Bulk Import - Profile Image"><i class="ti ti-upload ti-sm"></i> Bulk Upload</a> -->
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <a type="button" class="btn btn-label-primary btn-sm waves-effect waves-light" href="{{route('bulkimport.profileImageUpload', 'student_profile_image')}}" data-title="Bulk Import - Profile Image"><i class="ti ti-upload ti-sm"></i> Bulk Upload</a>
            @endif
            <!-- <a href="{{route('bulkimport.showimportfiles','student_profile_image')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a> -->
            @if(permissionCheck(['bulkimport_configatation','All Permission']))
              <a href="{{route('bulkimport.blukImportConfiguration','student_profile_image')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>
          <td><b>Users</b></td>
        </tr>
        @endif
        @if(permissionCheck(['bulkimport_student_signature','All Permission']))
        <tr>
          <td><div class="ms-4">{{__('adminstaticword.Student')}} {{__('adminstaticword.Signature')}}</div></td>
          <td class="text-center">
            <!-- <a type="button" class="btn btn-label-primary btn-sm waves-effect waves-light" href="{{route('bulkimport.profileImageUpload')}}" data-title="Bulk Import - Profile Image"><i class="ti ti-upload ti-sm"></i> Bulk Upload</a> -->
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <a type="button" class="btn btn-label-primary btn-sm waves-effect waves-light" href="{{route('bulkimport.studentSignatureUpload', 'student_signature')}}" data-title="Bulk Import - {{__('adminstaticword.Student')}} {{__('adminstaticword.Signature')}}"><i class="ti ti-upload ti-sm"></i> Bulk Upload</a>
            @endif
            <!-- <a href="{{route('bulkimport.showimportfiles','student_profile_image')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a> -->
            @if(permissionCheck(['bulkimport_configatation','All Permission']))
              <a href="{{route('bulkimport.blukImportConfiguration','student_signature')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>
          <td><b>Users</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_student_profile_data','All Permission']))
        <tr>
          <td><div class="ms-4">Student Profile Data</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','student_profile_data')}}" data-title="Bulk Import - Student Profile Data"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
            <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','student_profile_bulk_data_modify')}}" data-title="Bulk Import - Student profile bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif

          {{--  @if(permissionCheck(['bulkimport_view_data','All Permission']))

            <a href="{{route('bulkimport.showimportfiles','student_profile_data')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif !--}}

            @if(permissionCheck(['bulkimport_view_data','All Permission']))
                      
                        <button
                          type="button"
                          class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                          data-bs-toggle="dropdown"
                          aria-expanded="false">
                          <i class="ti ti-eye ti-sm"></i> View Log
                        </button>
                        <ul class="dropdown-menu">
                          <li>
                            <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','student_profile_data')}}">
                              <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                            </a>
                          </li>
                          <li>
                            <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','student_profile_bulk_data_modify')}}">
                              <i class="ti ti-download ti-sm"></i> View Bulk data modify
                            </a>
                          </li>
                        </ul>
                      
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))

        {{--    <a href="{{route('bulkimport.blukImportConfiguration','student_profile_data')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}

              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','student_profile_data')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','student_profile_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>

            @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif

        {{--@if(permissionCheck(['bulkimport_Student_Paper_Allocation','All Permission']))
        <tr>
          <td><div class="ms-4">Student Paper Allocation</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','student_paper_allocation')}}" data-title="Bulk Import - Student Paper Allocation"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','student_paper_allocation')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('bulkimport.blukImportConfiguration','student_paper_allocation')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif--}}

        @if(permissionCheck(['bulkimport_Programs','All Permission']))
        <tr>
          <td><div class="ms-4">Programs</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','program')}}" data-title="Bulk Import - Programs"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
            <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','programs_bulk_data_modify')}}" data-title="Bulk Import - Programs bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif
        {{--    @if(permissionCheck(['bulkimport_view_data']))
            <a href="{{route('bulkimport.showimportfiles','program')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif
        !--}}

            @if(permissionCheck(['bulkimport_view_data','All Permission']))
                      
                        <button
                          type="button"
                          class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                          data-bs-toggle="dropdown"
                          aria-expanded="false">
                          <i class="ti ti-eye ti-sm"></i> View Log
                        </button>
                        <ul class="dropdown-menu">
                          <li>
                            <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','program')}}">
                              <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                            </a>
                          </li>
                          <li>
                            <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','programs_bulk_data_modify')}}">
                              <i class="ti ti-download ti-sm"></i> View Bulk data modify
                            </a>
                          </li>
                        </ul>
                      
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))

       {{--     <a href="{{route('bulkimport.blukImportConfiguration','program')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>  !--}}


              <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','program')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','programs_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>

            @endif
          </td>
          <td><b>Course</b></td>
        </tr>

        @endif


        @if(permissionCheck(['bulkimport_Course_Master','All Permission']))

        <tr>
          <td><div class="ms-4">Course Master</div></td>
          <td class="text-center">
            
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','course_master')}}" data-title="Bulk Import - Course Master"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_bulk_data_modify','All Permission']))
            <button type="button" class="btn btn-label-dribbble btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','course_master_bulk_data_modify')}}" data-title="Bulk Import - Course master bulkimport data modify"><i class="ti ti-download ti-sm"></i> Bulk data modify</button>
            @endif
     {{--       @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','course_master')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif
      !--}}
            @if(permissionCheck(['bulkimport_view_data','All Permission']))
                      
                        <button
                          type="button"
                          class="btn btn-label-success  btn-sm waves-effect dropdown-toggle"
                          data-bs-toggle="dropdown"
                          aria-expanded="false">
                          <i class="ti ti-eye ti-sm"></i> View Log
                        </button>
                        <ul class="dropdown-menu">
                          <li>
                            <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.showimportfiles','course_master')}}">
                              <i class="ti ti-upload ti-sm"></i> View Bulk Upload
                            </a>
                          </li>
                          <li>
                            <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.showimportfiles','course_master_bulk_data_modify')}}">
                              <i class="ti ti-download ti-sm"></i> View Bulk data modify
                            </a>
                          </li>
                        </ul>
                      
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
       {{--     <a href="{{route('bulkimport.blukImportConfiguration','course_master')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}


            <button
                type="button"
                class="btn btn-label-warning btn-sm waves-effect dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="ti ti-settings ti-sm"></i> Configuration
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item btn-label-primary" href="{{route('bulkimport.blukImportConfiguration','course_master')}}">
                    Bulk Upload
                  </a>
                </li>
                <li>
                  <a class="dropdown-item btn-label-dribbble" href="{{route('bulkimport.blukImportConfiguration','course_master_bulk_data_modify')}}">
                    Bulk data modify
                  </a>
                </li>
              </ul>


            @endif

          </td>
          <td><b>Course</b></td>
        </tr>

        @endif


        @if(permissionCheck(['bulkimport_course_student','All Permission']))

        <tr>
          <td><div class="ms-4">Student Assign to New Course</div></td>
          <td class="text-center">
            
            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','course_student')}}" data-title="Bulk Import - Student - Course"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','course_student')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('bulkimport.blukImportConfiguration','course_student')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif

          </td>
          <td><b>Course</b></td>
        </tr>

        @endif


        @if(permissionCheck(['bulkimport_course_student','All Permission']))

        <tr>
          <td><div class="ms-4">Course Criteria</div></td>
          <td class="text-center">
            
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
        {{--    <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','course_criteria')}}" data-title="Bulk Import - Course Criteria"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button> !--}}


        <a type="button" class="btn btn-label-primary btn-sm waves-effect waves-light" href="{{route('bulkimport.CourseCriteriaList')}}" data-title="Bulk Import - Course Criteria"><i class="ti ti-upload ti-sm"></i> Bulk Assign</a>

            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))

           {{-- <a href="{{route('bulkimport.showimportfiles','course_criteria')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a> !--}}
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
          {{--   <a href="{{route('bulkimport.blukImportConfiguration','course_criteria')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}
            @endif

          </td>
          <td><b>Course</b></td>
        </tr>

        @endif

       

        @if(permissionCheck(['under_development','All Permission']))

        <tr>
          <td><div class="ms-4">Backlog Student Data</div></td>
          <td class="text-center">
            
            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','backlog_student_data_result_entry')}}" data-title="Bulk Import - Backlog student data"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','backlog_student_data_result_entry')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('bulkimport.blukImportConfiguration','backlog_student_data_result_entry')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif

          </td>
          <td><b>Course</b></td>
        </tr>

        @endif


        {{-- It not need ,after will see 

        @if(permissionCheck(['bulkimport_Active_Course','All Permission']))
        
        <tr>
          <td><div class="ms-4">Active Course</div></td>
          <td class="text-center">

              @if(permissionCheck(['bulkimport_bulk_upload']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','active_course')}}" data-title="Bulk Import - Active Course"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
              @endif

              @if(permissionCheck(['bulkimport_view_data']))

              <a href="{{route('bulkimport.showimportfiles','active_course')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
              @endif

              @if(permissionCheck(['bulkimport_configatation']))

              <a href="{{route('bulkimport.blukImportConfiguration','active_course')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
              @endif
          </td>
          <td><b>Course</b></td>
        </tr>
        @endif

        !--}}


        {{-- Features Not complete  


        @if(permissionCheck(['bulkimport_Class_Attendance','All Permission']))
        <tr>
          <td><div class="ms-4">Class Attendance</div></td>
          <td class="text-center">

              @if(permissionCheck(['bulkimport_bulk_upload']))
              <a href="{{route('bulkimport.bulkEdit_class_attendance')}}" type="button" class="btn btn-label-primary btn-sm waves-effect"  data-title="Bulk Import - Class Attendance"><i class="ti ti-upload ti-sm"></i> Bulk Upload</a>
              @endif

              @if(permissionCheck(['bulkimport_view_data']))

              <a href="{{route('bulkimport.showimportfiles','active_course')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
              @endif

              @if(permissionCheck(['bulkimport_configatation']))

              <a href="{{route('bulkimport.blukImportConfiguration','active_course')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
              @endif
          </td>
          <td><b>Course</b></td>
        </tr>
        @endif


        !--}}


        @if(permissionCheck(['bulkimport_Question','All Permission']))
        <tr>
          <td><div class="ms-4">Question</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','question')}}" data-title="Bulk Import - Question"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))

            <a href="{{route('bulkimport.showimportfiles','question')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
            <a href="{{route('bulkimport.blukImportConfiguration','question')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Question Bank</b></td>
        </tr>
        @endif



        @if(permissionCheck(['bulkimport_data_migration','All Permission']))
        <tr>
          <td><div class="ms-4">Data Migration Out side</div></td>
          <td class="text-center">
            
            @if(permissionCheck(['bulkimport_bulk_upload','All Permission']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','out_side_data')}}" data-title="Bulk Import - Out Side Data"><i class="ti ti-upload ti-sm"></i> Out Side Data Migration</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data','All Permission']))

              <a href="{{route('bulkimport.showimportfiles','question')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation','All Permission']))
              <a href="{{route('bulkimport.blukImportConfiguration','question')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>
          <td><b>Question Bank</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_examination_routine','All Permission']))
        <tr>
          <td><div class="ms-4">Examination Routine</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','exam_routine')}}" data-title="Bulk Import - Examination Routine"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif
            @if(permissionCheck(['bulkimport_view_data']))
            <a href="{{route('bulkimport.showimportfiles','exam_routine')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif
            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('bulkimport.blukImportConfiguration','exam_routine')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>          
          <td><b>Examination</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_seat_matrix','All Permission']))
        <tr>
         
          <td><div class="ms-4">Room Allotment</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','seat_matrix')}}" data-title="Bulk Import - Room Allotment"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif
            @if(permissionCheck(['bulkimport_view_data']))
            <a href="{{route('bulkimport.showimportfiles','seat_matrix')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif
            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('bulkimport.blukImportConfiguration','seat_matrix')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>

          <td><b>Examination</b></td>
        </tr>
        @endif






        {{-- Features Not complete 

        @if(permissionCheck(['bulkimport_Schedule_Student','All Permission']))
        <tr>
          <td><div class="ms-4">Schedule Student</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','schedule_student')}}" data-title="Bulk Import - Schedule Student"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','schedule_student')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('bulkimport.blukImportConfiguration','schedule_student')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Schedule Examination</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Exam_Enrollment','All Permission']))

        <tr>
          <td><div class="ms-4">Exam Enrollment</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','exam_application')}}" data-title="Bulk Import - Exam Application"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','exam_application')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('bulkimport.blukImportConfiguration','exam_application')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Schedule Examination</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Exam_Attendance_Upload','All Permission']))
        <tr>
          <td><div class="ms-4">Exam Attendance Upload</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','exam_attendance_upload')}}" data-title="Bulk Import - Exam Attendance Upload"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','exam_attendance_upload')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('bulkimport.blukImportConfiguration','exam_attendance_upload')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Schedule Examination</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Answer_Sheet_Upload','All Permission']))
        <tr>
          <td><div class="ms-4">Answer sheet upload</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','answer_sheet_upload')}}" data-title="Bulk Import - Answer sheet upload"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','answer_sheet_upload')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('bulkimport.blukImportConfiguration','answer_sheet_upload')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Schedule Examination</b></td>
        </tr>
        @endif


        @if(permissionCheck(['bulkimport_Question_Paper_Upload','All Permission']))
        <tr>
          <td><div class="ms-4">Question Paper Upload</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','question_paper_upload')}}" data-title="Bulk Import - Question Paper upload"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','question_paper_upload')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('bulkimport.blukImportConfiguration','question_paper_upload')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Schedule Examination</b></td>
        </tr>
        @endif
        
        @if(permissionCheck(['bulkimport_Holiday','All Permission']))
        <tr>
          <td><div class="ms-4">Holiday</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','holiday')}}" data-title="Bulk Import - Holiday"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','holiday')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('bulkimport.blukImportConfiguration','holiday')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Routine</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Question_Wise_Marks_Entry','All Permission']))
        <tr>
          <td><div class="ms-4">Question Wise Marks Entry</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','question_wise_marks_entry')}}" data-title="Bulk Import - Question wise Marks Entry"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>
            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','question_wise_marks_entry')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('bulkimport.blukImportConfiguration','question_wise_marks_entry')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Exam Marks Entry</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Overall_Marks_Entry','All Permission']))
        <tr>
          <td><div class="ms-4">Overall Marks Entry</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_bulk_upload']))
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','overall_marks_entry')}}" data-title="Bulk Import - Overall Marks Entry"><i class="ti ti-upload ti-sm"></i> Bulk Upload</button>


          

            @endif

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('bulkimport.showimportfiles','overall_marks_entry')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('bulkimport.blukImportConfiguration','overall_marks_entry')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Exam Marks Entry</b></td>
        </tr>
        @endif

        !--}}
        
        
      </tbody>
    </table>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/bulk_import_new.js?v=".time())}}'></script>
@endsection
