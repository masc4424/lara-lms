@extends(view_student.'/layouts.master')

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


<div class="container-xxl flex-grow-1 container-p-y">

  <div class="row">

    @foreach($student_exams as $exam)

    <div class="col-xl-4 col-sm-6 mb-4">
      
      @if($exam->exam_scheduled_status == 'yet_to_start')
      <div class="badge p-2 rounded bg-label-warning">Yet to start</div>
      @elseif($exam->exam_scheduled_status == 'resume_exam')
      <div class="badge p-2 bg-label-warning">Already Started</div>
      @elseif($exam->exam_scheduled_status == 'upcoming')
      <div class="badge p-2 bg-label-primary">Upcoming</div>
      @elseif($exam->exam_scheduled_status == 'completed')
      <div class="badge p-2 bg-label-success">Completed</div>
      @else
      <div class="badge p-2 bg-label-danger">Expired</div>
      @endif 

  
      <div class="card bg-secondary  text-white">
        <div class="card-header d-flex align-items-start justify-content-between pb-2">

        <h5 class="card-title mb-0">{{$exam->exam_name}}</h5>

        

       
                   
        </div>
        <div class="card-body pt-1">
          {{-- <div class="d-flex align-items-start justify-content-between" style="margin-bottom:20px;">
            <h6 class="card-title mb-0">Course - </h6>Class 1 Physics
          </div> !--}}


          
          <div class="d-flex justify-content-between gap-3">
            <p class="mb-0">{{ date('d M Y h:iA', strtotime($exam->start_time)) }} - {{ date('d M Y h:iA', strtotime($exam->end_at)) }}</p>
            <span class="text-muted">85%</span>
          </div>
          <div class="d-flex align-items-center mt-1">
            <div class="progress w-100" style="height: 8px">
              <div class="progress-bar bg-primary" style="width: 85%" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
          </div>


          @if($exam->exam_scheduled_status == 'yet_to_start')
          <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{Route('myexams.preprocessing',['slug' => str_slug($exam->name),'id' => $exam->examination_id])}}">
            {{ csrf_field() }}

             <div class="text-right mt-4 ">
              <button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light">Start Exam</button>
            </div>

            
          </form>
          @elseif($exam->exam_scheduled_status == 'resume_exam')
          <form class="resume-examination" name="resume_examination" method="post" action="{{Route('myexams.resume_exam')}}">
            {{ csrf_field() }}
            <input type="hidden" name="examination_id" value="{{$exam->examination_id}}">

            <div class="text-right mt-4 ">
              <button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light">Resume Exam</button>
            </div>

           
          </form>
          @elseif($exam->exam_scheduled_status == 'completed')
            @if($exam->result_publish_type == 'i' || (!empty($exam->publish_time) && $current_datetime >= strtotime($exam->publish_time)))
            <div class="text-right mt-4 ">
              <a href="{{route('myexams.result',$exam->assign_exam_student_id)}}" class="btn btn-primary waves-effect waves-light" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
            </div>
            @else
        

            <div class="text-right mt-4 ">
              <button type="button" class="btn btn-warning waves-effect waves-light">Not yet published</button>
            </div>
            @endif
            @else
            <form class="resume-examination" name="resume_examination" method="post">
              {{ csrf_field() }}
              <input type="hidden" name="examination_id" value="{{$exam->examination_id}}">

              <div class="text-right mt-4 ">
              <button type="button" class="btn btn-primary waves-effect waves-light">Start Exam</button>
              </div>

             
            </form>
          @endif
        
        </div>
      </div>
    </div>

    @endforeach

  </div>
</div>



@endsection

@section('scripts')
<script>



</script>
@endsection