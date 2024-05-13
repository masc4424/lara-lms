

@extends(view_admin.'/layouts.master')
@section('parent_title', __('adminstaticword.Active').' '. __('adminstaticword.Course'))
@section('parent_url',route('course.index'))

@section('title',  __('adminstaticword.Assign'))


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
      
      <h5 class="card-header">{{__('adminstaticword.Term')}} : {{$term_info->term_name}}</h5>


      @if(permissionCheck(['course.assign_active_course']))
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('course.assign_active_course',$term_info->term_id)}}" data-title="{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Semester') }} -> {{ __('adminstaticword.Course') }}">
        <i class="ti ti-plus me-1"></i>{{__('adminstaticword.Assign')}} {{ __("adminstaticword.Semester") }}
      </a>
      @endif
      
      
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.SlNo') }}</th>
      
          <th>{{ __('adminstaticword.Semester') }}</th>
          <th>{{ __('adminstaticword.Assigned') }} {{ __('adminstaticword.Courses') }}</th>
  
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Assign').' '.__('adminstaticword.Active').' '.__('adminstaticword.course')}}",
    ajaxUrl = "{{route('course.create_active_course',$term_info->term_id)}}",
    ajaxUpdateStatusUrl = "";
   
</script>
<script src='{{asset(theme."assets/page/create_active_course.js")}}'></script>
@endsection