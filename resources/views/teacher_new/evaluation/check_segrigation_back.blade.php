@extends(view_teacher.'/layouts.master')

@section('breadcrumbs')
@endsection
@section('title', isset($top_sheet_details['exam_schedule_foil_id']) ? 'Bulk Paper Checking' : 'Bulk Paper Checking')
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
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-2">
      <div>
        <h5 class="card-header">Bulk Paper Checking</h5>
        <p class="text-muted mt-1">
          Role: {{ ucfirst($current_role_name ?? 'Not Assigned') }}
          @if(isset($results['info']['status']))
            <i class="ti ti-point-filled fs-tiny"></i> 
            Status: {{ $results['info']['status'] }}
          @endif
        </p>
      </div>
      
      <div>
        <a href="{{ $view_question_paper_link }}" id="view-question" 
           class="btn btn-outline-primary waves-effect waves-light view-question-btn">
          <i class="ti ti-eye me-1"></i>
          View Questions
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Role-based Content -->
  <!-- EVALUATOR VIEW (Role ID = 1) -->
  <div class="card mt-3">
    <div class="card-header d-flex align-items-center justify-content-between">
      <div>
        <h5 class="mb-0">Evaluator Section</h5>
        <small class="text-muted">
          Teacher ID: {{ $results['teacher_id'] ?? 'Not Assigned' }}
          <span class="badge bg-primary ms-2">You</span>
        </small>
      </div>
    </div>
    
    <div class="card-body p-0">
      @if(count($teacher_student) > 0)
        <div class="card-datatable table-responsive text-nowrap">
          <table id="datatable_evaluator" class="datatables-basic table role-evaluation-table" 
                data-role-id="1" data-can-edit="true">
            <thead>
              @if($questions->where('group_name', '!=', '')->count() > 0)
                <tr>
                  <th class="border text-center" style="min-width: 200px;">Student</th>
                  <th class="border text-center" style="min-width: 80px;">Total</th>
                  @foreach($questions->groupBy('group_name') as $groupName => $groupQuestions)
                    @if(!empty($groupName))
                    <th class="border text-center" colspan="{{count($groupQuestions)}}" 
                        data-max-attempt-questions="{{$groupQuestions->first()->max_attempt_question}}" style="min-width: 100px;">
                      {{$groupName}}
                    </th>
                    @endif
                  @endforeach
                </tr>
              @endif
              
              <tr>
                <th class="border text-center" style="min-width: 200px;">STUDENT</th>
                <th class="border text-center" style="min-width: 80px;">TOTAL</th>
                @foreach($questions as $key => $question)
                <th class="border text-center" style="min-width: 100px;">
                  <a href="javascript:void(0);" class="view-question-bulk" 
                    data-title="Question {{$key+1}}" 
                    data-route="{{route('ajax.getQuestion',$question->question_id)}}" 
                    data-route-question="{{route('ajax.getQuestionforevaluation',$question->question_id)}}">
                    Q{{$key+1}}
                  </a>
                </th>
                @endforeach
              </tr>
            </thead>
            <tbody>
              @foreach($teacher_student as $key => $student)
              <tr data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="1">
                <td class="border text-center" style="min-width: 200px;">
                  <div class="align-items-center align-items-lg-start d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                      <img src="{{ Avatar::create($student->full_name ?? 'Student')->toBase64() }}" 
                          alt="user-avatar" class="rounded-circle me-2" width="32" height="32">
                      <div>
                        <strong>{{ $student->full_name ?? 'N/A' }}</strong>
                        <br>
                        <small class="text-muted">{{ $student->identification_number ?? 'N/A' }}</small>
                      </div>
                    </div>
                    
                    <a href="javascript:void(0);" class="form-open" 
                      data-action="{{route('teacher.examination.marks_edit', $student->assign_exam_student_id)}}"
                      data-title="Edit Marks - {{ $student->full_name ?? 'Student' }}"
                      data-exam="Bulk Paper Checking">
                      <i class="ti ti-edit me-sm-1"></i>
                    </a>
                  </div>
                </td>
                
                <td class="border text-center total-marks-cell" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="1" style="min-width: 80px;">
                  {{ formatNumber(collect($results['results'])->where('assign_exam_teacher_student_id', $student->assign_exam_teacher_student_id)->sum('weightage') ?? 0) }}/{{ formatNumber($questions->first()->total_marks ?? 0) }}
                </td>
                
                @foreach($questions as $key => $question)
                <td class="border text-center" style="min-width: 100px;">
                  <div class="d-flex justify-content-center align-items-center" style="height: 31px;">
                    <span class="marks-display"
                          data-question-id="{{ $question->examination_question_id }}"
                          data-student-id="{{ $student->assign_exam_student_id }}"
                          data-role-id="1"
                          data-max-marks="{{ $question->weightage ?? 0 }}"
                          data-config-details-id="{{ $question->examination_configuration_details_id ?? '' }}"
                          data-marks-value="{{ collect($results['results'])->where('assign_exam_teacher_student_id', $student->assign_exam_teacher_student_id)->where('examination_question_id', $question->examination_question_id)->first()->weightage ?? 0 }}">
                      {{ formatNumber(collect($results['results'])->where('assign_exam_teacher_student_id', $student->assign_exam_teacher_student_id)->where('examination_question_id', $question->examination_question_id)->first()->weightage ?? 0) }}/{{ formatNumber($question->weightage ?? 0) }}
                    </span>
                  </div>
                </td>
                @endforeach
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        
        <div class="card-footer text-end">
          <button type="button" class="btn btn-primary waves-effect save-role-marks" 
                  data-role-id="1" 
                  data-exam-id="{{ $questions->first()->examination_id ?? '' }}"
                  data-config-details-id=""
                  data-config-id="{{ $questions->first()->exam_configuration_id ?? '' }}">
            <i class="ti ti-device-floppy me-1"></i>
            Save Evaluation Marks
          </button>
        </div>
      @else
        <div class="p-4 text-center text-muted">
          <i class="ti ti-info-circle mb-2" style="font-size: 2rem;"></i>
          <p>No students assigned for evaluation yet.</p>
        </div>
      @endif
    </div>
  </div>

@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}",
    ajaxUrl = "{{route('teacher.assignments.student_summary',$questions->first()->examination_id)}}",
    ajaxUpdateStatusUrl = "",
    currentRoleId = {{ $current_role_id }},
    currentAssignExamTeacherId = {{ $current_assign_exam_teacher_id }},
    saveRoleMarksUrl = "{{route('teacher.examination.saveRoleMarks')}}";
</script>

<script src='{{asset(theme."assets/page/teacher_evaluation/check_segrigation.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/teacher_evaluation/check_segrigation_ind_edit.js?v=".time())}}'></script>
@endsection 