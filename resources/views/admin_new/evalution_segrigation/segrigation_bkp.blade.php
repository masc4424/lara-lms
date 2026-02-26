@extends(view_admin.'/layouts.master')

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
      <div class="d-flex align-items-center gap-3">
        <a href="{{ route('examination.evaluation') }}" class="btn">
          <i class="ti ti-arrow-left me-1"></i>
        </a>
        <h5 class="card-header mb-0">{{$exam_details->name}}</h5>
      </div>
    </div>
  </div>
</div>

<div class="card mt-3 p-4">
  <div class="card-datatable table-responsive text-nowrap">
    <form id="marksForm" action="{{ route('examination.segrigatedMarksEntry', [$exam_details->exam_type, $exam_details->examination_id]) }}" method="POST">
      @csrf
      <input type="hidden" name="examination_schedule_details_id" value="{{ $examination_schedule_details_id }}">
      <!-- <h1>{{ $examination_schedule_details_id }}</h1> -->
      <table class="table table-bordered datatables-basic">
        <thead>
          @if(isset($question_groups) && count($question_groups) > 0)
            @php $hasValidGroups = false; @endphp
            @foreach($question_groups as $qg)
              @if(!empty($qg->group_name))
                @php $hasValidGroups = true; @endphp
                @break
              @endif
            @endforeach
            @if($hasValidGroups)
              <tr>
                <th></th>
                <th></th>
                <th></th>
                @foreach($question_groups as $qg)
                  <th class="text-center" colspan="{{ $qg->total_number_question }}" data-max-attempt-questions="{{ $qg->max_attempt_question }}">
                    {{ $qg->group_name }}
                  </th>
                @endforeach
              </tr>
            @endif
          @endif

          <tr>
            <th>STUDENT</th>
            <th>MARKS</th>
            <th>TOTAL</th>
            {{-- Additional dynamic question columns if needed --}}
          </tr>
        </thead>

        <tbody>
          @foreach($students_given_exam as $key => $value)
            <tr>
              {{-- STUDENT COLUMN --}}
              <td>
                <div class="d-flex align-items-center">
                  @if(!empty($value['student_image']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$value['student_image']))
                    <img src="{{ AWS_PATH_SHOW }}/profile_img/{{ $value['student_image'] }}" alt="avatar" class="rounded-circle me-2" width="32" height="32">
                  @else
                    <img src="{{ Avatar::create($value['student_name'])->toBase64() }}" alt="avatar" class="rounded-circle me-2" width="32" height="32">
                  @endif
                  <div>
                    <strong>{{ $value['student_name'] }}</strong><br>
                    <small class="text-muted">{{ $value['student_id'] }}</small>
                  </div>
                </div>
              </td>

              {{-- MARKS INPUT FIELD --}}
              <td>
                <div class="form-group mb-0">
                  @if(isset($value['total_marks_obtain']) && !is_null($value['total_marks_obtain']) && $value['total_marks_obtain'] !== '')
                    <input type="number"
                          name="marks[{{ $value['registration_no'] }}]"
                          data-total="{{ $value['total_question_weightage'] }}"
                          class="form-control form-control-sm"
                          value="{{ formatNumber($value['total_marks_obtain']) }}"
                          min="0"
                          step="0.01">
                  @else
                    <input type="number"
                          name="marks[{{ $value['registration_no'] }}]"
                          data-total="{{ $value['total_question_weightage'] }}"
                          class="form-control form-control-sm"
                          min="0"
                          step="0.01"
                          placeholder="Enter marks">
                  @endif
                </div>
              </td>
              {{-- TOTAL MARKS DISPLAY --}}
              <td>
                {{ formatNumber($value['total_question_weightage']) }}
              </td>

              {{-- Add question-wise marks if needed later --}}
            </tr>
          @endforeach
        </tbody>
      </table>

      <div class="mt-3 text-end">
        <button type="submit" class="btn btn-primary">Save Marks</button>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}";
</script>
<script src='{{asset(theme."assets/page/admin_evaluation/segrigation.js?v=".time())}}'></script>
@endsection