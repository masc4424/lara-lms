@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'Student List')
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


@if(!empty($panel_details))
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
      <a href="{{route('testGuard.personal_interview.panel',$schedule_dtls_id->rapa_schedule_details_id)}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Students</h5>
        <h6>{{$panel_details->name}}</h6>
      </div>
      <button class="btn btn-label-primary waves-effect waves-light ms-auto">{{ $student_count }} Students</button>
    </div>
  </div>
</div>

  <!-- <p class="mb-4"><b>{{$panel_details->s_start_on}}</b></p> -->
  <p class="mb-4"><b>{{ \Carbon\Carbon::parse($panel_details->s_start_on)->format('d/m/Y') }}</b></p>


  @foreach($result as $value)
  <div class="col-md mb-5">
    <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">
      <div class="accordion-item card active">
        <div class="accordion-header d-flex align-items-center justify-content-between mt-3 px-3">
          <div class="d-flex align-items-center gap-1">
            <!-- <p><b>{{ $value[0]->s_start_on }} - {{ $value[0]->s_end_at }}</b></p> -->
            <p><b>{{ \Carbon\Carbon::parse($value[0]->s_start_on)->format('h:i A') }} - {{ \Carbon\Carbon::parse($value[0]->s_end_at)->format('h:i A') }}</b></p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p><b>{{ count($value) }} Students</b></p>
          </div>
          <button type="button" class="accordion-button w-px-14 mt-xxl-n4" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-{{ $value[0]->rapa_schedule_details_exam_time_id }}" aria-expanded="true">
          </button>
        </div>

        <div id="accordionStyle-inner-{{ $value[0]->rapa_schedule_details_exam_time_id }}" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle">
          <div class="accordion-body">
            <div class="row g-2 mb-2">
              <div id="accordionExample">
                <div class="accordion-item">
                  <div id="accordionTwo" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                    <div class="row justify-content-center1">
                      <div class="col-md-12">
                        <!-- <input type="text" name="student_name" id="student_name" value="" placeholder="Search students here" class="form-control" maxlength="15"> -->
                      </div>
                    </div>
                  </div>
                  <div class="card-datatable table-responsive border mt-2">
                    <table class="datatables-ajax table">
                      <thead>
                        <tr>
                          <th>Student</th>
                          <th>Email</th>
                          <th>Time</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($value as $key=>$value_ind)
                        <tr>
                          <td>{{$value_ind->full_name}}</td>
                          <td>{{$value_ind->email}}</td>
                          <td>{{$value_ind->start_time}} to {{$value_ind->end_at}}</td>
                        </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endforeach
  @else
  <div class="row">
    <div class="col-12">
      <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
        <a href="" class="show-listView"><i class="fas fa-arrow-left"></i></a>
        <div>
          <h5 class="mb-1">Students</h5>
        </div>
        <button class="btn btn-label-primary waves-effect waves-light ms-auto">{{ $student_count }} Students</button>
      </div>
    </div>
  </div>
  <div class="card text-center mb-3 ">
    <div class="card-body">
      <div class="d-flex flex-column align-items-center justify-content-center vh-50">
        <h5 class="card-text">No Student added yet!</h5>
        <img src="{{ asset('images/default/no_slot.png') }}" alt="No exam series assigned" class="img-fluid w-20 mb-4">
      </div>
    </div>
  </div>
@endif

@endsection
@section('scripts')
<script src='{{ asset(theme."assets/page/student_list.js?v=".time()) }}'></script>
@endsection
