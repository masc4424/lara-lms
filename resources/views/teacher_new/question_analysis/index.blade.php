@extends(view_teacher.'/layouts.master')
@section('title', __('Question Analysis'))
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')

@section('body')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection

@section('body')
  <div class="container-xxl flex-grow-1 container-p-y mt-0 ps-0 pt-0">
    <h4 class="fw-bold"><span class="text-muted fw-light">Question Analysis</h4>
      <form class="row g-2" id="validation-form" method="get" action="{{route('teacher.reports.qa.index')}}" enctype="multipart/form-data">
       <div class="col-md-2 mb-3">
          <div class="form-group">
            <select id="term_id" name="term_id" data-id="id" class="form-select select2 filter_data" data-next-id="course_id" data-next-url="{{route('teacher.course_by_term')}}" data-next-value="{{request()->input('course_id')}}" data-allow-clear="true" data-placeholder="Term">
              @foreach($terms as $term)
              <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>{{$term->term_name}}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-md-2 mb-3">
          <div class="form-group">
            <select id="course_id" name="course_id" data-id="id" class="form-select select2 filter_multi" data-next-id="assessment_id" data-next-url="{{ route('teacher.reports.qa.getExamByCourseandExamType') }}" data-next-value="{{request()->input('assessment_id')}}" data-allow-clear="true" data-placeholder="Course">
              <option value="">Course</option>
            </select>
          </div>
        </div>
        <div class="col-md-3 mb-3">
          <div class="form-group">
            <select id="assessment_type" name="assessment_type_id" data-id="assessment_type" class="form-select select2 filter_multi" 
              data-next-id="assessment_id" 
              data-next-url="{{ route('teacher.reports.qa.getExamByCourseandExamType') }}" 
              data-next-value="{{request()->input('assessment_id')}}" 
              data-allow-clear="true" 
              data-placeholder="Assessment Type">
              <option value="">All Assessment Type</option>
              <option value="a" {{ request()->input('assessment_type_id') == 'a' ? 'selected' : '' }}>Assingment</option>
              <option value="q" {{ request()->input('assessment_type_id') == 'q' ? 'selected' : '' }}>Quiz</option>
              <option value="oe" {{ request()->input('assessment_type_id') == 'oe' ? 'selected' : '' }}>Online Exam</option>
              <option value="ofe" {{ request()->input('assessment_type_id') == 'ofe' ? 'selected' : '' }}>Offline Exam</option>
            </select>
          </div>
        </div>
        <div class="col-md-3 mb-3">
          <div class="form-group">
            <select id="assessment_id" name="assessment_id" class="form-select select2" data-allow-clear="true" data-placeholder="Assessment Name">
              <option value="">Assessment</option>
            </select>
          </div>
        </div>
        <div class="col-md-2 mb-3">
          <button class="btn btn-primary waves-effect waves-light p-2" type="submit" id="showReport">
            <i class="ti ti-eye me-1"></i>Show Report
          </button>
        </div>
      </form>
      @if($show_report)
      @include(view_teacher.'.question_analysis.question_analysis_accordion', [
          'assessment_id' => $selected_assessment_id,
          'course_id' => $selected_course_id
      ])
      @else
        <div class="card text-center mt-3">
            <div class="card-body d-flex flex-column align-items-center justify-content-center pb-2">
                <h5>Please select a course and it’s exam to view question report.</h5>
                <img src="{{ asset('images/discussion/no_follow.png') }}" alt="No followed discussions" class="img-fluid mb-4">
            </div>
        </div>
      @endif
  </div>
@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/question_analysis/question_analysis_chart.js")}}'></script>
<script src='{{asset(theme."assets/page/teacher/question_analysis/question_analysis_table.js")}}'></script>
<script src='{{asset(theme."assets/page/teacher/question_analysis/question_analysis.js")}}'></script>
<script>
  var qa_side_modal = "{{route('teacher.reports.qa.question_details')}}";
  console.log('qa_side_modal:', qa_side_modal);
  var qa_form = "{{route('teacher.reports.qa.question_forms')}}";
  console.log('qa_form:', qa_form);
  var qa_ind_q_report = "{{route('teacher.reports.qa.getIndividualQuestionReport')}}";
  var qa_summry_data = "{{route('teacher.reports.qa.getChartSummaryData')}}";
  var qa_chart_data = "{{route('teacher.reports.qa.getChartData')}}";
  var qa_load_assessment = "{{ route('teacher.reports.qa.getExamByCourseandExamType') }}";

  @if (!empty($chartSummary) && isset($chartSummary['average_performance'], $chartSummary['pass_fail']))
    const scoreData = {
      actual: {{ $chartSummary['average_performance']['actual'] }},
      total: {{ $chartSummary['average_performance']['total'] }}
    };
    const passRatioData = {{ $chartSummary['pass_fail']['pass'] }};
    const failRatioData = {{ $chartSummary['pass_fail']['fail'] }};
  @else
    const scoreData = {
      actual: 0,
      total: 0
    };
    const passRatioData = 0;
    const failRatioData = 0;
  @endif

</script>
@endsection