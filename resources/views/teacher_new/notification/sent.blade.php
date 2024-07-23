@extends(view_teacher.'/layouts.master')


@section('title', 'Notification')

@section('body')
@if ($send_list == 0)
<div class="card d-flex align-items-center justify-content-center">
    <div class="text-center">
        <img class="w-75" src="{{ asset('images/notificationpanel/Sent (zero).png') }}" alt="No Message Inbox">
    </div>
    <h4 class="text-center mb-2">
        Still nothing to report ! No notification sent so far.
    </h4>
    <p class="text-center mb-2">
        click on the button below to create your first notification.
    </p>
    <a href="{{route('teacher.NotificationPanelController.create_notification')}}" class="btn btn-primary waves-effect waves-light mb-2" 
        data-bs-toggle="popover"
        data-bs-placement="bottom"
        data-bs-content='Click here to Sent Notification in this organization'
        title='Add Notification'>
        <i class="ti ti-plus me-1"></i>Create
    </a>
</div>
@else
<div class="row">
  <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h4 class="card-header">Sent Notification</h4>
          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
            <a href="#" class="btn btn-primary waves-effect waves-light" 
                data-bs-toggle="popover"
                data-bs-placement="bottom"
                data-bs-content='Click here to Sent Notification in this organization'
                title='Add Notification'>
                <i class="ti ti-plus me-1"></i>New
            </a>
          </div>
      </div>
  </div>
</div>
<div class="row g-2 mb-2">
    <div class="col">
        <div class="accordion" id="accordionExample">
            <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
                        Advance Search
                    </button>
                </h2>
                <div id="accordionTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label" for="course_type1">Short</label>
                                <select id="course_type1" name="course_type1" data-allow-clear="true" data-placeholder="All Course Types" class="form-select select2">
                                    <option value="">All Course Types</option>
                                    <option value="y">Elective Course</option>
                                    <option value="n">Major Course</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label" for="course_type2">Type</label>
                                <select id="course_type2" name="course_type2" data-allow-clear="true" data-placeholder="All Course Types" class="form-select select2">
                                    <option value="">All Course Types</option>
                                    <option value="y">Elective Course</option>
                                    <option value="n">Major Course</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label" for="course_type3">Status</label>
                                <select id="course_type3" name="course_type3" data-allow-clear="true" data-placeholder="All Course Types" class="form-select select2">
                                    <option value="">All Course Types</option>
                                    <option value="y">Elective Course</option>
                                    <option value="n">Major Course</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2">
                                    <label class="form-label" for="start_date">From</label>
                                    <div class="input-group datepicker-disable-past datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                                        <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off" data-input>
                                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-2">
                                    <label class="form-label" for="end_date">Till</label>
                                    <div class="input-group datepicker datepicker-disable-past has-end-datepicker" id="datepickerEnd" data-enddatepicker=".end-datepicker">
                                        <input type="text" id="end_date" name="end_date" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off" data-input>
                                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-center mt-3 text-center">
                            <div class="col-md-6">
                                <a href="#" class="btn btn-label-primary waves-effect">
                                    Reset
                                </a>
                                <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div>
    <div class="card">
    <div class="card-datatable table-responsive">
        <table class="datatables-static table display nowrap">
        <thead>
            <tr>
            <th></th>
            <th>RECEIVER</th>
            <th>SUBJECT</th>
            <th>STATUS</th>
            <th>ACTIONS</th>
            </tr>
        </thead>
        </table>
    </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/notificationpanel.js")}}'></script>
@endsection