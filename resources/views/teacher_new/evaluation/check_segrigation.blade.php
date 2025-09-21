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
      
      <!-- View Question Paper Button moved to right side -->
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
  @php
    // Define all three roles in order
    $all_roles = [1, 2, 3]; // Evaluator, Scrutinizer, Head of Exam
    
    // Helper function to get fallback data for roles
    function getFallbackStudentsData($role_id, $students_by_role) {
        // If current role has data, return it
        if (isset($students_by_role[$role_id]) && !empty($students_by_role[$role_id])) {
            return $students_by_role[$role_id];
        }
        
        // Fallback logic
        if ($role_id == 2) {
            // Role 2 falls back to Role 1
            return $students_by_role[1] ?? [];
        } elseif ($role_id == 3) {
            // Role 3 falls back to Role 2, then Role 1
            if (isset($students_by_role[2]) && !empty($students_by_role[2])) {
                return $students_by_role[2];
            }
            return $students_by_role[1] ?? [];
        }
        
        return $students_by_role[$role_id] ?? [];
    }
  @endphp

  @foreach($roles_to_show as $role_id)
    @php
      $role_name = '';
      switch($role_id) {
        case 1: $role_name = 'Evaluator'; break;
        case 2: $role_name = 'Scrutinizer'; break;
        case 3: $role_name = 'Head Of Exam'; break;
      }
      
      $assigned_teacher = $all_assigned_teachers->get($role_id);
      
      // Get teacher info from joined query (using direct database join)
      $teacher_name = 'Not Assigned';
      if ($assigned_teacher && $assigned_teacher->teacher_fname) {
        $teacher_name = trim($assigned_teacher->teacher_fname . ' ' . ($assigned_teacher->teacher_lname ?? ''));
      }
        
      $students_for_role = $students_by_role[$role_id] ?? [];
      $is_current_user_role = ($role_id == $current_role_id);
      
      // Only expand the current user's role
      $is_expanded = $is_current_user_role;
      
      // Determine if this role should be editable (only role_id = 1 has input boxes)
      $is_editable_role = ($role_id == 1);
      
      // Show save button logic: only for role 2 and 3 on their own accordion
      $show_save_button = ($current_role_id >= 2 && $role_id == $current_role_id);
    @endphp
    
    <div class="accordion-item">
      <h2 class="accordion-header" id="role{{$role_id}}Heading">
        <button class="accordion-button {{ $is_expanded ? '' : 'collapsed' }}" type="button" 
                data-bs-toggle="collapse" data-bs-target="#role{{$role_id}}Collapse" 
                aria-expanded="{{ $is_expanded ? 'true' : 'false' }}" 
                aria-controls="role{{$role_id}}Collapse">
          <div class="d-flex align-items-center justify-content-between w-100 me-3">
            <div>
              <span class="fw-semibold">{{ $role_name }}</span>
              <small class="text-muted ms-2">({{ $teacher_name }})</small>
              @if($is_current_user_role)
                <span class="badge bg-primary ms-2">You</span>
              @endif
            </div>
          </div>
        </button>
      </h2>
      
      <div id="role{{$role_id}}Collapse" class="accordion-collapse collapse {{ $is_expanded ? 'show' : '' }}" 
          aria-labelledby="role{{$role_id}}Heading" data-bs-parent="#roleBasedAccordion">
        <div class="accordion-body p-0">
          @if(count($students_for_role) > 0)
            
            <div class="card-datatable table-responsive text-nowrap">
              <table id="datatable_{{$role_id}}" class="datatables-basic table role-evaluation-table" 
                    data-role-id="{{ $role_id }}" 
                    data-can-edit="{{ $is_current_user_role ? 'true' : 'false' }}">
                <!-- Your existing table structure remains the same -->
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
                    <th class="border-1 border-bottom-0 text-center" style="min-width: 200px;">Student</th>
                    <th class="border-1 border-bottom-0 text-center" style="min-width: 80px;">Total</th>
                    @foreach($question_groups as $qg)
                    <th class="border-1 border-bottom-0 text-center" colspan="{{$qg->total_number_question}}" 
                        data-max-attempt-questions="{{$qg->max_attempt_question}}" style="min-width: 100px;">
                      {{$qg->group_name}}
                    </th>
                    @endforeach
                  </tr>
                  @endif
                  @endif
                  
                  <tr>
                    <th class="border-1 border-bottom-0 text-center" style="min-width: 200px;">STUDENT</th>
                    <th class="border-1 border-bottom-0 text-center" style="min-width: 80px;">TOTAL</th>
                    @foreach($questions as $key => $question)
                    <th class="border-bottom-0 border-1 text-center" style="min-width: 100px;">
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
                  @foreach($students_for_role as $key => $student)
                  <tr data-student-id="{{ $student['assign_exam_student_id'] }}">
                    <td class="border-1 border-top-0" style="min-width: 200px;">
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
                        
                        @if($is_current_user_role)
                          <a href="javascript:void(0);" class="form-open" 
                            data-action="{{route('teacher.examination.marks_edit', $student['assign_exam_student_id'])}}" 
                            data-title="Edit Marks - {{$student['student_name']}}"
                            data-exam="{{$exam_details->name}}">
                            <i class="ti ti-edit me-sm-1"></i>
                          </a>
                        @endif
                      </div>
                    </td>
                    
                    <td class="border-1 border-top-0 total-marks-cell text-center" data-student-id="{{ $student['assign_exam_student_id'] }}" style="min-width: 80px;">
                      {{formatNumber($student['total_marks_obtain'])}}/{{formatNumber($student['total_question_weightage'])}}
                    </td>
                    
                    @foreach($questions as $key => $question)
                    @php 
                      $marks_obtain = 'marks_obtain_'.$question->question_id; 
                      $question_weightage = 'question_weightage_'.$question->question_id; 
                    @endphp
                    <td class="border-1 border-top-0 text-center" style="min-width: 100px;">
                      <!-- Read-only display for all roles -->
                      <div class="d-flex justify-content-center align-items-center" style="height: 31px;">
                        <span class="marks-display"
                              data-question-id="{{ $question->question_id }}"
                              data-student-id="{{ $student['assign_exam_student_id'] }}"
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
            
            <!-- Save Button Below Table - Only show for role 2 and 3 on their own accordion -->
            @if($show_save_button)
            <div class="float-end">
              <button type="button" class="btn btn-primary waves-effect save-role-marks" 
                      data-role-id="{{ $role_id }}" data-exam-id="{{ $exam_details->examination_id }}">
                <i class="ti ti-device-floppy me-1"></i>
                Save Marks
              </button>
            </div>
            @endif
          @else
            <div class="p-4 text-center text-muted">
              <i class="ti ti-info-circle mb-2" style="font-size: 2rem;"></i>
              <p>No students assigned to this role yet.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  @endforeach
</div>

@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}",
    ajaxUrl = "{{route('teacher.assignments.student_summary',$id)}}",
    ajaxUpdateStatusUrl = "",
    saveRoleMarksUrl = "{{route('teacher.examination.saveRoleMarks')}}";
</script>

<script src='{{asset(theme."assets/page/teacher_evaluation/check_segrigation.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/teacher_evaluation/check_segrigation_ind_edit.js?v=".time())}}'></script>
@endsection