@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'Edit Panel')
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
      <a href="{{$previousUrl}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Edit Panel</h5>
      </div>
    </div>
  </div>
</div>

<form id="panelForm" method="post" action="{{ route('testGuard.gd.editpanel', ['ra_scdtls_id' => $ra_scdtls_id, 'examination_id' => $examination_id]) }}">
  @csrf
  <div class="col-md mb-5">
    <div class="stick-top mt-xxl-n3" id="">
      <div class="card active">
        <div class="card-header d-flex align-items-center justify-content-between p-3">
          <h5>{{ $panelName }}</h5>
          <div class="d-flex align-items-center gap-2 ms-auto">
            <a href="{{$previousUrl}}" class="btn btn-label-primary cancel-subscription waves-effect">Cancel</a>
            <button type="submit" class="btn btn-primary waves-effect waves-light">Save</button>
          </div>
          {{-- <button type="button" class="accordion-button w-px-14" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-" aria-expanded="true">
          </button> --}}
        </div>

          <div class="card-body">
            <div class="row">
              <div class="col-md-12 mb-2">
                <label for="teacher_id">Members</label>
                <div class="form-group">
                  <select id="teacher_id" name="teacher_id[]" class="form-select select2" data-allow-clear="true" multiple>
                    @foreach($teachers as $teacher)
                      <option value="{{ $teacher->id }}" {{ in_array($teacher->id, $assignedTeachers) ? 'selected' : '' }}>
                        {{ $teacher->full_name }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="col-md-12">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" class="form-control" value="{{ $exam->instruction ?? '' }}" placeholder="Eg: Room no. 07, first floor">
              </div>

              <div class="col-md-12">
                <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4">
                  <h5>{{__('adminstaticword.Schedules')}}</h5>
                  <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light mt-3" id="addScheduleButton">
                    <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Schedules") }}
                  </a>
                </div>
                <div class="d-flex align-items-center">
                  <i class="ti ti-info-circle me-2"></i>
                  <p class="mb-0">Your 20 mins interview slots for each student will automatically be created once you add and save your schedules.</p>
                </div>
              </div>

              <div id="scheduleContainer" class="mt-3">
                @if(isset($timeData) && !empty($timeData))
                @php $i = 0; @endphp
                @foreach ($timeData as $value) 
                  @php 
                  $class = $i == 0 ? "" : "schedule-entry";
                  $reclass = $i == 0 ? "" : "remove-schedule";

                  @endphp          
                
                  <div class="border border-label-light mb-3 mt-3 px-3 rounded-3 border-3 {{$class}}">
                    <div class="row">
                      <i class="d-flex justify-content-end mt-2 ti ti-x {{$reclass}}"></i>
                      
                      <div class="col-md-6">
                        <div class="col mb-3">
                          <div class="form-group">
                            <label class="form-label" for="start_on">Start Date and Time</label>
                            <div class="input-group has-end-datetimepicker datetimepicker datepicker-disable-past" id="datepickerStart">
                              <input type="text" id="start_on" name="start_on[]" class="form-control datepicker" placeholder="00:00" value="{{ isset($timeData->first()->start_on) ? date('d-m-Y H:i:s', strtotime($timeData->first()->start_on)) : '' }}" autocomplete="off" data-input>
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6">
                          <div class="col mb-3">
                            <div class="form-group">
                              <label class="form-label" for="end_at">End Date and Time</label>
                              <div class="input-group has-end-datetimepicker datetimepicker datepicker-disable-past" id="datepickerEnd">
                                <input type="text" id="end_at" name="end_at[]" class="form-control datepicker" placeholder="00:00" value="{{ isset($timeData->first()->end_at) ? date('d-m-Y H:i:s', strtotime($timeData->first()->end_at)) : '' }}" autocomplete="off" data-input>
                                <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                              </div>
                            </div>
                          </div>
                      </div>       
                    </div>
                  </div>
                @php $i++; @endphp
                @endforeach


                @else
                <div class="border border-label-light mb-3 mt-3 px-3 rounded-3 border-3">
                  <div class="row">
                    <i class="d-flex justify-content-end mt-2 ti ti-x"></i>
                    
                    <div class="col-md-6">
                      <div class="col mb-3">
                        <div class="form-group">
                          <label class="form-label" for="start_on">Start Date and Time</label>
                          <div class="input-group has-end-datetimepicker datetimepicker datepicker-disable-past" id="datepickerStart">
                            <input type="text" id="start_on" name="start_on[]" class="form-control datepicker" placeholder="00:00" value="{{ isset($timeData->first()->start_on) ? date('d-m-Y H:i:s', strtotime($timeData->first()->start_on)) : '' }}" autocomplete="off" data-input>
                            <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6">
                        <div class="col mb-3">
                          <div class="form-group">
                            <label class="form-label" for="end_at">End Date and Time</label>
                            <div class="input-group has-end-datetimepicker datetimepicker datepicker-disable-past" id="datepickerEnd">
                              <input type="text" id="end_at" name="end_at[]" class="form-control datepicker" placeholder="00:00" value="{{ isset($timeData->first()->end_at) ? date('d-m-Y H:i:s', strtotime($timeData->first()->end_at)) : '' }}" autocomplete="off" data-input>
                              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                            </div>
                          </div>
                        </div>
                    </div>       
                  </div>
                </div>

                @endif

               

              </div>
              

              

            </div>
          </div>
      </div>
    </div>
  </div>
</form>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/gd_panel.js?v=".time())}}'></script>
@endsection
