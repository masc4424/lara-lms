@extends(view_student.'/layouts.master_exam_result')
@section('parent_title', __('adminstaticword.Examination'))
@section('parent_url', route('myexams.show'))
@section('title', __('adminstaticword.ExaminationResult'))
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
<div id="navs-top-home">

      @if(($exam_per_info->result_publish_type == 'ba' && $exam_per_info->result_process_status == 'c' && isset($my_rank) && !empty($my_rank) ) || ($exam_per_info->result_publish_type != 'ba' && strtotime(date('Y-m-d H:m:s')) > strtotime($exam_per_info->end_at) && isset($my_rank) && !empty($my_rank) ))

      <div class="tab-content px-0">
        <div class="tab-pane fade show active"  role="tabpanel">
          <div class="row">
            <div class="col-12">
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div class="me-4">
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Result') }} <span class="badge {{$exam_info->pass_marks <= $my_rank->get_marks ? 'bg-label-success' : 'bg-label-danger' }} ms-1">{{$exam_info->pass_marks <= $my_rank->get_marks ? 'Pass' : 'Fail' }}</span> </h5>
                  </div>
                  <div class="me-4">


                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Rank') }} <span class="badge bg-label-primary ms-1">{{$my_rank->student_rank}}<sub>/{{count($Rank_list)}}</sub></span> </h5>
                  </div>
                  <div class="me-4">

                    <h5 class="mb-0"> {{ __('adminstaticword.Score') }} <span class="badge bg-label-primary ms-1">{{$my_rank->get_marks}}<sub>/{{$total_marks}}</sub></span> </h5>
                  </div>
                  <div>
                    
                    <h5 class="mb-0"> {{ __('adminstaticword.HighestScore') }} <span class="badge bg-label-primary ms-1">{{$Rank_list[0]->get_marks}}<sub>/{{$total_marks}}</sub></span> </h5>
                  </div>
                </div>

              
                <a href="javascript:void(0);" id="exam_result_show" class="btn btn-primary waves-effect waves-light form-open" data-action="" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.AcademicStructure') }}">
                <i class="ti ti-download me-1"></i>{{ __('frontstaticword.Download') }} {{ __('frontstaticword.Report') }}
                </a> 


                @if($exam_per_info->exam_review_by_student== 'y')

                {{-- <a id="view-exam-paper" href="{{route('myexams.view_exam_paper',$id)}}" class="btn btn-primary waves-effect waves-light form-open" target="_blank">
                {{ __('adminstaticword.View') }} {{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Paper') }}
                </a> --}}
                <a id="view-exam-paper" href="{{route('myexams.view_exam_paper',$id)}}" class="btn btn-primary waves-effect waves-light form-open" target="_blank">
                {{ __('adminstaticword.My') }} {{ __('frontstaticword.Response') }}
                </a>
                @endif
                
              </div>
            </div>
          </div>
          <div class="table-responsive text-nowrap border mb-3">
            <table class="table">
              <thead>
                <tr>
                  <th class="border-bottom">{{ __('adminstaticword.PassingMarks') }}</th>
                  <th class="border-bottom">{{ __('adminstaticword.Attempted') }}</th>
                  <th class="border-bottom">{{ __('adminstaticword.Correct') }}</th>
                  <th class="border-bottom">{{ __('adminstaticword.Partially') }} {{ __('adminstaticword.Correct') }}</th>
                  <th class="border-bottom">{{ __('frontstaticword.Incorrect') }}</th>
                  <th class="border-bottom">{{ __('adminstaticword.Not') }} {{ __('adminstaticword.Attempted') }}</th>
                  {{-- <th class="border-bottom">{{ __('adminstaticword.Time') }} {{ __('adminstaticword.Taken') }}</th> !--}}
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="py-3">{{$exam_info->pass_marks}}</td>

                  <td class="py-3">{{ $my_rank->attempted}}<sub>/{{$exam_info->max_attempt_question}}</sub></td>
                  <td class="py-3">{{$my_rank->get_correct}}<sub>/{{$exam_info->max_attempt_question}}</sub></td>

                  <td class="py-3">{{$my_rank->get_pertial_correct}}<sub>/{{$exam_info->max_attempt_question}}</sub></td>

                  <td class="py-3">{{$my_rank->get_incorrect}}<sub>/{{$exam_info->max_attempt_question}}</sub></td>
                  <td class="py-3">{{$exam_info->max_attempt_question - $my_rank->attempted}}<sub>/{{$exam_info->max_attempt_question}}</sub></td>

                  {{-- <td class="py-3">5 min<sub>/{{$exam_info->duration}} min</sub></td> !--}}
                </tr>
              </tbody>
            </table>
          </div>
          <div class="row">
            <div class="col-md-6 col-sm-12">
              <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                  <div>
                    <h5 class="card-title mb-0">{{ __('adminstaticword.My') }} {{ __('frontstaticword.Response') }} {{ __('adminstaticword.Analysis') }}</h5>
                  </div>
                </div>
                <div class="card-body">
                  <div id="analysisChart"></div>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-sm-12">
              <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                  <div>
                    <h5 class="card-title mb-0">{{ __('adminstaticword.Accuracy') }}</h5>
                  </div>
                </div>
                <div class="card-body">
                  <div id="accuracyChart"></div>
                </div>
              </div>

              <div class="card mt-2">
                <div class="card-header d-flex align-items-center justify-content-between">
                  <div>
                    <h5 class="card-title mb-0">{{ __('adminstaticword.percentile') }}</h5>
                  </div>
                </div>
                <div class="card-body">
                  <div id="percentileChart"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
          <div class="row">
            <div class="col-12">
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div class="me-4">
                    {{--
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Result') }} <span class="badge {{$my_rank->pass_marks < $my_rank->get_marks ? 'bg-label-success' : 'bg-label-danger' }} ms-1">{{$my_rank->pass_marks < $my_rank->get_marks ? 'Pass' : 'Fail' }}</span> </h5>
                    !--}}
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Rank') }} <span class="badge bg-label-primary ms-1">{{$my_rank->student_rank}}</span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Score') }} <span class="badge bg-label-primary ms-1">{{$my_rank->get_marks}}<sub>/{{$my_rank->total_marks}}</sub></span> </h5>
                  </div>
                  <div>
                    <h5 class="mb-0"> {{ __('adminstaticword.HighestScore') }} <span class="badge bg-label-primary ms-1">{{$Rank_list[0]->get_marks}}<sub>/{{$my_rank->total_marks}}</sub></span> </h5>
                  </div>
                </div>
                <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.AcademicStructure') }}">
                  <i class="ti ti-download me-1"></i>{{ __('frontstaticword.Download') }} {{ __('frontstaticword.Report') }}
                </a>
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
                        <div class="avatar me-2"><img src='{{asset(theme."assets/img/avatars/2.png")}}' alt="Avatar" class="rounded-circle"></div>
                      </div>
                      <div class="d-flex flex-column">
                        <span class="emp_name text-truncate">{{$value->full_name}}</span>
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


      @endif

     




<div class="card">

  @if($result_summary_details)
  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          
          <th>{{ __('adminstaticword.Section') }}</th>
          <th>{{ __('adminstaticword.YourScore') }}</th>
          <th>{{ __('adminstaticword.Correct') }}</th>
          <th class="border-bottom">{{ __('adminstaticword.Partially') }} {{ __('adminstaticword.Correct') }}</th>
          <th>{{ __('adminstaticword.InCorrect') }}</th>
          <th>{{ __('adminstaticword.Not') }} {{ __('adminstaticword.Attempted') }}</th>
          {{-- <th>{{ __('adminstaticword.Time') }} {{ __('adminstaticword.Taken') }}</th> !--}}
          {{-- <th class="text-center">{{ __('adminstaticword.Result') }}</th> !--}}
        </tr>
      </thead>
      <tbody>
              @foreach($result_summary_details as $key=>$value)
              <tr>
              <td>{!! \Illuminate\Support\Str::limit($value->group_name ? $value->group_name : $value->configuration_name, 50, '...') !!}</td>
              <td><b>{{$value->get_marks}}/</b>{{$value->total_marks}}</td>
              <td><b>{{$value->get_correct}}/</b>{{$value->total_question}}</td>
              
              <td><b>{{$value->get_pertial_correct}}/</b>{{$value->total_question}}</td>
              
              <td><b>{{$value->get_incorrect}}/</b>{{$value->total_question}}</td>
              <td><b>{{$value->not_attempted}}/</b>{{$value->total_question}}</td>
              {{-- <td><b>23/</b>90 min</td> !--}}
              {{-- 
              @if($value->pass_marks <= $value->get_marks)
              <td class="text-center"><sapan class="text-success">{{ __('adminstaticword.Pass') }}</sapan></td>
              @else
              <td class="text-center"><sapan class="text-danger">{{ __('adminstaticword.Faild') }}</sapan></td>
              @endif
              !--}}
              </tr>
              @endforeach
              
            </tbody>
    </table>
  </div>
  @else
    <p class="p-5 text-danger">{{ __('adminstaticword.Result') }} {{ __('adminstaticword.Not') }} {{ __('adminstaticword.to') }} {{ __('adminstaticword.Publish') }}</p>
  @endif
</div>

</div>
@endsection

@section('scripts')
<script>
  var chartData = JSON.parse('{!!$chartData!!}');
  var columns = [0,1];
</script>
<script type="text/javascript">
  $('#exam_result_show').on('click', function () {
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
<script src='{{asset(theme."assets/page/student/exam_result.js?v=".time())}}'></script>
<script type="text/JavaScript" src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.print/1.6.0/jQuery.print.js"></script>
@endsection

