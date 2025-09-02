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
      <h4 class="card-header">{{__('adminstaticword.Mentorship')}} {{__('adminstaticword.Sessions')}}</h4>
      <a href="{{route('teacher.mentors.addSession')}}" class="btn btn-primary waves-effect waves-light" data-action="" data-title="{{ __('adminstaticword.New') }} Session">
        <i class="ti ti-plus me-1"></i>Add Session
      </a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="nav-align-top mb-4">
          <ul class="nav nav-tabs nav-fill me-0 ms-0" role="tablist">
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new == 'upcoming' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-upcoming-session"
                data-table="1"
                aria-controls="nav-upcoming-session"
                aria-selected="true">
                {{ __('adminstaticword.Upcoming')}}
              </button>
            </li>
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new == 'completed' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-completed-session"
                data-table="2"
                aria-controls="nav-completed-session"
                aria-selected="false">
                {{ __('adminstaticword.Completed') }}
              </button>
            </li>
            <li class="nav-item">
              {{-- <button
                type="button"
                class="nav-link {{$is_new == 'upcoming' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-upcoming-session"
                data-table="3"
                aria-controls="nav-upcoming-session"
                aria-selected="false">
                {{ __('adminstaticword.Upcoming') }}
              </button> --}}
            </li>
            <li class="nav-item">
              {{-- <button
                type="button"
                class="nav-link {{$is_new == 'completed' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-completed-session"
                data-table="4"
                aria-controls="nav-completed-session"
                aria-selected="false">
                {{ __('adminstaticword.Completed') }}
              </button> --}}
            </li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
            <li class="nav-item"></li>
          </ul>
          <div class="tab-content px-0">
            <div class="tab-pane fade {{$is_new == 'all' ? 'show active' : ''}}" id="nav-all-session" role="tabpanel">
              <div class="card-datatable table-responsive border">
                <table class="datatables-ajax-1 table">
                  <thead>
                    <tr>
                      <th>{{ __('adminstaticword.Session') }} {{ __('adminstaticword.Name') }}</th>
                      <th>{{ __('adminstaticword.number_of') }} {{ __('adminstaticword.Mentee') }}</th>
                      <th>{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Time') }}</th>
                      <th>{{ __('adminstaticword.End') }} {{ __('adminstaticword.Time') }}</th>
                      <th>{{ __('adminstaticword.Status') }}</th>
                      <th>{{ __('adminstaticword.Action') }}</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
            <div class="tab-pane fade {{$is_new == 'completed' ? 'show active' : ''}}" id="nav-completed-session" role="tabpanel">
              <div class="card-datatable table-responsive border">
                <table class="datatables-ajax-2 table">
                  <thead>
                    <tr>
                      <th>{{ __('adminstaticword.Session') }} {{ __('adminstaticword.Name') }}</th>
                      <th>{{ __('adminstaticword.number_of') }} {{ __('adminstaticword.Mentee') }}</th>
                      <th>{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Time') }}</th>
                      <th>{{ __('adminstaticword.End') }} {{ __('adminstaticword.Time') }}</th>
                      <th>{{ __('adminstaticword.Status') }}</th>
                      <th>{{ __('adminstaticword.Action') }}</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
            <div class="tab-pane fade {{$is_new == 'upcoming' ? 'show active' : ''}}" id="nav-upcoming-session" role="tabpanel">
              <div class="card-datatable table-responsive border">
                <table class="datatables-ajax-3 table">
                  <thead>
                    <tr>
                      <th>{{ __('adminstaticword.Session') }} {{ __('adminstaticword.Name') }}</th>
                      <th>{{ __('adminstaticword.number_of') }} {{ __('adminstaticword.Mentee') }}</th>
                      <th>{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Time') }}</th>
                      <th>{{ __('adminstaticword.End') }} {{ __('adminstaticword.Time') }}</th>
                      <th>{{ __('adminstaticword.Status') }}</th>
                      <th>{{ __('adminstaticword.Action') }}</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
            <div class="tab-pane fade {{$is_new == 'running' ? 'show active' : ''}}" id="nav-running-session" role="tabpanel">
              <div class="card-datatable table-responsive border">
                <table class="datatables-ajax-4 table">
                  <thead>
                    <tr>
                      <th>{{ __('adminstaticword.Session') }} {{ __('adminstaticword.Name') }}</th>
                      <th>{{ __('adminstaticword.number_of') }} {{ __('adminstaticword.Mentee') }}</th>
                      <th>{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Time') }}</th>
                      <th>{{ __('adminstaticword.End') }} {{ __('adminstaticword.Time') }}</th>
                      <th>{{ __('adminstaticword.Status') }}</th>
                      <th>{{ __('adminstaticword.Action') }}</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')
<script>
var ajaxUrl = "{!! $dt_ajax_url_all !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_completed !!}",
    ajaxUrl3 = "{!! $dt_ajax_url_upcoming !!}",
    ajaxUrl4 = "{!! $dt_ajax_url_running !!}",
    is_new = "{!! $is_new !!}"
</script>
<script src='{{asset(theme."assets/page/teacher/mentorship_session_list.js?v=".RELEASE_VERSION)}}'></script>
@endsection