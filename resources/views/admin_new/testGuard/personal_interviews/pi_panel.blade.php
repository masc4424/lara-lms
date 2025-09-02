@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', $schedule_detaisl->schedule_name)
@section('body')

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
    <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
      <a href="{{route('testGuard.exam_series.assessment',$schedule_detaisl->rapa_schedule_id)}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Panels</h5>
        <h6>{{$schedule_detaisl->schedule_name}} - {{$schedule_detaisl->rpa_ra_type}}, {{$schedule_detaisl->type_name}}</h6>
      </div>
    </div>
  </div>
</div>

@if($panel_count == 0)
 @php
  $empty_class = "d-block";
  $slot_class = "d-none";
 @endphp
@else
 @php
  $slot_class = "d-block";
  $empty_class = "d-none";
 @endphp
@endif


<div class="card text-center mb-3 {{$empty_class}}" id="slot-empty">
  <div class="card-body">
    <div class="d-flex flex-column align-items-center justify-content-center vh-50">
      <h5 class="card-text">No Panel added yet !</h5>
      <img src="{{ asset('images/default/no_slot.png') }}" alt="No exam series assigned" class="img-fluid w-20 mb-4">
    </div>
    
    <a href="{{ route('testGuard.personal_interview.addpanel', ['ra_scdtls_id' => $ra_scdtls_id]) }}" class="btn btn-primary waves-effect waves-light form-open" data-title="New {{__('adminstaticword.examseries')}}" data-action="{{ route('testGuard.personal_interview.addpanel', ['ra_scdtls_id' => $ra_scdtls_id]) }}"> 
      <i class="ti ti-plus me-1"></i> {{__('adminstaticword.panel')}} 
    </a>
  </div>
</div>

<div id="slottable-div" class="{{$slot_class}}">

  <div class="row">
    <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start mt-xxl-n5 float-end align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-xxl-n1">
        <a href="{{ route('testGuard.personal_interview.addpanel', ['ra_scdtls_id' => $ra_scdtls_id]) }}" class="btn btn-primary waves-effect waves-light ms-auto mt-xxl-n4" data-action="{{ route('testGuard.personal_interview.addpanel', ['ra_scdtls_id' => $ra_scdtls_id]) }}">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Add") }} {{ __("adminstaticword.panel") }}
        </a>
      </div>
      
    </div>
  </div>

  @foreach($scheduleDetails as $key=>$value)
  <div class="col-md">
    <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">      
      <div class="accordion-item card active mb-5">
        <div class="accordion-header d-flex align-items-center justify-content-between p-3">
          <h5>{{$value['name']}}</h5>
          <div class="d-flex align-items-center gap-2 ms-auto">
            <a href="{{ route('testGuard.personal_interview.student',['ra_scdtls_id' => $value['examination_id']]) }}" class="btn btn-label-primary waves-effect">View Students</a>
            <a href="{{ route('testGuard.personal_interview.editpanel', ['rapa_schedule_details_id' => $ra_scdtls_id, 'examination_id' => $value['examination_id']]) }}">
              <i class="text-black ti ti-pencil ti-sm"></i>
            </a>  
            <form class="form-delete" action="{{ route('testGuard.personal_interview.deletepanel', ['rapa_schedule_details_id' => $ra_scdtls_id, 'examination_id' => $value['examination_id']]) }}" method="POST" style="display: inline;">
              @csrf
              <button type="submit" style="border: none; background: none; padding: 0; cursor: pointer;">
                  <i class="text-black ti ti-trash ti-sm"></i>
              </button>
            </form>
          </div>
          <!-- <button type="button" class="accordion-button w-px-14" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-" aria-expanded="true" aria-expanded="false">
          </button>   -->
        </div>

        <div id="accordionStyle-inner-" class="accordion-collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
          <div class="accordion-body">
            <label for="type">MEMBERS</label>
            <div class="row">
              @foreach($value['teachers'] as $key_t => $value_t)
                <div class="col-md-2 mb-3 mt-1 w-auto">
                  <div class="d-flex col-md-3 border border-label-light mb-3 mt-1 rounded-3 border-3 w-px-200">
                    <a class="nav-link dropdown-toggle hide-arrow mx-2 mt-2" href="javascript:void(0);" data-bs-toggle="dropdown">
                      <div class="avatar">
                        @php
                            // Extract the profile image and teacher name
                            $profileImg = $value_t['profile_img'] ?? null;
                            $instructorName = $value_t['teacher_name'] ?? 'User';
                            
                        @endphp

                        @if($profileImg && App\Helpers\ImageHelper::file_exists_check('profile_img/' . $profileImg))
                            @php
                                $imagePath = App\Helpers\ImageHelper::file_get_path('profile_img/'.$profileImg);
                            @endphp
                            <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="{{ $instructorName }}" data-bs-original-title="{{ $instructorName }}">
                                <img src="{{ $imagePath }}" alt="Avatar" class="rounded-circle pull-up">
                            </div>
                        @else
                            @php
                                $shortName = strtoupper(substr($instructorName, 0, 1));
                                $imagePath = default_user_profile_image($shortName, "rounded-circle pull-up");
                            @endphp
                            <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="{{ $instructorName }}" data-bs-original-title="{{ $instructorName }}">
                                {!! $imagePath !!}
                            </div>
                        @endif
                      </div>
                    </a>
                    <p class="mt-3">{{ $instructorName }}</p>
                  </div>
                </div>
              @endforeach
            </div>

            <label for="type">SCHEDULES</label>
            <div class="row d-flex gap-3 px-3">
              @foreach($value['schedules'] as $key_s => $value_s)
              <div class="col-md-3 border border-label-light mt-1 rounded-3 border-3 w-auto p-3 h-px-100">
                <p><b>{{$value_s['start_on']}} - {{$value_s['end_at']}}</b></p>
              </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/pi_panel.js?v=".time())}}'></script>
@endsection

