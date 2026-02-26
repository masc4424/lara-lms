@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.ExaminationPerformance'))
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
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
      <h5 class="card-header">{{__('adminstaticword.ExaminationPerformance')}}</h5>
    </div>
  </div>
</div>


<form class="row g-2" id="validation-form" method="get" action="{{route('teacher.reports.examination')}}" enctype="multipart/form-data">
  {{-- <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Programme">
        <option value="">Programme</option>
        @foreach($programs as $program)
        <option value="{{$program->program_id}}" {{($program->program_id==$program_id) ? 'selected' : ''}}>{{$program->name}}</option>
        @endforeach
      </select>
    </div>
  </div> --}}
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Term">
        <option value="">Term</option>
        @foreach($terms as $term)
        <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>{{$term->term_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="course_id" name="course_id" class="form-select select2 filter_data" data-next-id="exam_id" data-next-url="{{route('ajax.exam_by_course')}}" data-next-value="{{$exam_id}}" data-allow-clear="true" data-placeholder="Course">
        <option value="">Course</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="exam_id" name="exam_id" class="form-select select2" data-allow-clear="true" data-placeholder="Exam">
        <option value="">Exam</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div>
</form>

@if($exam_id)
<div class="card mt-3 mb-3">
  <div class="card-widget-separator-wrapper">
    <div class="card-body card-widget-separator">
      <div class="row gy-4 gy-sm-1 align-items-md-center">
        <div class="col-sm-12 col-lg-6">
          <div class="justify-content-between align-items-start card-widget-1 border-end pb-3 pb-sm-0">
            <div class="row gy-sm-1">
              <div class="col-sm-6 col-lg-3">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <h6 class="mb-2">Total marks</h6>
                    <p class="mb-0 fw-medium">{{$exam_info->total_marks}}</p>
                  </div>
                </div>
                <hr class="d-none d-sm-block d-lg-none me-4">
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="d-flex justify-content-between align-items-start card-widget-2 pb-3 pb-sm-0">
                  <div>
                    <h6 class="mb-2">Total Question</h6>
                    <p class="mb-0 fw-medium">{{$exam_info->max_attempt_question}}</p>
                  </div>
                </div>
                <hr class="d-none d-sm-block d-lg-none">
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="d-flex justify-content-between align-items-start card-widget-2 pb-3 pb-sm-0">
                  <div>
                    <h6 class="mb-2">Duration</h6>
                    <p class="mb-0 fw-medium">{{ !empty($exam_info->duration) ? round($exam_info->duration) . ' mins' : 'NA' }}</p>
                  </div>
                </div>
                <hr class="d-none d-sm-block d-lg-none">
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <h6 class="mb-2">Passing Marks</h6>
                    <p class="mb-0 fw-medium">{{$exam_info->pass_marks}}</p>
                  </div>
                </div>
              </div>
            </div>  
          </div>
          <hr class="d-none d-sm-block d-lg-none me-4">
        </div>
        <div class="col-sm-12 col-lg-6">
          <div class="row gy-sm-1">
            <div class="col-sm-6 col-lg-4">
              <div class="d-flex justify-content-between align-items-start pb-3 pb-sm-0">
                <div>
                  <h6 class="mb-2">Completed</h6>
                  <p class="mb-0 fw-medium">{{ $completed_count ?? 0 }}</p>
                </div>
              </div>
              <hr class="d-none d-sm-block d-lg-none me-4">
            </div>
            <div class="col-sm-6 col-lg-4">
              <div class="d-flex justify-content-between align-items-start pb-3 pb-sm-0">
                <div>
                  <h6 class="mb-2">Pending</h6>
                  <p class="mb-0 fw-medium">{{ $pending_count ?? 0 }}</p>
                </div>
              </div>
              <hr class="d-none d-sm-block d-lg-none">
            </div>
            @if(in_array($exam_info->exam_type, ['Assessment', 'Quizze']))
            <div class="col-sm-6 col-lg-4">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h6 class="mb-2">Due Date</h6>
                  <p class="mb-0 fw-medium">
                    {{ !empty($due_date) ? \Carbon\Carbon::parse($due_date)->format('d M Y, h:i A') : 'NA' }}
                  </p>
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

<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Rank</th>
          <th>Student</th>
          <th>Score</th>
          <th>Correct</th>
          <th>Incorrect</th>
          <th>Accuracy</th>
          <th>Time</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($Rank_list as $key=>$value)
        <tr>
          <td>
            @php
                $rank = $value->student_rank;
                if($rank == 1){ $rank .= 'st'; }
                elseif($rank == 2){ $rank .= 'nd'; }
                elseif($rank == 3){ $rank .= 'rd'; }
                else { $rank .= 'th'; }
            @endphp
            {{ $rank }}
          </td>
          <td>
            <div class="d-flex justify-content-start align-items-center user-name"><div class="avatar-wrapper"><div class="avatar me-2"><span class="avatar-initial rounded-circle bg-label-success">{{$value->fname ? strtoupper(substr($value->fname,0,1)) : ''}} {{$value->lname ? strtoupper(substr($value->lname,0,1)) : ''}}</span></div></div><div class="d-flex flex-column"><span class="emp_name text-truncate">{{$value->fname}} {{$value->mname}} {{$value->lname}}</span><small class="emp_post text-truncate text-muted">{{$value->identification_number}}</small></div></div>
          </td>
          <td><div class="d-flex justify-content-start align-items-center">{{ sprintf('%.1f', $value->get_marks) }} <sub>/{{round($value->total_marks)}}</sub></div></td>
          <td><div class="d-flex justify-content-start align-items-center">{{$value->get_correct}} <sub>/{{$value->total_question}}</sub></div></td>
          <td><div class="d-flex justify-content-start align-items-center">{{$value->get_incorrect}} <sub>/{{$value->total_question}}</sub></div></td>
          <td><div class="d-flex justify-content-start align-items-center">{{round(100*$value->get_marks/$value->total_marks,2)}}%</div></td>
          <td>
            <div class="d-flex justify-content-start align-items-center">
              {{ $value->time_taken_minutes !== null ? $value->time_taken_minutes . ' min' : 'NA' }}
              @if($value->time_taken_minutes !== null)
                <sub>/ {{ $value->exam_duration_minutes }} min</sub>
              @endif
            </div>
          </td>
          <td>
            <div class="d-inline-block">
              <a href="javascript:void(0);" 
                class="btn btn-sm btn-icon dropdown-toggle hide-arrow" 
                data-bs-toggle="dropdown" 
                aria-expanded="false">
                <i class="text-primary ti ti-dots-vertical"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-end m-0">
                @if(permissionCheck(['teacher_reports_examination_view_response','All Permission']))
                  <a class="dropdown-item" href="{{ route('myexams.view_exam_paper', $value->assign_exam_student_id) }}">
                    View Response
                  </a>
                @endif
                @if(permissionCheck(['teacher_reports_examination_view_exam_summary','All Permission']))
                  <a class="dropdown-item" href="{{ route('myexams.result', $value->assign_exam_student_id) }}">
                    View Exam Summary
                  </a>
                @endif
              </div>
            </div>
          </td>

        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@else
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <h5 class="card-title">Please select a Term, Course & Exam</h5>
    <p class="card-text">to view students Examination performance !</p>
  </div>
</div>
@endif
@endsection
@section('scripts')
<script>

</script>
<script src='{{asset(theme."assets/page/teacher/report_examination.js?v=".time())}}'></script>
@endsection

