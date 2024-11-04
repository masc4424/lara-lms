@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'IBPS PO - Instit...')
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
      <a href="{{route('testGuard.exam_series.assessment',['rapa_sc_id' => 1, 'rapa_scdetails_id' => 1, 'exam_config_id' => 1, 'type' => 'rpa'])}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Panels</h5>
        <h6>PI (Personal Interview) - RPA, Online</h6>
      </div>
    </div>
    
  </div>
</div>

<form id="panelForm" method="post" action="{{ route('testGuard.personal_interview.addpanel', ['rapa_schedule_details_id' => $rapa_schedule_details_id]) }}">
  @csrf
  <div class="col-md mb-5">
    <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">      
      <div class="accordion-item card active">
        <div class="accordion-header d-flex align-items-center justify-content-between p-3">
          <h5>{{ __("adminstaticword.panel") }} 1</h5>
          <div class="d-flex align-items-center gap-2 ms-auto">
            <button type="reset" class="btn btn-label-primary cancel-subscription waves-effect">Cancel</button>
            <button type="submit" class="btn btn-primary waves-effect waves-light">Save</button>
          </div>
          <button type="button" class="accordion-button w-px-14" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-" aria-expanded="true" aria-expanded="false">
          </button>  
        </div>

        <div id="accordionStyle-inner-" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
          <div class="accordion-body">
            <div class="row">
              <div class="col-md-12 mb-2">
                <label for="type">Members</label>
                <div class="form-group">
                  <select id="teacher_id" name="teacher_id[]" class="form-select select2" data-allow-clear="true" multiple>
                    @foreach($teachers as $teacher)
                      <option value="{{ $teacher->id }}">{{ $teacher->full_name }}</option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="col-md-12">
                <label for="type">Location</label>
                <input type="text" id="location" name="location" class="form-control" placeholder="Eg : Room no. 07, first floor">
              </div>

              {{-- <div class="col-md-12">
                <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4">
                  <h5>{{__('adminstaticword.Schedules')}}</h5>
                  <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light mt-3" data-action="{{route('testGuard.exam_series.slots.create',['exam_xonfig_id' => 1])}}">
                    <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Schedules") }}
                  </a>
                </div>
                <div class="d-flex align-items-center">
                  <i class="ti ti-info-circle me-2"></i>
                  <p class="mb-0">Your 20 mins interview slots for each student will automatically be created once you add and save your schedules.</p>
                </div>
              </div>

              <div class="border border-label-light mb-3 mt-3 rounded-3 border-3">
                <div class="row">
                  <i class="d-flex justify-content-end mt-2 ti ti-x"></i>
                  <div class="col-md-4">
                    <div class="col mb-3">
                      <div class="form-group">
                        <label class="form-label" for="start_time">Date</label>
                        <div class="input-group datepicker-disable-past end-datepicker" id="datepickerEnd">
                          <input type="text" id="start_time" name="start_time" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->expires_on)) : ''}}" autocomplete="off" data-input>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4">
                    <div class="col mb-3">
                      <div class="form-group">
                        <label class="form-label" for="start_time">Start Time</label>
                        <div class="input-group">
                          <input type="text" name="start_time" value="" class="form-control timepicker" placeholder="00:00" required>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4">
                      <div class="col mb-3">
                        <div class="form-group">
                          <label class="form-label" for="end_at">End Time</label>
                            <div class="input-group">
                              <input type="text" name="end_at" value="" class="form-control timepicker" placeholder="00:00" required>
                            </div>
                        </div>
                      </div>
                  </div>      
                </div>
              </div> --}}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/pi_panel.js?v=".time())}}'></script>
@endsection