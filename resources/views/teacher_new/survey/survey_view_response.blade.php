@extends(view_teacher.'/layouts.master')
{{-- @section('title', $title) --}}
@section('parent_url', route('teacher.course.index'))
@section('parent_title', __('adminstaticword.Course'))
@section('body')
@php
    use Illuminate\Support\Str;
@endphp
<style type="text/css">
.no-response {
  width: -webkit-fill-available;
  width: -moz-available; /* For Firefox */
  width: -webkit-fill-available; /* For Safari and older Chrome */
  width: fill-available; /* Standard (experimental) */
}
.custom-mb
{
 /* margin-bottom: -13px;*/
}
.round-ball-1
{
    background: rgb(254, 232, 2) !important;
    color: rgb(254, 232, 2);
    height: 12px;
    width: 12px;
    left: -3px;
    top: 0px;
    border-width: 0px;
    border-color: rgb(255, 255, 255);
    border-radius: 12px;
}
.round-ball-2
{
    background: rgb(43, 155, 244) !important;
    color: rgb(43, 155, 244);
    height: 12px;
    width: 12px;
    left: -3px;
    top: 0px;
    border-width: 0px;
    border-color: rgb(255, 255, 255);
    border-radius: 12px;
}
.round-ball-3
{
    background: rgb(130, 107, 248) !important;
    color: rgb(130, 107, 248);
    height: 12px;
    width: 12px;
    left: -3px;
    top: 0px;
    border-width: 0px;
    border-color: rgb(255, 255, 255);
    border-radius: 12px;
}
.round-ball-4
{
    background: rgb(63, 208, 189) !important;
    color: rgb(63, 208, 189);
    height: 12px;
    width: 12px;
    left: -3px;
    top: 0px;
    border-width: 0px;
    border-color: rgb(255, 255, 255);
    border-radius: 12px;
}
.round-ball-5
{
    background: rgb(208 199 100) !important;
    color: rgb(254, 232, 2);
    height: 12px;
    width: 12px;
    left: -3px;
    top: 0px;
    border-width: 0px;
    border-color: rgb(255, 255, 255);
    border-radius: 12px;
}
.round-text
{
  color: rgb(51, 51, 51); 
  font-size: 12px !important; 
  font-weight: 400; 
  font-family: Helvetica, Arial, sans-serif;
}
</style>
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

<div class="mb-3">
    <span class="text-body d-flex justify-content-between">
        <span class="d-flex gap-3">
            <a href="javascript:history.back();">
                <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="">
            </a>
            <h4 class="mb-0">Survey</h4>
        </span>
        <span class="">
            @if(permissionCheck(['teacher_view_course_content_survey_response','All Permission'])) 
              <a href="javascript:void(0)" id="toggleViewBtn" class="bg-label-success p-2 rounded-2 me-3" onclick="toggleView('view')">
                  <i class="ti ti-hand-move me-1"></i><small>View Responses</small>
              </a>
            @endif
            @if(permissionCheck(['teacher_hide_course_content_survey_response','All Permission'])) 
              <a href="javascript:void(0)" id="toggleHideBtn" class="bg-label-danger p-2 rounded-2 me-3" onclick="toggleView('hide')">
                  <i class="ti ti-eye-off me-1"></i><small>Hide Responses</small>
              </a>
            @endif
            @if($isDownloadAllowed)
              @if(permissionCheck(['teacher_download_course_content_survey_response','All Permission'])) 
                <a href="javascript:void(0)" id="survey_result_show" class="bg-label-primary p-2 rounded-2 me-3">
                    <i class="ti ti-download me-1"></i><small>Download</small>
                </a>
              @endif
            @endif
            {{-- @if(permissionCheck(['teacher_course_content_survey_create','All Permission'])) 
              <a href="{{ route('teacher.survey.survey_create', [$cid, $sid]) }}" class="bg-label-primary p-2 rounded-2">
                  <i class="ti ti-pencil me-1"></i><small>Edit</small>
              </a>
            @endif --}}
        </span>
    </span>  
   {{-- <p class="px-4 ms-3">{{ $course->title }}   &bull;  
         @if($show_exit_survey)
            <small class="">Expires on {{ date('M d, Y', strtotime($course->end_time)) }}</small>
        @endif 
    </p> --}}
    {{-- <p class="px-3 ms-4" data-end_time="{{ \Carbon\Carbon::parse($course->end_time)->timezone(config('app.timezone'))->format('Y-m-d H:i:s') }}">
        {{ $structureTitle }} &bull;  
        @if(\Carbon\Carbon::parse($course->end_time)->isPast())
            <small class="countdown-text">Expired</small>
        @elseif($show_exit_survey)
            <small class="countdown-text"></small>
        @endif
    </p> --}}
</div>

<!-- Doughnut Chart View (Initially shown) -->
<div id="viewResponseSection" class="row">
  @if($survey)
    @foreach($survey as $key => $survey_value)
    <div class="col-lg-4 col-12 mb-3 content-source">
        <div class="card" style="height: 100% !important;">
              <span class="d-flex justify-content-between">
              <h5 class="card-header">{{$survey_value['id']}}</h5>
             @if($enableFeedbackSurvey)
                 <a href="javascript:void(0)"
                    class="survey_comment mt-4 me-2 side_modal_open"
                    data-id="{{ $course_survey_headerModel->course_survey_header_id }}"
                    data-action="{{ route('teacher.survey_comment_side_modal', ['id' => $course_survey_headerModel->course_survey_header_id, 'cid' => $cid, 'sid' => $sid]) }}"
                    data-course-id="{{ $cid }}"
                    data-structure-id="{{ $sid }}"
                    data-course-title="{{ $course->title ?? '' }}">
                    <i class="ti ti-message-2 me-1"></i>2 comments
                  </a>


              @endif 
          </span>
        <div class="card-body pt-0">
            <h6>{{ Str::limit($survey_value['title'], 30, '...') }}</h6>
            <div class="position-relative" >
               
              @if($survey_value['total'])
                <div id="donutChart{{$key}}" class="chartjs donut-chart" data-labels='@json($survey_value["labels"])' data-series='@json($survey_value["values"])'></div>
              @else
                  <div id="donutChart{{$key}}" class="chartjs custom-mb text-center">
                    <img src="{{ asset('images/survey_image/no_response.jpeg') }}" class="no-response ">
                  </div>
                  @if($survey_value['labels'])
                  <div class="apexcharts-legend apexcharts-align-center apx-legend-position-bottom">
                    @foreach($survey_value['labels'] as $key_lab => $labels_val)
                      <div class="apexcharts-legend-series" style="margin: 3px 10px;">
                        <span class="apexcharts-legend-marker round-ball-{{rand(1, 5)}}"></span>
                        <span class="apexcharts-legend-text round-text">{{$labels_val}}</span>
                      </div>                      
                    @endforeach
                  </div>
                  @endif
              @endif  
            </div>
        </div>
        </div>
    </div>
    @endforeach

  @endif
</div>

<div id="hideResponseSection" class="card border-1 rounded-3" style="display: none;">
    @if(isset($questions) && count($questions) > 0 && isset($possibleAnswers) && count($possibleAnswers) > 0)
        <table class="table text-center align-middle">
            <thead>
                <tr>
                    <th class="text-start">QUESTION</th>
                    @foreach($possibleAnswers as $answer)
                        <th>{{ $answer->answer }} ({{ $answer->weightage }})</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $index => $question)
                    <tr>
                        <td class="text-start">{{ $question->question }}</td>
                        @foreach($possibleAnswers as $answerIndex => $answer)
                            <td>
                                <input type="radio" name="q{{ $question->course_survey_question_id }}" value="{{ $answer->weightage }}">
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="card-body text-center p-5">
            <p>No question or answer data available for this survey.</p>
        </div>
    @endif
</div>


@endsection

@section('scripts')

<script src='{{asset(theme."assets/js/charts-apex-survay.js")}}'></script>


<script>
 document.addEventListener('DOMContentLoaded', function () {
  const chartColors = {
    donut: {
      series1: '#fee802',
      series2: '#3fd0bd',
      series3: '#826bf8',
      series4: '#2b9bf4'
    }
  };

  const legendColor = '#333';
  const headingColor = '#000';

  // Loop through all donut chart elements
  document.querySelectorAll('.donut-chart').forEach(function (el) {
    const labels = JSON.parse(el.getAttribute('data-labels'));
    const series = JSON.parse(el.getAttribute('data-series'));

    const options = getDonutChartOptions(labels, series, legendColor, headingColor, chartColors);

    const chart = new ApexCharts(el, options);
    chart.render();
  });
});




 function equalizeHeights() {
  const elements = document.querySelectorAll('.content-source');
  elements.forEach(el => el.style.height = 'auto');

  let maxHeight = 0;
  elements.forEach(el => {
    const height = el.scrollHeight;
    if (height > maxHeight) maxHeight = height;
  });

  elements.forEach(el => el.style.height = maxHeight + 'px');
}


window.addEventListener('DOMContentLoaded', equalizeHeights);

window.addEventListener('resize', equalizeHeights);
</script>
<script type="text/javascript">
  $('#survey_result_show').on('click', function () {
  var pdf_header_title = 'Examination Result';
  var pdf_header_title_wrapper = '<div class="text-center pdf-header"><h4 class="card-title mb-0">'+ pdf_header_title +'</h4><hr /></div>';

  var old_html = $("#navs-top-home").html();
  var new_html = pdf_header_title_wrapper + old_html;


  // Add custom CSS for the PDF page
  var custom_css = '<style>';
  custom_css += '#hidden-print-div #exam_result_show {display: none !important;}'; // Add your custom styles here
  custom_css += '#hidden-print-div #view-exam-paper {display: none !important;}'; // Add your custom styles here
  custom_css += '</style>';

  // Include the custom CSS in the new HTML content
  new_html = custom_css + new_html;


  $("#hidden-print-div").html(new_html);
  $("#hidden-print-div").print();
});
</script>
<script src='{{asset(theme."assets/page/teacher/survey_view_response.js")}}'></script>
<script src='{{asset(theme."assets/page/teacher/survey_reverse_countdown.js")}}'></script>
@endsection