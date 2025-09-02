@extends(view_student.'/layouts.master')
@section('parent_title', __('adminstaticword.Assignments'))
@section('parent_url', route('student.assignments'))
@section('title', 'Result')
@section('body')

<style type="text/css">
#navs-top-profile #exam_summary
{
  display: none;
}
.card-inner .card {
  box-shadow: 0 0.25rem 1.125rem rgba(75, 70, 92, 0.27);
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Result</h5>
    </div>
  </div>
</div>
<div class="card card-inner">
  <div class="card-body">
    <h4 class="mb-0 d-flex justify-content-between">{{$exam_info->name}}
      <div class="d-flex">
        <a href="{{ $exam->all_question_one_file_upload ? App\Helpers\ImageHelper::file_get_path('student_ans_files/'.$exam->all_question_one_file_upload)  : 'javascript:void(0);' }}"
          class="btn bg-label-primary waves-effect waves-light form-open me-1"
          {{ $exam->all_question_one_file_upload ? '' : 'disabled' }}>
           <i class="ti ti-download me-2"></i>My File
        </a>
       
        <a href="{{ $exam->annoted_file ? App\Helpers\ImageHelper::file_get_path('student_ans_files/'.$exam->annoted_file) : 'javascript:void(0);' }}"
            class="btn btn-primary waves-effect waves-light form-open"
            {{ $exam->annoted_file ? '' : 'disabled' }}>
            <i class="ti ti-download me-1"></i>Checked File
        </a>
      </div>
      
    </h4>
    <div class="nav-align-top mb-4">
      <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-home" aria-controls="navs-top-home" aria-selected="true">
          {{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Summary') }}
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-profile" aria-controls="navs-top-profile" aria-selected="false" tabindex="-1">
          {{ __('adminstaticword.Ranks') }}
          </button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
          <div class="row">
            <div class="col-12">
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div class="me-4">
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{__('adminstaticword.Result')}} <span class="badge {{$my_rank->pass_marks <= $my_rank->get_marks ? 'bg-label-success' : 'bg-label-danger' }} ms-1">{{$my_rank->pass_marks <= $my_rank->get_marks ? 'Pass' : 'Fail' }}</span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Rank') }} <span class="badge bg-label-primary ms-1">{{$my_rank->student_rank}}<sub>/{{count($Rank_list)}}</sub></span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> {{__('adminstaticword.My')}} {{ __('adminstaticword.Score') }} <span class="badge bg-label-primary ms-1">{{$my_rank->get_marks}}<sub>/{{$my_rank->total_marks}}</sub></span> </h5>
                  </div>
                  <div>
                    <h5 class="mb-0"> {{__('adminstaticword.HighestScore')}} <span class="badge bg-label-primary ms-1">{{$Rank_list[0]->get_marks}}<sub>/{{$my_rank->total_marks}}</sub></span> </h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="table-responsive text-nowrap border mb-3">
            <table class="table">
              <thead>
                <tr>
                  <th class="border-bottom">Question No.</th>
                  <th class="border-bottom">Question</th>
                  <th class="border-bottom">Marks Awarded</th>
                </tr>
              </thead>
              <tbody>
              @foreach ($questions as $index => $question)
                <tr>
                  <td class="py-3">{{ $index + 1 }}</td>
                  <td class="py-3">
                    @if (strlen($question->question_txt) > 40)
                        {!! \Illuminate\Support\Str::limit($question->question_txt, 40, '...') !!}
                        <a href="javascript:void(0);" 
                          class="view-more-link" 
                          data-question="{{ e($question->question_txt) }}" 
                          data-question-number="{{ $index + 1 }}" 
                          data-bs-toggle="modal" 
                          data-bs-target="#questionModal">
                          View More
                        </a>
                    @else
                        {!! $question->question_txt !!}
                    @endif
                </td>
                  <td class="py-3">
                    @if (!is_null($question->marks_obtained))
                      <span style="font-size: 18px;">{{ $question->marks_obtained }}</span> / <span style="font-size: 13px;">{{ $question->total_marks }}</span>
                    @else
                        <span style="font-size: 18px;">0</span> / <span style="font-size: 13px;">{{ $question->total_marks }}</span>
                    @endif
                </td>
                </tr>
              @endforeach
              </tbody>
            </table>
          </div>

        </div>


        <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
          <div class="row">
            <div class="col-12">
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div class="me-4">
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Result') }} <span class="badge {{$my_rank->pass_marks <= $my_rank->get_marks ? 'bg-label-success' : 'bg-label-danger' }} ms-1">{{$my_rank->pass_marks <= $my_rank->get_marks ? 'Pass' : 'Fail' }}</span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Rank') }} <span class="badge bg-label-primary ms-1">{{$my_rank->student_rank}}<sub>/{{count($Rank_list)}}</sub></span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Score') }} <span class="badge bg-label-primary ms-1">{{$my_rank->get_marks}}<sub>/{{$my_rank->total_marks}}</sub></span> </h5>
                  </div>
                  <div>
                    <h5 class="mb-0"> {{ __('adminstaticword.HighestScore') }} <span class="badge bg-label-primary ms-1">{{$Rank_list[0]->get_marks}}<sub>/{{$my_rank->total_marks}}</sub></span> </h5>
                  </div>
                </div>
                <!-- <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.AcademicStructure') }}">
                  <i class="ti ti-download me-1"></i>Download Report
                </a> -->
              </div>
            </div>
          </div>
          <div class="card-datatable table-responsive border">
            <table class="datatables table">
              <thead>
                <tr>
                  <th>{{ __('adminstaticword.Rank') }}</th>
                  <th>{{ __('adminstaticword.Student') }}</th>
                  <th>{{ __('adminstaticword.Score') }}</th>
                </tr>
              </thead>
              <tbody>

                @foreach($Rank_list as $key=>$value)
                <tr>
                  <td><div class="d-flex justify-content-start align-items-center user-name">{{$value->student_rank}}</div></td>
                  <td>
                    <div class="d-flex justify-content-start align-items-center user-name">
                      <div class="avatar-wrapper">
                        <div class="avatar me-2">

                          @if(!empty($value->user_img))
              <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$value->user_img)}}" alt="user-avatar" class="rounded-circle" id="uploadedAvatar">
            @else
            <img src="{{ Avatar::create($value->fname)->toBase64() }}" alt="user-avatar" class="rounded-circle" id="uploadedAvatar">
            @endif

                        </div>
                      </div>
                      <div class="d-flex flex-column">
                        <span class="emp_name text-truncate">{{$value->fname}} {{$value->mname}} {{$value->lname}} </span>
                      </div>
                    </div>
                  </td>
                  <td><div class="d-flex justify-content-start align-items-center user-name">{{$value->get_marks}}</div></td>
                </tr>
                @endforeach
                
              </tbody>
            </table>
          </div>
          </div>
        </div>

        <div class="modal fade" id="questionModal" tabindex="-1" aria-labelledby="questionModalLabel" aria-hidden="true">
          <div class="modal-dialog">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="questionModalLabel">Question</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                      <p id="fullQuestionText"></p>
                  </div>
              </div>
          </div>
        </div>
      
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('questionModal');
    const fullQuestionText = document.getElementById('fullQuestionText');
    const questionModalLabel = document.getElementById('questionModalLabel');

    document.querySelectorAll('.view-more-link').forEach(link => {
        link.addEventListener('click', function () {
            // Get the question data from attributes
            const question = this.getAttribute('data-question');
            const questionNumber = this.getAttribute('data-question-number');
            
            // First decode HTML entities
            const decodedEntities = decodeHTMLEntities(question);
            
            // Update modal title
            questionModalLabel.textContent = `Question ${questionNumber}`;
            
            // Set the decoded HTML to the modal content
            fullQuestionText.innerHTML = decodedEntities;
        });
    });
    
    // Helper function to decode HTML entities properly
    function decodeHTMLEntities(text) {
        const textArea = document.createElement('textarea');
        textArea.innerHTML = text;
        return textArea.value;
    }
});
</script>
<script type="text/JavaScript" src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.print/1.6.0/jQuery.print.js"></script>
<script src='{{asset(theme."assets/page/student/report_exam.js?v=".time())}}'></script>
@endsection

