@extends(theme_admin.'/layouts.master')
@section('parent_title', __('adminstaticword.Semester'))
@section('parent_url',route('courseprogram.index'))
@section('title',  __('adminstaticword.Assign').' '.__('adminstaticword.Courses'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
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
    <p class="text-warning">Note : Assign a programme to this term and then assign courses in it.</p>
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">    
      <h5 class="card-header">{{__('adminstaticword.Semester')}} : {{$programs_details->name}}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        @if(permissionCheck(['course.assign_active_course','All Permission']))
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('courseprogram.assign_course',$programs_details->program_id)}}" data-title="{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Term') }} -> {{ __('adminstaticword.Course') }}">
          <i class="ti ti-plus me-1"></i>{{__('adminstaticword.Assign')}} {{ __("adminstaticword.Course") }}
        </a>
        @endif
        @if(permissionCheck(['bulkimport','All Permission']))
          <button type="button" class="btn btn-label-primary waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','active_course')}}" data-title='Bulk Import - {{ __("adminstaticword.active_course") }}'><i class="ti ti-upload me-1"></i> Bulk Upload</button>
        @endif
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.SlNo') }}</th>
          <th>{{ __('adminstaticword.Term') }}</th>
          <th>{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Courses') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var page = "{{__('adminstaticword.Assign').' '.__('adminstaticword.Active').' '.__('adminstaticword.course')}}",
    ajaxUrl = "{{route('courseprogram.assign_course_list',$programs_details->program_id)}}",
    ajaxUpdateStatusUrl = "";
    $(document).on('change','#term_id',function(){
      var term_id = $('#term_id').val();
      var program_id = {{$programs_details->program_id}};
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: "{{route('ajax.new_assign_course_by_programterm')}}",
        dataType : "json",
        data: {id:id,status:status},
        success:function(response){
          if(response.error) {
            toastr.error(response.error);
          } else { 
            toastr.success(response.success);
            loadDT(dt_ajax_table, config);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });     
    })   
</script>
<script src='{{asset(theme."assets/page/assign_course_listjs.js?v=".RELEASE_VERSION)}}'></script>
@endsection