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
        <h5 class="card-header">Bulk Paper Checking for {{$top_sheet_details->course_name}}({{$top_sheet_details->course_code}})</h5>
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
@if($top_sheet_details->top_sheet_type !== 'rv')
  {{-- Review Evaluator --}}
  <div class="card mt-3">
    <div class="card-header d-flex align-items-center justify-content-between">
      <div>
        <h5 class="mb-0">Evaluator Section</h5>
        <small class="text-muted">
          Evaluator:{{ \App\Models\User::find($top_sheet_details->evaluator)->full_name ?? 'N/A' }}
          @if(Auth::user()->id == $top_sheet_details->evaluator)
          <span class="badge bg-primary ms-2">You</span>
          @endif
        </small>
      </div>
    </div>
    
    <div class="card-body p-0">
      @if(count($teacher_student) > 0)
        <div class="card-datatable table-responsive text-nowrap">
          <table id="datatable_evaluator" class="datatables-basic table table-bordered role-evaluation-table" data-role-id="1" data-can-edit="true">
            <thead>
              @if($questions->where('group_name', '!=', '')->count() > 0)
                <tr>
                  <th class="border text-center align-middle" style="min-width: 200px;" rowspan="2">Student</th>
                  <th class="border text-center align-middle" style="min-width: 80px;" rowspan="2">Total</th>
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
                    
                      @if($top_sheet_details->evaluator_recept_date && Auth::id() == $top_sheet_details->evaluator && $top_sheet_details->evaluation_status !== 's' &&
                        (($top_sheet_details->evaluator_expected_submition_date && now()->lte($top_sheet_details->evaluator_expected_submition_date)) ||
                        (!$top_sheet_details->evaluator_expected_submition_date)))
                      <a href="javascript:void(0);" class="form-open" 
                        data-action="{{route('teacher.examination.marks_edit', $student->assign_exam_student_id)}}"
                        data-title="{{ $student->full_name ?? 'Student' }} (Reg No. {{$student->identification_number ?? 'N/A'}})"
                        data-exam="Paper Checking for {{$top_sheet_details->course_name}}({{$top_sheet_details->course_code}})"
                        data-calculated-marks="{{ formatNumber($evaluator_max_weightage[$student->assign_exam_teacher_student_id] ?? 0) }}"
                        data-total-marks="{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}">
                        <i class="ti ti-edit me-sm-1"></i>
                      </a>
                    @endif
                  </div>
                </td>
                
                <td class="border text-center total-marks-cell" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="1" style="min-width: 80px;">
                  {{ formatNumber($evaluator_max_weightage[$student->assign_exam_teacher_student_id] ?? 0) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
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
                            data-marks-value="{{ $results[$student->assign_exam_teacher_student_id][$question->examination_question_id]->weightage ?? 0 }}">
                        {{ formatNumber($results[$student->assign_exam_teacher_student_id][$question->examination_question_id]->weightage ?? 0) }}/{{ formatNumber($question->weightage ?? 0) }}
                      </span>
                    </div>
                  </td>
                @endforeach
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="p-4 text-center text-muted">
          <i class="ti ti-info-circle mb-2" style="font-size: 2rem;"></i>
          <p>No students assigned for evaluation yet.</p>
        </div>
      @endif
    </div>
  </div>

  {{-- Scutinizer--}}

  @if(Auth::user()->id == $top_sheet_details->scrutinizer || Auth::user()->id == $top_sheet_details->head_examiner)
    <div class="card mt-3">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div>
          <h5 class="mb-0">Scrutinizer Section</h5>
          <small class="text-muted">
            Scutinizer: {{ \App\Models\User::find($top_sheet_details->scrutinizer)->full_name ?? 'N/A' }}
            @if(Auth::user()->id == $top_sheet_details->scrutinizer)
              <span class="badge bg-primary ms-2">You</span>
            @endif
          </small>
        </div>
      </div>
      
      <div class="card-body p-0">
        @if(count($teacher_student_scutinizer) > 0)
          <div class="card-datatable table-responsive text-nowrap">
            <table id="datatable_scrutinizer" class="datatables-basic table role-evaluation-table" 
                  data-role-id="2" data-can-edit="true">
              <thead>
                @if($questions->where('group_name', '!=', '')->count() > 0)
                  <tr>
                    <th class="border text-center align-middle" style="min-width: 200px;" rowspan="2">Student</th>
                    <th class="border text-center align-middle" style="min-width: 80;" rowspan="2">Evaluator Total</th>
                    <th class="border text-center align-middle" style="min-width: 80px;" rowspan="2">Total</th>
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
                @foreach($teacher_student_scutinizer as $key => $student)
                  @php
                    // Define evaluatorStudent ONCE per student row
                    $evaluatorStudent = $teacher_student->where('assign_exam_student_id', $student->assign_exam_student_id)->first();
                    // Get scrutinizer max weightage for this student
                      $evaluatorMarks = $evaluator_max_weightage[$evaluatorStudent->assign_exam_teacher_student_id] ?? 0;
                      $scrutinizerMax = $scutinizer_max_weightage[$student->assign_exam_teacher_student_id] ?? 0;
                      
                      // If scrutinizer hasn't marked yet, fall back to evaluator's max
                      if ($scrutinizerMax == 0 && $evaluatorStudent) {
                          $scrutinizerMax = $evaluatorMarks;
                      }
                  @endphp
                  
                  <tr data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="2">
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
                        @if($top_sheet_details->scrutinizer_recept_date && Auth::id() == $top_sheet_details->scrutinizer && $top_sheet_details->scrutinizer_status !== 's' &&
                          (($top_sheet_details->scrutinizer_expected_submition_date && now()->lte($top_sheet_details->scrutinizer_expected_submition_date)) ||
                          (!$top_sheet_details->scrutinizer_expected_submition_date)))
                          <a href="javascript:void(0);" class="form-open" 
                            data-action="{{route('teacher.examination.marks_edit', $student->assign_exam_student_id)}}"
                            data-title="{{ $student->full_name ?? 'Student' }} (Reg No. {{$student->identification_number ?? 'N/A'}})"
                            data-exam="Paper Checking for {{$top_sheet_details->course_name}}({{$top_sheet_details->course_code}})"
                            data-calculated-marks="{{formatNumber($scrutinizerMax)}}"
                            data-total-marks="{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}">
                            <i class="ti ti-edit me-sm-1"></i>
                          </a>
                        @endif
                      </div>
                    </td>

                    <td class="border text-center total-marks-cell @if($evaluatorMarks !=$scrutinizerMax) text-danger fw-bold @endif" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="2" style="min-width: 80px;">
                        {{ formatNumber($evaluatorMarks) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                    </td>
                    
                    <td class="border text-center total-marks-cell @if($evaluatorMarks !=$scrutinizerMax) text-success fw-bold @endif" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="2" style="min-width: 80px;">
                        {{ formatNumber($scrutinizerMax) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                    </td>
                    
                    @foreach($questions as $key => $question)
                    <td class="border text-center" style="min-width: 100px;">
                      <div class="d-flex justify-content-center align-items-center" style="height: 31px;">
                        @php
                            // Get scrutinizer marks
                            $scrutinizerMarks = isset($results_scutinizer[$student->assign_exam_teacher_student_id][$question->examination_question_id]) 
                                ? $results_scutinizer[$student->assign_exam_teacher_student_id][$question->examination_question_id]->weightage 
                                : 0;
                            
                            // Get evaluator marks for same student (using the $evaluatorStudent defined at row start)
                            $evaluatorMarks = 0;
                            if ($evaluatorStudent && isset($results[$evaluatorStudent->assign_exam_teacher_student_id][$question->examination_question_id])) {
                                $evaluatorMarks = $results[$evaluatorStudent->assign_exam_teacher_student_id][$question->examination_question_id]->weightage;
                            }
                            
                            $displayMarks = $scrutinizerMarks > 0 ? $scrutinizerMarks : $evaluatorMarks;
                        @endphp
                        <span class="marks-display"
                              data-question-id="{{ $question->examination_question_id }}"
                              data-student-id="{{ $student->assign_exam_student_id }}"
                              data-role-id="2"
                              data-max-marks="{{ $question->weightage ?? 0 }}"
                              data-config-details-id="{{ $question->examination_configuration_details_id ?? '' }}"
                              data-marks-value="{{ $displayMarks ?? 0 }}">
                          {{ formatNumber($displayMarks ?? 0) }}/{{ formatNumber($question->weightage ?? 0) }}
                        </span>
                      </div>
                    </td>
                    @endforeach
                  </tr>
                @endforeach
              </tbody>
      
            </table>
          </div>

          @if($top_sheet_details->scrutinizer_recept_date && !$top_sheet_details->scrutinizer_submition_date && !$top_sheet_details->scrutinizer_reback_date && Auth::user()->id == $top_sheet_details->scrutinizer)
          <div class="p-3 float-end">
            <button type="button" 
                    class="btn btn-primary save-scrutinizer-marks waves-effect waves-light"
                    data-topsheet-id="{{$top_sheet_details->top_sheet_details_id}}"
                    data-exam-id="{{ $questions->first()->examination_id }}"
                    data-config-details-id="{{ $questions->first()->examination_configuration_details_id }}">
              <i class="ti ti-device-floppy me-1"></i>
              Save Scrutinizer Marks
            </button>
          </div>
          @endif
          
          
        @else
          <div class="p-4 text-center text-muted">
            <i class="ti ti-info-circle mb-2" style="font-size: 2rem;"></i>
            <p>No students assigned for evaluation yet.</p>
          </div>
        @endif
      </div>
    </div>
  @endif  
  
  {{-- Head Examiner--}}

  @if(Auth::user()->id == $top_sheet_details->head_examiner)
    <div class="card mt-3">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div>
          <h5 class="mb-0">Head Examiner Section</h5>
          <small class="text-muted">
            Head Examiner: {{ \App\Models\User::find($top_sheet_details->head_examiner)->full_name ?? 'N/A' }}
            @if(Auth::user()->id == $top_sheet_details->head_examiner)
              <span class="badge bg-primary ms-2">You</span>
            @endif
          </small>
        </div>
      </div>
      
      <div class="card-body p-0">
        @if(count($teacher_student_head_examiner) > 0)
          <div class="card-datatable table-responsive text-nowrap">
            <table id="datatable_head_examiner" class="datatables-basic table role-evaluation-table" 
                  data-role-id="3" data-can-edit="true">
              <thead>
                @if($questions->where('group_name', '!=', '')->count() > 0)
                  <tr>
                    <th class="border text-center align-middle" style="min-width: 200px;" rowspan="2">Student</th>
                    <th class="border text-center align-middle" style="min-width: 80px;" rowspan="2">Evaluator Total</th>
                    <th class="border text-center align-middle" style="min-width: 80px;" rowspan="2">Scrutinizer Total</th>
                    <th class="border text-center align-middle" style="min-width: 80px;" rowspan="2">Total</th>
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
                @foreach($teacher_student_head_examiner as $key => $student)
                  @php
                    // Get evaluator student record and marks
                    $evaluatorStudent = $teacher_student->where('assign_exam_student_id', $student->assign_exam_student_id)->first();
                    $evaluatorMarks = $evaluatorStudent ? ($evaluator_max_weightage[$evaluatorStudent->assign_exam_teacher_student_id] ?? 0) : 0;

                    // Get scrutinizer student record and marks
                    $scrutinizerStudent = $teacher_student_scutinizer->where('assign_exam_student_id', $student->assign_exam_student_id)->first();
                    $scrutinizerMarks = $scrutinizerStudent ? ($scutinizer_max_weightage[$scrutinizerStudent->assign_exam_teacher_student_id] ?? 0) : 0;
                    
                    // Get head examiner marks
                    $headExaminerMarks = $head_examiner_max_weightage[$student->assign_exam_teacher_student_id] ?? 0;
                    
                    // Calculate final total (head examiner > scrutinizer > evaluator)
                    $finalTotal = $headExaminerMarks > 0 ? $headExaminerMarks : ($scrutinizerMarks > 0 ? $scrutinizerMarks : $evaluatorMarks);
                  @endphp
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
    
                        @if($top_sheet_details->head_examiner_recept_date && Auth::id() == $top_sheet_details->head_examiner && $top_sheet_details->head_examiner_status !== 's' &&
                          (($top_sheet_details->head_examiner_expected_submition_date && now()->lte($top_sheet_details->head_examiner_expected_submition_date)) ||
                          (!$top_sheet_details->head_examiner_expected_submition_date)))
                          <a href="javascript:void(0);" class="form-open" 
                            data-action="{{route('teacher.examination.marks_edit', $student->assign_exam_student_id)}}"
                            data-title="{{ $student->full_name ?? 'Student' }} (Reg No. {{$student->identification_number ?? 'N/A'}})"
                            data-exam="Paper Checking for {{$top_sheet_details->course_name}}({{$top_sheet_details->course_code}})"
                            data-calculated-marks="{{ formatNumber($finalTotal) }}"
                            data-total-marks="{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}">
                            <i class="ti ti-edit me-sm-1"></i>
                          </a>
                        @endif
                      </div>
                    </td>

                    <td class="border text-center total-marks-cell @if($evaluatorMarks != $scrutinizerMarks) text-danger fw-bold @endif" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="1" style="min-width: 80px;">
                      {{ formatNumber($evaluatorMarks) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                    </td>

                    <td class="border text-center total-marks-cell @if($evaluatorMarks != $scrutinizerMarks && $scrutinizerMarks > 0) text-danger fw-bold @endif" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="2" style="min-width: 80px;">
                      {{ formatNumber($scrutinizerMarks) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                    </td>

                    <td class="border text-center total-marks-cell @if($scrutinizerMarks != $finalTotal && $finalTotal > 0) text-success fw-bold @endif" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="3" style="min-width: 80px;">
                      {{ formatNumber($finalTotal) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                    </td>
                    
                    {{-- <td class="border text-center total-marks-cell" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="3" style="min-width: 80px;">
                        @php
                            // Get head examiner max weightage for this student
                            $headExaminerMax = $head_examiner_max_weightage[$student->assign_exam_teacher_student_id] ?? 0;
                            
                            // If head examiner hasn't marked, fall back to scrutinizer
                            if ($headExaminerMax == 0) {
                                $scrutinizerStudent = $teacher_student_scutinizer->where('assign_exam_student_id', $student->assign_exam_student_id)->first();
                                if ($scrutinizerStudent) {
                                    $headExaminerMax = $scutinizer_max_weightage[$scrutinizerStudent->assign_exam_teacher_student_id] ?? 0;
                                }
                                
                                // If still 0, fall back to evaluator
                                if ($headExaminerMax == 0) {
                                    $evaluatorStudent = $teacher_student->where('assign_exam_student_id', $student->assign_exam_student_id)->first();
                                    if ($evaluatorStudent) {
                                        $headExaminerMax = $evaluator_max_weightage[$evaluatorStudent->assign_exam_teacher_student_id] ?? 0;
                                    }
                                }
                            }
                        @endphp
                        {{ formatNumber($headExaminerMax) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                    </td> --}}
                    
                    @foreach($questions as $key => $question)
                    <td class="border text-center" style="min-width: 100px;">
                      <div class="d-flex justify-content-center align-items-center" style="height: 31px;">
                        @php
                            // Get head examiner marks for THIS head examiner's assignment
                            $headExaminerMarks = isset($results_head_examiner[$student->assign_exam_teacher_student_id][$question->examination_question_id]) 
                                ? $results_head_examiner[$student->assign_exam_teacher_student_id][$question->examination_question_id]->weightage 
                                : 0;
                            
                            // Get scrutinizer marks for the SAME STUDENT (using assign_exam_student_id as the key)
                            $scrutinizerMarks = 0;
                            
                            // Find the scrutinizer's assign_exam_teacher_student_id for this student
                            $scrutinizerStudent = collect($teacher_student_scutinizer)
                                ->firstWhere('assign_exam_student_id', $student->assign_exam_student_id);
                            
                            if ($scrutinizerStudent && isset($results_scutinizer[$scrutinizerStudent->assign_exam_teacher_student_id][$question->examination_question_id])) {
                                $scrutinizerMarks = $results_scutinizer[$scrutinizerStudent->assign_exam_teacher_student_id][$question->examination_question_id]->weightage;
                            }
                            
                            // If no scrutinizer marks, fall back to evaluator marks
                            $evaluatorMarks = 0;
                            if ($scrutinizerMarks == 0) {
                                $evaluatorStudent = collect($teacher_student)
                                    ->firstWhere('assign_exam_student_id', $student->assign_exam_student_id);
                                
                                if ($evaluatorStudent && isset($results[$evaluatorStudent->assign_exam_teacher_student_id][$question->examination_question_id])) {
                                    $evaluatorMarks = $results[$evaluatorStudent->assign_exam_teacher_student_id][$question->examination_question_id]->weightage;
                                }
                            }
                            
                            // Priority: Head Examiner > Scrutinizer > Evaluator
                            $displayMarks = $headExaminerMarks > 0 ? $headExaminerMarks : ($scrutinizerMarks > 0 ? $scrutinizerMarks : $evaluatorMarks);
                        @endphp
                        <span class="marks-display"
                              data-question-id="{{ $question->examination_question_id }}"
                              data-student-id="{{ $student->assign_exam_student_id }}"
                              data-role-id="3"
                              data-max-marks="{{ $question->weightage ?? 0 }}"
                              data-config-details-id="{{ $question->examination_configuration_details_id ?? '' }}"
                              data-marks-value="{{ $displayMarks ?? 0 }}">
                          {{ formatNumber($displayMarks ?? 0) }}/{{ formatNumber($question->weightage ?? 0) }}
                        </span>
                      </div>
                    </td>
                    @endforeach
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          @if($top_sheet_details->head_examiner_recept_date && !$top_sheet_details->head_examiner_submition_date && !$top_sheet_details->head_examiner_reback_date && Auth::user()->id == $top_sheet_details->head_examiner)
          <div class="p-3 float-end">
            <button type="button" 
                    class="btn btn-primary save-head-examiner-marks waves-effect waves-light"
                    data-topsheet-id="{{$top_sheet_details->top_sheet_details_id}}"
                    data-exam-id="{{ $questions->first()->examination_id }}"
                    data-config-details-id="{{ $questions->first()->examination_configuration_details_id }}">
              <i class="ti ti-device-floppy me-1"></i>
              Save Head Examiner Marks
            </button>
          </div>
          @endif
          
          
        @else
          <div class="p-4 text-center text-muted">
            <i class="ti ti-info-circle mb-2" style="font-size: 2rem;"></i>
            <p>No students assigned for evaluation yet.</p>
          </div>
        @endif
      </div>
    </div>
  @endif 
@else
  {{-- Review Evaluator --}}
  <div class="card mt-3">
    <div class="card-header d-flex align-items-center justify-content-between">
      <div>
        <h5 class="mb-0">Evaluator Section</h5>
        <small class="text-muted">
          Evaluator: {{ $previousEvaluator->full_name ?? 'N/A' }}
          @if(isset($previousEvaluator) && Auth::id() == $previousEvaluator->id)
            <span class="badge bg-primary ms-2">You</span>
          @endif
        </small>
      </div>
    </div>

    <div class="card-body p-0">
      @if($teacher_student_review_scutinizer->count() > 0)
        <div class="table-responsive text-nowrap">
          <table class="table table-bordered role-evaluation-table">
            <thead>
              @if($questions->where('group_name','!=','')->count() > 0)
                <tr>
                  <th rowspan="2" class="text-center" style="min-width:200px;">Student</th>
                  <th rowspan="2" class="text-center" style="min-width:80px;">Total</th>
                  @foreach($questions->groupBy('group_name') as $groupName => $groupQuestions)
                    @if($groupName)
                      <th colspan="{{ $groupQuestions->count() }}" class="text-center">
                        {{ $groupName }}
                      </th>
                    @endif
                  @endforeach
                </tr>
              @endif
              <tr>
                @foreach($questions as $k => $q)
                  <th class="text-center" style="min-width:100px;">
                    <a href="javascript:void(0);" class="view-question-bulk"
                      data-title="Question {{ $k+1 }}"
                      data-route="{{ route('ajax.getQuestion',$q->question_id) }}"
                      data-route-question="{{ route('ajax.getQuestionforevaluation',$q->question_id) }}">
                      Q{{ $k+1 }}
                    </a>
                  </th>
                @endforeach
              </tr>
            </thead>

            <tbody>
              @foreach($teacher_student_review_scutinizer as $student)
                @php
                  $assignStudentId = $student->student_id;
                  $prevAtsId = $studentPrevEvaluatorMap[$assignStudentId] ?? null;

                  $sumWeightage = 0;
                  if ($prevAtsId) {
                    foreach($previous_results as $key => $resultsArray) {
                      if (str_starts_with($key, $prevAtsId.'_')) {
                        foreach($resultsArray as $res) {
                          $sumWeightage += floatval($res['weightage']);
                        }
                      }
                    }
                  }
                @endphp

                <tr>
                  {{-- Student Info --}}
                  <td class="text-center">
                    <div class="d-flex align-items-center">
                      <img src="{{ Avatar::create($student->full_name ?? 'Student')->toBase64() }}" class="rounded-circle me-2" width="32" height="32">
                      <div>
                        <strong>{{ $student->full_name ?? 'N/A' }}</strong><br>
                        <small class="text-muted">{{ $student->identification_number ?? 'N/A' }}</small>
                      </div>
                    </div>
                  </td>

                  {{-- Total --}}
                  <td class="text-center">
                    {{ formatNumber($sumWeightage) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                  </td>

                  {{-- Question-wise marks --}}
                  @foreach($questions as $q)
                    @php
                      $prevTotal = $prevAtsId ? ($previousEvaluatorTotals[$prevAtsId] ?? 0) : 0;

                      $qKey = $prevAtsId ? ($prevAtsId.'_'.$q->examination_question_id) : null;
                      $qMarks = 0;
                      if ($qKey && isset($previous_results[$qKey])) {
                        foreach($previous_results[$qKey] as $res) {
                          $qMarks += floatval($res['weightage']);
                        }
                      }
                    @endphp
                    <td class="text-center">
                      {{ formatNumber($qMarks) }}/{{ formatNumber($q->weightage ?? 0) }}
                    </td>
                  @endforeach
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="p-4 text-center text-muted">
          <i class="ti ti-info-circle mb-2" style="font-size:2rem;"></i>
          <p>No students assigned for review evaluation yet.</p>
        </div>
      @endif
    </div>
  </div>

  {{-- Review Scutinizer--}}

  @if(Auth::user()->id == $top_sheet_details->scrutinizer || Auth::user()->id == $top_sheet_details->head_examiner)
    <div class="card mt-3">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div>
          <h5 class="mb-0">Scrutinizer Section</h5>
          <small class="text-muted">
            Scutinizer: {{ \App\Models\User::find($top_sheet_details->scrutinizer)->full_name ?? 'N/A' }}
            @if(Auth::user()->id == $top_sheet_details->scrutinizer)
              <span class="badge bg-primary ms-2">You</span>
            @endif
          </small>
        </div>
      </div>
      
      <div class="card-body p-0">
        @if(count($teacher_student_review_scutinizer) > 0)
          <div class="card-datatable table-responsive text-nowrap">
            <table id="datatable_scrutinizer" class="datatables-basic table role-evaluation-table" data-role-id="4" data-can-edit="true">
              <thead>
                @if($questions->where('group_name', '!=', '')->count() > 0)
                  <tr>
                    <th class="border text-center align-middle" style="min-width: 200px;" rowspan="2">Student</th>
                    <th class="border text-center align-middle" style="min-width: 80;" rowspan="2">Evaluator Total</th>
                    <th class="border text-center align-middle" style="min-width: 80px;" rowspan="2">Total</th>
                    @foreach($questions->groupBy('group_name') as $groupName => $groupQuestions)
                      @if(!empty($groupName))
                      <th class="border text-center" colspan="{{count($groupQuestions)}}" data-max-attempt-questions="{{$groupQuestions->first()->max_attempt_question}}" style="min-width: 100px;">
                        {{$groupName}}
                      </th>
                      @endif
                    @endforeach
                  </tr>
                @endif
                
                <tr>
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
                @foreach($teacher_student_review_scutinizer as $student)
                  @php
                    $assignStudentId = $student->student_id;
                    $prevAtsId = $studentPrevEvaluatorMap[$assignStudentId] ?? null;

                    $evaluatorMarks = 0;
                    if ($prevAtsId) {
                      if (isset($previousEvaluatorTotals[$prevAtsId])) {
                        $evaluatorMarks = $previousEvaluatorTotals[$prevAtsId];
                      } else {
                          if (isset($previous_results[$prevAtsId])) {
                            foreach ($previous_results as $key => $resultsArray) {
                              if (str_starts_with($key, $prevAtsId.'_')) {
                                foreach ($resultsArray as $res) {
                                  $evaluatorMarks += floatval($res['weightage']);
                                }
                              }
                            }
                          }
                      }
                    }

                    // Scrutinizer max marks
                    $scrutinizerMax = $scutinizer_max_weightage[$student->assign_exam_teacher_student_id] ?? 0;
                    if ($scrutinizerMax == 0) {
                      $scrutinizerMax = $evaluatorMarks;
                    }

                    // Get evaluatorStudent for per-question marks
                    $evaluatorStudent = $teacher_student->where('assign_exam_student_id', $student->assign_exam_student_id)->first();
                  @endphp

                  <tr data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="4">
                    {{-- Student Info --}}
                    <td class="border text-center" style="min-width: 200px;">
                      <div class="align-items-center align-items-lg-start d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                          <img src="{{ Avatar::create($student->full_name ?? 'Student')->toBase64() }}" alt="user-avatar" class="rounded-circle me-2" width="32" height="32">
                          <div>
                            <strong>{{ $student->full_name ?? 'N/A' }}</strong>
                            <br>
                            <small class="text-muted">{{ $student->identification_number ?? 'N/A' }}</small>
                          </div>
                        </div>
                          @if($top_sheet_details->scrutinizer_recept_date && Auth::id() == $top_sheet_details->scrutinizer && $top_sheet_details->scrutinizer_status !== 's' &&
                            (($top_sheet_details->scrutinizer_expected_submition_date && now()->lte($top_sheet_details->scrutinizer_expected_submition_date)) ||
                            (!$top_sheet_details->scrutinizer_expected_submition_date)))
                            <a href="javascript:void(0);" class="form-open" 
                              data-action="{{route('teacher.examination.marks_edit', $student->assign_exam_student_id)}}"
                              data-title="{{ $student->full_name ?? 'Student' }} (Reg No. {{$student->identification_number ?? 'N/A'}})"
                              data-exam="Paper Checking for {{$top_sheet_details->course_name}}({{$top_sheet_details->course_code}})"
                              data-calculated-marks="{{formatNumber($scrutinizerMax)}}"
                              data-total-marks="{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}">
                              <i class="ti ti-edit me-sm-1"></i>
                            </a>
                          @endif
                      </div>
                    </td>

                    {{-- Total Marks --}}
                    <td class="border text-center total-marks-cell" style="min-width: 80px;">
                      {{ formatNumber($evaluatorMarks) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                    </td>

                    {{-- Scrutinizer Marks --}}
                    <td class="border text-center total-marks-cell @if($evaluatorMarks != $scrutinizerMax) text-success fw-bold @endif" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="4" style="min-width: 80px;">
                      {{ formatNumber($scrutinizerMax) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                    </td>

                    {{-- Question-wise Marks --}}
                    @foreach($questions as $key => $question)
                      <td class="border text-center" style="min-width: 100px;">
                        <div class="d-flex justify-content-center align-items-center" style="height: 31px;">
                          @php
                            // Use evaluator marks only if scrutinizer hasn't marked
                            $scrutinizerMarks = isset($results_review_scutinizer[$student->assign_exam_teacher_student_id][$question->examination_question_id]) 
                              ? $results_review_scutinizer[$student->assign_exam_teacher_student_id][$question->examination_question_id]->weightage 
                              : 0;
                            
                            // Get evaluator marks for same student (using the $evaluatorStudent defined at row start)
                            $evaluatorMarks = 0;
                            if ($evaluatorStudent && isset($results[$evaluatorStudent->assign_exam_teacher_student_id][$question->examination_question_id])) {
                              $evaluatorMarks = $results[$evaluatorStudent->assign_exam_teacher_student_id][$question->examination_question_id]->weightage;
                            }
                            
                            $displayMarks = $scrutinizerMarks > 0 ? $scrutinizerMarks : $evaluatorMarks;
                          @endphp
                          <span class="marks-display"
                            data-question-id="{{ $question->examination_question_id }}"
                            data-student-id="{{ $student->assign_exam_student_id }}"
                            data-role-id="4"
                            data-max-marks="{{ $question->weightage ?? 0 }}"
                            data-config-details-id="{{ $question->examination_configuration_details_id ?? '' }}"
                            data-marks-value="{{ $displayMarks }}">
                            {{ formatNumber($displayMarks) }}/{{ formatNumber($question->weightage ?? 0) }}
                          </span>
                        </div>
                      </td>
                    @endforeach
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          @if($top_sheet_details->scrutinizer_recept_date && !$top_sheet_details->scrutinizer_submition_date && !$top_sheet_details->scrutinizer_reback_date && Auth::user()->id == $top_sheet_details->scrutinizer)
            <div class="p-3 float-end">
              <button type="button" 
                class="btn btn-primary save-scrutinizer-marks waves-effect waves-light"
                data-topsheet-id="{{$top_sheet_details->top_sheet_details_id}}"
                data-exam-id="{{ $questions->first()->examination_id }}"
                data-config-details-id="{{ $questions->first()->examination_configuration_details_id }}">
                <i class="ti ti-device-floppy me-1"></i>
                Save Scrutinizer Marks
              </button>
            </div>
          @endif 
        @else
          <div class="p-4 text-center text-muted">
            <i class="ti ti-info-circle mb-2" style="font-size: 2rem;"></i>
            <p>No students assigned for evaluation yet.</p>
          </div>
        @endif
      </div>
    </div>
  @endif

  {{-- Review Head Examiner--}}

  @if(Auth::user()->id == $top_sheet_details->head_examiner)
    <div class="card mt-3">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div>
          <h5 class="mb-0">Head Examiner Section</h5>
          <small class="text-muted">
            Head Examiner: {{ \App\Models\User::find($top_sheet_details->head_examiner)->full_name ?? 'N/A' }}
            @if(Auth::user()->id == $top_sheet_details->head_examiner)
              <span class="badge bg-primary ms-2">You</span>
            @endif
          </small>
        </div>
      </div>
      
      <div class="card-body p-0">
        @if(count($teacher_student_review_head_examiner) > 0)
          <div class="card-datatable table-responsive text-nowrap">
            <table id="datatable_head_examiner" class="datatables-basic table role-evaluation-table" data-role-id="5" data-can-edit="true">
              <thead>
                @if($questions->where('group_name', '!=', '')->count() > 0)
                  <tr>
                    <th class="border text-center align-middle" style="min-width: 200px;" rowspan="2">Student</th>
                    <th class="border text-center align-middle" style="min-width: 80px;" rowspan="2">Evaluator Total</th>
                    <th class="border text-center align-middle" style="min-width: 80px;" rowspan="2">Scrutinizer Total</th>
                    <th class="border text-center align-middle" style="min-width: 80px;" rowspan="2">Total</th>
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
                @foreach($teacher_student_review_head_examiner as $key => $student)
                  @php
                    // Get evaluator student record and marks
                    $evaluatorStudent = $teacher_student->where('assign_exam_student_id', $student->assign_exam_student_id)->first();
                    
                    $assignStudentId = $student->student_id;
                    $prevAtsId = $studentPrevEvaluatorMap[$assignStudentId] ?? null;

                    $evaluatorMarks = 0;
                    if ($prevAtsId) {
                      if (isset($previousEvaluatorTotals[$prevAtsId])) {
                        $evaluatorMarks = $previousEvaluatorTotals[$prevAtsId];
                      } else {
                          if (isset($previous_results[$prevAtsId])) {
                            foreach ($previous_results as $key => $resultsArray) {
                              if (str_starts_with($key, $prevAtsId.'_')) {
                                foreach ($resultsArray as $res) {
                                  $evaluatorMarks += floatval($res['weightage']);
                                }
                              }
                            }
                          }
                      }
                    }
                    // Get scrutinizer student record and marks
                    $scrutinizerStudent = $teacher_student_review_scutinizer->where('assign_exam_student_id', $student->assign_exam_student_id)->first();
                    $scrutinizerMarks = $scrutinizerStudent ? ($review_scutinizer_max_weightage[$scrutinizerStudent->assign_exam_teacher_student_id] ?? 0) : 0;
                    
                    // Get head examiner marks
                    $headExaminerMarks = $review_head_examiner_max_weightage[$student->assign_exam_teacher_student_id] ?? 0;
                    
                    // Calculate final total (head examiner > scrutinizer > evaluator)
                    $finalTotal = $headExaminerMarks > 0 ? $headExaminerMarks : ($scrutinizerMarks > 0 ? $scrutinizerMarks : $evaluatorMarks);
                  @endphp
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
    
                        @if($top_sheet_details->head_examiner_recept_date && Auth::id() == $top_sheet_details->head_examiner && $top_sheet_details->head_examiner_status !== 's' &&
                          (($top_sheet_details->head_examiner_expected_submition_date && now()->lte($top_sheet_details->head_examiner_expected_submition_date)) ||
                          (!$top_sheet_details->head_examiner_expected_submition_date)))
                          <a href="javascript:void(0);" class="form-open" 
                            data-action="{{route('teacher.examination.marks_edit', $student->assign_exam_student_id)}}"
                            data-title="{{ $student->full_name ?? 'Student' }} (Reg No. {{$student->identification_number ?? 'N/A'}})"
                            data-exam="Paper Checking for {{$top_sheet_details->course_name}}({{$top_sheet_details->course_code}})"
                            data-calculated-marks="{{ formatNumber($finalTotal) }}"
                            data-total-marks="{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}">
                            <i class="ti ti-edit me-sm-1"></i>
                          </a>
                        @endif
                      </div>
                    </td>

                    <td class="border text-center total-marks-cell @if($evaluatorMarks != $scrutinizerMarks) text-danger fw-bold @endif" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="1" style="min-width: 80px;">
                      {{ formatNumber($evaluatorMarks) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                    </td>

                    <td class="border text-center total-marks-cell @if($evaluatorMarks != $scrutinizerMarks && $scrutinizerMarks > 0) text-danger fw-bold @endif" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="4" style="min-width: 80px;">
                      {{ formatNumber($scrutinizerMarks) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                    </td>

                    <td class="border text-center total-marks-cell @if($scrutinizerMarks != $finalTotal && $finalTotal > 0) text-success fw-bold @endif" data-student-id="{{ $student->assign_exam_student_id }}" data-role-id="5" style="min-width: 80px;">
                      {{ formatNumber($finalTotal) }}/{{ formatNumber($top_sheet_details->total_marks ?? $calculated_total_marks) }}
                    </td>
                    
                    @foreach($questions as $key => $question)
                    <td class="border text-center" style="min-width: 100px;">
                      <div class="d-flex justify-content-center align-items-center" style="height: 31px;">
                        @php
                          // Get head examiner marks for THIS head examiner's assignment
                          $headExaminerMarks = 0;
          
                          $headExaminerResult = collect($results_review_head_examiner)
                            ->firstWhere(function($item) use ($student, $question) {
                              return $item->assign_exam_student_id == $student->assign_exam_student_id 
                                  && $item->examination_question_id == $question->examination_question_id;
                            });
                          
                          if ($headExaminerResult) {
                            $headExaminerMarks = $headExaminerResult->weightage ?? 0;
                          }
                          
                          // Get review scrutinizer marks for the SAME STUDENT (using assign_exam_student_id as the key)
                          $scrutinizerMarks = 0;
                          
                          // Find the review scrutinizer's assign_exam_teacher_student_id for this student
                          $scrutinizerStudent = collect($teacher_student_review_scutinizer)->firstWhere('assign_exam_student_id', $student->assign_exam_student_id);
                          
                          if ($scrutinizerStudent && isset($results_review_scutinizer[$scrutinizerStudent->assign_exam_teacher_student_id][$question->examination_question_id])) {
                            $scrutinizerMarks = $results_review_scutinizer[$scrutinizerStudent->assign_exam_teacher_student_id][$question->examination_question_id]->weightage;
                          }
                          
                          // If no scrutinizer marks, fall back to evaluator marks
                          $evaluatorMarks = 0;
                          if ($scrutinizerMarks == 0) {
                            $evaluatorStudent = collect($teacher_student)->firstWhere('assign_exam_student_id', $student->assign_exam_student_id);
                            
                            if ($evaluatorStudent && isset($results[$evaluatorStudent->assign_exam_teacher_student_id][$question->examination_question_id])) {
                              $evaluatorMarks = $results[$evaluatorStudent->assign_exam_teacher_student_id][$question->examination_question_id]->weightage;
                            }
                          }
                          
                          // Priority: Head Examiner > Scrutinizer > Evaluator
                          $displayMarks = $headExaminerMarks > 0 ? $headExaminerMarks : ($scrutinizerMarks > 0 ? $scrutinizerMarks : $evaluatorMarks);
                        @endphp
                        <span class="marks-display"
                              data-question-id="{{ $question->examination_question_id }}"
                              data-student-id="{{ $student->assign_exam_student_id }}"
                              data-role-id="5"
                              data-max-marks="{{ $question->weightage ?? 0 }}"
                              data-config-details-id="{{ $question->examination_configuration_details_id ?? '' }}"
                              data-marks-value="{{ $displayMarks ?? 0 }}">
                          {{ formatNumber($displayMarks ?? 0) }}/{{ formatNumber($question->weightage ?? 0) }}
                        </span>
                      </div>
                    </td>
                    @endforeach
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          @if($top_sheet_details->head_examiner_recept_date && !$top_sheet_details->head_examiner_submition_date && !$top_sheet_details->head_examiner_reback_date && Auth::user()->id == $top_sheet_details->head_examiner)
          <div class="p-3 float-end">
            <button type="button" 
                    class="btn btn-primary save-head-examiner-marks waves-effect waves-light"
                    data-topsheet-id="{{$top_sheet_details->top_sheet_details_id}}"
                    data-exam-id="{{ $questions->first()->examination_id }}"
                    data-config-details-id="{{ $questions->first()->examination_configuration_details_id }}">
              <i class="ti ti-device-floppy me-1"></i>
              Save Head Examiner Marks
            </button>
          </div>
          @endif
        @else
          <div class="p-4 text-center text-muted">
            <i class="ti ti-info-circle mb-2" style="font-size: 2rem;"></i>
            <p>No students assigned for evaluation yet.</p>
          </div>
        @endif
      </div>
    </div>
  @endif 
@endif

@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}",
    ajaxUrl = "{{route('teacher.assignments.student_summary',$questions->first()->examination_id)}}",
    
    saveRoleMarksUrl = "{{route('teacher.examination.saveRoleMarks')}}";
</script>

<script src='{{asset(theme."assets/page/teacher_evaluation/check_segrigation.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/teacher_evaluation/check_segrigation_ind_edit.js?v=".time())}}'></script>
@endsection 