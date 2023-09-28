@extends(view_teacher.'/layouts.master')
@section('title', $title)
@section('body')


<div class="accordion stick-top accordion-bordered" id="courseContent">
  <div class="accordion-item mb-1">
    <div class="accordion-header" id="headingTwo">
      <button
        type="button"
        class="bg-lighter rounded-0 accordion-button collapsed"
        data-bs-toggle="collapse"
        data-bs-target="#chapterTwo"
        aria-expanded="false"
        aria-controls="chapterTwo">
        <span class="d-flex flex-column">
          <span class="h5 mb-1">Advance Search</span>
          
        </span>
      </button>
    </div>
    <div id="chapterTwo" class="accordion-collapse collapse m-2" data-bs-parent="#courseContent">


      <form action="{{ route('teacher.reports.exam.running') }}" method="GET" enctype="multipart/form-data">
      {{ csrf_field() }}

      <div class="row">
        <div class="col-12">
          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 ">
            <div class="col-md-6">
              <div class="row m-2">
                <div class="col-md-6">
                  <select id="program_id" name="program_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
                    <option value="">Select Program</option>
                    @foreach($program_list as $key=>$value)
                    <option value="{{$value->program_id}}">{{$value->name}}</option>
                    @endforeach
                
                  </select>
                </div>
                <div class="col-md-6">
                  <select id="exam_template_type" name="exam_template_type" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Results" style="width:100%">
                    <option value="">Select Course</option>

                    @foreach($course_list as $key=>$value)
                    <option value="{{$value->id}}">{{$value->title}}</option>
                    @endforeach
                
                  </select>
                </div>

              </div>
            </div>

            <div class="col-md-6">
              <div class="row m-2">
                <div class="col-md-6">
                  <select id="schedule_type" name="schedule_type" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
                    <option value="">Schedule Type</option>
                    <option value="npt">Time Doesn't Pause</option>
                    <option value="pt">Time cant be Paused</option>
                    <option value="nt">No Timer</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <select id="exam_template_type" name="exam_template_type" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Results" style="width:100%">
                    <option value="">Exam Type</option>
                    <option value="ns">Non-Sectional</option>
                    <option value="snt">Sectional whith No Time Limit</option>
                    <option value="nt">Sectional with Time Limit</option>
                  </select>
                </div>

              </div>
            </div>
            
          </div>

          <div class="modal-footer justify-content-center">
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
            <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">
              Reset
            </button>
          </div>

        </div>
      </div>

      </form>


    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>Exam Name</th>

          <th>Exam TYpe</th>
          <th>Start Time</th>
          <th>End At</th>

          <th>Expected (Student)</th>
          <th>Status</th>
          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->name}}</td>
          <td>{{$value->exam_type}}</td>
          <td>{{$value->start_time}}</td>
          <td>{{$value->end_at}}</td>

          <td>{{$value->espacted_student}}</td>
          <td>Not Start</td>
     
        </tr>
       @endforeach 
       
      </tbody>
    </table>
  </div>
</div>



@endsection

@section('scripts')
<script>
  var title = '{{$title}}';
  var columns = [0,1,2,3,4];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection