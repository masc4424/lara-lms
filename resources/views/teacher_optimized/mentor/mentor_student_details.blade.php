@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.MentorshipDiary") }}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('teacher.mentorship_session.index')}}">{{ __('adminstaticword.Mentorship') . ' ' . __('adminstaticword.Session') }}</a>
</li>
@endsection
@section('title', __('adminstaticword.Student') . ' ' . __('adminstaticword.Detail'))
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h4 class="card-header">{{ $student->full_name }} {{ $mentorship_name }}</h4>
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
              <img src="{{ AWS_PATH_SHOW }}/profile_img/{{ $student_profile_data['user_img'] }}" alt="Avatar" class="d-block w-px-100 h-px-100 rounded-circle" height="110" width="110">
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
          <p>DOB: {{\Carbon\Carbon::parse( $student_profile_data['dob'])->format('d-M-Y') }}</p>
          <p>Contact: {{ $student_profile_data['phone'] }}</p>
          <p>Email: {{ $student_profile_data['email'] }}</p>
        </div>
      </div>

      {{-- <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1 p-4 border">
        <h5><i class="ti ti-list-details ms-n1 me-2"></i> {{__('adminstaticword.MentorshipSessionTimeline')}}</h5>
        <ul class="timeline timeline-align-start ms-1 mb-0">
          <li class="timeline-item timeline-item-transparent ps-4">
            <span class="timeline-point bg-warning"></span>
            <div class="timeline-event">
              <div class="card p-3 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <h6 class="mb-0">{{$mentorship_name}}</h6>
                  <small class="text-muted">
                    {{ __('adminstaticword.TimeStamp') }} : <span class="text-primary">00:00:00</span> {{ __('adminstaticword.Today') }}
                  </small>
                </div>
                <form method="post" action="{{ route('teacher.mentors.save_session_details', [$student_id, $routine_id]) }}">
                  {{ csrf_field() }}
                
                  <h6 class="mb-2">{{ __('adminstaticword.Write') }} {{ __('adminstaticword.the') }} {{ __('adminstaticword.Session') }} {{ __('adminstaticword.Insights') }}</h6>
                
                  <div class="mb-3">
                    <textarea name="agenda_desc" class="form-control border-primary-subtle" rows="2"
                      placeholder="{{ __('adminstaticword.Write') }} {{ __('adminstaticword.Agenda') }}">{{ old('agenda_desc', $session_details->agenda_desc ?? '') }}</textarea>
                  </div>
                
                  <div class="mb-3">
                    <textarea name="notes" class="form-control border-primary-subtle" rows="2"
                      placeholder="{{ __('adminstaticword.Write') }} {{ __('adminstaticword.PossibleSolution') }}">{{ old('notes', $session_details->notes ?? '') }}</textarea>
                  </div>
                
                  <div id="medical-incident-container" class="mt-3">
                    @if(!empty($medical_incidents) && count($medical_incidents) > 0)
                      @foreach($medical_incidents as $incident)
                        <div class="row medical-incident-item mb-3">
                          <div class="col-md-6">
                            <label class="form-label">Explain Medical Incident</label>
                            <textarea name="medical_incidents[explain][]" class="form-control" rows="2">{{ $incident->medical_incidant_desc }}</textarea>
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Incident Date</label>
                            <input type="date" 
                            name="medical_incidents[date][]" 
                            class="form-control"
                            value="{{ $incident->incident_date ? \Carbon\Carbon::parse($incident->incident_date)->format('Y-m-d') : '' }}" />
                          </div>
                          <div class="col-12 mt-2">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-medical-incident">Remove</button>
                          </div>
                        </div>
                      @endforeach
                    @endif
                  </div>
                
                  <a href="javascript:void(0);" class="text-primary" id="add-medical-incident">
                    <i class="ti ti-plus"></i> {{ __('adminstaticword.Add') }} {{ __('adminstaticword.Medical') }} {{ __('adminstaticword.Incident') }}
                  </a>
                
                  <div class="d-flex justify-content-end mt-2">
                    <button type="submit" class="btn btn-danger btn-sm">
                      @if(!empty($session_details))
                        {{ __('adminstaticword.Save') }}
                      @else
                        {{ __('adminstaticword.End') }} {{ __('adminstaticword.Session') }}
                      @endif
                    </button>
                  </div>
                </form>
                
                
              </div>
            </div>
          </li>

          @foreach($mentorship_sessions as $session)
            <li class="timeline-item timeline-item-transparent ps-4">
              <span class="timeline-point timeline-point-primary"></span>
              <div class="timeline-event">
                <div class="accordion" id="timelineAccordion{{ $loop->index }}">
                  <div class="accordion-item shadow-sm">
                    <h2 class="accordion-header" id="heading{{ $loop->index }}">
                      <button class="accordion-button collapsed py-2 d-flex align-items-center"
                              type="button"
                              data-bs-toggle="collapse"
                              data-bs-target="#collapse{{ $loop->index }}"
                              aria-expanded="false"
                              aria-controls="collapse{{ $loop->index }}">
                        <span>{{ $session['title'] }}</span>
                        <small class="text-muted ms-auto me-2">{{ $session['date'] }}</small>
                      </button>
                    </h2>
                    <div id="collapse{{ $loop->index }}" class="accordion-collapse collapse"
                        aria-labelledby="heading{{ $loop->index }}"
                        data-bs-parent="#timelineAccordion{{ $loop->index }}">
                      <div class="accordion-body">
                        <p><strong>Session Agenda</strong><br>{{ $session['agenda'] }}</p>
                        <p><strong>Possible Solution</strong><br>{{ $session['solution'] }}</p>

                        @if(!empty($session->incidents) && count($session->incidents) > 0)
                          <div class="mt-3">
                            <h6>Medical Incidents</h6>
                            <ul class="list-group list-group-flush">
                              @foreach($session->incidents as $incident)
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
            </li>
          @endforeach

        </ul>
      </div> --}}
      <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1 p-4 border">
        <h5><i class="ti ti-list-details ms-n1 me-2"></i> {{__('adminstaticword.MentorshipSessionTimeline')}}</h5>
        <ul class="timeline timeline-align-start ms-1 mb-0">
            <!-- Current Session Form -->
            <li class="timeline-item timeline-item-transparent ps-4">
                <span class="timeline-point bg-warning"></span>
                <div class="timeline-event">
                    <div class="card p-3 border-0 shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">{{$mentorship_name}}</h6>
                            <small class="text-muted">
                                {{ __('adminstaticword.TimeStamp') }} : <span class="text-primary">00:00:00</span> {{ __('adminstaticword.Today') }}
                            </small>
                        </div>
                        <form method="post" action="{{ route('teacher.mentors.save_session_details', [$student_id, $routine_id]) }}">
                            {{ csrf_field() }}
                            
                            <h6 class="mb-2">{{ __('adminstaticword.Write') }} {{ __('adminstaticword.the') }} {{ __('adminstaticword.Session') }} {{ __('adminstaticword.Insights') }}</h6>
                            
                            <div class="mb-3">
                                <textarea name="agenda_desc" class="form-control border-primary-subtle" rows="2"
                                    placeholder="{{ __('adminstaticword.Write') }} {{ __('adminstaticword.Agenda') }}">{{ old('agenda_desc', $session_details->agenda_desc ?? '') }}</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <textarea name="notes" class="form-control border-primary-subtle" rows="2"
                                    placeholder="{{ __('adminstaticword.Write') }} {{ __('adminstaticword.PossibleSolution') }}">{{ old('notes', $session_details->notes ?? '') }}</textarea>
                            </div>
                            
                            <div id="medical-incident-container" class="mt-3">
                                @if(!empty($medical_incidents) && count($medical_incidents) > 0)
                                    @foreach($medical_incidents as $incident)
                                        <div class="row medical-incident-item mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Explain Medical Incident</label>
                                                <textarea name="medical_incidents[explain][]" class="form-control" rows="2">{{ $incident->medical_incidant_desc }}</textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Incident Date</label>
                                                <input type="date" 
                                                    name="medical_incidents[date][]" 
                                                    class="form-control"
                                                    value="{{ $incident->incident_date ? \Carbon\Carbon::parse($incident->incident_date)->format('Y-m-d') : '' }}" />
                                            </div>
                                            <div class="col-12 mt-2">
                                                <button type="button" class="btn btn-sm btn-outline-danger remove-medical-incident">Remove</button>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            
                            <a href="javascript:void(0);" class="text-primary" id="add-medical-incident">
                                <i class="ti ti-plus"></i> {{ __('adminstaticword.Add') }} {{ __('adminstaticword.Medical') }} {{ __('adminstaticword.Incident') }}
                            </a>
                            
                            <div class="d-flex justify-content-end mt-2">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    @if(!empty($session_details))
                                        {{ __('adminstaticword.Save') }}
                                    @else
                                        {{ __('adminstaticword.End') }} {{ __('adminstaticword.Session') }}
                                    @endif
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </li>
    
            <!-- Timeline Items (Sessions and Mentor Changes) -->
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
                                                <div class="d-flex gap-5">
                                                    <span>{{ $item['title'] ?? 'Mentorship Session' }}</span>
                                                    <div class="d-flex align-items-center ms-auto gap-2">
                                                        @if(isset($item['rating']) && $item['rating'])
                                                            <span class="rating-pill d-inline-flex align-items-center">
                                                                <span class="icon-circle d-flex align-items-center justify-content-center">
                                                                    <i class="ti ti-star fs-6"></i>
                                                                </span>
                                                                <span class="rating-number">{{ $item['rating'] }}</span>
                                                            </span>
                                                        @endif
                                                        <small class="text-muted">{{ $item['date'] ?? '' }}</small>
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
                                            <h6 class="mb-0">
                                                <i class="ti ti-arrow-right-left me-2"></i>{{ $item['title'] }}
                                            </h6>
                                            <small class="text-muted">{{ $item['date'] }}</small>
                                        </div>
                                        <div class="mentor-change-details">
                                            <div class="d-flex align-items-center gap-5">
                                                <div class="d-flex align-items-center me-5">
                                                    <div class="avatar avatar-xs d-flex">
                                                        @if(!empty($item['old_mentor_img']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$item['old_mentor_img']))
                                                            <img src="{{AWS_PATH_SHOW}}/profile_img/{{$item['old_mentor_img']}}" alt="user-avatar" class="rounded-circle me-1" id="uploadedAvatar">
                                                        @else
                                                            {!! default_user_profile_image($item['short_old_name'],'rounded-circle me-1','uploadedAvatar') !!}
                                                        @endif
                                                        <div class="fs-tiny">
                                                            {{ $item['old_mentor_name'] }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <i class="ti ti-arrow-right text-muted"></i>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="avatar avatar-xs d-flex">
                                                        @if(!empty($item['new_mentor_img']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$item['new_mentor_img']))
                                                            <img src="{{AWS_PATH_SHOW}}/profile_img/{{$item['new_mentor_img']}}" alt="user-avatar" class="rounded-circle me-1" id="uploadedAvatar">
                                                        @else
                                                            {!! default_user_profile_image($item['short_new_name'],'rounded-circle me-1','uploadedAvatar') !!}
                                                        @endif
                                                        <div class="fs-tiny">
                                                            {{ $item['new_mentor_name'] }}
                                                        </div>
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
@endsection
@section('scripts')
<script>
  var addRow = "{{ route('teacher.mentors.medical_incident_row') }}";
</script>
<script src='{{asset(theme."assets/page/teacher/mentorship_student_details_list.js?v=".RELEASE_VERSION)}}'></script>
@endsection