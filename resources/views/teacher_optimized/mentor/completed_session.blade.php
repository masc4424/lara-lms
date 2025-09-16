@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.MentorshipDiary") }}</a>
</li>
@endsection
@section('title', __('adminstaticword.Mentorship') . ' ' . __('adminstaticword.Session'))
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
      <div class="d-flex mb-2">
        @if(permissionCheck(['teacher_mentorship_session_list','All Permission']))
          <a href="{{route('teacher.mentorship_session.index')}}" class="mt-1 me-1"><i class="fas fa-arrow-left"></i></a>
        @endif
        <h4 class="card-header">{{ $mentorship_name }}</h4>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="card-datatable table-responsive border">
          <table class="datatables-ajax-3 table">
            <thead>
              <tr>
                <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>  
                <th>{{ __('adminstaticword.Program') }}</th>
                <th>{{ __('adminstaticword.semester') }}</th>
                <th>{{ __('adminstaticword.Action') }}</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')
<script>
    var ajaxUrl3 = "{!! $dt_ajax_url_completed !!}"
</script>
<script src='{{asset(theme."assets/page/teacher/mentorship_completed_session.js?v=".RELEASE_VERSION)}}'></script>
@endsection