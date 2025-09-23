@extends(view_teacher.'/layouts.master')

@section('breadcrumbs')
@endsection
@section('title',$exam_details->name)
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
    <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-2">
      <div>
        <h5 class="card-header">{{$exam_details->name}}</h5>
        @if($exam_details->result_process_status == 'c')
          <p class="text-muted mt-1">
              {{$exam_details->title}} 
              <i class="ti ti-point-filled fs-tiny"></i> 
              {{ (int)$exam_details->total_marks }} Marks 
              <i class="ti ti-point-filled fs-tiny"></i> 
              Published {{ \Carbon\Carbon::parse($exam_details->start_time)->diffForHumans() }}
          </p>
        @elseif($exam_details->result_process_status == 'p')
          <p class="text-muted mt-1">In Progress</p>
        @else
          <p class="text-muted mt-1">Not Published</p>
        @endif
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

<!-- Role-based Accordion -->
<div class="accordion mt-3" id="roleBasedAccordion">

  <!-- Evaluator Accordion (Role 1) -->
  @if(in_array(1, $roles_to_show))
  @php
    $assigned_teacher_1 = $all_assigned_teachers->get(1);
    $teacher_name_1 = 'Not Assigned';
    if ($assigned_teacher_1 && $assigned_teacher_1->teacher_fname) {
      $teacher_name_1 = trim($assigned_teacher_1->teacher_fname . ' ' . ($assigned_teacher_1->teacher_lname ?? ''));
    }
    $students_role_1 = $students_by_role[1] ?? [];
    $is_current_user_role_1 = ($current_role_id == 1);
    $show_save_button_1 = ($current_role_id >= 2 && $current_role_id == 1);
  @endphp
  
  <div class="accordion-item">
    <h2 class="accordion-header" id="evaluatorHeading">
      <button class="accordion-button {{ $is_current_user_role_1 ? '' : 'collapsed' }}" type="button" 
              data-bs-toggle="collapse" data-bs-target="#evaluatorCollapse" 
              aria-expanded="{{ $is_current_user_role_1 ? 'true' : 'false' }}" 
              aria-controls="evaluatorCollapse">
        <div class="d-flex align-items-center justify-content-between w-100 me-3">
          <div>
            <span class="fw-semibold">Evaluator123</span>
            <small class="text-muted ms-2">({{ $teacher_name_1 }})</small>
            @if($is_current_user_role_1)
              <span class="badge bg-primary ms-2">You</span>
            @endif
          </div>
        </div>
      </button>
    </h2>
    
    <div id="evaluatorCollapse" class="accordion-collapse collapse {{ $is_current_user_role_1 ? 'show' : '' }}" 
        aria-labelledby="evaluatorHeading" data-bs-parent="#roleBasedAccordion">
      <div class="accordion-body p-0">
        @if(count($students_role_1) > 0)
          <div class="card-datatable table-responsive text-nowrap">
            <table id="datatable_evaluator" class="datatables-basic table role-evaluation-table" 
                  data-role-id="1" 
                  data-can-edit="{{ $is_current_user_role_1 ? 'true' : 'false' }}">
              <thead>
                @if(isset($question_groups) && !empty($question_groups) && count($question_groups) > 0)
                @php $hasValidGroups = false; @endphp
                @foreach($question_groups as $qg)
                  @if(!empty($qg->group_name))
                    @php $hasValidGroups = true; @endphp
                    @break
                  @endif
                @endforeach
                @if($hasValidGroups)
                <tr>
                  <th class="border text-center" style="min-width: 200px;">Student</th>
                  <th class="border text-center" style="min-width: 80px;">Total</th>
                  @foreach($question_groups as $qg)
                  <th class="border text-center" colspan="{{$qg->total_number_question}}" 
                      data-max-attempt-questions="{{$qg->max_attempt_question}}" style="min-width: 100px;">
                    {{$qg->group_name}}
                  </th>
                  @endforeach
                </tr>
                @endif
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
                @foreach($students_role_1 as $key => $student)
                <tr data-student-id="{{ $student['assign_exam_student_id'] }}" data-role-id="1">
                  <td class="border text-center" style="min-width: 200px;">
                    <div class="align-items-center align-items-lg-start d-flex justify-content-between">
                      <div class="d-flex align-items-center">
                        @if(!empty($student['student_image']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$student['student_image']))
                          <img src="{{AWS_PATH_SHOW}}/profile_img/{{$student['student_image']}}" 
                              alt="user-avatar" class="rounded-circle me-2" width="32" height="32">
                        @else
                        <img src="{{ Avatar::create($student['student_name'])->toBase64() }}" 
                            alt="user-avatar" class="rounded-circle me-2" width="32" height="32">
                        @endif
                        <div>
                          <strong>{{$student['student_name']}}</strong>
                          <br>
                          <small class="text-muted">{{$student['student_id']}}</small>
                        </div>
                      </div>
                      
                      @if($is_current_user_role_1)
                        <a href="javascript:void(0);" class="form-open" 
                          data-action="{{route('teacher.examination.marks_edit', $student['assign_exam_student_id'])}}" 
                          data-title="Edit Marks - {{$student['student_name']}}"
                          data-exam="{{$exam_details->name}}">
                          <i class="ti ti-edit me-sm-1"></i>
                        </a>
                      @endif
                    </div>
                  </td>
                  
                  <td class="border text-center total-marks-cell" data-student-id="{{ $student['assign_exam_student_id'] }}" data-role-id="1" style="min-width: 80px;">
                    {{formatNumber($student['total_marks_obtain'])}}/{{formatNumber($student['total_question_weightage'])}}
                  </td>
                  
                  @foreach($questions as $key => $question)
                  @php 
                    $marks_obtain = 'marks_obtain_'.$question->examination_question_id; 
                    $question_weightage = 'question_weightage_'.$question->examination_question_id; 
                  @endphp
                  <td class="border text-center" style="min-width: 100px;">
                    <div class="d-flex justify-content-center align-items-center" style="height: 31px;">
                      <span class="marks-display"
                            data-question-id="{{ $question->examination_question_id }}"
                            data-student-id="{{ $student['assign_exam_student_id'] }}"
                            data-role-id="1"
                            data-max-marks="{{ $student[$question_weightage] }}"
                            data-config-details-id="{{ $student['examination_configuration_details_id_'.$question->question_id] ?? '' }}"
                            data-marks-value="{{ $student[$marks_obtain] }}">
                        {{formatNumber($student[$marks_obtain])}}/{{formatNumber($student[$question_weightage])}}
                      </span>
                    </div>
                  </td>
                  @endforeach
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          
          @if($show_save_button_1)
          <div class="float-end">
            <button type="button" class="btn btn-primary waves-effect save-role-marks" 
                    data-role-id="1" data-exam-id="{{ $exam_details->examination_id }}" data-config-details-id="{{ $student['examination_configuration_details_id_'.$question->question_id] ?? '' }}" data-config-id="{{ $student['examination_configuration_id_'.$question->question_id] ?? '' }}" >
              <i class="ti ti-device-floppy me-1"></i>
              Save Marks
            </button>
          </div>
          @endif
        @else
          <div class="p-4 text-center text-muted">
            <i class="ti ti-info-circle mb-2" style="font-size: 2rem;"></i>
            <p>No students assigned to Evaluator role yet.</p>
          </div>
        @endif
      </div>
    </div>
  </div>
  @endif

  <!-- Scrutinizer Accordion (Role 2) -->
  @if(in_array(2, $roles_to_show))
  @php
    $assigned_teacher_2 = $all_assigned_teachers->get(2);
    $teacher_name_2 = 'Not Assigned';
    if ($assigned_teacher_2 && $assigned_teacher_2->teacher_fname) {
      $teacher_name_2 = trim($assigned_teacher_2->teacher_fname . ' ' . ($assigned_teacher_2->teacher_lname ?? ''));
    }
    $students_role_2 = $students_by_role[2] ?? [];
    $is_current_user_role_2 = ($current_role_id == 2);
    $show_save_button_2 = ($current_role_id >= 2 && $current_role_id == 2);
  @endphp
  
  <div class="accordion-item">
    <h2 class="accordion-header" id="scrutinizerHeading">
      <button class="accordion-button {{ $is_current_user_role_2 ? '' : 'collapsed' }}" type="button" 
              data-bs-toggle="collapse" data-bs-target="#scrutinizerCollapse" 
              aria-expanded="{{ $is_current_user_role_2 ? 'true' : 'false' }}" 
              aria-controls="scrutinizerCollapse">
        <div class="d-flex align-items-center justify-content-between w-100 me-3">
          <div>
            <span class="fw-semibold">Scrutinizer</span>
            <small class="text-muted ms-2">({{ $teacher_name_2 }})</small>
            @if($is_current_user_role_2)
              <span class="badge bg-primary ms-2">You</span>
            @endif
          </div>
        </div>
      </button>
    </h2>
    
    <div id="scrutinizerCollapse" class="accordion-collapse collapse {{ $is_current_user_role_2 ? 'show' : '' }}" 
        aria-labelledby="scrutinizerHeading" data-bs-parent="#roleBasedAccordion">
      <div class="accordion-body p-0">
        @if(count($students_role_2) > 0)
          <div class="card-datatable table-responsive text-nowrap">
            <table id="datatable_scrutinizer" class="datatables-basic table role-evaluation-table" 
                  data-role-id="2" 
                  data-can-edit="{{ $is_current_user_role_2 ? 'true' : 'false' }}">
              <thead>
                @if(isset($question_groups) && !empty($question_groups) && count($question_groups) > 0)
                @php $hasValidGroups = false; @endphp
                @foreach($question_groups as $qg)
                  @if(!empty($qg->group_name))
                    @php $hasValidGroups = true; @endphp
                    @break
                  @endif
                @endforeach
                @if($hasValidGroups)
                <tr>
                  <th class="border text-center" style="min-width: 200px;">Student</th>
                  <th class="border text-center" style="min-width: 80px;">Total</th>
                  @foreach($question_groups as $qg)
                  <th class="border text-center" colspan="{{$qg->total_number_question}}" 
                      data-max-attempt-questions="{{$qg->max_attempt_question}}" style="min-width: 100px;">
                    {{$qg->group_name}}
                  </th>
                  @endforeach
                </tr>
                @endif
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
                @foreach($students_role_2 as $key => $student)
                <tr data-student-id="{{ $student['assign_exam_student_id'] }}" data-role-id="2">
                  <td class="border text-center" style="min-width: 200px;">
                    <div class="align-items-center align-items-lg-start d-flex justify-content-between">
                      <div class="d-flex align-items-center">
                        @if(!empty($student['student_image']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$student['student_image']))
                          <img src="{{AWS_PATH_SHOW}}/profile_img/{{$student['student_image']}}" 
                              alt="user-avatar" class="rounded-circle me-2" width="32" height="32">
                        @else
                        <img src="{{ Avatar::create($student['student_name'])->toBase64() }}" 
                            alt="user-avatar" class="rounded-circle me-2" width="32" height="32">
                        @endif
                        <div>
                          <strong>{{$student['student_name']}}</strong>
                          <br>
                          <small class="text-muted">{{$student['student_id']}}</small>
                        </div>
                      </div>
                      
                      @if($is_current_user_role_2)
                        <a href="javascript:void(0);" class="form-open" 
                          data-action="{{route('teacher.examination.marks_edit', $student['assign_exam_student_id'])}}" 
                          data-title="Edit Marks - {{$student['student_name']}}"
                          data-exam="{{$exam_details->name}}">
                          <i class="ti ti-edit me-sm-1"></i>
                        </a>
                      @endif
                    </div>
                  </td>
                  
                  <td class="border text-center total-marks-cell" data-student-id="{{ $student['assign_exam_student_id'] }}" data-role-id="2" style="min-width: 80px;">
                    {{formatNumber($student['total_marks_obtain'])}}/{{formatNumber($student['total_question_weightage'])}}
                  </td>
                  
                  @foreach($questions as $key => $question)
                  @php 
                    $marks_obtain = 'marks_obtain_'.$question->examination_question_id; 
                    $question_weightage = 'question_weightage_'.$question->examination_question_id; 
                  @endphp
                  <td class="border text-center" style="min-width: 100px;">
                    <div class="d-flex justify-content-center align-items-center" style="height: 31px;">
                      <span class="marks-display"
                            data-question-id="{{ $question->examination_question_id }}"
                            data-student-id="{{ $student['assign_exam_student_id'] }}"
                            data-role-id="2"
                            data-max-marks="{{ $student[$question_weightage] }}"
                            data-config-details-id="{{ $student['examination_configuration_details_id_'.$question->question_id] ?? '' }}"
                            data-marks-value="{{ $student[$marks_obtain] }}">
                        {{formatNumber($student[$marks_obtain])}}/{{formatNumber($student[$question_weightage])}}
                      </span>
                    </div>
                  </td>
                  @endforeach
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          
          @if($show_save_button_2)
          <div class="float-end">
            <button type="button" class="btn btn-primary waves-effect save-role-marks" 
                    data-role-id="2" data-exam-id="{{ $exam_details->examination_id }}" data-config-details-id="{{ $student['examination_configuration_details_id_'.$question->question_id] ?? '' }}" data-config-id="{{ $student['examination_configuration_id_'.$question->question_id] ?? '' }}">
              <i class="ti ti-device-floppy me-1"></i>
              Save Marks
            </button>
          </div>
          @endif
        @else
          <div class="p-4 text-center text-muted">
            <i class="ti ti-info-circle mb-2" style="font-size: 2rem;"></i>
            <p>No students assigned to Scrutinizer role yet.</p>
          </div>
        @endif
      </div>
    </div>
  </div>
  @endif

  <!-- Head Of Exam Accordion (Role 3) -->
  @if(in_array(3, $roles_to_show))
  @php
    $assigned_teacher_3 = $all_assigned_teachers->get(3);
    $teacher_name_3 = 'Not Assigned';
    if ($assigned_teacher_3 && $assigned_teacher_3->teacher_fname) {
      $teacher_name_3 = trim($assigned_teacher_3->teacher_fname . ' ' . ($assigned_teacher_3->teacher_lname ?? ''));
    }
    $students_role_3 = $students_by_role[3] ?? [];
    $is_current_user_role_3 = ($current_role_id == 3);
    $show_save_button_3 = ($current_role_id >= 2 && $current_role_id == 3);
  @endphp
  
  <div class="accordion-item">
    <h2 class="accordion-header" id="headofexamHeading">
      <button class="accordion-button {{ $is_current_user_role_3 ? '' : 'collapsed' }}" type="button" 
              data-bs-toggle="collapse" data-bs-target="#headofexamCollapse" 
              aria-expanded="{{ $is_current_user_role_3 ? 'true' : 'false' }}" 
              aria-controls="headofexamCollapse">
        <div class="d-flex align-items-center justify-content-between w-100 me-3">
          <div>
            <span class="fw-semibold">Head Of Exam</span>
            <small class="text-muted ms-2">({{ $teacher_name_3 }})</small>
            @if($is_current_user_role_3)
              <span class="badge bg-primary ms-2">You</span>
            @endif
          </div>
        </div>
      </button>
    </h2>
    
    <div id="headofexamCollapse" class="accordion-collapse collapse {{ $is_current_user_role_3 ? 'show' : '' }}" 
        aria-labelledby="headofexamHeading" data-bs-parent="#roleBasedAccordion">
      <div class="accordion-body p-0">
        @if(count($students_role_3) > 0)
          <div class="card-datatable table-responsive text-nowrap">
            <table id="datatable_headofexam" class="datatables-basic table role-evaluation-table" 
                  data-role-id="3" 
                  data-can-edit="{{ $is_current_user_role_3 ? 'true' : 'false' }}">
              <thead>
                @if(isset($question_groups) && !empty($question_groups) && count($question_groups) > 0)
                @php $hasValidGroups = false; @endphp
                @foreach($question_groups as $qg)
                  @if(!empty($qg->group_name))
                    @php $hasValidGroups = true; @endphp
                    @break
                  @endif
                @endforeach
                @if($hasValidGroups)
                <tr>
                  <th class="border text-center" style="min-width: 200px;">Student</th>
                  <th class="border text-center" style="min-width: 80px;">Total</th>
                  @foreach($question_groups as $qg)
                  <th class="border text-center" colspan="{{$qg->total_number_question}}" 
                      data-max-attempt-questions="{{$qg->max_attempt_question}}" style="min-width: 100px;">
                    {{$qg->group_name}}
                  </th>
                  @endforeach
                </tr>
                @endif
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
                @foreach($students_role_3 as $key => $student)
                <tr data-student-id="{{ $student['assign_exam_student_id'] }}" data-role-id="3">
                  <td class="border text-center" style="min-width: 200px;">
                    <div class="align-items-center align-items-lg-start d-flex justify-content-between">
                      <div class="d-flex align-items-center">
                        @if(!empty($student['student_image']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$student['student_image']))
                          <img src="{{AWS_PATH_SHOW}}/profile_img/{{$student['student_image']}}" 
                              alt="user-avatar" class="rounded-circle me-2" width="32" height="32">
                        @else
                        <img src="{{ Avatar::create($student['student_name'])->toBase64() }}" 
                            alt="user-avatar" class="rounded-circle me-2" width="32" height="32">
                        @endif
                        <div>
                          <strong>{{$student['student_name']}}</strong>
                          <br>
                          <small class="text-muted">{{$student['student_id']}}</small>
                        </div>
                      </div>
                      
                      @if($is_current_user_role_3)
                        <a href="javascript:void(0);" class="form-open" 
                          data-action="{{route('teacher.examination.marks_edit', $student['assign_exam_student_id'])}}" 
                          data-title="Edit Marks - {{$student['student_name']}}"
                          data-exam="{{$exam_details->name}}">
                          <i class="ti ti-edit me-sm-1"></i>
                        </a>
                      @endif
                    </div>
                  </td>
                  
                  <td class="border text-center total-marks-cell" data-student-id="{{ $student['assign_exam_student_id'] }}" data-role-id="3" style="min-width: 80px;">
                    {{formatNumber($student['total_marks_obtain'])}}/{{formatNumber($student['total_question_weightage'])}}
                  </td>
                  
                  @foreach($questions as $key => $question)
                  @php 
                    $marks_obtain = 'marks_obtain_'.$question->examination_question_id; 
                    $question_weightage = 'question_weightage_'.$question->examination_question_id; 
                  @endphp
                  <td class="border text-center" style="min-width: 100px;">
                    <div class="d-flex justify-content-center align-items-center" style="height: 31px;">
                      <span class="marks-display"
                            data-question-id="{{ $question->examination_question_id }}"
                            data-student-id="{{ $student['assign_exam_student_id'] }}"
                            data-role-id="3"
                            data-max-marks="{{ $student[$question_weightage] }}"
                            data-config-details-id="{{ $student['examination_configuration_details_id_'.$question->question_id] ?? '' }}"
                            data-marks-value="{{ $student[$marks_obtain] }}">
                        {{formatNumber($student[$marks_obtain])}}/{{formatNumber($student[$question_weightage])}}
                      </span>
                    </div>
                  </td>
                  @endforeach
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          
          @if($show_save_button_3)
          <div class="float-end">
            <button type="button" class="btn btn-primary waves-effect save-role-marks" 
                    data-role-id="3" data-exam-id="{{ $exam_details->examination_id }}" data-config-details-id="{{ $student['examination_configuration_details_id_'.$question->question_id] ?? '' }}" data-config-id="{{ $student['examination_configuration_id_'.$question->question_id] ?? '' }}">
              <i class="ti ti-device-floppy me-1"></i>
              Save Marks
            </button>
          </div>
          @endif
        @else
          <div class="p-4 text-center text-muted">
            <i class="ti ti-info-circle mb-2" style="font-size: 2rem;"></i>
            <p>No students assigned to Head Of Exam role yet.</p>
          </div>
        @endif
      </div>
    </div>
  </div>
  @endif

</div>

@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}",
    ajaxUrl = "{{route('teacher.assignments.student_summary',$id)}}",
    ajaxUpdateStatusUrl = "",
    currentRoleId = {{ $current_role_id }},
    currentAssignExamTeacherId = {{ $current_assign_exam_teacher_id }},
    saveRoleMarksUrl = "{{route('teacher.examination.saveRoleMarks')}}";
</script>

<script src='{{asset(theme."assets/page/teacher_evaluation/check_segrigation.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/teacher_evaluation/check_segrigation_ind_edit.js?v=".time())}}'></script>
@endsection