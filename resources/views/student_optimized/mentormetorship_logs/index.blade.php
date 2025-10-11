@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.MentorshipLogs'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <style>
    .rating-pill {
      background-color: #7269ef;
      color: #fff;
      border-radius: 999px;
      overflow: hidden;
      font-size: 14px;
      height: 28px;
    }

    .icon-circle {
      background-color: #fff;
      color: #7269ef;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      margin-right: 4px;
    }

    .rating-number {
      padding-right: 10px;
      padding-left: 4px;
    }
  </style>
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

@if ($errors->any())
<div class="alert alert-danger">
  <strong>Whoops!</strong> There were some problems.<br><br>
  <ul>
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif

@if($mentor_data)
  <div class="row mb-3">
    <div class="col-12">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <h5 class="mb-0">{{ __('adminstaticword.MentorshipLogs') }}</h5>
        <div class="dropdown">
          <button class="btn btn-sm btn-label-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{ __('adminstaticword.action') }}
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              @if(permissionCheck(['student_request_mentor_change','All Permission']))
                <a href="javascript:void(0);" 
                  class="dropdown-item form-open {{ $hasPendingRequest ? 'disabled' : '' }}" 
                  data-action="{{ route('student.mentorship.reason') }}"
                  @if($hasPendingRequest) aria-disabled="true" onclick="return false;" @endif>
                    {{ __('adminstaticword.RequesttoChangeMentor') }}
                </a>
              @endif
            </li>
          </ul>
        </div>
      </div>

      <div class="card p-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
          <div class="align-items-center gap-4">
            <div class="text-muted small">{{ __('adminstaticword.Mentor') }} {{ __('adminstaticword.Name') }}</div>
            <div class="d-flex align-items-center gap-2">
              @if(!empty($mentor_data['user_img']))
              <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/' . $mentor_data['user_img']) }}" 
                alt="Avatar" 
                class="rounded-circle" 
                width="40" 
                height="40">
              @else
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-label-primary text-white p-2" style="font-size: 1rem;">
                  {{ strtoupper($mentor_data['short_name']) }}
                </div>
              @endif
              <div class="fw-semibold">{{ $mentor_data['name'] }}</div>
            </div>
          </div>
          <div class="text-start">
            <div class="text-muted small">{{ __('adminstaticword.Phone') }} {{ __('adminstaticword.number') }}</div>
            <div class="fw-medium">{{ $mentor_data['phone'] }}</div>  
          </div>
          <div class="text-start">
            <div class="text-muted small">{{ __('adminstaticword.Email') }} {{ __('adminstaticword.id') }}</div>
            <div class="fw-medium">{{ $mentor_data['email'] }}</div>    
          </div>
          <div class="text-start">
            <div class="text-muted small">{{ __('adminstaticword.designation') }}</div>
            <div class="fw-medium">{{ $mentor_data['role'] }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
          <div class="customer-avatar-section">
            <div class="d-flex align-items-center flex-column">
              @if(!empty($student_profile_data['user_img']))
                <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/'.$student_profile_data['user_img']) }}" alt="Avatar" class="d-block w-px-100 h-px-100 rounded-circle" height="110" width="110">
              @else
                <div class="d-flex align-items-center justify-content-center rounded bg-label-primary text-white w-px-100 h-px-100" style="font-size: 2.5rem;">
                  {{ strtoupper($student_profile_data['short_name']) }}
                </div>
              @endif

              <div class="mt-3">
                <h4 class="mb-1 text-center">{{ $student_profile_data['full_name'] }}</h4>
                <div class="flex-wrap my-2 position-relative" style="left: 64px;">
                  <div class="d-flex align-items-center gap-2 mb-">
                    <div class="align-items-center d-flex gap-2 justify-content-between">
                      <span class="btn btn-sm btn-label-primary waves-effect">
                        <i class="fs-5 mx-xl-n5 ti ti-stack-2"></i>
                      </span>
                      <div class="gap-0 d-flex flex-column user-profile-details">
                        <small>{{ $student_profile_data['department'] }}</small>
                        <small>{{ $student_profile_data['semester'] }}</small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="text-center mt-3 px-2">
            <p>DOB: <b>{{\Carbon\Carbon::parse( $student_profile_data['dob'])->format('d-M-Y') }}</b></p>
            <p>Contact: <b>{{ $student_profile_data['phone'] }}</b></p>
            <p>Email: <b>{{ $student_profile_data['email'] }}</b></p>
          </div>
        </div>

        <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1 p-4 border">
          <h5><i class="ti ti-list-details ms-n1 me-2"></i> {{ __('adminstaticword.MentorshipSessionTimeline') }}</h5>
          <ul class="timeline timeline-align-start ms-1 mb-0">
              @if($mentorship_timeline->isEmpty())
                  <li class="timeline-item timeline-item-transparent ps-4 border-transparent">
                      <span class="timeline-point timeline-point-secondary"></span>
                      <div class="timeline-event">
                          <p class="text-muted mb-0">No completed sessions or mentor changes yet.</p>
                      </div>
                  </li>
              @else
                  @foreach($mentorship_timeline as $index => $item)
                      <li class="timeline-item timeline-item-transparent ps-4 {{ $loop->last ? 'border-transparent' : '' }}">
                          @if($item['type'] === 'session')
                              <span class="timeline-point timeline-point-primary"></span>
                              <div class="timeline-event">
                                  <div class="accordion" id="timelineAccordion{{ $index }}">
                                      <div class="accordion-item shadow-sm border mb-3">
                                          <h2 class="accordion-header" id="heading{{ $index }}">
                                              <button class="accordion-button collapsed py-3 d-flex align-items-center justify-content-between"
                                                  type="button"
                                                  data-bs-toggle="collapse"
                                                  data-bs-target="#collapse{{ $index }}"
                                                  aria-expanded="false"
                                                  aria-controls="collapse{{ $index }}">
                                                  <div class="d-flex gap-5 page-container p-1">
                                                      <span>{{ $item['title'] ?? 'Meeting' }}</span>
                                                      <div class="d-flex align-items-center ms-auto gap-2">
                                                          @if(isset($item['rating']) && $item['rating'])
                                                              <span class="rating-pill d-inline-flex align-items-center">
                                                                  <span class="icon-circle d-flex align-items-center justify-content-center">
                                                                      <i class="ti ti-star fs-6"></i>
                                                                  </span>
                                                                  <span class="rating-number">{{ $item['rating'] }}</span>
                                                              </span>
                                                          @else
                                                            @if(permissionCheck(['student_rate_mentor_session','All Permission']))
                                                              <a href="javascript:void(0);"
                                                                  class="btn btn-sm btn-outline-primary side_modal_open"
                                                                  aria-controls="offcanvasEnd1"
                                                                  data-action="{{ route('student.mentorship.rating', ['mentor_diractory_id' => $item['mentor_diractory_id']]) }}">
                                                                  Rate Session
                                                              </a>
                                                            @endif
                                                          @endif
                                                          @php
                                                            $itemDate = \Carbon\Carbon::parse($item['datetime'] ?? null);
                                                          @endphp

                                                          <small class="text-muted">
                                                            {{ $itemDate && $itemDate->isToday() ? 'Today' : $item['date'] ?? '' }}
                                                          </small>
                                                      </div>
                                                  </div>
                                              </button>
                                          </h2>
                                          <div id="collapse{{ $index }}" class="accordion-collapse collapse"
                                              aria-labelledby="heading{{ $index }}"
                                              data-bs-parent="#timelineAccordion{{ $index }}">
                                              <div class="accordion-body">
                                                  <p class="mb-2"><strong>Session Agenda</strong><br>{{ $item['agenda'] ?? 'No agenda recorded' }}</p>
                                                  <p><strong>Possible Solution</strong><br>{{ $item['solution'] ?? 'No notes recorded' }}</p>

                                                  @if(!empty($item['incidents']) && count($item['incidents']) > 0)
                                                    <div class="mt-3">
                                                      <h6>Medical Incidents</h6>
                                                      <ul class="list-group list-group-flush">
                                                          @foreach($item['incidents'] as $incident)
                                                              <li class="list-group-item px-0">
                                                                  <p class="mb-1">{{ $incident->desc }}</p>
                                                                  <small class="text-muted">
                                                                      Date: {{ \Carbon\Carbon::parse($incident->date)->format('d M Y') }}
                                                                  </small>
                                                              </li>
                                                          @endforeach
                                                      </ul>
                                                    </div>
                                                  @endif
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          @elseif($item['type'] === 'mentor_change')
                              <span class="timeline-point timeline-point-warning"></span>
                              <div class="timeline-event">
                                  <div class="card shadow-sm border mb-3">
                                      <div class="card-body px-4">
                                          <div class="d-flex align-items-center justify-content-between mb-2">
                                              <small class="mb-0">
                                                  <i class="ti ti-arrow-right-left me-2"></i>{{ $item['title'] }}
                                              </small>
                                              <small class="text-muted">{{ $item['date'] }}</small>
                                          </div>
                                          <div class="mentor-change-details">
                                              <div class="d-flex align-items-center gap-5">
                                                  <div class="align-items-center border d-flex gap-2 p-1 rounded-pill">
                                                    <div class="avatar avatar-xs d-flex">
                                                      @if(!empty($item['old_mentor_img']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$item['old_mentor_img']))
                                                          <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/'.$item['old_mentor_img']) }}" alt="user-avatar" class="rounded-circle me-1" id="uploadedAvatar">
                                                      @else
                                                          {!! default_user_profile_image($item['short_old_name'],'rounded-circle me-1','uploadedAvatar') !!}
                                                      @endif
                                                    </div>
                                                    <div class="fs-tiny">
                                                      {{ $item['old_mentor_name'] }}
                                                    </div>
                                                  </div>
                                                  <i class="ti ti-arrow-right text-muted"></i>
                                                  <div class="align-items-center border d-flex gap-2 p-1 rounded-pill">
                                                    <div class="avatar avatar-xs d-flex">
                                                      @if(!empty($item['new_mentor_img']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$item['new_mentor_img']))
                                                          <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/'.$item['new_mentor_img']) }}" alt="user-avatar" class="rounded-circle me-1" id="uploadedAvatar">
                                                      @else
                                                          {!! default_user_profile_image($item['short_new_name'],'rounded-circle me-1','uploadedAvatar') !!}
                                                      @endif
                                                    </div>
                                                    <div class="fs-tiny">
                                                      {{ $item['new_mentor_name'] }}
                                                    </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          @endif
                      </li>
                  @endforeach
              @endif
          </ul>
        </div>
      </div>
    </div>
  </div>
@else
<div class="card p-3 mb-2">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div class="align-items-center gap-4">
      <div class="text-muted small">{{ __('adminstaticword.Mentor') }} {{ __('adminstaticword.Name') }}</div>        
      <div class="fw-medium">-----</div>
    </div>
    <div class="text-start">
      <div class="text-muted small">{{ __('adminstaticword.Phone') }} {{ __('adminstaticword.number') }}</div>
      <div class="fw-medium">-----</div>
    </div>
    <div class="text-start">
      <div class="text-muted small">{{ __('adminstaticword.Email') }} {{ __('adminstaticword.id') }}</div>
      <div class="fw-medium">-----</div>
    </div>
    <div class="text-start">
      <div class="text-muted small">{{ __('adminstaticword.designation') }}</div>
      <div class="fw-medium">-----</div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-body">
    <div class="row">
      <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
        <div class="customer-avatar-section">
          <div class="d-flex align-items-center flex-column">
            @if(!empty($student_profile_data['user_img']))
              <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/'.$student_profile_data['user_img']) }}" alt="Avatar" class="d-block w-px-100 h-px-100 rounded-circle" height="110" width="110">
            @else
              <div class="d-flex align-items-center justify-content-center rounded bg-label-primary text-white w-px-100 h-px-100" style="font-size: 2.5rem;">
                {{ strtoupper($student_profile_data['short_name']) }}
              </div>
            @endif

            <div class="mt-3">
              <h4 class="mb-1 text-center">{{ $student_profile_data['full_name'] }}</h4>
              <div class="flex-wrap my-2 position-relative" style="left: 64px;">
                <div class="d-flex align-items-center gap-2 mb-">
                  <div class="align-items-center d-flex gap-2 justify-content-between">
                    <span class="btn btn-sm btn-label-primary waves-effect">
                      <i class="fs-5 mx-xl-n5 ti ti-stack-2"></i>
                    </span>
                    <div class="gap-0 d-flex flex-column user-profile-details">
                      <small>{{ $student_profile_data['department'] }}</small>
                      <small>{{ $student_profile_data['semester'] }}</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-3 px-2">
          <p>DOB: <b>{{\Carbon\Carbon::parse( $student_profile_data['dob'])->format('d-M-Y') }}</b></p>
          <p>Contact: <b>{{ $student_profile_data['phone'] }}</b></p>
          <p>Email: <b>{{ $student_profile_data['email'] }}</b></p>
        </div>
      </div>
      <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1 p-4 border">
        <h5 class="text-center mb-2 mt-4">
          @if($hasPendingRequest)
            You have requested Admin to Add Mentor we will let you know once the your Mentor is Assigned.
          @else
            No mentors assigned yet.
          @endif
        </h5>
        <div class="text-center mb-1 mt-2">      
          <img class="h-px-250" src="{{ asset('images/mentor/no_mentor.png') }}" alt="no_mentor">
          <div>
            <a href="{{route('student.mentorship.mentor_request')}}" 
              class="btn {{ $hasPendingRequest ? 'btn-label-warning disabled' : 'btn-primary' }}" 
              @if($hasPendingRequest) aria-disabled="true" onclick="return false;" @endif>
              @if($hasPendingRequest)
                <i class="ti ti-clock"></i> {{ __('adminstaticword.Request') }} {{ __('adminstaticword.Pending') }}
              @else
                {{ __('adminstaticword.Request') }} {{ __('adminstaticword.Mentor') }}
              @endif
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endif

@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
@endsection

@section('scripts')
  <script src='{{asset(theme."assets/page/student/mentorship_logs.js?v=".RELEASE_VERSION)}}'></script>
@endsection